<?php
// Aktifkan kembali mitra. Wajib POST + CSRF + super admin lewat wajib_aksi_sah().
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
if(empty($_SESSION["user"]) || empty($_SESSION["pass"]) || empty($_GET["nmr"])){
	header("Location:../");
	exit;
}
$nmr = (int)$_GET["nmr"];
wajib_aksi_sah($pdo, "tb_mitra", $nmr);
$pdo->prepare("UPDATE tb_mitra SET status=0 WHERE id=?")->execute([$nmr]);
$_SESSION["flash"] = ["tipe" => "success", "pesan" => "Mitra diaktifkan kembali."];
header("Location: mitra-all");
exit;
