<?php
include_once("../config/configuration.php");
class Sesi{
	public function add_sesi2($id_mitra,$username,$datestart,$id_shift){	 
		global $pdo;
		$kode="SESI/".$id_mitra.'/000001';
		$qry="SELECT*from tb_sesi where username=? and id_mitra=? order by datecreated desc limit 1 ";
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$username,$id_mitra]);
		if($row = $stmt->fetch()){
			$no = $row['id']+1;
				$nums_no=strlen($no);
				if($nums_no=='1'){
					$dNo='00000';
				}else if($nums_no=='2'){
					$dNo='0000';
				}else if($nums_no=='3'){
					$dNo='000';
				}else if($nums_no=='4'){
					$dNo='00';
				}else if($nums_no=='5'){
					$dNo='0';
				}else{
					$dNo='';
				}
				$kode="SESI/".$id_mitra.'/'.$dNo.$no;
		}		
		$qry="insert into tb_sesi set id_mitra=?,username=?,datestart=?,kode=?,id_shift=?";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$id_mitra,$username,$datestart,$kode,$id_shift])){
			$qry="SELECT*from tb_sesi where id_mitra=? and username=? order by datecreated desc limit 1 ";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$id_mitra,$username]);
			if($row = $stmt->fetch()){
				$data[]=$row;
			}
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
	public function add_sesi($id_mitra,$username,$datestart){	 
		global $pdo;
		$qry="SELECT*from tb_sesi where username=? and id_mitra=? order by datecreated desc limit 1 ";
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$username,$id_mitra]);
		if($row = $stmt->fetch()){
			$no = $row['id']+1;
				$nums_no=strlen($no);
				if($nums_no=='1'){
					$dNo='00000';
				}else if($nums_no=='2'){
					$dNo='0000';
				}else if($nums_no=='3'){
					$dNo='000';
				}else if($nums_no=='4'){
					$dNo='00';
				}else if($nums_no=='5'){
					$dNo='0';
				}else{
					$dNo='';
				}
				$kode="SESI/".$id_mitra.'/'.$dNo.$no;
		}		
		$qry="insert into tb_sesi set id_mitra=?,username=?,datestart=?,kode=? ";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$id_mitra,$username,$datestart,$kode])){
			$qry="SELECT*from tb_sesi where id_mitra=? and username=? order by datecreated desc limit 1 ";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$id_mitra,$username]);
			if($row = $stmt->fetch()){
				$data[]=$row;
			}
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
	public function get_sesi($id_mitra){	 
		global $pdo;
		$data=array();
		$qry="SELECT*from tb_sesi where id_mitra=? and status=0 order by datecreated desc limit 1 ";
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$id_mitra])){
			if($row = $stmt->fetch()){
				$data[]=$row;
			}
		 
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
	public function close_sesi($id_sesi,$dateend){	 
		global $pdo; 	 
		$qry="update tb_sesi set dateend=?,status=1 where id=?";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$dateend,$id_sesi])){
			 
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