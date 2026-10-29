<?php
include_once("../config/configuration.php");
class Kategori{
	public function get_kategori($id_mitra,$page){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 
		$qry="SELECT*from tb_kategori where id_mitra=? order by tb_kategori.nama asc ";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra ]);
		 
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