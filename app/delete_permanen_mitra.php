<?php
// Hapus permanen satu mitra (hanya super admin; POST + CSRF lewat wajib_aksi_sah()).
// Mitra yang sudah punya data usaha (sesi, penjualan, pembelian, jurnal, stok, produk, kasir) TIDAK boleh
// dihapus karena semua datanya akan menjadi yatim; gunakan Nonaktifkan. Mitra kosong dihapus beserta
// data master bawaannya (outlet, pelanggan, kategori, dll) dan akun login admin mitranya, dalam satu transaksi.
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
if(empty($_SESSION["user"]) || empty($_SESSION["pass"]) || empty($_GET["nmr"])){
	header("Location:../");
	exit;
}
$nmr = (int)$_GET["nmr"];
wajib_aksi_sah($pdo, "tb_mitra", $nmr);

function selesai($tipe, $pesan){
	$_SESSION["flash"] = ["tipe" => $tipe, "pesan" => $pesan];
	header("Location: mitra-all");
	exit;
}

$stmt = $pdo->prepare("SELECT username, nama, logo FROM tb_mitra WHERE id=?");
$stmt->execute([$nmr]);
$mitra = $stmt->fetch();
if(!$mitra){
	selesai("warning", "Mitra tidak ditemukan atau sudah dihapus.");
}
if($nmr === (int)$_SESSION["id_mitra"] || $mitra["username"] === $_SESSION["user"]){
	selesai("warning", "Mitra milik akun yang sedang login tidak bisa dihapus.");
}
$stmt = $pdo->prepare("SELECT akses FROM tb_user WHERE username=?");
$stmt->execute([$mitra["username"]]);
if((string)$stmt->fetchColumn() === "0"){
	selesai("warning", "Mitra milik akun super admin tidak bisa dihapus.");
}

// tabel yang menghalangi penghapusan bila berisi data mitra ini (nama tabel tetap, bukan dari input)
$penghalang = ["tb_sesi" => "sesi", "tb_penjualan" => "penjualan", "tb_pembelian" => "pembelian", "tb_aruskas" => "jurnal kas", "tb_stok" => "jurnal stok", "tb_stok_adj" => "penyesuaian stok", "tb_produk" => "produk", "tb_petugas" => "kasir"];
$ada = [];
foreach($penghalang as $tabel => $label){
	$c = $pdo->prepare("SELECT COUNT(*) FROM `$tabel` WHERE id_mitra=?");
	$c->execute([$nmr]);
	$jumlah = (int)$c->fetchColumn();
	if($jumlah > 0){
		$ada[] = $jumlah." ".$label;
	}
}
if($ada){
	selesai("warning", "Mitra \"".$mitra["nama"]."\" tidak bisa dihapus permanen karena masih punya data: ".implode(", ", $ada).". Gunakan Nonaktifkan agar disembunyikan tanpa menghilangkan data.");
}

// data master bawaan yang ikut dihapus bersama mitra kosong
$master = ["tb_api_token", "tb_outlet", "tb_pelanggan", "tb_kategori", "tb_metode_pembayaran", "tb_rekening", "tb_shift", "tb_table", "tb_uom", "tb_struk"];
try{
	$pdo->beginTransaction();
	foreach($master as $tabel){
		$pdo->prepare("DELETE FROM `$tabel` WHERE id_mitra=?")->execute([$nmr]);
	}
	$pdo->prepare("DELETE FROM tb_user WHERE username=? AND akses=1")->execute([$mitra["username"]]);
	$h = $pdo->prepare("DELETE FROM tb_mitra WHERE id=?");
	$h->execute([$nmr]);
	if($h->rowCount() !== 1){
		throw new Exception("mitra tidak terhapus");
	}
	$pdo->commit();
}catch(Throwable $e){
	if($pdo->inTransaction()){
		$pdo->rollBack();
	}
	error_log("hapus mitra $nmr: ".$e->getMessage());
	selesai("danger", "Gagal menghapus mitra. Silakan coba lagi.");
}
// hapus berkas logo bila berada di foto_user/ atau foto_mitra/ dan tidak dipakai data lain
$logo = (string)$mitra["logo"];
if((strpos($logo, "foto_user/") === 0 || strpos($logo, "foto_mitra/") === 0) && strpos($logo, "..") === false){
	$dipakai = 0;
	foreach(["tb_mitra" => "logo", "tb_user" => "foto", "tb_outlet" => "foto"] as $tabel => $kolom){
		$c = $pdo->prepare("SELECT COUNT(*) FROM `$tabel` WHERE `$kolom`=?");
		$c->execute([$logo]);
		$dipakai += (int)$c->fetchColumn();
	}
	if($dipakai === 0 && is_file(__DIR__."/".$logo)){
		@unlink(__DIR__."/".$logo);
	}
}
selesai("success", "Mitra \"".$mitra["nama"]."\" berhasil dihapus.");
