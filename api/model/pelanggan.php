<?php
include_once("../config/configuration.php");
class Pelanggan{
	public function get_pelanggan($id_mitra,$page){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT*from tb_pelanggan where id_mitra in(0,?) and status=0 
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
							'page' => $page,
							'start' => $start,
							'limit' => $limit,
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function cari_pelanggan($cari,$id_mitra,$page){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT*from tb_pelanggan where id_mitra in(0,?) and status=0 and (tb_pelanggan.nama like '%$cari%' or tb_pelanggan.hp like '%$cari%' or tb_pelanggan.alamat like '%$cari%')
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
							'page' => $page,
							'start' => $start,
							'limit' => $limit,
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	 

	 
}

 ?>