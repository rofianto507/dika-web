<?php
require_once "model/pelanggan.php";
$obj = new Pelanggan();
$request_method=$_SERVER["REQUEST_METHOD"];
switch ($request_method) {
	case 'GET':
		$page=intval($_GET["page"]);
			if(!empty($_GET["id_mitra"])){
				$id_mitra=intval($_GET["id_mitra"]);
				$obj->get_pelanggan($id_mitra,$page);				 
			}		
			break;
	case 'POST':
		$tipe=$_GET["tipe"];
		$page=intval($_GET["page"]);
		$id_mitra=intval($_POST["id_mitra"]);
		if($tipe=="get"){
			$obj->get_pelanggan($id_mitra,$page);
		}else if($tipe=="cari"){
			$cari=$_POST["cari"];
			$obj->cari_pelanggan($cari,$id_mitra,$page);
		}
		break;
	default:
			header("HTTP/1.0 405 Method Not Allowed");
			break;
}




?>