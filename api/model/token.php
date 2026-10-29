<?php
include_once("../config/configuration.php");
class Token{
	public function add_token($username,$nama,$akses,$token){
		 
		global $pdo; 
		$stmt = $pdo->prepare("delete from tb_token_user where token=?");
		$stmt->execute([$token]);
		
		$qry="insert into tb_token_user set username=?,nama=?,akses=?,token=?";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$username,$nama,$akses,$token])){
			$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'data' => $data							
						);
		}else{
			$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'data' => $data
						);
		}
		 
		 
		 
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function delete_token($token){
		 
		global $pdo; 
		$stmt = $pdo->prepare("delete from tb_token_user where token=?");
		if($stmt->execute([$token])){
			$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'data' => $data							
						);
		}else{
			$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'data' => $data
						);
		}	 
		 
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	 
	 

	 
}

 ?>