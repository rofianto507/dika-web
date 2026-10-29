<?php
// Sumber data tabel Produk (DataTables server-side): menampilkan satu halaman per permintaan.
// Dipakai oleh produk.php (mode=aktif) dan all_produk.php (mode=semua).
//   GET  ?draw&start&length&search[value]&order[0][column|dir]&mode&kategori&tipe&status
//   GET  ?aksi=filter&mode=...   -> daftar pilihan filter kategori & tipe
// Cakupan data (mitra) selalu diambil dari sesi login, bukan dari parameter.
session_start();
include_once("../config/configuration.php");

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function keluar($data, $kode = 200){
	http_response_code($kode);
	echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR);
	exit;
}

if(empty($_SESSION["user"]) || empty($_SESSION["pass"])){
	keluar(['error' => 'Sesi telah habis. Silakan login kembali.'], 401);
}

$admin = ((string)$_SESSION["akses"] === "0");
$id_mitra = (int)$_SESSION["id_mitra"];
$mode = (isset($_GET["mode"]) && $_GET["mode"] === "semua") ? "semua" : "aktif";

// ---- cakupan: super admin melihat semua mitra, mitra hanya miliknya ----
$where = [];
$param = [];
if(!$admin){
	$where[] = "p.id_mitra = ?";
	$param[] = $id_mitra;
}
if($mode === "aktif"){
	$where[] = "p.status = 0";
}
$scope = $where ? " WHERE ".implode(" AND ", $where) : "";
$dari = " FROM tb_produk p LEFT JOIN tb_kategori k ON k.id = p.id_kategori";

try{
	// ---- pilihan filter di bawah tabel ----
	if(isset($_GET["aksi"]) && $_GET["aksi"] === "filter"){
		$stmt = $pdo->prepare("SELECT DISTINCT k.nama FROM tb_produk p JOIN tb_kategori k ON k.id = p.id_kategori".$scope." ORDER BY k.nama");
		$stmt->execute($param);
		$kategori = array_values(array_filter($stmt->fetchAll(PDO::FETCH_COLUMN), 'strlen'));
		$stmt = $pdo->prepare("SELECT DISTINCT p.tipe".$dari.$scope." ORDER BY p.tipe");
		$stmt->execute($param);
		$tipe = array_values(array_filter($stmt->fetchAll(PDO::FETCH_COLUMN), 'strlen'));
		keluar(['kategori' => $kategori, 'tipe' => $tipe]);
	}

	// ---- parameter DataTables (semua divalidasi/dibatasi) ----
	$draw = isset($_GET["draw"]) ? (int)$_GET["draw"] : 0;
	$start = max(0, (int)($_GET["start"] ?? 0));
	$length = (int)($_GET["length"] ?? 25);
	$length = ($length < 1 || $length > 100) ? 25 : $length;

	// kolom yang boleh diurutkan: indeks kolom tabel -> ekspresi SQL (daftar putih)
	$urut = [1 => "p.kode", 2 => "p.nama", 3 => "k.nama", 4 => "p.harga_jual", 5 => "p.tipe", 6 => "p.status", 7 => "on_hand", 8 => "p.datecreated"];
	$kolom = (int)($_GET["order"][0]["column"] ?? 8);
	$arah = (isset($_GET["order"][0]["dir"]) && strtolower((string)$_GET["order"][0]["dir"]) === "asc") ? "ASC" : "DESC";
	if(!isset($urut[$kolom])){
		$kolom = 8;
		$arah = "DESC";
	}
	$urut_on_hand = ($kolom === 7);

	// ---- filter & pencarian ----
	$filter = [];
	$pfilter = [];
	$cari = trim((string)($_GET["search"]["value"] ?? ""));
	if($cari !== ""){
		$like = "%".str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $cari)."%";
		$filter[] = "(p.kode LIKE ? OR p.nama LIKE ? OR k.nama LIKE ? OR p.tipe LIKE ? OR p.harga_jual LIKE ?)";
		array_push($pfilter, $like, $like, $like, $like, $like);
	}
	if(isset($_GET["kategori"]) && (string)$_GET["kategori"] !== ""){
		$filter[] = "k.nama = ?";
		$pfilter[] = (string)$_GET["kategori"];
	}
	if(isset($_GET["tipe"]) && (string)$_GET["tipe"] !== ""){
		$filter[] = "p.tipe = ?";
		$pfilter[] = (string)$_GET["tipe"];
	}
	if($mode === "semua" && isset($_GET["status"])){
		if($_GET["status"] === "aktif"){
			$filter[] = "p.status = 0";
		}else if($_GET["status"] === "nonaktif"){
			$filter[] = "p.status <> 0";
		}
	}
	$kondisi = $scope.($filter ? ($scope === "" ? " WHERE " : " AND ").implode(" AND ", $filter) : "");

	// ---- jumlah total dan jumlah setelah filter ----
	$stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_produk p".$scope);
	$stmt->execute($param);
	$total = (int)$stmt->fetchColumn();
	if($filter){
		$stmt = $pdo->prepare("SELECT COUNT(*)".$dari.$kondisi);
		$stmt->execute(array_merge($param, $pfilter));
		$tersaring = (int)$stmt->fetchColumn();
	}else{
		$tersaring = $total;
	}

	// ---- satu halaman data ----
	// Qty on hand = total ADDITION - total DEDUCTION. Hanya dihitung untuk produk di halaman ini,
	// kecuali tabel diurutkan berdasarkan qty (perlu dihitung untuk semua produk yang lolos filter).
	$stok_sum = "SUM(CASE s.tipe WHEN 'ADDITION' THEN s.stok WHEN 'DEDUCTION' THEN -s.stok ELSE 0 END)";
	if($urut_on_hand){
		$sql = "SELECT p.id, p.kode, p.nama, p.harga_jual, p.tipe, p.status, p.datecreated, k.nama AS nama_kategori, COALESCE(h.on_hand, 0) AS on_hand
			FROM tb_produk p LEFT JOIN tb_kategori k ON k.id = p.id_kategori
			LEFT JOIN (SELECT s.id_produk, $stok_sum AS on_hand FROM tb_stok s GROUP BY s.id_produk) h ON h.id_produk = p.id"
			.$kondisi." ORDER BY on_hand $arah, p.id DESC LIMIT $start, $length";
	}else{
		$sql = "SELECT p.id, p.kode, p.nama, p.harga_jual, p.tipe, p.status, p.datecreated, k.nama AS nama_kategori".$dari.$kondisi
			." ORDER BY ".$urut[$kolom]." $arah, p.id DESC LIMIT $start, $length";
	}
	$stmt = $pdo->prepare($sql);
	$stmt->execute(array_merge($param, $pfilter));
	$baris = $stmt->fetchAll();

	if(!$urut_on_hand && $baris){
		$id = array_map(function($r){ return (int)$r["id"]; }, $baris);
		$stmt = $pdo->prepare("SELECT s.id_produk, $stok_sum AS on_hand FROM tb_stok s WHERE s.id_produk IN (".implode(",", array_fill(0, count($id), "?")).") GROUP BY s.id_produk");
		$stmt->execute($id);
		$on_hand = [];
		foreach($stmt as $r){
			$on_hand[(int)$r["id_produk"]] = $r["on_hand"];
		}
		foreach($baris as &$r){
			$r["on_hand"] = $on_hand[(int)$r["id"]] ?? 0;
		}
		unset($r);
	}

	$data = [];
	foreach($baris as $r){
		$data[] = [
			'id' => (int)$r["id"],
			'kode' => $r["kode"],
			'nama' => $r["nama"],
			'kategori' => $r["nama_kategori"],
			'harga_jual' => $r["harga_jual"] + 0,
			'tipe' => $r["tipe"],
			'status' => (int)$r["status"],
			'status_teks' => ((int)$r["status"] === 0) ? "AKTIF" : "NON-AKTIF",
			'on_hand' => $r["on_hand"] + 0,
			'datecreated' => $r["datecreated"],
		];
	}
	keluar(['draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $tersaring, 'data' => $data]);
}catch(Throwable $e){
	error_log("data_produk: ".$e->getMessage());
	keluar(['error' => 'Gagal memuat data produk.'], 500);
}
