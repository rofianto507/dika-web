<?php
require_once "model/profil.php";
$obj = new Profil();
$request_method=$_SERVER["REQUEST_METHOD"];
switch ($request_method) {
 
	case 'POST':
		$tipe=$_GET["tipe"];
		$id_mitra=intval($_POST["id_mitra"]);
		$id_outlet=intval($_POST["id_outlet"]);
		 
		if($tipe=="get"){
		 
			$obj->get_profil($id_mitra,$id_outlet);
		} 
		break;
	default:
			header("HTTP/1.0 405 Method Not Allowed");
			break;
}




?>