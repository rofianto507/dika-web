<?php
include_once("../config/configuration.php");
include_once("../config/auth.php");
class User{
	// Ambil user berdasarkan username lalu cocokkan password di PHP (mendukung hash MD5 lama)
	private function cocokkan($stmt,$password){
		global $pdo;
		while($row = $stmt->fetch()){
			if(verify_password($password, $row["password"], $perlu_rehash)){
				if($perlu_rehash){
					rehash_password($pdo, $row["id"], $password);
				}
				return $row;
			}
		}
		return false;
	}
	public function get_mitra($username,$password){
		global $pdo;
		global $path;
		$qry="SELECT
    `tb_user`.*
    , `tb_mitra`.`nama` AS nama_mitra
    , `tb_mitra`.`kode`
    , `tb_mitra`.`logo`
    , `tb_mitra`.`alamat`
    , `tb_mitra`.`deskripsi`
    , `tb_mitra`.`latitude`
    , `tb_mitra`.`longitude`
    , `tb_mitra`.`id` AS id_mitra
	,tb_mitra.pajak
	,tb_mitra.service
FROM
    `pato_db`.`tb_user`
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_user`.`username` = `tb_mitra`.`username`)
        WHERE tb_user.`username`=?";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$username]);

		if($row = $this->cocokkan($stmt,$password)){
			$data[]=$row;
			$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'path'=>$path,
							'data' => $data
						);
		}else{
			$response=array(
							'status' => 0,
							'message' =>'Gagal. Username atau Password tidak cocok' ,
							'data' => $data
						);
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function get_kasir($username,$password){
		global $pdo;
		global $path;
		$qry="SELECT
    `tb_user`.*
    , `tb_petugas`.`id_mitra`
	,tb_petugas.id_outlet
    , `tb_mitra`.`nama` AS `nama_mitra`
    , `tb_mitra`.`kode`
    , `tb_mitra`.`logo`
    , `tb_mitra`.`deskripsi`
    , `tb_mitra`.`latitude`
    , `tb_mitra`.`longitude`
	,tb_outlet.nama as nama_outlet
	,tb_outlet.alamat as alamat
		,tb_outlet.pajak
	,tb_outlet.service
FROM
    `pato_db`.`tb_user`
    INNER JOIN `pato_db`.`tb_petugas` 
        ON (`tb_user`.`username` = `tb_petugas`.`username`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_petugas`.`id_mitra` = `tb_mitra`.`id`)
	INNER JOIN `pato_db`.`tb_outlet` 
        ON (`tb_petugas`.`id_outlet` = `tb_outlet`.`id`)
        WHERE tb_user.`username`=?";
		$data=array();
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$username]);

		if($row = $this->cocokkan($stmt,$password)){
			$data[]=$row;
			$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'path'=>$path,
							'data' => $data
						);
		}else{
			$response=array(
							'status' => 0,
							'message' =>'Gagal. Username atau Password tidak cocok' ,
							'data' => $data
						);
		}
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	 

	 
}

 ?>