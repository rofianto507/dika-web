<?php
// Transaksi penjualan. Harga, pajak, service, dan total dihitung di server.
// Status tb_penjualan: 0 = baru, 1 = lunas, 2 = disimpan (tagihan terbuka, bisa ada DP).

const STATUS_LABEL = [0 => 'baru', 1 => 'lunas', 2 => 'simpan'];

function sql_penjualan(){
	return "SELECT tb_penjualan.*
		, tb_sesi.kode AS kode_sesi
		, tb_shift.nama AS nama_shift
		, tb_user.nama AS nama_petugas
		, tb_pelanggan.nama AS nama_pelanggan
		, COALESCE((SELECT SUM(d.subtotal) FROM tb_detail_penjualan d WHERE d.id_penjualan=tb_penjualan.id),0) AS subtotal_item
		, (SELECT COUNT(*) FROM tb_detail_penjualan d WHERE d.id_penjualan=tb_penjualan.id) AS jumlah_item
		FROM tb_penjualan
		LEFT JOIN tb_sesi ON tb_sesi.id = tb_penjualan.id_sesi
		LEFT JOIN tb_shift ON tb_shift.id = tb_sesi.id_shift
		LEFT JOIN tb_user ON tb_user.username = tb_penjualan.username
		LEFT JOIN tb_pelanggan ON tb_pelanggan.id = tb_penjualan.id_pelanggan";
}

function format_penjualan($r){
	$subtotal = (float)$r["subtotal_item"];
	$total = $subtotal - (float)$r["diskon"] + (float)$r["pajak"] + (float)$r["service"];
	return [
		'id' => (int)$r["id"],
		'kode' => $r["kode"],
		'status' => (int)$r["status"],
		'status_label' => STATUS_LABEL[(int)$r["status"]] ?? 'lainnya',
		'datecreated' => $r["datecreated"],
		'id_sesi' => (int)$r["id_sesi"],
		'kode_sesi' => $r["kode_sesi"],
		'nama_shift' => $r["nama_shift"],
		'username' => $r["username"],
		'nama_petugas' => $r["nama_petugas"],
		'id_pelanggan' => (int)$r["id_pelanggan"],
		'nama_pelanggan' => $r["nama_pelanggan"],
		'meja' => $r["meja"],
		'cover' => (int)$r["cover"],
		'catatan' => $r["catatan"],
		'metode_bayar' => $r["metode_bayar"],
		'metode_bayar_dp' => $r["metode_bayar_dp"],
		'subtotal' => $subtotal,
		'diskon' => (float)$r["diskon"],
		'pajak' => (float)$r["pajak"],
		'service' => (float)$r["service"],
		'total' => $total,
		'dp' => (float)$r["dp"],
		'sisa' => max(0, $total - (float)$r["dp"]),
		'diterima' => (float)$r["diterima"],
		'kembalian' => (float)$r["kembalian"],
		'jumlah_item' => (int)$r["jumlah_item"],
	];
}

// Ambil satu penjualan milik outlet kasir; $kunci = true untuk SELECT ... FOR UPDATE
function cari_penjualan($pdo, $k, $id, $kunci = false){
	$stmt = $pdo->prepare(sql_penjualan()." WHERE tb_penjualan.id=? AND tb_penjualan.id_outlet=? AND tb_penjualan.id_mitra=?".($kunci ? " FOR UPDATE" : ""));
	$stmt->execute([$id, $k["id_outlet"], $k["id_mitra"]]);
	$r = $stmt->fetch();
	if(!$r){
		throw new ApiError("Transaksi tidak ditemukan", 404);
	}
	return $r;
}

function item_penjualan($pdo, $id){
	$stmt = $pdo->prepare("SELECT d.id_produk, tb_produk.kode AS kode_produk, tb_produk.nama AS nama_produk, tb_produk.foto AS foto_produk
		, tb_uom.nama AS nama_satuan, d.harga, d.qty, d.subtotal, d.catatan
		FROM tb_detail_penjualan d
		LEFT JOIN tb_produk ON tb_produk.id = d.id_produk
		LEFT JOIN tb_uom ON tb_uom.id = tb_produk.id_uom
		WHERE d.id_penjualan=? ORDER BY d.id");
	$stmt->execute([$id]);
	return array_map(function($d){
		$d["id_produk"] = (int)$d["id_produk"];
		$d["harga"] = (float)$d["harga"];
		$d["qty"] = (float)$d["qty"];
		$d["subtotal"] = (float)$d["subtotal"];
		return $d;
	}, $stmt->fetchAll());
}

function detail_lengkap($pdo, $k, $id){
	$data = format_penjualan(cari_penjualan($pdo, $k, $id));
	$data["items"] = item_penjualan($pdo, $id);
	return $data;
}

function penjualan_daftar($pdo){
	$k = kasir_login($pdo);
	list($page, $limit, $start) = halaman();
	$where = "tb_penjualan.id_outlet=? AND tb_penjualan.id_mitra=?";
	$param = [$k["id_outlet"], $k["id_mitra"]];
	$status = query_param("status", "semua");
	if($status === "lunas"){
		$where .= " AND tb_penjualan.status=1";
	}else if($status === "simpan"){
		$where .= " AND tb_penjualan.status=2";
	}else{
		$where .= " AND tb_penjualan.status IN (1,2)";
	}
	if(($tanggal = query_param("tanggal")) !== null){
		if(!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)){
			throw new ApiError("Format tanggal harus YYYY-MM-DD", 422);
		}
		$where .= " AND tb_penjualan.datecreated >= ? AND tb_penjualan.datecreated < DATE_ADD(?, INTERVAL 1 DAY)";
		array_push($param, $tanggal, $tanggal);
	}
	if(($id_sesi = query_param("id_sesi")) !== null){
		$where .= " AND tb_penjualan.id_sesi=?";
		$param[] = (int)$id_sesi;
	}
	if(($cari = query_param("cari")) !== null){
		$where .= " AND (tb_penjualan.kode LIKE ? OR tb_penjualan.catatan LIKE ? OR tb_penjualan.meja LIKE ? OR tb_pelanggan.nama LIKE ?)";
		$like = "%".$cari."%";
		array_push($param, $like, $like, $like, $like);
	}
	$stmt = $pdo->prepare(sql_penjualan()." WHERE $where ORDER BY tb_penjualan.id DESC LIMIT $start, $limit");
	$stmt->execute($param);
	kirim(['page' => $page, 'limit' => $limit, 'items' => array_map('format_penjualan', $stmt->fetchAll())]);
}

function penjualan_detail($pdo, $id){
	$k = kasir_login($pdo);
	kirim(detail_lengkap($pdo, $k, (int)$id));
}

// Normalisasi daftar item dari request: gabungkan produk yang sama, validasi milik mitra, harga dari DB
function siapkan_item($pdo, $k){
	$items = ambil("items");
	if(!is_array($items) || count($items) === 0){
		throw new ApiError("Keranjang masih kosong", 422);
	}
	$gabung = [];
	foreach($items as $it){
		$id = (int)($it["id_produk"] ?? 0);
		$qty = angka($it["qty"] ?? null, "Jumlah");
		if($id <= 0 || $qty <= 0){
			throw new ApiError("Item keranjang tidak valid", 422);
		}
		if(!isset($gabung[$id])){
			$gabung[$id] = ['qty' => 0, 'catatan' => null];
		}
		$gabung[$id]['qty'] += round($qty, 3);
		if(!empty($it["catatan"])){
			$gabung[$id]['catatan'] = mb_substr(trim($it["catatan"]), 0, 300);
		}
	}
	$tanda = implode(",", array_fill(0, count($gabung), "?"));
	$stmt = $pdo->prepare("SELECT id, nama, harga_jual, harga_modal FROM tb_produk WHERE id_mitra=? AND status=0 AND id IN ($tanda)");
	$stmt->execute(array_merge([$k["id_mitra"]], array_keys($gabung)));
	$produk = [];
	foreach($stmt as $p){
		$produk[(int)$p["id"]] = $p;
	}
	$hasil = [];
	foreach($gabung as $id => $g){
		if(!isset($produk[$id])){
			throw new ApiError("Produk tidak tersedia (id $id)", 422);
		}
		$harga = (float)$produk[$id]["harga_jual"];
		$hasil[$id] = [
			'harga' => $harga,
			'modal' => (float)$produk[$id]["harga_modal"],
			'qty' => $g['qty'],
			'subtotal' => round($harga * $g['qty'], 2),
			// aplikasi lama menyimpan nama produk di catatan item
			'catatan' => $g['catatan'] ?? $produk[$id]["nama"],
		];
	}
	return $hasil;
}

function catat_stok($pdo, $k, $tipe, $qty, $id_produk, $kode, $id_penjualan){
	$catatan = ($tipe === "DEDUCTION" ? "Pengurangan" : "Penambahan")." stok dari penjualan ".$kode;
	$pdo->prepare("INSERT INTO tb_stok SET tipe=?, stok=?, id_mitra=?, id_outlet=?, id_produk=?, catatan=?, ref=?")
		->execute([$tipe, $qty, $k["id_mitra"], $k["id_outlet"], $id_produk, $catatan, $id_penjualan]);
}

function catat_riwayat($pdo, $username, $id_penjualan, $riwayat){
	$pdo->prepare("INSERT INTO tb_riwayat_penjualan SET username=?, id_penjualan=?, riwayat=?")->execute([$username, $id_penjualan, $riwayat]);
}

// Samakan isi tb_detail_penjualan dengan $items, termasuk jurnal stok untuk selisihnya
function sinkron_item($pdo, $k, $id_penjualan, $kode, $items){
	$stmt = $pdo->prepare("SELECT id_produk, qty FROM tb_detail_penjualan WHERE id_penjualan=?");
	$stmt->execute([$id_penjualan]);
	$lama = [];
	foreach($stmt as $d){
		$lama[(int)$d["id_produk"]] = (float)$d["qty"];
	}
	foreach($items as $id_produk => $it){
		if(isset($lama[$id_produk])){
			$selisih = round($it['qty'] - $lama[$id_produk], 3);
			$pdo->prepare("UPDATE tb_detail_penjualan SET harga=?, qty=?, subtotal=?, catatan=? WHERE id_penjualan=? AND id_produk=?")
				->execute([$it['harga'], $it['qty'], $it['subtotal'], $it['catatan'], $id_penjualan, $id_produk]);
			if($selisih != 0){
				catat_stok($pdo, $k, $selisih > 0 ? "DEDUCTION" : "ADDITION", abs($selisih), $id_produk, $kode, $id_penjualan);
			}
		}else{
			$pdo->prepare("INSERT INTO tb_detail_penjualan SET id_penjualan=?, id_produk=?, harga=?, harga_modal=?, qty=?, subtotal=?, catatan=?")
				->execute([$id_penjualan, $id_produk, $it['harga'], $it['modal'], $it['qty'], $it['subtotal'], $it['catatan']]);
			catat_stok($pdo, $k, "DEDUCTION", $it['qty'], $id_produk, $kode, $id_penjualan);
		}
	}
	foreach($lama as $id_produk => $qty){
		if(!isset($items[$id_produk])){
			$pdo->prepare("DELETE FROM tb_detail_penjualan WHERE id_penjualan=? AND id_produk=?")->execute([$id_penjualan, $id_produk]);
			catat_stok($pdo, $k, "ADDITION", $qty, $id_produk, $kode, $id_penjualan);
		}
	}
}

function validasi_metode($pdo, $k, $nama, $label){
	$nama = trim((string)$nama);
	$stmt = $pdo->prepare("SELECT nama FROM tb_metode_pembayaran WHERE id_mitra IN (0,?) AND status=0 AND UPPER(nama)=UPPER(?) LIMIT 1");
	$stmt->execute([$k["id_mitra"], $nama]);
	if($nama === "" || !$stmt->fetchColumn()){
		throw new ApiError("$label tidak valid", 422);
	}
	return strtoupper($nama);
}

function validasi_pelanggan($pdo, $k, $id){
	$id = (int)$id;
	$stmt = $pdo->prepare("SELECT 1 FROM tb_pelanggan WHERE id=? AND id_mitra IN (0,?)");
	$stmt->execute([$id, $k["id_mitra"]]);
	if(!$stmt->fetchColumn()){
		throw new ApiError("Pelanggan tidak ditemukan", 422);
	}
	return $id;
}

// POST penjualan (baru) atau PUT penjualan/{id} (ubah tagihan yang disimpan), lalu simpan atau bayar
function penjualan_simpan($pdo, $id = null){
	$k = kasir_login($pdo);
	$aksi = ambil("aksi");
	if(!in_array($aksi, ["simpan", "bayar"], true)){
		throw new ApiError("aksi harus 'simpan' atau 'bayar'", 422);
	}
	// sesi yang melewati batas durasi ditutup dulu (di luar transaksi agar penutupan tidak ikut dibatalkan)
	$ditutup_otomatis = ($id === null) ? sesi_bersihkan_kasir($pdo, $k) : [];
	$pdo->beginTransaction();
	try{
		if($id === null){
			$sesi = sesi_terbuka($pdo, $k);
			if(!$sesi){
				if($ditutup_otomatis){
					throw new ApiError("Sesi ".$ditutup_otomatis[0]["kode"]." ditutup otomatis karena melebihi batas ".SESI_BATAS_JAM." jam. Buka sesi baru untuk melanjutkan.", 409);
				}
				throw new ApiError("Buka sesi kasir terlebih dahulu", 409);
			}
			$pdo->prepare("INSERT INTO tb_penjualan SET username=?, id_mitra=?, id_outlet=?, id_sesi=?, id_pelanggan=1, kode='', status=0")
				->execute([$k["username"], $k["id_mitra"], $k["id_outlet"], $sesi["id"]]);
			$id = (int)$pdo->lastInsertId();
			$kode = "POS/".$k["id_mitra"]."/".$k["id_outlet"]."/".str_pad($id, 6, "0", STR_PAD_LEFT);
			$pdo->prepare("UPDATE tb_penjualan SET kode=? WHERE id=?")->execute([$kode, $id]);
			catat_riwayat($pdo, $k["username"], $id, "melakukan transaksi baru");
			$lama = cari_penjualan($pdo, $k, $id, true);
		}else{
			$lama = cari_penjualan($pdo, $k, (int)$id, true);
			if((int)$lama["status"] === 1){
				throw new ApiError("Transaksi sudah lunas dan tidak bisa diubah", 409);
			}
			$id = (int)$lama["id"];
			$kode = $lama["kode"];
			// uang yang diterima harus tercatat di sesi yang sedang terbuka
			$sesi = sesi_terbuka($pdo, $k);
			if(!$sesi){
				throw new ApiError("Buka sesi kasir terlebih dahulu", 409);
			}
		}

		$items = siapkan_item($pdo, $k);
		sinkron_item($pdo, $k, $id, $kode, $items);

		$subtotal = array_sum(array_column($items, 'subtotal'));
		$diskon = min($subtotal, max(0, angka(ambil("diskon", $lama["diskon"] ?: 0), "Diskon")));
		// pajak & service dihitung dari subtotal setelah diskon (sama dengan aplikasi kasir lama)
		$dasar = $subtotal - $diskon;
		$pajak = round($dasar * (float)$k["pajak"] / 100);
		$service = round($dasar * (float)$k["service"] / 100);
		$total = $dasar + $pajak + $service;
		$id_pelanggan = validasi_pelanggan($pdo, $k, ambil("id_pelanggan", $lama["id_pelanggan"] ?: 1));
		$meja = mb_substr(trim((string)ambil("meja", $lama["meja"])), 0, 32);
		$cover = max(0, (int)ambil("cover", $lama["cover"]));
		$catatan = mb_substr(trim((string)ambil("catatan", $lama["catatan"])), 0, 300);
		$dp = (float)$lama["dp"];
		$metode_dp = $lama["metode_bayar_dp"];

		if($aksi === "simpan"){
			if(ambil("dp") !== null){
				$dp = angka(ambil("dp"), "DP");
				if($dp < 0 || $dp > $total){
					throw new ApiError("DP harus antara 0 dan total tagihan", 422);
				}
				$metode_dp = $dp > 0 ? validasi_metode($pdo, $k, ambil("metode_bayar_dp"), "Metode bayar DP") : null;
			}
			// sesi tempat DP diterima: tetap bila DP tidak berubah, sesi sekarang bila DP baru atau berubah
			$id_sesi_dp = null;
			if($dp > 0){
				if($dp == (float)$lama["dp"]){
					$id_sesi_dp = $lama["id_sesi_dp"] !== null ? (int)$lama["id_sesi_dp"] : (int)$lama["id_sesi"];
				}else{
					$id_sesi_dp = (int)$sesi["id"];
				}
			}
			$pdo->prepare("UPDATE tb_penjualan SET status=2, diskon=?, pajak=?, service=?, dp=?, metode_bayar_dp=?, id_sesi_dp=?, id_pelanggan=?, meja=?, cover=?, catatan=? WHERE id=?")
				->execute([$diskon, $pajak, $service, $dp, $metode_dp, $id_sesi_dp, $id_pelanggan, $meja, $cover, $catatan, $id]);
			catat_riwayat($pdo, $k["username"], $id, "melakukan transaksi penyimpanan");
			$pesan = "Tagihan disimpan";
		}else{
			if($dp > $total){
				throw new ApiError("DP melebihi total tagihan, kurangi DP terlebih dahulu", 422);
			}
			$metode = validasi_metode($pdo, $k, ambil("metode_bayar"), "Metode bayar");
			$sisa = $total - $dp;
			$diterima = ambil("diterima") === null ? $sisa : angka(ambil("diterima"), "Uang diterima");
			if($diterima < $sisa){
				throw new ApiError("Uang diterima kurang dari sisa tagihan", 422);
			}
			// DP yang sudah diterima di sesi lain tetap tercatat di sesi itu; sisa pembayaran masuk sesi sekarang
			$id_sesi_dp = $dp > 0 ? ($lama["id_sesi_dp"] !== null ? (int)$lama["id_sesi_dp"] : (int)$lama["id_sesi"]) : null;
			$pdo->prepare("UPDATE tb_penjualan SET status=1, id_sesi=?, id_sesi_dp=?, diskon=?, pajak=?, service=?, diterima=?, kembalian=?, metode_bayar=?, id_pelanggan=?, meja=?, cover=?, catatan=? WHERE id=?")
				->execute([(int)$sesi["id"], $id_sesi_dp, $diskon, $pajak, $service, $diterima, $diterima - $sisa, $metode, $id_pelanggan, $meja, $cover, $catatan, $id]);
			catat_riwayat($pdo, $k["username"], $id, "melakukan transaksi pembayaran");
			$pesan = "Pembayaran berhasil";
		}
		$pdo->commit();
	}catch(Exception $e){
		$pdo->rollBack();
		throw $e;
	}
	kirim(detail_lengkap($pdo, $k, $id), $pesan, 200);
}
?>
