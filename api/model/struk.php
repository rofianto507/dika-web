<?php
include_once("../config/configuration.php");
class Struk{
	public function get_struk($id_mitra){
		 
		global $pdo; 
	 
		$qry="SELECT*from tb_struk where id_mitra in(0,?) and status=0 order by id asc ";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra]);
		 
		while($row = $stmt->fetch()){
			$data[]=$row;
		}
		$response=array(
							'status' => 1,
							'message' =>'Sukses',
						 
							'data' => $data
						);
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	 

	 
}

 ?>