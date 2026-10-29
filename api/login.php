<?php
require_once "model/user.php";
$user = new User();
$request_method=$_SERVER["REQUEST_METHOD"];
 
if ($request_method=="POST") {
	 
		$username=$_POST["username"];
		$password=$_POST["password"];
		$tipe=$_GET["tipe"];
			if($tipe=="mitra"){
				$user->get_mitra($username,$password);
			}else if($tipe=="kasir"){
				$user->get_kasir($username,$password);
			}else{
				header("HTTP/1.0 405 Method Not Allowed");
			}
	
			
}else if($request_method=="GET"){
	header("HTTP/1.0 405 Method Not Allowed");
}else{
	
}




?>