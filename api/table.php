<?php
require_once "model/table.php";
$obj = new Table();
$request_method=$_SERVER["REQUEST_METHOD"];
switch ($request_method) {
 
	case 'POST':
		$tipe=$_GET["tipe"];
		$id_mitra=intval($_POST["id_mitra"]);
		$id_outlet=intval($_POST["id_outlet"]);
		 
		if($tipe=="get"){
			$obj->get_table($id_mitra,$id_outlet);
		}else if($tipe=="cari"){
			$cari=$_POST["cari"];
			$obj->cari_table($cari,$id_mitra,$id_outlet);
		}
		break;
	default:
			header("HTTP/1.0 405 Method Not Allowed");
			break;
}




?>