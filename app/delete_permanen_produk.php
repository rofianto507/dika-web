<?php
// Hapus permanen satu produk (dipicu dari tombol sampah di halaman Produk / Semua Data).
// Wajib POST + token CSRF + produk milik mitra yang login (super admin boleh semua) lewat wajib_aksi_sah().
// Aturan keamanan data: produk yang sudah pernah dijual (ada di detail penjualan) TIDAK boleh dihapus,
// karena riwayat transaksi dan laporan akan kehilangan item tersebut; cukup dinonaktifkan.
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");

if(empty($_SESSION["user"]) || empty($_SESSION["pass"]) || empty($_GET["nmr"])){
	header("Location:../");
	exit;
}
$nmr = (int)$_GET["nmr"];
// kembali ke halaman asal (daftar aktif atau semua data); nilai lain diabaikan
$kembali = (isset($_GET["kembali"]) && $_GET["kembali"] === "produk") ? "produk" : "produk-all";
wajib_aksi_sah($pdo, "tb_produk", $nmr);

function selesai($tipe, $pesan, $kembali){
	$_SESSION["flash"] = ["tipe" => $tipe, "pesan" => $pesan];
	header("Location: ".$kembali);
	exit;
}

$stmt = $pdo->prepare("SELECT nama, foto FROM tb_produk WHERE id=?");
$stmt->execute([$nmr]);
$produk = $stmt->fetch();
if(!$produk){
	selesai("warning", "Produk tidak ditemukan atau sudah dihapus.", $kembali);
}

// riwayat penjualan/pembelian menghalangi penghapusan permanen
$stmt = $pdo->prepare("SELECT (SELECT COUNT(DISTINCT id_penjualan) FROM tb_detail_penjualan WHERE id_produk=?) + (SELECT COUNT(DISTINCT id_pembelian) FROM tb_detail_pembelian WHERE id_produk=?)");
$stmt->execute([$nmr, $nmr]);
$dipakai = (int)$stmt->fetchColumn();
if($dipakai > 0){
	selesai("warning", "Produk \"".$produk["nama"]."\" tidak bisa dihapus permanen karena sudah tercatat di ".$dipakai." transaksi. Gunakan tombol Nonaktifkan (ikon mata dicoret) agar produk disembunyikan tanpa menghilangkan riwayat.", $kembali);
}

try{
	$pdo->beginTransaction();
	// jurnal stok dan penyesuaian stok produk ini ikut dihapus agar tidak menjadi data yatim
	$pdo->prepare("DELETE FROM tb_stok WHERE id_produk=?")->execute([$nmr]);
	$pdo->prepare("DELETE FROM tb_stok_adj WHERE id_produk=?")->execute([$nmr]);
	$h = $pdo->prepare("DELETE FROM tb_produk WHERE id=?");
	$h->execute([$nmr]);
	if($h->rowCount() !== 1){
		throw new Exception("produk tidak terhapus");
	}
	$pdo->commit();
}catch(Throwable $e){
	if($pdo->inTransaction()){
		$pdo->rollBack();
	}
	error_log("hapus produk $nmr: ".$e->getMessage());
	selesai("danger", "Gagal menghapus produk. Silakan coba lagi.", $kembali);
}

// hapus berkas foto bila berada di foto_produk/ dan tidak dipakai produk lain
$foto = (string)$produk["foto"];
if(strpos($foto, "foto_produk/") === 0 && strpos($foto, "..") === false){
	$stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_produk WHERE foto=?");
	$stmt->execute([$foto]);
	if((int)$stmt->fetchColumn() === 0){
		$berkas = __DIR__."/".$foto;
		if(is_file($berkas)){
			@unlink($berkas);
		}
	}
}
selesai("success", "Produk \"".$produk["nama"]."\" berhasil dihapus.", $kembali);
