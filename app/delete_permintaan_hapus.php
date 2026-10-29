<?php
// Tolak permintaan hapus akun (super admin). POST + CSRF lewat wajib_aksi_sah().
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
if(empty($_SESSION["user"]) || empty($_SESSION["pass"]) || empty($_GET["nmr"])){
	header("Location:../");
	exit;
}
$nmr = (int)$_GET["nmr"];
wajib_aksi_sah($pdo, "tb_permintaan_hapus_akun", $nmr);
$stmt = $pdo->prepare("UPDATE tb_permintaan_hapus_akun SET status=2, catatan='Ditolak pengelola', dateprocessed=NOW(), diproses_oleh=? WHERE id=? AND status=0");
$stmt->execute([$_SESSION["user"], $nmr]);
$_SESSION["flash"] = $stmt->rowCount() === 1
	? ["tipe" => "success", "pesan" => "Permintaan ditolak."]
	: ["tipe" => "warning", "pesan" => "Permintaan tidak ditemukan atau sudah diproses."];
header("Location: permintaan-hapus");
exit;
