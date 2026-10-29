<?php
include_once("../config/configuration.php");
class Table{
	public function get_table($id_mitra,$id_outlet){
	 
		global $pdo; 
		global $path; 
		$qry="SELECT*from tb_table where id_mitra =? and id_outlet=? and status=0 ";
		 
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$id_outlet]);
		 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function cari_table($cari,$id_mitra,$id_outlet){
		global $pdo; 
		global $path; 
		$qry="SELECT*from tb_table where id_mitra =? and id_outlet=? and status=0 and (tb_table.nama like '%$cari%') ";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$id_outlet]);
		 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
						 
							'path' => $path,
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	 

	 
}

 ?>