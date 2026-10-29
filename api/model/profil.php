<?php
include_once("../config/configuration.php");
class Profil{
	public function get_profil($id_mitra,$id_outlet){
	 
		global $pdo; 
		global $path; 
		$qry="SELECT
    `tb_outlet`.`id` AS id_outlet
    , `tb_outlet`.`nama` AS nama_outlet
    , `tb_outlet`.`alamat` AS alamat_outlet
    , `tb_outlet`.`pajak`
    , `tb_outlet`.`service`
    ,tb_mitra.id AS id_mitra
    , `tb_mitra`.`kode` AS kode_mitra
    , `tb_mitra`.`nama` AS nama_mitra
    , `tb_mitra`.`logo`
    , `tb_mitra`.`deskripsi`
FROM
    `pato_db`.`tb_outlet`
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_outlet`.`id_mitra` = `tb_mitra`.`id`) where tb_outlet.id_mitra =? and tb_outlet.id=? and tb_outlet.status=0 ";
		 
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