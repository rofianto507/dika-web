<?php
// Hapus kasir (dipicu dari tombol sampah di halaman Kasir).
// Wajib POST + token CSRF + kasir milik mitra yang login (super admin boleh semua) lewat wajib_aksi_sah().
// Hanya akun kasir (akses 2). Kasir tanpa riwayat sesi dihapus permanen; yang sudah punya riwayat hanya
// dinonaktifkan agar sesi dan transaksi lamanya tetap utuh.
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");

if(empty($_SESSION["user"]) || empty($_SESSION["pass"]) || empty($_GET["nmr"])){
	header("Location:../");
	exit;
}
$nmr = (int)$_GET["nmr"];
wajib_aksi_sah($pdo, "tb_user", $nmr);

function selesai($tipe, $pesan){
	$_SESSION["flash"] = ["tipe" => $tipe, "pesan" => $pesan];
	header("Location: kasir");
	exit;
}

$stmt = $pdo->prepare("SELECT username, nama, foto, akses FROM tb_user WHERE id=?");
$stmt->execute([$nmr]);
$kasir = $stmt->fetch();
if(!$kasir || (int)$kasir["akses"] !== 2){
	selesai("warning", "Hanya akun kasir yang bisa dihapus.");
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_sesi WHERE username=?");
$stmt->execute([$kasir["username"]]);
$punya_riwayat = ((int)$stmt->fetchColumn() > 0);

try{
	$pdo->beginTransaction();
	// token login aplikasi kasir langsung dicabut
	$pdo->prepare("UPDATE tb_api_token SET revoked=1 WHERE id_user=?")->execute([$nmr]);
	if($punya_riwayat){
		$pdo->prepare("UPDATE tb_user SET status=1 WHERE id=?")->execute([$nmr]);
	}else{
		$pdo->prepare("DELETE FROM tb_petugas WHERE username=?")->execute([$kasir["username"]]);
		$h = $pdo->prepare("DELETE FROM tb_user WHERE id=?");
		$h->execute([$nmr]);
		if($h->rowCount() !== 1){
			throw new Exception("kasir tidak terhapus");
		}
	}
	$pdo->commit();
}catch(Throwable $e){
	if($pdo->inTransaction()){
		$pdo->rollBack();
	}
	error_log("hapus kasir $nmr: ".$e->getMessage());
	selesai("danger", "Gagal menghapus kasir. Silakan coba lagi.");
}

if($punya_riwayat){
	selesai("success", "Kasir \"".$kasir["nama"]."\" dinonaktifkan karena sudah punya riwayat sesi. Riwayatnya tetap tersimpan.");
}

// hapus berkas foto bila berada di foto_user/ dan tidak dipakai akun lain
$foto = (string)$kasir["foto"];
if(strpos($foto, "foto_user/") === 0 && strpos($foto, "..") === false){
	$stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_user WHERE foto=?");
	$stmt->execute([$foto]);
	if((int)$stmt->fetchColumn() === 0){
		$berkas = __DIR__."/".$foto;
		if(is_file($berkas)){
			@unlink($berkas);
		}
	}
}
selesai("success", "Kasir \"".$kasir["nama"]."\" berhasil dihapus.");
