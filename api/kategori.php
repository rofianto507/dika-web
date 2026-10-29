<?php
require_once "model/kategori.php";
$obj = new Kategori();
$request_method=$_SERVER["REQUEST_METHOD"];
switch ($request_method) {
	case 'GET':
		$page=intval($_GET["page"]);
			if(!empty($_GET["id_mitra"])){
				$id_mitra=intval($_GET["id_mitra"]);
				$obj->get_kategori($id_mitra,$page);				 
			}		
			break;
	default:
			header("HTTP/1.0 405 Method Not Allowed");
			break;
}




?>