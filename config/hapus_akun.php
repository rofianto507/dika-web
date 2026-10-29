<?php
// Penghapusan akun pengguna DIKA (syarat Google Play: hapus akun di dalam aplikasi dan lewat web).
//
// Akun kasir (akses 2) dihapus dengan cara dianonimkan: username diganti 'hapus_<id>' di semua tabel, nama dan foto
// dikosongkan, password diacak, akun dinonaktifkan, dan semua token loginnya dicabut. Catatan sesi dan transaksi
// tetap disimpan sebagai catatan usaha milik mitra (dasar pembukuan), tetapi tidak lagi bisa dihubungkan ke orangnya.
// Akun pemilik usaha (akses 1) tidak dihapus otomatis karena menyangkut seluruh data usaha: hanya dicatat sebagai
// permintaan yang diproses super admin.

// Tabel yang menyimpan username kasir sebagai teks (nama tabel tetap, bukan dari input)
const HAPUS_AKUN_TABEL_USERNAME = ["tb_aruskas", "tb_penjualan", "tb_penjualan_bayar", "tb_riwayat_penjualan", "tb_sesi", "tb_supplier"];

// Hapus (anonimkan) satu akun kasir. Mengembalikan true bila berhasil; false bila bukan akun kasir.
function hapus_akun_kasir($pdo, $id_user){
	$stmt = $pdo->prepare("SELECT id, username, foto, akses FROM tb_user WHERE id=?");
	$stmt->execute([(int)$id_user]);
	$user = $stmt->fetch();
	if(!$user || (int)$user["akses"] !== 2){
		return false;
	}
	$lama = $user["username"];
	$baru = "hapus_".(int)$user["id"];
	try{
		$pdo->beginTransaction();
		$pdo->prepare("DELETE FROM tb_api_token WHERE username=?")->execute([$lama]);
		$pdo->prepare("DELETE FROM tb_token_user WHERE username=?")->execute([$lama]);
		$pdo->prepare("DELETE FROM tb_petugas WHERE username=?")->execute([$lama]);
		foreach(HAPUS_AKUN_TABEL_USERNAME as $tabel){
			$pdo->prepare("UPDATE `$tabel` SET username=? WHERE username=?")->execute([$baru, $lama]);
		}
		$pdo->prepare("UPDATE tb_user SET username=?, nama='Pengguna dihapus', foto='', password=?, status=1 WHERE id=?")
			->execute([$baru, password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT), (int)$user["id"]]);
		$pdo->commit();
	}catch(Throwable $e){
		if($pdo->inTransaction()){
			$pdo->rollBack();
		}
		error_log("hapus akun kasir ".(int)$id_user.": ".$e->getMessage());
		throw $e;
	}
	// berkas foto profil dihapus bila di foto_user/ dan tidak dipakai akun lain
	$foto = (string)$user["foto"];
	if(strpos($foto, "foto_user/") === 0 && strpos($foto, "..") === false){
		$stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_user WHERE foto=?");
		$stmt->execute([$foto]);
		$berkas = __DIR__."/../app/".$foto;
		if((int)$stmt->fetchColumn() === 0 && is_file($berkas)){
			@unlink($berkas);
		}
	}
	return true;
}

// Catat permintaan hapus akun (dari formulir web atau aplikasi) untuk diproses super admin.
function catat_permintaan_hapus($pdo, $username, $nama, $usaha, $kontak, $alasan, $sumber, $ip){
	$pdo->prepare("INSERT INTO tb_permintaan_hapus_akun SET username=?, nama=?, usaha=?, kontak=?, alasan=?, sumber=?, ip=?")
		->execute([
			mb_substr(trim((string)$username), 0, 64),
			mb_substr(trim((string)$nama), 0, 100),
			mb_substr(trim((string)$usaha), 0, 150),
			mb_substr(trim((string)$kontak), 0, 150),
			mb_substr(trim((string)$alasan), 0, 500),
			$sumber === "aplikasi" ? "aplikasi" : "web",
			mb_substr((string)$ip, 0, 45),
		]);
	return (int)$pdo->lastInsertId();
}
?>
