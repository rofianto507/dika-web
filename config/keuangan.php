<?php
// Keuangan: kas per sesi, posting jurnal otomatis, laporan Laba Rugi dan Arus Kas.
// Satu sumber hitungan untuk API, halaman web, PDF dan Excel agar angkanya selalu sama.
//
// Aturan umum:
//  - tb_aruskas = buku kas (uang masuk PENDAPATAN, uang keluar PENGELUARAN), per akun, outlet, dan metode bayar.
//  - tb_akun.jenis menentukan masuk laba rugi atau tidak:
//      PENJUALAN, OPERASIONAL  -> masuk laba rugi
//      PERSEDIAAN              -> belanja barang dagangan; di laba rugi diganti HPP (harga modal barang terjual)
//      ASET, MODAL, PRIVE      -> hanya arus kas (bukan pendapatan/biaya)
//  - Kas sesi = DP yang diterima di sesi itu + sisa pembayaran transaksi lunas di sesi itu.

const KEU_METODE_TUNAI = 'TUNAI';
const KEU_JENIS_LABA_PENDAPATAN = ['PENJUALAN', 'OPERASIONAL'];
const KEU_JENIS_AKUN = [
	'PENJUALAN' => 'Penjualan',
	'OPERASIONAL' => 'Operasional (biaya/pendapatan lain)',
	'PERSEDIAAN' => 'Persediaan (belanja barang dagangan)',
	'ASET' => 'Aset (investasi)',
	'MODAL' => 'Modal',
	'PRIVE' => 'Prive (pribadi)',
];

// Nilai transaksi: subtotal item - diskon + pajak + service
const KEU_SQL_TOTAL = "(COALESCE((SELECT SUM(d.subtotal) FROM tb_detail_penjualan d WHERE d.id_penjualan = p.id), 0) - p.diskon + p.pajak + p.service)";

/** Uang yang diterima sebuah sesi, dirinci per outlet dan metode bayar: [['id_outlet','metode','jumlah'], ...] */
function keu_kas_sesi($pdo, $id_sesi){
	$sql = "SELECT x.id_outlet, x.metode, SUM(x.jumlah) AS jumlah FROM (
			SELECT p.id_outlet, COALESCE(NULLIF(UPPER(TRIM(p.metode_bayar_dp)), ''), 'TUNAI') AS metode, p.dp AS jumlah
			  FROM tb_penjualan p
			 WHERE p.status IN (1,2) AND p.dp > 0 AND COALESCE(p.id_sesi_dp, p.id_sesi) = ?
			UNION ALL
			SELECT p.id_outlet, COALESCE(NULLIF(UPPER(TRIM(p.metode_bayar)), ''), 'TUNAI') AS metode, ".KEU_SQL_TOTAL." - p.dp AS jumlah
			  FROM tb_penjualan p
			 WHERE p.status = 1 AND p.id_sesi = ?
		) x GROUP BY x.id_outlet, x.metode HAVING SUM(x.jumlah) <> 0 ORDER BY x.id_outlet, x.metode";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([(int)$id_sesi, (int)$id_sesi]);
	return $stmt->fetchAll();
}

/** Kas laci sesi: modal awal + uang tunai diterima = kas seharusnya; selisih bila kas akhir sudah diisi */
function keu_kas_laci($pdo, $id_sesi){
	$stmt = $pdo->prepare("SELECT kas_awal, kas_akhir FROM tb_sesi WHERE id = ?");
	$stmt->execute([(int)$id_sesi]);
	$s = $stmt->fetch();
	$tunai = 0.0;
	$per_metode = [];
	foreach(keu_kas_sesi($pdo, $id_sesi) as $r){
		$per_metode[$r["metode"]] = ($per_metode[$r["metode"]] ?? 0) + (float)$r["jumlah"];
		if(strtoupper($r["metode"]) === KEU_METODE_TUNAI){
			$tunai += (float)$r["jumlah"];
		}
	}
	$awal = $s ? (float)$s["kas_awal"] : 0.0;
	$seharusnya = $awal + $tunai;
	$akhir = ($s && $s["kas_akhir"] !== null) ? (float)$s["kas_akhir"] : null;
	return [
		'kas_awal' => $awal,
		'tunai_masuk' => $tunai,
		'kas_seharusnya' => $seharusnya,
		'kas_akhir' => $akhir,
		'selisih' => $akhir === null ? null : round($akhir - $seharusnya, 2),
		'non_tunai' => array_sum($per_metode) - $tunai,
		'per_metode' => $per_metode,
	];
}

/** Simpan kas akhir (uang fisik di laci) dan selisihnya ke sesi. $kas_akhir null = tidak diisi. */
function keu_simpan_kas_akhir($pdo, $id_sesi, $kas_akhir){
	if($kas_akhir === null){
		return;
	}
	$laci = keu_kas_laci($pdo, $id_sesi);
	$pdo->prepare("UPDATE tb_sesi SET kas_akhir = ?, selisih = ? WHERE id = ?")
		->execute([$kas_akhir, round($kas_akhir - $laci['kas_seharusnya'], 2), (int)$id_sesi]);
}

/** Akun pendapatan penjualan untuk jurnal otomatis (null bila belum ada) */
function keu_akun_penjualan($pdo){
	$id = $pdo->query("SELECT id FROM tb_akun WHERE status = 0 AND jenis = 'PENJUALAN' AND kategori = 'PENDAPATAN'
		ORDER BY (nama = 'Penjualan') DESC, id LIMIT 1")->fetchColumn();
	return $id ? (int)$id : null;
}

/**
 * Posting jurnal kas sebuah sesi yang sudah ditutup: satu baris tb_aruskas per outlet dan metode bayar.
 * Aman dipanggil berulang (hanya sekali per sesi). Opsi: id_akun, tanggal (Y-m-d), id_outlet (paksa satu outlet),
 * keterangan, username.
 * Hasil: ['ok' => bool, 'pesan' => string, 'baris' => int, 'total' => float]
 */
function keu_posting_sesi($pdo, $id_sesi, $opsi = []){
	$id_sesi = (int)$id_sesi;
	$sendiri = !$pdo->inTransaction();
	if($sendiri){
		$pdo->beginTransaction();
	}
	try{
		$stmt = $pdo->prepare("SELECT id, kode, id_mitra, username, dateend, status, status_jurnal FROM tb_sesi WHERE id = ? FOR UPDATE");
		$stmt->execute([$id_sesi]);
		$s = $stmt->fetch();
		if(!$s || (int)$s["status"] !== 1){
			throw new RuntimeException("Sesi belum ditutup, jurnal belum bisa diposting.");
		}
		if((int)$s["status_jurnal"] !== 0){
			throw new RuntimeException("Dokumen sudah posting ke jurnal");
		}
		$id_akun = $opsi["id_akun"] ?? keu_akun_penjualan($pdo);
		if(!$id_akun){
			throw new RuntimeException("Akun pendapatan penjualan belum ada. Buat akun dengan jenis Penjualan.");
		}
		$tanggal = $opsi["tanggal"] ?? substr((string)$s["dateend"], 0, 10);
		$ket_dasar = $opsi["keterangan"] ?? ("Penjualan ".$s["kode"]);
		$username = $opsi["username"] ?? $s["username"];
		$baris = 0;
		$total = 0.0;
		$ins = $pdo->prepare("INSERT INTO tb_aruskas SET id_akun=?, nominal=?, tanggal=?, id_outlet=?, id_mitra=?, tipe='PENDAPATAN', username=?, keterangan=?, src=?, metode=?");
		foreach(keu_kas_sesi($pdo, $id_sesi) as $r){
			$jumlah = (float)$r["jumlah"];
			if($jumlah <= 0){
				continue;
			}
			$outlet = !empty($opsi["id_outlet"]) ? (int)$opsi["id_outlet"] : (int)$r["id_outlet"];
			$ins->execute([$id_akun, $jumlah, $tanggal, $outlet, $s["id_mitra"], $username, mb_substr($ket_dasar." - ".$r["metode"], 0, 300), $id_sesi, $r["metode"]]);
			$baris++;
			$total += $jumlah;
		}
		$pdo->prepare("UPDATE tb_sesi SET status_jurnal = 1 WHERE id = ?")->execute([$id_sesi]);
		if($sendiri){
			$pdo->commit();
		}
		return ['ok' => true, 'pesan' => 'Berhasil Posting Jurnal', 'baris' => $baris, 'total' => $total];
	}catch(Throwable $e){
		if($sendiri && $pdo->inTransaction()){
			$pdo->rollBack();
		}
		return ['ok' => false, 'pesan' => $e instanceof RuntimeException ? $e->getMessage() : 'Gagal Posting Jurnal!', 'baris' => 0, 'total' => 0.0];
	}
}

/** Posting otomatis saat sesi ditutup; kegagalan dicatat di log dan tidak menggagalkan penutupan sesi */
function keu_posting_otomatis($pdo, $id_sesi){
	$hasil = keu_posting_sesi($pdo, $id_sesi);
	if(!$hasil['ok']){
		error_log("keu_posting_otomatis sesi $id_sesi: ".$hasil['pesan']);
	}
	return $hasil;
}

// ===================== laporan =====================

/** Tanggal Y-m-d yang valid, selain itu $cadangan */
function keu_tanggal($nilai, $cadangan){
	$nilai = (string)$nilai;
	$d = DateTime::createFromFormat('Y-m-d', $nilai);
	return ($d && $d->format('Y-m-d') === $nilai) ? $nilai : $cadangan;
}

/**
 * Filter laporan dari $sumber (GET/POST): outlet (0 = semua outlet dalam cakupan), dari, sampai.
 * Outlet divalidasi: pengguna non-admin hanya boleh outlet mitra sendiri.
 * Hasil: ['id_mitra' => int|null (null = semua mitra, khusus admin), 'id_outlet' => int, 'nama_outlet', 'dari', 'sampai']
 */
function keu_filter($pdo, $akses, $id_mitra, $sumber){
	$admin = ((string)$akses === "0");
	$hari_ini = date('Y-m-d');
	$dari = keu_tanggal($sumber["startdate"] ?? $sumber["from"] ?? "", $hari_ini);
	$sampai = keu_tanggal($sumber["enddate"] ?? $sumber["to"] ?? "", $hari_ini);
	if($sampai < $dari){
		list($dari, $sampai) = [$sampai, $dari];
	}
	$id_outlet = (int)($sumber["id_outlet"] ?? 0);
	$nama = "Semua outlet";
	if($id_outlet > 0){
		$stmt = $pdo->prepare("SELECT nama FROM tb_outlet WHERE id = ? AND status = 0".($admin ? "" : " AND id_mitra = ?"));
		$stmt->execute($admin ? [$id_outlet] : [$id_outlet, (int)$id_mitra]);
		$n = $stmt->fetchColumn();
		if($n === false){
			$id_outlet = 0;
		}else{
			$nama = $n;
		}
	}
	return [
		'id_mitra' => $admin ? null : (int)$id_mitra,
		'id_outlet' => $id_outlet,
		'nama_outlet' => $nama,
		'dari' => $dari,
		'sampai' => $sampai,
	];
}

/** Daftar outlet yang boleh dipilih di formulir filter */
function keu_daftar_outlet($pdo, $akses, $id_mitra){
	if((string)$akses === "0"){
		return $pdo->query("SELECT id, nama FROM tb_outlet WHERE status = 0 ORDER BY nama")->fetchAll();
	}
	$stmt = $pdo->prepare("SELECT id, nama FROM tb_outlet WHERE status = 0 AND id_mitra = ? ORDER BY nama");
	$stmt->execute([(int)$id_mitra]);
	return $stmt->fetchAll();
}

// potongan WHERE tb_aruskas a + parameter sesuai filter
function keu_where_kas($f, $awal = null){
	$w = [];
	$p = [];
	if($f['id_mitra'] !== null){
		$w[] = "a.id_mitra = ?";
		$p[] = $f['id_mitra'];
	}
	if($f['id_outlet'] > 0){
		$w[] = "a.id_outlet = ?";
		$p[] = $f['id_outlet'];
	}
	return [$w, $p];
}

/** Laba rugi periode: pendapatan, HPP, laba kotor, biaya operasional, laba bersih + catatan kualitas data */
function keu_laba_rugi($pdo, $f){
	list($w, $p) = keu_where_kas($f);
	$w[] = "a.tanggal BETWEEN ? AND ?";
	$p[] = $f['dari'];
	$p[] = $f['sampai'];
	$dasar = " FROM tb_aruskas a JOIN tb_akun k ON k.id = a.id_akun WHERE ".implode(" AND ", $w);

	$jenis_in = "'".implode("','", KEU_JENIS_LABA_PENDAPATAN)."'";
	$stmt = $pdo->prepare("SELECT k.id, k.nama, SUM(a.nominal) AS total".$dasar." AND a.tipe = 'PENDAPATAN' AND k.jenis IN ($jenis_in) GROUP BY k.id, k.nama ORDER BY k.nama");
	$stmt->execute($p);
	$pendapatan = $stmt->fetchAll();

	$stmt = $pdo->prepare("SELECT k.id, k.nama, SUM(a.nominal) AS total".$dasar." AND a.tipe = 'PENGELUARAN' AND k.jenis = 'OPERASIONAL' GROUP BY k.id, k.nama ORDER BY k.nama");
	$stmt->execute($p);
	$biaya = $stmt->fetchAll();

	// HPP: harga modal barang pada transaksi lunas di sesi yang SUDAH diposting, pada tanggal jurnal sesi itu,
	// supaya satu dasar dengan pendapatan yang berasal dari jurnal sesi (pendapatan yang dicatat manual tidak punya HPP)
	$wh = ["p.status = 1", "s.status = 1", "s.status_jurnal = 1", "(SELECT MIN(j.tanggal) FROM tb_aruskas j WHERE j.src = s.id AND j.tipe = 'PENDAPATAN') BETWEEN ? AND ?"];
	$ph = [$f['dari'], $f['sampai']];
	if($f['id_mitra'] !== null){
		$wh[] = "p.id_mitra = ?";
		$ph[] = $f['id_mitra'];
	}
	if($f['id_outlet'] > 0){
		$wh[] = "p.id_outlet = ?";
		$ph[] = $f['id_outlet'];
	}
	$stmt = $pdo->prepare("SELECT COALESCE(SUM(d.qty * COALESCE(d.harga_modal, 0)), 0) AS hpp,
			COALESCE(SUM(d.subtotal), 0) AS omzet_item,
			COALESCE(SUM(CASE WHEN d.harga_modal IS NULL OR d.harga_modal = 0 THEN d.subtotal ELSE 0 END), 0) AS omzet_tanpa_modal
		FROM tb_detail_penjualan d
		JOIN tb_penjualan p ON p.id = d.id_penjualan
		JOIN tb_sesi s ON s.id = p.id_sesi
		WHERE ".implode(" AND ", $wh));
	$stmt->execute($ph);
	$h = $stmt->fetch();

	// sesi tutup di periode yang belum diposting ke jurnal kas (pendapatannya belum tercatat)
	$ws = ["s.status = 1", "s.status_jurnal = 0", "DATE(s.dateend) BETWEEN ? AND ?", "EXISTS (SELECT 1 FROM tb_penjualan p WHERE p.id_sesi = s.id AND p.status = 1)"];
	$ps = [$f['dari'], $f['sampai']];
	if($f['id_mitra'] !== null){
		$ws[] = "s.id_mitra = ?";
		$ps[] = $f['id_mitra'];
	}
	if($f['id_outlet'] > 0){
		$ws[] = "EXISTS (SELECT 1 FROM tb_penjualan p WHERE p.id_sesi = s.id AND p.id_outlet = ?)";
		$ps[] = $f['id_outlet'];
	}
	$stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_sesi s WHERE ".implode(" AND ", $ws));
	$stmt->execute($ps);
	$belum_posting = (int)$stmt->fetchColumn();

	// pendapatan penjualan yang diinput manual (bukan dari sesi): tidak ada rincian barang, jadi tanpa HPP
	$stmt = $pdo->prepare("SELECT COALESCE(SUM(a.nominal), 0)".$dasar." AND a.tipe = 'PENDAPATAN' AND k.jenis = 'PENJUALAN' AND a.src IS NULL");
	$stmt->execute($p);
	$manual = (float)$stmt->fetchColumn();

	$total_pendapatan = array_sum(array_column($pendapatan, 'total'));
	$total_biaya = array_sum(array_column($biaya, 'total'));
	$hpp = (float)$h["hpp"];
	$laba_kotor = $total_pendapatan - $hpp;
	return [
		'pendapatan' => $pendapatan,
		'total_pendapatan' => $total_pendapatan,
		'hpp' => $hpp,
		'laba_kotor' => $laba_kotor,
		'biaya' => $biaya,
		'total_biaya' => $total_biaya,
		'laba_bersih' => $laba_kotor - $total_biaya,
		'persen_tanpa_modal' => (float)$h["omzet_item"] > 0 ? round((float)$h["omzet_tanpa_modal"] / (float)$h["omzet_item"] * 100) : 0,
		'sesi_belum_posting' => $belum_posting,
		'pendapatan_manual' => $manual,
	];
}

/** Arus kas periode: saldo awal, kas masuk dan keluar per kelompok akun, saldo akhir, rincian metode bayar */
function keu_arus_kas($pdo, $f){
	list($w, $p) = keu_where_kas($f);
	$dasar_w = $w;
	$dasar_p = $p;

	$kondisi = $dasar_w ? " AND ".implode(" AND ", $dasar_w) : "";
	$stmt = $pdo->prepare("SELECT COALESCE(SUM(CASE a.tipe WHEN 'PENDAPATAN' THEN a.nominal ELSE -a.nominal END), 0)
		FROM tb_aruskas a WHERE a.tanggal < ?".$kondisi);
	$stmt->execute(array_merge([$f['dari']], $dasar_p));
	$saldo_awal = (float)$stmt->fetchColumn();

	$stmt = $pdo->prepare("SELECT a.tipe, k.jenis, k.id, k.nama, SUM(a.nominal) AS total
		FROM tb_aruskas a JOIN tb_akun k ON k.id = a.id_akun
		WHERE a.tanggal BETWEEN ? AND ?".$kondisi."
		GROUP BY a.tipe, k.jenis, k.id, k.nama ORDER BY a.tipe, k.jenis, k.nama");
	$stmt->execute(array_merge([$f['dari'], $f['sampai']], $dasar_p));
	$masuk = [];
	$keluar = [];
	foreach($stmt as $r){
		$grup = $r["jenis"];
		if($r["tipe"] === "PENDAPATAN"){
			$masuk[$grup][] = $r;
		}else{
			$keluar[$grup][] = $r;
		}
	}
	$jumlah = function($kel){
		$t = 0.0;
		foreach($kel as $baris){
			$t += array_sum(array_column($baris, 'total'));
		}
		return $t;
	};
	$total_masuk = $jumlah($masuk);
	$total_keluar = $jumlah($keluar);

	$stmt = $pdo->prepare("SELECT COALESCE(NULLIF(a.metode, ''), 'Tidak dirinci') AS metode, SUM(a.nominal) AS total
		FROM tb_aruskas a JOIN tb_akun k ON k.id = a.id_akun
		WHERE a.tipe = 'PENDAPATAN' AND k.jenis IN ('PENJUALAN','OPERASIONAL') AND a.tanggal BETWEEN ? AND ?".$kondisi."
		GROUP BY 1 ORDER BY total DESC");
	$stmt->execute(array_merge([$f['dari'], $f['sampai']], $dasar_p));
	$per_metode = $stmt->fetchAll();

	// kas laci sesi yang ditutup dalam periode (hanya sesi yang kas akhirnya diisi)
	$ws = ["s.status = 1", "s.kas_akhir IS NOT NULL", "DATE(s.dateend) BETWEEN ? AND ?"];
	$ps = [$f['dari'], $f['sampai']];
	if($f['id_mitra'] !== null){
		$ws[] = "s.id_mitra = ?";
		$ps[] = $f['id_mitra'];
	}
	if($f['id_outlet'] > 0){
		$ws[] = "EXISTS (SELECT 1 FROM tb_penjualan p WHERE p.id_sesi = s.id AND p.id_outlet = ?)";
		$ps[] = $f['id_outlet'];
	}
	$stmt = $pdo->prepare("SELECT s.id, s.kode, s.username, s.dateend, s.kas_awal, s.kas_akhir, s.selisih
		FROM tb_sesi s WHERE ".implode(" AND ", $ws)." ORDER BY s.dateend DESC LIMIT 200");
	$stmt->execute($ps);
	$selisih_sesi = $stmt->fetchAll();

	return [
		'saldo_awal' => $saldo_awal,
		'masuk' => $masuk,
		'keluar' => $keluar,
		'total_masuk' => $total_masuk,
		'total_keluar' => $total_keluar,
		'saldo_akhir' => $saldo_awal + $total_masuk - $total_keluar,
		'per_metode' => $per_metode,
		'selisih_sesi' => $selisih_sesi,
	];
}

/** Baris jurnal kas rinci untuk periode (halaman Detail Data) */
function keu_detail_kas($pdo, $f){
	list($w, $p) = keu_where_kas($f);
	$w[] = "a.tanggal BETWEEN ? AND ?";
	$p[] = $f['dari'];
	$p[] = $f['sampai'];
	$stmt = $pdo->prepare("SELECT a.id, a.tanggal, a.tipe, a.nominal, a.keterangan, a.metode, a.src, k.nama AS akun, k.jenis, o.nama AS outlet
		FROM tb_aruskas a JOIN tb_akun k ON k.id = a.id_akun LEFT JOIN tb_outlet o ON o.id = a.id_outlet
		WHERE ".implode(" AND ", $w)." ORDER BY a.tanggal, a.id LIMIT 5000");
	$stmt->execute($p);
	return $stmt->fetchAll();
}

/** Sesi tutup yang punya penjualan lunas tetapi belum diposting (rekonsiliasi) */
function keu_sesi_belum_posting($pdo, $id_mitra, $batas = 200){
	$sql = "SELECT s.id, s.kode, s.username, s.dateend, m.nama AS mitra,
			(SELECT COUNT(*) FROM tb_penjualan p WHERE p.id_sesi = s.id AND p.status = 1) AS n,
			(SELECT COALESCE(SUM(".str_replace("p.", "q.", KEU_SQL_TOTAL)."), 0) FROM tb_penjualan q WHERE q.id_sesi = s.id AND q.status = 1) AS total
		FROM tb_sesi s LEFT JOIN tb_mitra m ON m.id = s.id_mitra
		WHERE s.status = 1 AND s.status_jurnal = 0 AND EXISTS (SELECT 1 FROM tb_penjualan p WHERE p.id_sesi = s.id AND p.status = 1)".
		($id_mitra === null ? "" : " AND s.id_mitra = ?")." ORDER BY s.dateend DESC LIMIT ".(int)$batas;
	$stmt = $pdo->prepare($sql);
	$stmt->execute($id_mitra === null ? [] : [(int)$id_mitra]);
	return $stmt->fetchAll();
}

function keu_rp($angka){
	$angka = (float)$angka;
	return ($angka < 0 ? "-" : "")."Rp ".number_format(abs($angka), 0, ',', '.');
}
?>
