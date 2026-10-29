<?php
// Penambahan stok cepat dari halaman detail produk (JSON).
// Wajib POST + token CSRF + produk milik mitra yang login (super admin boleh semua) lewat boleh_ubah().
// Menambah satu baris jurnal stok ADDITION; stok tidak pernah dikurangi dari sini.
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
header("Content-Type: application/json; charset=utf-8");

function keluar($data, $kode = 200){
	http_response_code($kode);
	echo json_encode($data, JSON_UNESCAPED_UNICODE);
	exit;
}

if(empty($_SESSION["user"]) || empty($_SESSION["pass"])){
	keluar(["ok" => false, "pesan" => "Sesi login berakhir, silakan login kembali"], 401);
}
$id_produk = (int)($_POST["id_produk"] ?? 0);
$id_outlet = (int)($_POST["id_outlet"] ?? 0);
if($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid() || !boleh_ubah($pdo, "tb_produk", $id_produk)){
	keluar(["ok" => false, "pesan" => "Aksi ditolak. Muat ulang halaman lalu coba lagi."], 403);
}
$qty_mentah = $_POST["qty"] ?? "";
if(!is_numeric($qty_mentah) || (float)$qty_mentah <= 0 || (float)$qty_mentah > 100000){
	keluar(["ok" => false, "pesan" => "Jumlah harus lebih dari 0 dan maksimal 100.000"], 422);
}
$qty = round((float)$qty_mentah, 3);

$stmt = $pdo->prepare("SELECT id_mitra, nama, status FROM tb_produk WHERE id=?");
$stmt->execute([$id_produk]);
$produk = $stmt->fetch();
if(!$produk){
	keluar(["ok" => false, "pesan" => "Produk tidak ditemukan"], 404);
}
// outlet harus aktif dan milik mitra pemilik produk
$stmt = $pdo->prepare("SELECT id FROM tb_outlet WHERE id=? AND id_mitra=? AND status=0");
$stmt->execute([$id_outlet, $produk["id_mitra"]]);
if(!$stmt->fetchColumn()){
	keluar(["ok" => false, "pesan" => "Outlet tidak valid"], 422);
}

$catatan = "Tambah stok cepat (+".rtrim(rtrim(number_format($qty, 3, ".", ""), "0"), ".").") oleh ".$_SESSION["user"];
$pdo->prepare("INSERT INTO tb_stok SET tipe='ADDITION',stok=?,id_mitra=?,id_outlet=?,id_produk=?,catatan=?")
	->execute([$qty, $produk["id_mitra"], $id_outlet, $id_produk, $catatan]);

$hitung = "SELECT COALESCE(SUM(CASE WHEN tipe='ADDITION' THEN stok WHEN tipe='DEDUCTION' THEN -stok ELSE 0 END),0) FROM tb_stok WHERE id_produk=?";
$stmt = $pdo->prepare($hitung." AND id_outlet=?");
$stmt->execute([$id_produk, $id_outlet]);
$di_outlet = (float)$stmt->fetchColumn();
$stmt = $pdo->prepare($hitung);
$stmt->execute([$id_produk]);
$total = (float)$stmt->fetchColumn();
keluar(["ok" => true, "ditambah" => $qty, "on_hand_outlet" => $di_outlet, "on_hand_total" => $total]);
