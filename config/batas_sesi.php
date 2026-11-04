<?php
require_once __DIR__.'/keuangan.php';
// Batas durasi sesi kasir (sesi yang lupa ditutup). Dipakai bersama oleh API v2, halaman web Sesi, dan cron.
// Sesi terbuka lebih lama dari SESI_BATAS_JAM sejak dibuka ditutup otomatis. Mulai SESI_PERINGATAN_JAM jam
// sebelum batas, aplikasi kasir dan halaman Sesi menampilkan peringatan agar sesi ditutup manual.
if(!defined('SESI_BATAS_JAM')){
	define('SESI_BATAS_JAM', 18);
}
if(!defined('SESI_PERINGATAN_JAM')){
	define('SESI_PERINGATAN_JAM', 2);
}

// Sisa waktu dan status peringatan dari lama sesi berjalan (menit)
function info_batas_sesi($berjalan_menit){
	$berjalan = max(0, (int)$berjalan_menit);
	$sisa = max(0, SESI_BATAS_JAM * 60 - $berjalan);
	return [
		'berjalan_menit' => $berjalan,
		'batas_jam' => SESI_BATAS_JAM,
		'sisa_menit' => $sisa,
		'peringatan' => $sisa <= SESI_PERINGATAN_JAM * 60,
	];
}

// Tutup otomatis sesi terbuka yang melewati batas durasi. Waktu tutup = transaksi terakhir di sesi itu
// (atau waktu buka bila belum ada transaksi), supaya laporan tidak menghitung jam setelah kasir pulang.
// $username/$id_mitra opsional untuk membatasi ke satu kasir. Mengembalikan daftar sesi yang ditutup.
function tutup_sesi_melebihi_batas($pdo, $username = null, $id_mitra = null){
	$kondisi = "s.status=0 AND s.dateend IS NULL AND s.datestart < (NOW() - INTERVAL ".(int)SESI_BATAS_JAM." HOUR)";
	$param = [];
	if($username !== null){
		$kondisi .= " AND s.username=?";
		$param[] = $username;
	}
	if($id_mitra !== null){
		$kondisi .= " AND s.id_mitra=?";
		$param[] = (int)$id_mitra;
	}
	$stmt = $pdo->prepare("SELECT s.id FROM tb_sesi s WHERE ".$kondisi);
	$stmt->execute($param);
	$ids = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
	if(!$ids){
		return [];
	}
	$in = implode(",", array_fill(0, count($ids), "?"));
	$catatan = "[Ditutup otomatis: melebihi batas ".SESI_BATAS_JAM." jam sejak dibuka]";
	$pdo->prepare("UPDATE tb_sesi s SET
			s.dateend = LEAST(NOW(), GREATEST(s.datestart, COALESCE((SELECT MAX(p.datecreated) FROM tb_penjualan p WHERE p.id_sesi=s.id), s.datestart))),
			s.status = 1,
			s.catatan = LEFT(TRIM(CONCAT(COALESCE(s.catatan, ''), ' ', ?)), 300)
		WHERE s.status=0 AND s.dateend IS NULL AND s.id IN ($in)")
		->execute(array_merge([$catatan], $ids));
	$stmt = $pdo->prepare("SELECT s.id, s.kode, s.username, s.id_mitra, s.datestart, s.dateend FROM tb_sesi s WHERE s.id IN ($in) ORDER BY s.id");
	$stmt->execute($ids);
	$hasil = $stmt->fetchAll();
	// jurnal kas diposting otomatis; gagal posting tidak membatalkan penutupan
	foreach($ids as $id_sesi){
		keu_posting_otomatis($pdo, $id_sesi);
	}
	return $hasil;
}

// Tutup satu sesi secara manual oleh pengelola (halaman web). Hanya sesi yang sudah masuk masa peringatan.
// Waktu tutup = transaksi terakhir (atau waktu buka bila belum ada transaksi). Mengembalikan true bila ditutup.
function tutup_sesi_oleh_pengelola($pdo, $id_sesi, $nama_pengelola){
	$catatan = "[Ditutup oleh ".$nama_pengelola." karena lupa ditutup kasir]";
	$stmt = $pdo->prepare("UPDATE tb_sesi s SET
			s.dateend = LEAST(NOW(), GREATEST(s.datestart, COALESCE((SELECT MAX(p.datecreated) FROM tb_penjualan p WHERE p.id_sesi=s.id), s.datestart))),
			s.status = 1,
			s.catatan = LEFT(TRIM(CONCAT(COALESCE(s.catatan, ''), ' ', ?)), 300)
		WHERE s.id=? AND s.status=0 AND s.dateend IS NULL AND s.datestart <= (NOW() - INTERVAL ".((int)SESI_BATAS_JAM - (int)SESI_PERINGATAN_JAM)." HOUR)");
	$stmt->execute([$catatan, (int)$id_sesi]);
	$ditutup = ($stmt->rowCount() === 1);
	if($ditutup){
		keu_posting_otomatis($pdo, (int)$id_sesi);
	}
	return $ditutup;
}
?>
