<?php
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
require_once("../config/laporan_penjualan.php");
if(empty($_SESSION["user"]) || empty($_SESSION["pass"])){
	header("Location:../");
	exit;
}
$f = keu_filter($pdo, $_SESSION["akses"], $_SESSION["id_mitra"], $_GET);
$judul = "LAPORAN PENJUALAN";
keu_cetak_pdf($pdo, $f, $judul, lap_html_penjualan($pdo, $f, keu_lebar_kertas("P")), "PENJUALAN ".$f["dari"]." - ".$f["sampai"].".pdf", $_SESSION["nama"], "P");
