<?php
// Tutup sesi yang lupa ditutup kasir (dipicu dari ikon tutup di halaman Sesi).
// Wajib POST + token CSRF + sesi milik mitra yang login (super admin boleh semua) lewat wajib_aksi_sah().
// Hanya sesi aktif yang sudah masuk masa peringatan; waktu tutup = transaksi terakhir sesi itu.
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
include_once("../config/batas_sesi.php");
if(empty($_SESSION["user"]) || empty($_SESSION["pass"]) || empty($_GET["nmr"])){
	header("Location:../");
	exit;
}
$nmr = (int)$_GET["nmr"];
wajib_aksi_sah($pdo, "tb_sesi", $nmr);

if(tutup_sesi_oleh_pengelola($pdo, $nmr, $_SESSION["nama"])){
	$_SESSION["flash"] = ["tipe" => "success", "pesan" => "Sesi berhasil ditutup."];
}else{
	$_SESSION["flash"] = ["tipe" => "warning", "pesan" => "Sesi tidak ditutup: sudah tertutup, atau belum melewati ".((int)SESI_BATAS_JAM - (int)SESI_PERINGATAN_JAM)." jam sehingga masih dipakai kasir."];
}
header("Location: sesi");
exit;
