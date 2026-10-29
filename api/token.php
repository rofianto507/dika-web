<?php
require_once "model/token.php";
$obj = new Token();
$request_method=$_SERVER["REQUEST_METHOD"];
 
if ($request_method=="POST") {
	 if(!empty($_GET["delete"])){
		$token=$_POST["token"];		 
		$obj->delete_token($token);
	 }else{
		$username=$_POST["username"];
		$nama=$_POST["nama"];
		$token=$_POST["token"];
		$akses=$_POST["akses"];
		$obj->add_token($username,$nama,$akses,$token); 
	 }
			 			
}else if($request_method=="GET"){
	header("HTTP/1.0 405 Method Not Allowed");
}else{
	
}




?>