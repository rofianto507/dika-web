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
$judul = "LAPORAN KONTROL TAGIHAN";
keu_cetak_xls($pdo, $f, $judul, lap_html_tagihan($pdo, $f, keu_lebar_kertas("L")), "TAGIHAN ".$f["dari"]." - ".$f["sampai"].".xlsx", $_SESSION["nama"], "L");
