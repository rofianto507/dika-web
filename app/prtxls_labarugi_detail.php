<?php
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
require_once("../config/keuangan_cetak.php");
if(empty($_SESSION["user"]) || empty($_SESSION["pass"])){
	header("Location:../");
	exit;
}
$f = keu_filter($pdo, $_SESSION["akses"], $_SESSION["id_mitra"], $_GET);
$judul = "JURNAL KAS RINCI";
keu_cetak_xls($pdo, $f, $judul, keu_html_detail($pdo, $f), str_replace(" ", "_", $judul)." ".$f["dari"]." - ".$f["sampai"].".xlsx", $_SESSION["nama"]);
