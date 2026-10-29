<?php
// Nonaktifkan mitra (sembunyikan dari daftar aktif). Wajib POST + CSRF + super admin lewat wajib_aksi_sah().
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
if(empty($_SESSION["user"]) || empty($_SESSION["pass"]) || empty($_GET["nmr"])){
	header("Location:../");
	exit;
}
$nmr = (int)$_GET["nmr"];
wajib_aksi_sah($pdo, "tb_mitra", $nmr);

function selesai($tipe, $pesan){
	$_SESSION["flash"] = ["tipe" => $tipe, "pesan" => $pesan];
	header("Location: mitra");
	exit;
}

if($nmr === (int)$_SESSION["id_mitra"]){
	selesai("warning", "Mitra milik akun yang sedang login tidak bisa dinonaktifkan.");
}
$stmt = $pdo->prepare("UPDATE tb_mitra SET status=1 WHERE id=?");
$stmt->execute([$nmr]);
if($stmt->rowCount() === 0){
	selesai("warning", "Mitra tidak ditemukan atau sudah nonaktif.");
}
selesai("success", "Mitra dinonaktifkan.");
