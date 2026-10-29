<?php
// Data master untuk kasir: shift, meja, kategori, produk, pelanggan, metode bayar.
// id_mitra dan id_outlet selalu diambil dari token, bukan dari request.

function master_shift($pdo){
	$k = kasir_login($pdo);
	$stmt = $pdo->prepare("SELECT id, nama, keterangan, jam_mulai, jam_selesai FROM tb_shift WHERE id_mitra=? AND id_outlet=? AND status=0 ORDER BY jam_mulai, nama");
	$stmt->execute([$k["id_mitra"], $k["id_outlet"]]);
	kirim($stmt->fetchAll());
}

function master_meja($pdo){
	$k = kasir_login($pdo);
	$stmt = $pdo->prepare("SELECT id, nama FROM tb_table WHERE id_mitra=? AND id_outlet=? AND status=0 ORDER BY nama");
	$stmt->execute([$k["id_mitra"], $k["id_outlet"]]);
	kirim($stmt->fetchAll());
}

function master_kategori($pdo){
	$k = kasir_login($pdo);
	$stmt = $pdo->prepare("SELECT id, nama, foto FROM tb_kategori WHERE id_mitra=? AND status=0 ORDER BY nama");
	$stmt->execute([$k["id_mitra"]]);
	kirim($stmt->fetchAll());
}

function master_metode_bayar($pdo){
	$k = kasir_login($pdo);
	$stmt = $pdo->prepare("SELECT id, nama FROM tb_metode_pembayaran WHERE id_mitra IN (0,?) AND status=0 ORDER BY id");
	$stmt->execute([$k["id_mitra"]]);
	kirim($stmt->fetchAll());
}

function master_produk($pdo){
	$k = kasir_login($pdo);
	list($page, $limit, $start) = halaman();
	$where = "tb_produk.id_mitra=? AND tb_produk.status=0";
	$param = [$k["id_outlet"], $k["id_outlet"], $k["id_mitra"]];
	if(($id_kategori = query_param("id_kategori")) !== null){
		$where .= " AND tb_produk.id_kategori=?";
		$param[] = (int)$id_kategori;
	}
	if(query_param("favorit") == "1"){
		$where .= " AND tb_produk.favorit=1";
	}
	if(($cari = query_param("cari")) !== null){
		$where .= " AND (tb_produk.nama LIKE ? OR tb_produk.kode LIKE ? OR tb_produk.deskripsi LIKE ?)";
		$like = "%".$cari."%";
		array_push($param, $like, $like, $like);
	}
	$stmt = $pdo->prepare("SELECT tb_produk.id, tb_produk.kode, tb_produk.nama, tb_produk.deskripsi, tb_produk.foto
		, tb_produk.harga_jual, tb_produk.id_kategori, tb_produk.favorit, tb_produk.tipe
		, tb_uom.nama AS nama_satuan, tb_kategori.nama AS nama_kategori
		, (SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='ADDITION' AND tb_stok.id_outlet=?)
		- (SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='DEDUCTION' AND tb_stok.id_outlet=?) AS stok
		FROM tb_produk
		LEFT JOIN tb_uom ON tb_uom.id = tb_produk.id_uom
		LEFT JOIN tb_kategori ON tb_kategori.id = tb_produk.id_kategori
		WHERE $where
		ORDER BY tb_produk.favorit DESC, tb_produk.nama
		LIMIT $start, $limit");
	$stmt->execute($param);
	$data = $stmt->fetchAll();
	foreach($data as &$p){
		$p["harga_jual"] = (float)$p["harga_jual"];
		$p["stok"] = (float)$p["stok"];
	}
	kirim(['page' => $page, 'limit' => $limit, 'items' => $data]);
}

// Judul dan footer struk: milik mitra jika ada, jika tidak bawaan sistem (id_mitra 0)
function master_struk($pdo){
	$k = kasir_login($pdo);
	$stmt = $pdo->prepare("SELECT title, footer FROM tb_struk WHERE id_mitra IN (0,?) AND status=0 AND UPPER(title)='UTAMA' ORDER BY id_mitra=? DESC, id ASC LIMIT 1");
	$stmt->execute([$k["id_mitra"], $k["id_mitra"]]);
	$r = $stmt->fetch();
	kirim(['title' => $r ? $r["title"] : 'UTAMA', 'footer' => $r && $r["footer"] ? $r["footer"] : 'Terima kasih atas kunjungan Anda']);
}

function master_pelanggan($pdo){
	$k = kasir_login($pdo);
	list($page, $limit, $start) = halaman();
	$where = "id_mitra IN (0,?) AND status=0";
	$param = [$k["id_mitra"]];
	if(($cari = query_param("cari")) !== null){
		$where .= " AND (nama LIKE ? OR hp LIKE ? OR alamat LIKE ?)";
		$like = "%".$cari."%";
		array_push($param, $like, $like, $like);
	}
	$stmt = $pdo->prepare("SELECT id, nama, hp, alamat, foto FROM tb_pelanggan WHERE $where ORDER BY id_mitra, nama LIMIT $start, $limit");
	$stmt->execute($param);
	kirim(['page' => $page, 'limit' => $limit, 'items' => $stmt->fetchAll()]);
}
?>
