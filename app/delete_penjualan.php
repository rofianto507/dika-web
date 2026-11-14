<?php
// Hapus penjualan dari back-office (menu Penjualan). Hanya POST ber-CSRF dan milik mitra pengguna (wajib_aksi_sah).
// Aturan: sesi tempat transaksi (dan sesi DP-nya) belum diposting ke jurnal; stok dikembalikan sesuai catatan stok
// transaksi itu; jejak penghapusan disimpan di riwayat penjualan.
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");

function hapus_penjualan_pesan($pesan, $ok = false){
	$kelas = $ok ? "alert-success" : "alert-warning";
	echo "<center><div class='alert $kelas'><b>".e($pesan)."</b><br/><a href='penjualan'>Kembali ke daftar penjualan</a></div></center>";
	if($ok){
		echo "<meta http-equiv='refresh' content='1; url=penjualan'>";
	}
	exit;
}

if(empty($_SESSION["user"]) || empty($_SESSION["pass"]) || empty($_GET["nmr"])){
	header("Location:../");
	exit;
}
$nmr = (int)$_GET["nmr"];
wajib_aksi_sah($pdo, "tb_penjualan", $nmr);

try{
	$pdo->beginTransaction();
	$st = $pdo->prepare("SELECT p.id, p.kode, p.status, p.id_mitra, p.id_outlet, p.id_sesi, p.id_sesi_dp, p.diskon, p.pajak, p.service,
			COALESCE((SELECT SUM(d.subtotal) FROM tb_detail_penjualan d WHERE d.id_penjualan = p.id), 0) AS subtotal
		FROM tb_penjualan p WHERE p.id = ? FOR UPDATE");
	$st->execute([$nmr]);
	$p = $st->fetch();
	if(!$p){
		$pdo->rollBack();
		hapus_penjualan_pesan("Data yang dihapus tidak ada.");
	}

	// sesi yang sudah diposting ke jurnal tidak boleh berubah isinya
	$cek = $pdo->prepare("SELECT kode FROM tb_sesi WHERE id IN (?, ?) AND status_jurnal = 1 LIMIT 1");
	$cek->execute([(int)$p["id_sesi"], (int)($p["id_sesi_dp"] ?: $p["id_sesi"])]);
	$sesi_terposting = $cek->fetchColumn();
	if($sesi_terposting !== false){
		$pdo->rollBack();
		hapus_penjualan_pesan("Penjualan ".$p["kode"]." tidak bisa dihapus karena sesi ".$sesi_terposting." sudah diposting ke jurnal.");
	}

	// kembalikan stok: selisih bersih catatan stok transaksi ini (pengurangan - penambahan) per produk
	$stok = $pdo->prepare("SELECT id_produk, SUM(CASE WHEN tipe = 'DEDUCTION' THEN stok ELSE -stok END) AS bersih
		FROM tb_stok WHERE ref = ? AND catatan LIKE '%dari penjualan%' GROUP BY id_produk HAVING bersih <> 0");
	$stok->execute([(string)$nmr]);
	$ins = $pdo->prepare("INSERT INTO tb_stok SET tipe=?, stok=?, id_mitra=?, id_outlet=?, id_produk=?, catatan=?, ref=?");
	foreach($stok->fetchAll() as $s){
		$bersih = (float)$s["bersih"];
		$ins->execute([
			$bersih > 0 ? "ADDITION" : "DEDUCTION", abs($bersih), $p["id_mitra"], $p["id_outlet"], $s["id_produk"],
			"Pengembalian stok: penjualan ".$p["kode"]." dihapus", (string)$nmr,
		]);
	}

	$total = (float)$p["subtotal"] - (float)$p["diskon"] + (float)$p["pajak"] + (float)$p["service"];
	$pdo->prepare("INSERT INTO tb_riwayat_penjualan SET username=?, id_penjualan=?, riwayat=?")->execute([
		$_SESSION["user"], $nmr,
		mb_substr("Dihapus dari back-office: ".$p["kode"]." status ".$p["status"]." total ".number_format($total, 0, ',', '.'), 0, 300),
	]);
	$pdo->prepare("DELETE FROM tb_detail_penjualan WHERE id_penjualan = ?")->execute([$nmr]);
	$pdo->prepare("DELETE FROM tb_penjualan WHERE id = ?")->execute([$nmr]);
	$pdo->commit();
	hapus_penjualan_pesan("Penjualan ".$p["kode"]." dihapus.", true);
}catch(Throwable $ex){
	if($pdo->inTransaction()){
		$pdo->rollBack();
	}
	error_log("delete_penjualan $nmr: ".$ex->getMessage());
	hapus_penjualan_pesan("Gagal menghapus penjualan. Coba lagi.");
}
