<?php
// Pembuka bersama halaman modul Aset: sesi, login, dan variabel yang dipakai header/navigasi.
// Dipanggil paling atas oleh halaman aset (tidak boleh dibuka langsung).
if(basename($_SERVER["SCRIPT_NAME"]) === basename(__FILE__)){
	http_response_code(404);
	exit;
}
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
include_once("../config/aset.php");
define("ASET_HALAMAN", true);
if(empty($_SESSION["user"]) || empty($_SESSION["pass"])){
	header("Location:../");
	exit;
}
$akses = $_SESSION["akses"];
$alamat = $_SESSION["alamat"];
$id_mitra = $_SESSION["id_mitra"];
$username = $_SESSION["user"];
$nama = $_SESSION["nama"];
$logo = $_SESSION["logo"];
$super = ((string)$akses === "0");
// Hanya admin mitra (1) dan super admin (0) yang mengelola aset
if(!$super && (string)$akses !== "1"){
	http_response_code(403);
	exit("Akses ditolak");
}

// Pesan sekali tampil lewat sesi (pola POST-redirect-GET)
function aset_pesan($teks, $sukses = true){
	$_SESSION["aset_pesan"] = [$sukses, $teks];
}
function aset_pesan_html(){
	if(empty($_SESSION["aset_pesan"])){
		return "";
	}
	[$ok, $teks] = $_SESSION["aset_pesan"];
	unset($_SESSION["aset_pesan"]);
	return "<div class='alert alert-".($ok ? "success" : "danger")." alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>".e($teks)."</div>";
}
// Daftar outlet aktif yang boleh dipilih
function aset_daftar_outlet($pdo){
	if((string)$_SESSION["akses"] === "0"){
		return $pdo->query("SELECT tb_outlet.id, CONCAT(tb_outlet.nama,' (',tb_mitra.nama,')') AS nama FROM tb_outlet INNER JOIN tb_mitra ON tb_mitra.id=tb_outlet.id_mitra WHERE tb_outlet.status=0 ORDER BY tb_mitra.nama, tb_outlet.nama")->fetchAll();
	}
	$stmt = $pdo->prepare("SELECT id, nama FROM tb_outlet WHERE status=0 AND id_mitra=? ORDER BY nama");
	$stmt->execute([(int)$_SESSION["id_mitra"]]);
	return $stmt->fetchAll();
}
// Kategori aset aktif untuk satu mitra
function aset_daftar_kategori($pdo, $id_mitra_tujuan){
	$stmt = $pdo->prepare("SELECT id, nama FROM tb_aset_kategori WHERE id_mitra=? AND status=0 ORDER BY nama");
	$stmt->execute([(int)$id_mitra_tujuan]);
	return $stmt->fetchAll();
}
// Tanda 404 yang seragam untuk data milik mitra lain
function aset_404(){
	http_response_code(404);
	exit("Data tidak ditemukan");
}
