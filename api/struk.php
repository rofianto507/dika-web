<?php
require_once "model/struk.php";
$obj = new Struk();
$request_method=$_SERVER["REQUEST_METHOD"];
switch ($request_method) {
	case 'POST':
	 
			if(!empty($_POST["id_mitra"])){
				$id_mitra=intval($_POST["id_mitra"]);
				$obj->get_struk($id_mitra);				 
			}		
			break;
	default:
			header("HTTP/1.0 405 Method Not Allowed");
			break;
}




?>