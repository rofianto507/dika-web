<?php
// Pencatatan mutasi aset (POST). Wajib login, token CSRF, dan aset milik mitra yang login (super admin boleh semua).
include_once("_aset_awal.php");
$id = (int)($_POST["id_aset"] ?? 0);
if($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid() || !boleh_ubah($pdo, "tb_aset", $id)){
	http_response_code(403);
	exit("Aksi ditolak. Muat ulang halaman lalu coba lagi.");
}
$galat = aset_catat_mutasi($pdo, $id, (string)($_POST["tipe"] ?? ""), $_POST["qty"] ?? "", (string)($_POST["tanggal"] ?? ""), $_POST["catatan"] ?? "", $username);
if($galat === null){
	aset_pesan("Mutasi berhasil dicatat");
}else{
	aset_pesan($galat, false);
}
header("Location: aset-detail-$id");
exit;
