<?php
// Sumber data tabel Sesi (DataTables server-side), dua mode:
//   (default)                 daftar sesi kasir                     -> dipakai sesi.php
//   ?aksi=transaksi&id=N      transaksi dalam satu sesi             -> dipakai edit_sesi.php
//   ?aksi=filter_transaksi&id=N  pilihan filter tabel transaksi
// Cakupan mitra selalu dari sesi login (bukan dari parameter): super admin melihat semua, mitra miliknya saja.
session_start();
include_once("../config/configuration.php");
include_once("../config/batas_sesi.php");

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
$aksi = (string)($_GET["aksi"] ?? "");

function like_aman($teks){
	return "%".str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $teks)."%";
}

// parameter paging/urutan DataTables yang sudah dibatasi
function paging($urut, $kolom_awal, $arah_awal){
	$start = max(0, (int)($_GET["start"] ?? 0));
	$length = (int)($_GET["length"] ?? 25);
	$length = ($length < 1 || $length > 100) ? 25 : $length;
	$kolom = (int)($_GET["order"][0]["column"] ?? $kolom_awal);
	$arah = (isset($_GET["order"][0]["dir"]) && strtolower((string)$_GET["order"][0]["dir"]) === "asc") ? "ASC" : "DESC";
	if(!isset($urut[$kolom])){
		$kolom = $kolom_awal;
		$arah = $arah_awal;
	}
	return [$start, $length, $kolom, $arah];
}

try{
	// ===================== transaksi dalam satu sesi =====================
	if($aksi === "transaksi" || $aksi === "filter_transaksi"){
		$id_sesi = (int)($_GET["id"] ?? 0);
		$stmt = $pdo->prepare("SELECT id FROM tb_sesi WHERE id = ? AND status IN (0,1)".($admin ? "" : " AND id_mitra = ?"));
		$stmt->execute($admin ? [$id_sesi] : [$id_sesi, $id_mitra]);
		if(!$stmt->fetchColumn()){
			keluar(['error' => 'Sesi tidak ditemukan.'], 404);
		}
		$dari = " FROM tb_penjualan p LEFT JOIN tb_outlet o ON o.id = p.id_outlet LEFT JOIN tb_user u ON u.username = p.username";
		$dasar = " WHERE p.id_sesi = ?";

		if($aksi === "filter_transaksi"){
			$stmt = $pdo->prepare("SELECT DISTINCT o.nama".$dari.$dasar." ORDER BY o.nama");
			$stmt->execute([$id_sesi]);
			$outlet = array_values(array_filter($stmt->fetchAll(PDO::FETCH_COLUMN), 'strlen'));
			$stmt = $pdo->prepare("SELECT DISTINCT COALESCE(u.nama, p.username)".$dari.$dasar." ORDER BY 1");
			$stmt->execute([$id_sesi]);
			$pegawai = array_values(array_filter($stmt->fetchAll(PDO::FETCH_COLUMN), 'strlen'));
			$stmt = $pdo->prepare("SELECT DISTINCT p.metode_bayar".$dari.$dasar." ORDER BY 1");
			$stmt->execute([$id_sesi]);
			$bayar = array_values(array_filter($stmt->fetchAll(PDO::FETCH_COLUMN), 'strlen'));
			keluar(['outlet' => $outlet, 'pegawai' => $pegawai, 'bayar' => $bayar]);
		}

		$urut = [1 => "p.kode", 2 => "p.datecreated", 3 => "total", 4 => "o.nama", 5 => "COALESCE(u.nama, p.username)", 6 => "p.metode_bayar", 7 => "p.status"];
		list($start, $length, $kolom, $arah) = paging($urut, 2, "DESC");
		$draw = (int)($_GET["draw"] ?? 0);

		$filter = [];
		$pf = [];
		$cari = trim((string)($_GET["search"]["value"] ?? ""));
		if($cari !== ""){
			$like = like_aman($cari);
			$filter[] = "(p.kode LIKE ? OR p.datecreated LIKE ? OR o.nama LIKE ? OR u.nama LIKE ? OR p.username LIKE ? OR p.metode_bayar LIKE ? OR (CASE p.status WHEN 0 THEN 'Draft' WHEN 1 THEN 'Lunas' WHEN 2 THEN 'Disimpan' ELSE '' END) LIKE ?)";
			array_push($pf, $like, $like, $like, $like, $like, $like, $like);
		}
		foreach(["outlet" => "o.nama", "pegawai" => "COALESCE(u.nama, p.username)", "bayar" => "p.metode_bayar"] as $param => $kol){
			if(isset($_GET[$param]) && (string)$_GET[$param] !== ""){
				$filter[] = "$kol = ?";
				$pf[] = (string)$_GET[$param];
			}
		}
		if(isset($_GET["status"]) && in_array((string)$_GET["status"], ["0", "1", "2"], true)){
			$filter[] = "p.status = ?";
			$pf[] = (int)$_GET["status"];
		}
		$kondisi = $dasar.($filter ? " AND ".implode(" AND ", $filter) : "");
		$param_dasar = [$id_sesi];

		$stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_penjualan p".$dasar);
		$stmt->execute($param_dasar);
		$total = (int)$stmt->fetchColumn();

		// jumlah semua baris terfilter (untuk baris total di footer), dihitung di server
		$sub_sesi = "(SELECT d.id_penjualan, SUM(d.subtotal) AS sub FROM tb_detail_penjualan d JOIN tb_penjualan q ON q.id = d.id_penjualan WHERE q.id_sesi = ? GROUP BY d.id_penjualan)";
		$stmt = $pdo->prepare("SELECT COUNT(*), COALESCE(SUM(COALESCE(t.sub,0) - p.diskon + p.pajak + p.service),0)".$dari." LEFT JOIN $sub_sesi t ON t.id_penjualan = p.id".$kondisi);
		$stmt->execute(array_merge([$id_sesi], $param_dasar, $pf));
		list($tersaring, $jumlah_terfilter) = $stmt->fetch(PDO::FETCH_NUM);

		if($kolom === 3){
			$sql = "SELECT p.id, p.kode, p.datecreated, p.status, p.metode_bayar, p.username, o.nama AS nama_outlet, u.nama AS nama_user,
				COALESCE(t.sub,0) - p.diskon + p.pajak + p.service AS total".$dari." LEFT JOIN $sub_sesi t ON t.id_penjualan = p.id".$kondisi
				." ORDER BY total $arah, p.id DESC LIMIT $start, $length";
			$stmt = $pdo->prepare($sql);
			$stmt->execute(array_merge([$id_sesi], $param_dasar, $pf));
			$baris = $stmt->fetchAll();
		}else{
			$sql = "SELECT p.id, p.kode, p.datecreated, p.status, p.metode_bayar, p.username, p.diskon, p.pajak, p.service, o.nama AS nama_outlet, u.nama AS nama_user".$dari.$kondisi
				." ORDER BY ".$urut[$kolom]." $arah, p.id DESC LIMIT $start, $length";
			$stmt = $pdo->prepare($sql);
			$stmt->execute(array_merge($param_dasar, $pf));
			$baris = $stmt->fetchAll();
			if($baris){
				$ids = array_map(function($r){ return (int)$r["id"]; }, $baris);
				$stmt = $pdo->prepare("SELECT id_penjualan, SUM(subtotal) FROM tb_detail_penjualan WHERE id_penjualan IN (".implode(",", array_fill(0, count($ids), "?")).") GROUP BY id_penjualan");
				$stmt->execute($ids);
				$sub = [];
				foreach($stmt->fetchAll(PDO::FETCH_NUM) as $r){
					$sub[(int)$r[0]] = $r[1];
				}
				foreach($baris as &$r){
					$r["total"] = ($sub[(int)$r["id"]] ?? 0) - $r["diskon"] + $r["pajak"] + $r["service"];
				}
				unset($r);
			}
		}
		$label = [0 => "Draft", 1 => "Lunas", 2 => "Disimpan"];
		$data = [];
		foreach($baris as $r){
			$data[] = [
				'id' => (int)$r["id"],
				'kode' => $r["kode"],
				'tanggal' => substr((string)$r["datecreated"], 0, 16),
				'total' => $r["total"] + 0,
				'outlet' => $r["nama_outlet"],
				'pegawai' => $r["nama_user"] !== null && $r["nama_user"] !== "" ? $r["nama_user"] : $r["username"],
				'bayar' => $r["metode_bayar"],
				'status' => (int)$r["status"],
				'status_teks' => $label[(int)$r["status"]] ?? "-",
			];
		}
		keluar(['draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => (int)$tersaring, 'jumlah_terfilter' => $jumlah_terfilter + 0, 'data' => $data]);
	}

	// ===================== daftar sesi =====================
	$where = ["s.status IN (0,1)"];
	$param = [];
	if(!$admin){
		$where[] = "s.id_mitra = ?";
		$param[] = $id_mitra;
	}
	$scope = " WHERE ".implode(" AND ", $where);
	$dari = " FROM tb_sesi s LEFT JOIN tb_mitra m ON m.id = s.id_mitra LEFT JOIN tb_user u ON u.username = s.username";

	if($aksi === "filter"){
		keluar(['status' => [['0', 'Aktif'], ['1', 'Tutup']]]);
	}

	$urut = [1 => "s.kode", 2 => "m.nama", 3 => "COALESCE(u.nama, s.username)", 4 => "s.datestart", 5 => "s.dateend", 6 => "jml", 7 => "s.status"];
	list($start, $length, $kolom, $arah) = paging($urut, 4, "DESC");
	$draw = (int)($_GET["draw"] ?? 0);

	$filter = [];
	$pf = [];
	$cari = trim((string)($_GET["search"]["value"] ?? ""));
	if($cari !== ""){
		$like = like_aman($cari);
		$filter[] = "(s.kode LIKE ? OR m.nama LIKE ? OR u.nama LIKE ? OR s.username LIKE ? OR s.datestart LIKE ? OR s.dateend LIKE ? OR (CASE s.status WHEN 0 THEN 'Aktif' ELSE 'Tutup' END) LIKE ?)";
		array_push($pf, $like, $like, $like, $like, $like, $like, $like);
	}
	if(isset($_GET["status"]) && in_array((string)$_GET["status"], ["0", "1"], true)){
		$filter[] = "s.status = ?";
		$pf[] = (int)$_GET["status"];
	}
	$kondisi = $scope.($filter ? " AND ".implode(" AND ", $filter) : "");

	$stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_sesi s".$scope);
	$stmt->execute($param);
	$total = (int)$stmt->fetchColumn();
	if($filter){
		$stmt = $pdo->prepare("SELECT COUNT(*)".$dari.$kondisi);
		$stmt->execute(array_merge($param, $pf));
		$tersaring = (int)$stmt->fetchColumn();
	}else{
		$tersaring = $total;
	}

	$kolom_sesi = "s.id, s.kode, s.datestart, s.dateend, s.status, s.username, m.nama AS nama_mitra, u.nama AS nama_kasir, TIMESTAMPDIFF(MINUTE, s.datestart, NOW()) AS berjalan_menit";
	if($kolom === 6){
		$sql = "SELECT $kolom_sesi, COALESCE(h.jml, 0) AS jml".$dari
			." LEFT JOIN (SELECT id_sesi, COUNT(*) AS jml FROM tb_penjualan GROUP BY id_sesi) h ON h.id_sesi = s.id".$kondisi
			." ORDER BY jml $arah, s.id DESC LIMIT $start, $length";
		$stmt = $pdo->prepare($sql);
		$stmt->execute(array_merge($param, $pf));
		$baris = $stmt->fetchAll();
	}else{
		$sql = "SELECT $kolom_sesi".$dari.$kondisi." ORDER BY ".$urut[$kolom]." $arah, s.id DESC LIMIT $start, $length";
		$stmt = $pdo->prepare($sql);
		$stmt->execute(array_merge($param, $pf));
		$baris = $stmt->fetchAll();
		if($baris){
			$ids = array_map(function($r){ return (int)$r["id"]; }, $baris);
			$stmt = $pdo->prepare("SELECT id_sesi, COUNT(*) FROM tb_penjualan WHERE id_sesi IN (".implode(",", array_fill(0, count($ids), "?")).") GROUP BY id_sesi");
			$stmt->execute($ids);
			$jml = [];
			foreach($stmt->fetchAll(PDO::FETCH_NUM) as $r){
				$jml[(int)$r[0]] = (int)$r[1];
			}
			foreach($baris as &$r){
				$r["jml"] = $jml[(int)$r["id"]] ?? 0;
			}
			unset($r);
		}
	}
	$data = [];
	foreach($baris as $r){
		// sesi aktif: lama berjalan dan peringatan sebelum ditutup otomatis (batas durasi)
		$batas = ((int)$r["status"] === 0) ? info_batas_sesi($r["berjalan_menit"]) : null;
		$data[] = [
			'berjalan_menit' => $batas ? $batas['berjalan_menit'] : null,
			'sisa_menit' => $batas ? $batas['sisa_menit'] : null,
			'peringatan' => $batas ? $batas['peringatan'] : false,
			'id' => (int)$r["id"],
			'kode' => $r["kode"],
			'mitra' => $r["nama_mitra"],
			'kasir' => $r["nama_kasir"] !== null && $r["nama_kasir"] !== "" ? $r["nama_kasir"] : $r["username"],
			'datestart' => $r["datestart"],
			'dateend' => $r["dateend"],
			'jml_transaksi' => (int)$r["jml"],
			'status' => (int)$r["status"],
			'status_teks' => ((int)$r["status"] === 0) ? "Aktif" : "Tutup",
		];
	}
	keluar(['draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $tersaring, 'data' => $data]);
}catch(Throwable $e){
	error_log("data_sesi: ".$e->getMessage());
	keluar(['error' => 'Gagal memuat data sesi.'], 500);
}
