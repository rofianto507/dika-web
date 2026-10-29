<?php
// Proses permintaan hapus akun (super admin). POST + CSRF lewat wajib_aksi_sah() (tabel ini hanya untuk super admin).
// Akun kasir dianonimkan; akun pemilik usaha hanya ditandai selesai bila akunnya sudah nonaktif/terhapus.
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
include_once("../config/hapus_akun.php");
if(empty($_SESSION["user"]) || empty($_SESSION["pass"]) || empty($_GET["nmr"])){
	header("Location:../");
	exit;
}
$nmr = (int)$_GET["nmr"];
wajib_aksi_sah($pdo, "tb_permintaan_hapus_akun", $nmr);

function selesai($tipe, $pesan){
	$_SESSION["flash"] = ["tipe" => $tipe, "pesan" => $pesan];
	header("Location: permintaan-hapus");
	exit;
}
function tandai($pdo, $id, $status, $catatan){
	$pdo->prepare("UPDATE tb_permintaan_hapus_akun SET status=?, catatan=?, dateprocessed=NOW(), diproses_oleh=? WHERE id=? AND status=0")
		->execute([$status, $catatan, $_SESSION["user"], $id]);
}

$stmt = $pdo->prepare("SELECT * FROM tb_permintaan_hapus_akun WHERE id=?");
$stmt->execute([$nmr]);
$r = $stmt->fetch();
if(!$r || (int)$r["status"] !== 0){
	selesai("warning", "Permintaan tidak ditemukan atau sudah diproses.");
}
$stmt = $pdo->prepare("SELECT id, akses, status FROM tb_user WHERE username=?");
$stmt->execute([$r["username"]]);
$u = $stmt->fetch();

if(!$u){
	tandai($pdo, $nmr, 2, "Akun tidak ditemukan (sudah terhapus atau username salah)");
	selesai("warning", "Akun \"".$r["username"]."\" tidak ditemukan; permintaan ditandai ditolak.");
}
if((int)$u["akses"] === 2){
	try{
		hapus_akun_kasir($pdo, $u["id"]);
	}catch(Throwable $e){
		selesai("danger", "Gagal menghapus akun. Silakan coba lagi.");
	}
	tandai($pdo, $nmr, 1, "Akun kasir dianonimkan");
	selesai("success", "Akun kasir \"".$r["username"]."\" dihapus (dianonimkan).");
}
if((int)$u["akses"] === 1){
	$stmt = $pdo->prepare("SELECT status FROM tb_mitra WHERE username=?");
	$stmt->execute([$r["username"]]);
	$status_mitra = $stmt->fetchColumn();
	if((int)$u["status"] === 1 || $status_mitra === false || (int)$status_mitra === 1){
		tandai($pdo, $nmr, 1, "Akun pemilik usaha sudah nonaktif/dihapus");
		selesai("success", "Permintaan pemilik usaha ditandai selesai.");
	}
	selesai("warning", "Akun pemilik usaha menyangkut seluruh data usaha. Nonaktifkan atau hapus mitranya lewat menu Mitra lebih dulu, lalu proses permintaan ini lagi.");
}
tandai($pdo, $nmr, 2, "Akun super admin tidak diproses lewat halaman ini");
selesai("warning", "Akun super admin tidak dapat dihapus lewat permintaan ini.");
