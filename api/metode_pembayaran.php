<?php
require_once "model/metode_pembayaran.php";
$obj = new MetodePembayaran();
$request_method=$_SERVER["REQUEST_METHOD"];
switch ($request_method) {
	case 'POST':
	 
			if(!empty($_POST["id_mitra"])){
				$id_mitra=intval($_POST["id_mitra"]);
				$obj->get_metode_pembayaran($id_mitra);				 
			}		
			break;
	default:
			header("HTTP/1.0 405 Method Not Allowed");
			break;
}




?>