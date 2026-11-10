<?php
// Sesi (buka/tutup kasir). Satu kasir hanya boleh punya satu sesi terbuka; membuka sesi saat sudah ada yang terbuka melanjutkan sesi itu.

// Nominal kas (opsional) dari body/query; null bila tidak dikirim, galat 422 bila bukan angka >= 0
function kas_dari_input($nama, $label){
	$nilai = ambil($nama);
	if($nilai === null || $nilai === ""){
		return null;
	}
	$angka = angka($nilai, $label);
	if($angka < 0 || $angka > 1000000000000){
		throw new ApiError($label." tidak valid", 422);
	}
	return $angka;
}

function sesi_terbuka($pdo, $k){
	$stmt = $pdo->prepare("SELECT tb_sesi.id, tb_sesi.kode, tb_sesi.id_shift, tb_sesi.datestart, tb_shift.nama AS nama_shift,
		TIMESTAMPDIFF(MINUTE, tb_sesi.datestart, NOW()) AS berjalan_menit
		FROM tb_sesi LEFT JOIN tb_shift ON tb_shift.id = tb_sesi.id_shift
		WHERE tb_sesi.username=? AND tb_sesi.id_mitra=? AND tb_sesi.status=0
		ORDER BY tb_sesi.id DESC LIMIT 1");
	$stmt->execute([$k["username"], $k["id_mitra"]]);
	return $stmt->fetch();
}

function ringkasan_sesi($pdo, $id_sesi){
	$stmt = $pdo->prepare("SELECT tb_penjualan.status, COUNT(*) AS jumlah
		, COALESCE(SUM((SELECT COALESCE(SUM(d.subtotal),0) FROM tb_detail_penjualan d WHERE d.id_penjualan=tb_penjualan.id) - tb_penjualan.diskon + tb_penjualan.pajak + tb_penjualan.service),0) AS total
		FROM tb_penjualan WHERE tb_penjualan.id_sesi=? AND tb_penjualan.status IN (1,2) GROUP BY tb_penjualan.status");
	$stmt->execute([$id_sesi]);
	$hasil = ['lunas' => ['jumlah' => 0, 'total' => 0], 'simpan' => ['jumlah' => 0, 'total' => 0]];
	foreach($stmt as $r){
		$hasil[(int)$r["status"] === 1 ? 'lunas' : 'simpan'] = ['jumlah' => (int)$r["jumlah"], 'total' => (float)$r["total"]];
	}
	$stmt = $pdo->prepare("SELECT metode_bayar, COUNT(*) AS jumlah
		, COALESCE(SUM((SELECT COALESCE(SUM(d.subtotal),0) FROM tb_detail_penjualan d WHERE d.id_penjualan=tb_penjualan.id) - tb_penjualan.diskon + tb_penjualan.pajak + tb_penjualan.service),0) AS total
		FROM tb_penjualan WHERE id_sesi=? AND status=1 GROUP BY metode_bayar ORDER BY total DESC");
	$stmt->execute([$id_sesi]);
	$hasil['per_metode'] = array_map(function($r){
		return ['metode_bayar' => $r["metode_bayar"], 'jumlah' => (int)$r["jumlah"], 'total' => (float)$r["total"]];
	}, $stmt->fetchAll());
	$hasil['kas'] = keu_kas_laci($pdo, $id_sesi);
	return $hasil;
}

// Tambahkan info batas durasi (berjalan, sisa, peringatan) ke data sesi
function lengkapi_batas_sesi($sesi){
	$info = info_batas_sesi($sesi["berjalan_menit"]);
	unset($sesi["berjalan_menit"]);
	return array_merge($sesi, $info);
}

// Tutup otomatis sesi kasir ini yang sudah melewati batas durasi (dipanggil sebelum membaca/membuka sesi)
function sesi_bersihkan_kasir($pdo, $k){
	return tutup_sesi_melebihi_batas($pdo, $k["username"], $k["id_mitra"]);
}

function sesi_aktif($pdo){
	$k = kasir_login($pdo);
	sesi_bersihkan_kasir($pdo, $k);
	$sesi = sesi_terbuka($pdo, $k);
	if($sesi){
		$sesi = lengkapi_batas_sesi($sesi);
		$sesi["ringkasan"] = ringkasan_sesi($pdo, $sesi["id"]);
	}
	kirim($sesi ?: null);
}

// Sesi terakhir kasir ini yang sudah ditutup; `ditutup_otomatis` true bila ditutup karena melebihi batas
// (dipakai aplikasi untuk memberi tahu kasir di layar buka sesi setelah sesinya ditutup otomatis).
function sesi_terakhir($pdo){
	$k = kasir_login($pdo);
	$stmt = $pdo->prepare("SELECT id, kode, datestart, dateend, catatan,
			(catatan LIKE '%[Ditutup otomatis%') AS ditutup_otomatis
		FROM tb_sesi WHERE username=? AND id_mitra=? AND status=1 ORDER BY id DESC LIMIT 1");
	$stmt->execute([$k["username"], $k["id_mitra"]]);
	$sesi = $stmt->fetch();
	if($sesi){
		$sesi["ditutup_otomatis"] = (bool)$sesi["ditutup_otomatis"];
		$sesi["batas_jam"] = SESI_BATAS_JAM;
	}
	kirim($sesi ?: null);
}

function sesi_buka($pdo){
	$k = kasir_login($pdo);
	sesi_bersihkan_kasir($pdo, $k);
	// Idempoten: bila kasir ini sudah punya sesi terbuka (permintaan buka terulang karena respons pertama tidak sampai,
	// atau dibuka dari perangkat lain), lanjutkan sesi itu, jangan ditolak.
	$ada = sesi_terbuka($pdo, $k);
	if($ada){
		$sesi = lengkapi_batas_sesi($ada);
		$sesi["ringkasan"] = ringkasan_sesi($pdo, $ada["id"]);
		kirim($sesi, "Sesi sudah terbuka, dilanjutkan", 200);
	}
	$id_shift = ambil("id_shift");
	if($id_shift !== null && $id_shift !== ""){
		$stmt = $pdo->prepare("SELECT 1 FROM tb_shift WHERE id=? AND id_mitra=? AND id_outlet=? AND status=0");
		$stmt->execute([$id_shift, $k["id_mitra"], $k["id_outlet"]]);
		if(!$stmt->fetchColumn()){
			throw new ApiError("Shift tidak ditemukan", 422);
		}
	}else{
		$id_shift = null;
	}
	$kas_awal = kas_dari_input("kas_awal", "Kas awal");
	$pdo->prepare("INSERT INTO tb_sesi SET id_mitra=?, username=?, datestart=NOW(), id_shift=?, kas_awal=?, kode=''")->execute([$k["id_mitra"], $k["username"], $id_shift, $kas_awal ?? 0]);
	$id = (int)$pdo->lastInsertId();
	$pdo->prepare("UPDATE tb_sesi SET kode=? WHERE id=?")->execute(["SESI/".$k["id_mitra"]."/".str_pad($id, 6, "0", STR_PAD_LEFT), $id]);
	$sesi = lengkapi_batas_sesi(sesi_terbuka($pdo, $k));
	$sesi["ringkasan"] = ringkasan_sesi($pdo, $id);
	kirim($sesi, "Sesi dibuka", 201);
}

function sesi_tutup($pdo){
	$k = kasir_login($pdo);
	$sesi = sesi_terbuka($pdo, $k);
	if(!$sesi){
		throw new ApiError("Tidak ada sesi yang terbuka", 409);
	}
	$kas_akhir = kas_dari_input("kas_akhir", "Kas akhir");
	$pdo->prepare("UPDATE tb_sesi SET dateend=NOW(), status=1, catatan=? WHERE id=?")->execute([ambil("catatan"), $sesi["id"]]);
	keu_simpan_kas_akhir($pdo, $sesi["id"], $kas_akhir);
	keu_posting_otomatis($pdo, $sesi["id"]);
	unset($sesi["berjalan_menit"]);
	$sesi["ringkasan"] = ringkasan_sesi($pdo, $sesi["id"]);
	kirim($sesi, "Sesi ditutup");
}
?>
