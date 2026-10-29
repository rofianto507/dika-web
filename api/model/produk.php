<?php
include_once("../config/configuration.php");
class Produk{
	public function get_produk($id_mitra,$page){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT
    `tb_produk`.*
    , `tb_uom`.`nama` AS nama_satuan
    , `tb_kategori`.`nama` AS nama_kategori
    , `tb_mitra`.`nama` AS nama_mitra
		,(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='ADDITION')
	-(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='DEDUCTION') AS stok
FROM
    `pato_db`.`tb_produk`
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_produk`.`id_mitra` = `tb_mitra`.`id`) where tb_produk.id_mitra=? and tb_produk.status=0
		limit ?,?";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$start,$limit]);
		 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qry,
							'page' => $page,
							'start' => $start,
							'limit' => $limit,
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function cari_produk($id_mitra,$page,$cari){
		$cari="%$cari%";
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT
    `tb_produk`.*
    , `tb_uom`.`nama` AS nama_satuan
    , `tb_kategori`.`nama` AS nama_kategori
    , `tb_mitra`.`nama` AS nama_mitra
		,(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='ADDITION')
	-(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='DEDUCTION') AS stok
FROM
    `pato_db`.`tb_produk`
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_produk`.`id_mitra` = `tb_mitra`.`id`) where tb_produk.id_mitra=? and tb_produk.nama like ? and tb_produk.status=0
		limit ?,?";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$cari,$start,$limit]);
		 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qry,
							'page' => $page,
							'start' => $start,
							'limit' => $limit,
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function get_produk_kategori($id_mitra,$id_kategori,$page){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT
    `tb_produk`.*
    , `tb_uom`.`nama` AS nama_satuan
    , `tb_kategori`.`nama` AS nama_kategori
    , `tb_mitra`.`nama` AS nama_mitra
	,(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='ADDITION')
	-(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='DEDUCTION') AS stok
FROM
    `pato_db`.`tb_produk`
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_produk`.`id_mitra` = `tb_mitra`.`id`) where tb_produk.id_mitra=? and tb_produk.id_kategori=? and tb_produk.status=0
		limit ?,?
		";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$id_kategori,$start,$limit]);
	 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qry,
							'page' => $page,
							'start' => $start,
							'limit' => $limit,
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function get_produk_outlet_kategori($id_mitra,$id_outlet,$id_kategori,$page){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT
    `tb_produk`.*
    , `tb_uom`.`nama` AS nama_satuan
    , `tb_kategori`.`nama` AS nama_kategori
    , `tb_mitra`.`nama` AS nama_mitra
	,(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='ADDITION' AND tb_stok.`id_outlet`=$id_outlet)
	-(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='DEDUCTION' AND tb_stok.`id_outlet`=$id_outlet) AS stok
FROM
    `pato_db`.`tb_produk`
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_produk`.`id_mitra` = `tb_mitra`.`id`) where tb_produk.id_mitra=? and tb_produk.id_kategori=? and tb_produk.status=0
		limit ?,?
		";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$id_kategori,$start,$limit]);
	 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qry,
							'page' => $page,
							'start' => $start,
							'limit' => $limit,
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function get_produk_outlet_kategori_cari($id_mitra,$id_outlet,$id_kategori,$page,$cari){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT
    `tb_produk`.*
    , `tb_uom`.`nama` AS nama_satuan
    , `tb_kategori`.`nama` AS nama_kategori
    , `tb_mitra`.`nama` AS nama_mitra
	,(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='ADDITION' AND tb_stok.`id_outlet`=$id_outlet)
	-(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='DEDUCTION' AND tb_stok.`id_outlet`=$id_outlet) AS stok
FROM
    `pato_db`.`tb_produk`
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_produk`.`id_mitra` = `tb_mitra`.`id`) where tb_produk.id_mitra=? and tb_produk.id_kategori=? and tb_produk.status=0 
		and tb_produk.kode like '%$cari%' or tb_produk.nama like '%$cari%' or tb_produk.deskripsi like '%$cari%'
		limit ?,?
		";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$id_kategori,$start,$limit]);
	 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qry,
							'page' => $page,
							'start' => $start,
							'limit' => $limit,
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function get_produk_outlet($id_mitra,$id_outlet,$page){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT
    `tb_produk`.*
    , `tb_uom`.`nama` AS nama_satuan
    , `tb_kategori`.`nama` AS nama_kategori
    , `tb_mitra`.`nama` AS nama_mitra
	,(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='ADDITION' AND tb_stok.`id_outlet`=$id_outlet)
	-(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='DEDUCTION' AND tb_stok.`id_outlet`=$id_outlet) AS stok
FROM
    `pato_db`.`tb_produk`
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_produk`.`id_mitra` = `tb_mitra`.`id`) where tb_produk.id_mitra=? and tb_produk.status=0 
		limit ?,?
		";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$start,$limit]);
	 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qry,
							'page' => $page,
							'start' => $start,
							'limit' => $limit,
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function get_produk_outlet_cari($id_mitra,$id_outlet,$page,$cari){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT
    `tb_produk`.*
    , `tb_uom`.`nama` AS nama_satuan
    , `tb_kategori`.`nama` AS nama_kategori
    , `tb_mitra`.`nama` AS nama_mitra
	,(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='ADDITION' AND tb_stok.`id_outlet`=$id_outlet)
	-(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='DEDUCTION' AND tb_stok.`id_outlet`=$id_outlet) AS stok
FROM
    `pato_db`.`tb_produk`
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_produk`.`id_mitra` = `tb_mitra`.`id`) where tb_produk.id_mitra=? and tb_produk.nama like '%$cari%' or tb_produk.deskripsi like '%$cari%' or tb_produk.kode like '%$cari%' and tb_produk.status=0
		limit ?,?
		";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$start,$limit]);
	 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qry,
							'page' => $page,
							'start' => $start,
							'limit' => $limit,
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function get_produk_favorit($id_mitra,$id_outlet,$page,$favorit){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT
    `tb_produk`.*
    , `tb_uom`.`nama` AS nama_satuan
    , `tb_kategori`.`nama` AS nama_kategori
    , `tb_mitra`.`nama` AS nama_mitra
	,(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='ADDITION' AND tb_stok.`id_outlet`=$id_outlet)
	-(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='DEDUCTION' AND tb_stok.`id_outlet`=$id_outlet) AS stok
FROM
    `pato_db`.`tb_produk`
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_produk`.`id_mitra` = `tb_mitra`.`id`) where tb_produk.id_mitra=? and tb_produk.favorit=? and tb_produk.status=0
		limit ?,?
		";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$favorit,$start,$limit]);
	 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'page' => $page,
							'start' => $start,
							'limit' => $limit,
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function get_add_stock($id_mitra,$id_outlet,$id_produk,$qty,$catatan){
		 
		global $pdo; 
		global $path; 
		$qry="insert into tb_stok set tipe='ADDITION',stok=?,id_mitra=?,id_outlet=?,id_produk=?,catatan=?
		";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$qty,$id_mitra,$id_outlet,$id_produk,$catatan])){
			$qry="SELECT
		`tb_produk`.*
		, `tb_uom`.`nama` AS nama_satuan
		, `tb_kategori`.`nama` AS nama_kategori
		, `tb_mitra`.`nama` AS nama_mitra
		,(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='ADDITION' AND tb_stok.`id_outlet`=$id_outlet)
		-(SELECT COALESCE(SUM(tb_stok.stok),0) FROM tb_stok WHERE tb_stok.id_produk=tb_produk.id AND tb_stok.status=0 AND tb_stok.tipe='DEDUCTION' AND tb_stok.`id_outlet`=$id_outlet) AS stok
	FROM
		`pato_db`.`tb_produk`
		INNER JOIN `pato_db`.`tb_uom` 
			ON (`tb_produk`.`id_uom` = `tb_uom`.`id`)
		INNER JOIN `pato_db`.`tb_kategori` 
			ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
		INNER JOIN `pato_db`.`tb_mitra` 
			ON (`tb_produk`.`id_mitra` = `tb_mitra`.`id`) where tb_produk.id=?  
			";
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_produk]);
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses tambah stok',
							'path' => $path,
							'data' => $data
						);
		}
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	

	 
}

 ?>