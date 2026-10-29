<?php
include_once("../config/configuration.php");
class Report{
	public function get_report($id_outlet,$tanggal){	 
		global $pdo;
		$qry="SELECT 
SUM(tb_penjualan.`diskon`) AS diskon,
SUM(tb_penjualan.`pajak`) AS pajak,
SUM(tb_penjualan.`service`) AS service   
FROM tb_penjualan 
        WHERE tb_penjualan.`status`=1 AND tb_penjualan.`id_outlet`=? and tb_penjualan.datecreated like '$tanggal%'";
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_outlet]);
		 $row = $stmt->fetch();
		 $diskon=$row['diskon'];
		 $pajak=$row['pajak'];
		 $service=$row['service'];
		 
		$qry="SELECT  
    SUM((tb_produk.`harga_modal`*tb_detail_penjualan.`qty`)) AS total_modal
    ,SUM(tb_detail_penjualan.`subtotal`) AS total_subtotal
	,COUNT(tb_detail_penjualan.`qty`) AS produk_terjual
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_penjualan` 
        ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`)
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
        WHERE tb_penjualan.`status`=1 AND tb_penjualan.`id_outlet`=? and tb_penjualan.datecreated like '$tanggal%'";
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_outlet]);
		 $row = $stmt->fetch();
			
		if($row['total_subtotal']!=null){
			$produk_terjual=$row['produk_terjual'];
			$total_modal=$row['total_modal'];
			$total_penjualan=$row['total_subtotal']-$diskon+$pajak+$service;
			$total_keuntungan=$total_penjualan-$total_modal;	
		}else{
			$produk_terjual=0;
			$total_modal=0;
			$total_penjualan=0;
			$total_keuntungan=0;
		}			
		$qry = "SELECT count(*) as ttl from tb_penjualan where tb_penjualan.`status`=1 AND tb_penjualan.`id_outlet`=? and tb_penjualan.datecreated like '$tanggal%'";
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_outlet]);
		 
		$row = $stmt->fetch();
		if($row['ttl']!=null){
			$total_transaksi=$row['ttl'];
		}else{
			$total_transaksi=0;
		}
		$data=array(
				'produk_terjual' => $produk_terjual,
				'total_keuntungan' => $total_keuntungan,
				'total_penjualan' => $total_penjualan,
				'total_transaksi' => $total_transaksi
					);
		 
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'data' => $data							
						);
		 
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function get_report_kategori($id_mitra,$id_outlet,$tanggal){	 
		global $pdo;
		$data=array();
 
		
		$qry="SELECT  
    `tb_kategori`.`nama` AS nama_kategori
    ,tb_kategori.id AS id_kategori
     ,SUM(tb_detail_penjualan.`qty`) AS ttl 
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_penjualan` 
        ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`)
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
        WHERE tb_penjualan.`datecreated` LIKE '$tanggal%' AND tb_penjualan.`id_mitra`=? AND tb_penjualan.`id_outlet`=? AND tb_penjualan.status=1
        GROUP BY tb_produk.`id_kategori`
        ORDER BY ttl DESC
		";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$id_mitra,$id_outlet]);
			foreach ($stmt as $row){
				$id_kategori=$row['id_kategori'];
				$nama_kategori=$row['nama_kategori'];
				$ttl=$row['ttl'];
				 
				 $detail=array();
				  
		$qrydetail="SELECT
   `tb_produk`.`nama` AS nama_produk
  ,SUM(tb_detail_penjualan.`qty`) AS jml
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_penjualan` 
        ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`)
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
        WHERE tb_penjualan.`datecreated` LIKE '$tanggal%' AND tb_penjualan.`id_mitra`=? AND tb_penjualan.`id_outlet`=? AND tb_produk.`id_kategori`=? AND tb_penjualan.status=1
        GROUP BY tb_detail_penjualan.`id_produk`
        ORDER BY tb_kategori.nama, jml DESC";
		  
				 $stmt = $pdo->prepare($qrydetail);
				 $stmt->execute([$id_mitra,$id_outlet,$id_kategori]);
				 while($row2 = $stmt->fetch()){
					  array_push($detail,$row2);
				 }
				  array_push($data,array(
							'id_kategori' => $id_kategori,
							'nama_kategori' => $nama_kategori,
							'ttl' => $ttl,	
							'detail' => $detail								
						));
				
				 
			}
		 
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'tanggal' =>$tanggal,
							'data' => $data							
						);
		 
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function get_report_value($id_mitra,$id_outlet,$tanggal){	 
		global $pdo;
		$data=array();
		//category
		$title="Sales by Category";
		$detail=array();		  
		$qrydetail="SELECT
   `tb_kategori`.`nama` AS label
  ,(SUM(tb_detail_penjualan.`qty`*tb_detail_penjualan.`harga`)+SUM(tb_penjualan.pajak)+SUM(tb_penjualan.service)-SUM(tb_penjualan.diskon))  AS ttl
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_penjualan` 
        ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`)
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
        WHERE tb_penjualan.`datecreated` LIKE '$tanggal%' AND tb_penjualan.`id_mitra`=? AND tb_penjualan.`id_outlet`=? AND tb_penjualan.status=1
        GROUP BY tb_produk.`id_kategori`
        ORDER BY tb_kategori.nama, ttl DESC";
		  
				 $stmt = $pdo->prepare($qrydetail);
				 $stmt->execute([$id_mitra,$id_outlet]);
				 while($row2 = $stmt->fetch()){
					  array_push($detail,$row2);
				 }
				  array_push($data,array(
							'title' => $title,
							'detail' => $detail								
						));
						//promo
		$title="Sales by Promo";
		$detail=array();		  
		$qrydetail="SELECT
   `tb_produk`.`is_promo` AS label
  ,(SUM(tb_detail_penjualan.`qty`*tb_detail_penjualan.`harga`)+SUM(tb_penjualan.pajak)+SUM(tb_penjualan.service)-SUM(tb_penjualan.diskon)) AS ttl
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_penjualan` 
        ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`)
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
        WHERE tb_penjualan.`datecreated` LIKE '$tanggal%' AND tb_penjualan.`id_mitra`=? AND tb_penjualan.`id_outlet`=? AND tb_penjualan.status=1
        GROUP BY tb_produk.`is_promo`
        ORDER BY tb_produk.`is_promo`, ttl DESC";
		  
				 $stmt = $pdo->prepare($qrydetail);
				 $stmt->execute([$id_mitra,$id_outlet]);
				 while($row2 = $stmt->fetch()){
					 if($row2["label"]=='0'){
						 $label="NO PROMO";
					 }else{
						 $label="PROMO";
					 }
					  array_push($detail,array(
							'label' => $label,
							'ttl' => $row2["ttl"]								
						));
				 }
				  array_push($data,array(
							'title' => $title,
							'detail' => $detail								
						));		
	//metode bayar
$title="Payment Type Summary";
		$detail=array();		  
		$qrydetail="SELECT
   tb_penjualan.`metode_bayar` AS label
  ,(SUM(tb_detail_penjualan.`qty`*tb_detail_penjualan.`harga`)+SUM(tb_penjualan.pajak)+SUM(tb_penjualan.service)-SUM(tb_penjualan.diskon)) AS ttl
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_penjualan` 
        ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`)
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
        WHERE tb_penjualan.`datecreated` LIKE '$tanggal%' AND tb_penjualan.`id_mitra`=? AND tb_penjualan.`id_outlet`=?  AND tb_penjualan.status=1
        GROUP BY tb_penjualan.`metode_bayar`
        ORDER BY tb_penjualan.`metode_bayar`, ttl DESC";
		  
				 $stmt = $pdo->prepare($qrydetail);
				 $stmt->execute([$id_mitra,$id_outlet]);
				 while($row2 = $stmt->fetch()){
					  array_push($detail,$row2);
				 }
				  array_push($data,array(
							'title' => $title,
							'detail' => $detail								
						));	
		 
		 
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'tanggal' =>$tanggal,
							'data' => $data							
						);
		 
		header('Content-Type: application/json');
		echo json_encode($response);
	} 
}

 ?>