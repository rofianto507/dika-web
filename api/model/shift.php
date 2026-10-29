<?php
include_once("../config/configuration.php");
class Shift{
	public function get_shift($id_mitra,$id_outlet){
	 
		global $pdo; 
		global $path; 
		$qry="SELECT*from tb_shift where id_mitra =? and id_outlet=? and status=0 ";
		 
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
	public function cari_shift($cari,$id_mitra,$id_outlet){
		global $pdo; 
		global $path; 
		$qry="SELECT*from tb_shift where id_mitra =? and id_outlet=? and status=0 and (tb_shift.nama like '%$cari%' or tb_shift.keterangan like '%$cari%') ";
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