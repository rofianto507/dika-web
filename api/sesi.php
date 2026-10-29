<?php
require_once "model/sesi.php";
$obj = new Sesi();
$request_method=$_SERVER["REQUEST_METHOD"];
 
if ($request_method=="POST") {
	  
	 if(!empty($_GET["tipe"])){
		$tipe=$_GET["tipe"]; 
		if($tipe=="close"){ 
			$dateend=$_POST["dateend"]; 
			$id_sesi=$_POST["id_sesi"]; 
			$obj->close_sesi($id_sesi,$dateend);
		}else if($tipe=="get_by_mitra"){
			$id_mitra=$_POST["id_mitra"];
			$obj->get_sesi($id_mitra);
			 
		}else if($tipe=="add"){ 
			$id_shift=$_POST["id_shift"];
			$username=$_POST["username"];
			$id_mitra=$_POST["id_mitra"];
			$datestart=$_POST["datestart"];
			
			$obj->add_sesi2($id_mitra,$username,$datestart,$id_shift); 
		} 	 
	 }else{
		 
		$username=$_POST["username"];
		$id_mitra=$_POST["id_mitra"];
		$datestart=$_POST["datestart"];
		
		$obj->add_sesi($id_mitra,$username,$datestart); 
	 }					 			
}else if($request_method=="GET"){
	header("HTTP/1.0 405 Method Not Allowed");
	
	
}else{
	
}




?>