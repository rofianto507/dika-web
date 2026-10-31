<?php
// Modul Aset: aturan jumlah (buku besar tb_aset_mutasi), validasi, dan unggah foto.
// Jumlah tidak disimpan langsung; selalu dihitung dari mutasi agar bisa diaudit.

const ASET_TIPE = [
	"MASUK" => "Masuk (beli / tambah)",
	"RUSAK" => "Rusak (baik menjadi rusak)",
	"PERBAIKI" => "Diperbaiki (rusak menjadi baik)",
	"HILANG" => "Hilang / pecah (hilang dari baik)",
	"BUANG" => "Dibuang (rusak dihapus dari catatan)",
	"KOREKSI" => "Koreksi hasil hitung fisik (+ / -)",
];
const ASET_QTY_MAKS = 1000000;

// Potongan SQL: jumlah baik / rusak / hilang untuk satu baris tb_aset (alias $a)
function aset_sql_baik($a = "tb_aset"){
	return "COALESCE((SELECT SUM(CASE m.tipe WHEN 'MASUK' THEN m.qty WHEN 'PERBAIKI' THEN m.qty WHEN 'KOREKSI' THEN m.qty WHEN 'RUSAK' THEN -m.qty WHEN 'HILANG' THEN -m.qty ELSE 0 END) FROM tb_aset_mutasi m WHERE m.id_aset=$a.id),0)";
}
function aset_sql_rusak($a = "tb_aset"){
	return "COALESCE((SELECT SUM(CASE m.tipe WHEN 'RUSAK' THEN m.qty WHEN 'PERBAIKI' THEN -m.qty WHEN 'BUANG' THEN -m.qty ELSE 0 END) FROM tb_aset_mutasi m WHERE m.id_aset=$a.id),0)";
}
function aset_sql_hilang($a = "tb_aset"){
	return "COALESCE((SELECT SUM(CASE m.tipe WHEN 'HILANG' THEN m.qty ELSE 0 END) FROM tb_aset_mutasi m WHERE m.id_aset=$a.id),0)";
}

// [baik, rusak, hilang] untuk satu aset
function aset_hitung($pdo, $id_aset){
	$stmt = $pdo->prepare("SELECT ".aset_sql_baik()." AS baik, ".aset_sql_rusak()." AS rusak, ".aset_sql_hilang()." AS hilang FROM tb_aset WHERE id=?");
	$stmt->execute([(int)$id_aset]);
	$r = $stmt->fetch();
	return $r ? [(int)$r["baik"], (int)$r["rusak"], (int)$r["hilang"]] : [0, 0, 0];
}

// Outlet aktif yang boleh dipakai user (mitra: miliknya; super admin: semua). Kembalikan id_mitra outlet atau null.
function aset_mitra_outlet($pdo, $id_outlet){
	$stmt = $pdo->prepare("SELECT id_mitra FROM tb_outlet WHERE id=? AND status=0");
	$stmt->execute([(int)$id_outlet]);
	$id_mitra_outlet = $stmt->fetchColumn();
	if($id_mitra_outlet === false){
		return null;
	}
	if((string)$_SESSION["akses"] !== "0" && (int)$id_mitra_outlet !== (int)$_SESSION["id_mitra"]){
		return null;
	}
	return (int)$id_mitra_outlet;
}

// Kategori aktif milik mitra tertentu; kembalikan id atau null (0/kosong dianggap tanpa kategori)
function aset_kategori_sah($pdo, $id_kategori, $id_mitra){
	if((int)$id_kategori <= 0){
		return null;
	}
	$stmt = $pdo->prepare("SELECT id FROM tb_aset_kategori WHERE id=? AND id_mitra=? AND status=0");
	$stmt->execute([(int)$id_kategori, (int)$id_mitra]);
	$id = $stmt->fetchColumn();
	return $id === false ? null : (int)$id;
}

// Catat satu mutasi dengan pengecekan saldo (dikunci agar dua pencatatan bersamaan tidak membuat saldo minus).
// Kembalikan null bila berhasil, atau pesan galat.
function aset_catat_mutasi($pdo, $id_aset, $tipe, $qty, $tanggal, $catatan, $username){
	if(!isset(ASET_TIPE[$tipe])){
		return "Jenis mutasi tidak dikenal";
	}
	if(!preg_match('/^-?\d{1,7}$/', (string)$qty)){
		return "Jumlah harus berupa bilangan bulat";
	}
	$qty = (int)$qty;
	if($tipe === "KOREKSI"){
		if($qty === 0 || abs($qty) > ASET_QTY_MAKS){
			return "Jumlah koreksi tidak boleh 0 dan maksimal ".number_format(ASET_QTY_MAKS, 0, ",", ".");
		}
	}else if($qty <= 0 || $qty > ASET_QTY_MAKS){
		return "Jumlah harus lebih dari 0 dan maksimal ".number_format(ASET_QTY_MAKS, 0, ",", ".");
	}
	$d = DateTime::createFromFormat("Y-m-d", (string)$tanggal);
	if(!$d || $d->format("Y-m-d") !== $tanggal || $d > new DateTime("tomorrow")){
		return "Tanggal tidak valid";
	}
	$catatan = mb_substr(trim((string)$catatan), 0, 300);

	$pdo->beginTransaction();
	try{
		$stmt = $pdo->prepare("SELECT id, id_mitra FROM tb_aset WHERE id=? AND status=0 FOR UPDATE");
		$stmt->execute([(int)$id_aset]);
		$aset = $stmt->fetch();
		if(!$aset){
			$pdo->rollBack();
			return "Aset tidak ditemukan";
		}
		[$baik, $rusak] = aset_hitung($pdo, $id_aset);
		$galat = null;
		if($tipe === "RUSAK" || $tipe === "HILANG"){
			if($qty > $baik){
				$galat = "Jumlah melebihi aset yang baik ($baik)";
			}
		}else if($tipe === "PERBAIKI" || $tipe === "BUANG"){
			if($qty > $rusak){
				$galat = "Jumlah melebihi aset yang rusak ($rusak)";
			}
		}else if($tipe === "KOREKSI" && $baik + $qty < 0){
			$galat = "Koreksi membuat jumlah baik menjadi minus (saat ini $baik)";
		}
		if($galat !== null){
			$pdo->rollBack();
			return $galat;
		}
		$pdo->prepare("INSERT INTO tb_aset_mutasi SET id_aset=?,id_mitra=?,tipe=?,qty=?,tanggal=?,catatan=?,username=?")
			->execute([$aset["id"], $aset["id_mitra"], $tipe, $qty, $tanggal, $catatan === "" ? null : $catatan, $username]);
		$pdo->commit();
		return null;
	}catch(Throwable $e){
		if($pdo->inTransaction()){
			$pdo->rollBack();
		}
		error_log("aset_catat_mutasi: ".$e->getMessage());
		return "Gagal menyimpan mutasi";
	}
}

// Validasi + simpan foto aset. Kembalikan [path|null, galat|null]; path null bila tidak ada berkas.
function aset_simpan_foto($berkas){
	if(!isset($berkas["error"]) || $berkas["error"] === UPLOAD_ERR_NO_FILE){
		return [null, null];
	}
	if($berkas["error"] !== UPLOAD_ERR_OK){
		return [null, "Foto gagal diunggah"];
	}
	if($berkas["size"] > 2 * 1024 * 1024){
		return [null, "Foto maksimal 2 MB"];
	}
	$ekstensi = strtolower(pathinfo($berkas["name"], PATHINFO_EXTENSION));
	if(!in_array($ekstensi, ["jpg", "jpeg", "png", "gif", "webp"], true) || @getimagesize($berkas["tmp_name"]) === false){
		return [null, "Foto harus berupa gambar JPG, PNG, GIF, atau WEBP"];
	}
	$path = "foto_aset/".date("Y_m_d_H_i_s")."_".bin2hex(random_bytes(6)).".".$ekstensi;
	if(!move_uploaded_file($berkas["tmp_name"], $path)){
		return [null, "Gagal menyimpan foto"];
	}
	return [$path, null];
}

// Hapus berkas foto lama bila memang berada di foto_aset/
function aset_hapus_foto($path){
	if(is_string($path) && preg_match('#^foto_aset/[A-Za-z0-9_.]+$#', $path) && is_file($path)){
		@unlink($path);
	}
}

// Lokasi harus aktif dan milik outlet yang dipilih. Kembalikan id atau null.
function aset_lokasi_sah($pdo, $id_lokasi, $id_outlet){
	if((int)$id_lokasi <= 0){
		return null;
	}
	$stmt = $pdo->prepare("SELECT id FROM tb_aset_lokasi WHERE id=? AND id_outlet=? AND status=0");
	$stmt->execute([(int)$id_lokasi, (int)$id_outlet]);
	$id = $stmt->fetchColumn();
	return $id === false ? null : (int)$id;
}

// Semua lokasi aktif yang boleh dilihat user (untuk dropdown yang disaring per outlet di formulir)
function aset_daftar_lokasi($pdo){
	$sql = "SELECT id, id_outlet, nama FROM tb_aset_lokasi WHERE status=0";
	$param = [];
	if((string)$_SESSION["akses"] !== "0"){
		$sql .= " AND id_mitra=?";
		$param[] = (int)$_SESSION["id_mitra"];
	}
	$stmt = $pdo->prepare($sql." ORDER BY nama");
	$stmt->execute($param);
	return $stmt->fetchAll();
}

// Satuan harus ada di master UOM: UOM umum (id_mitra=0) atau milik mitra aset. Kembalikan id atau null.
function aset_uom_sah($pdo, $id_uom, $id_mitra){
	if((int)$id_uom <= 0){
		return null;
	}
	$stmt = $pdo->prepare("SELECT id FROM tb_uom WHERE id=? AND status=0 AND id_mitra IN (0,?)");
	$stmt->execute([(int)$id_uom, (int)$id_mitra]);
	$id = $stmt->fetchColumn();
	return $id === false ? null : (int)$id;
}

// Daftar UOM yang boleh dipilih di formulir (mitra: umum + miliknya; super admin: semua yang aktif)
function aset_daftar_uom($pdo){
	if((string)$_SESSION["akses"] === "0"){
		return $pdo->query("SELECT id, nama FROM tb_uom WHERE status=0 ORDER BY nama")->fetchAll();
	}
	$stmt = $pdo->prepare("SELECT id, nama FROM tb_uom WHERE status=0 AND id_mitra IN (0,?) ORDER BY nama");
	$stmt->execute([(int)$_SESSION["id_mitra"]]);
	return $stmt->fetchAll();
}

// Baca dan validasi isian formulir tambah/ubah aset dari $_POST.
// Kembalikan [data|null, galat|null]. id_mitra diambil dari outlet yang dipilih (bukan dari input).
function aset_baca_input($pdo, $in){
	$nama = trim((string)($in["nama"] ?? ""));
	$kode = trim((string)($in["kode"] ?? ""));
	$merek = trim((string)($in["merek"] ?? ""));
	$pemasok = trim((string)($in["pemasok"] ?? ""));
	$catatan = trim((string)($in["catatan"] ?? ""));
	$tanggal = trim((string)($in["tanggal_beli"] ?? ""));
	$nilai = str_replace([".", ","], ["", "."], trim((string)($in["nilai_satuan"] ?? "0")));
	if($nama === "" || mb_strlen($nama) > 100){
		return [null, "Nama aset wajib diisi (maksimal 100 karakter)"];
	}
	if($kode !== "" && !preg_match('/^[A-Za-z0-9._\/-]{1,32}$/', $kode)){
		return [null, "Kode hanya boleh huruf, angka, titik, garis, dan garis miring (maksimal 32 karakter)"];
	}
	if(mb_strlen($merek) > 100 || mb_strlen($pemasok) > 100 || mb_strlen($catatan) > 500){
		return [null, "Isian merek/pemasok maksimal 100 karakter dan catatan maksimal 500 karakter"];
	}
	if($nilai === "" || !is_numeric($nilai) || (float)$nilai < 0 || (float)$nilai > 100000000000){
		return [null, "Nilai per satuan tidak valid"];
	}
	if($tanggal !== ""){
		$d = DateTime::createFromFormat("Y-m-d", $tanggal);
		if(!$d || $d->format("Y-m-d") !== $tanggal || $d > new DateTime("tomorrow")){
			return [null, "Tanggal beli tidak valid"];
		}
	}
	$id_outlet = (int)($in["id_outlet"] ?? 0);
	$id_mitra_outlet = aset_mitra_outlet($pdo, $id_outlet);
	if($id_mitra_outlet === null){
		return [null, "Outlet tidak valid"];
	}
	$id_kategori = aset_kategori_sah($pdo, $in["id_kategori"] ?? 0, $id_mitra_outlet);
	if((int)($in["id_kategori"] ?? 0) > 0 && $id_kategori === null){
		return [null, "Kategori tidak valid untuk outlet ini"];
	}
	$id_lokasi = aset_lokasi_sah($pdo, $in["id_lokasi"] ?? 0, $id_outlet);
	if((int)($in["id_lokasi"] ?? 0) > 0 && $id_lokasi === null){
		return [null, "Lokasi tidak valid untuk outlet ini"];
	}
	$detail_lokasi = trim((string)($in["detail_lokasi"] ?? ""));
	if(mb_strlen($detail_lokasi) > 150){
		return [null, "Detail lokasi maksimal 150 karakter"];
	}
	$id_uom = aset_uom_sah($pdo, $in["id_uom"] ?? 0, $id_mitra_outlet);
	if($id_uom === null){
		return [null, "Satuan wajib dipilih dari master UOM"];
	}
	return [[
		"nama" => $nama, "kode" => $kode, "merek" => $merek === "" ? null : $merek, "id_uom" => $id_uom, "id_lokasi" => $id_lokasi, "detail_lokasi" => $detail_lokasi === "" ? null : $detail_lokasi,
		"pemasok" => $pemasok === "" ? null : $pemasok, "catatan" => $catatan === "" ? null : $catatan,
		"tanggal_beli" => $tanggal === "" ? null : $tanggal, "nilai_satuan" => (float)$nilai,
		"id_outlet" => $id_outlet, "id_mitra" => $id_mitra_outlet, "id_kategori" => $id_kategori,
	], null];
}

function aset_angka($n){
	return number_format((float)$n, 0, ",", ".");
}
function aset_rupiah($n){
	return "Rp ".number_format((float)$n, 0, ",", ".");
}
?>
