<?php
require_once "model/report.php";
$obj = new Report();
$request_method=$_SERVER["REQUEST_METHOD"];
 
if ($request_method=="POST") {
	$tipe=$_GET["tipe"];
	 
	if(!empty($_GET["tipe"])){
		if($tipe=="kategori"){ 	
			 $tanggal=$_POST["tanggal"]; 
			 $id_outlet=$_POST["id_outlet"];
			 $id_mitra=$_POST["id_mitra"];
			 $obj->get_report_kategori($id_mitra,$id_outlet,$tanggal);
		}else if($tipe=="value"){ 	
			 $tanggal=$_POST["tanggal"]; 
			 $id_outlet=$_POST["id_outlet"];
			 $id_mitra=$_POST["id_mitra"];
			 $obj->get_report_value($id_mitra,$id_outlet,$tanggal);
		} 		
	}else{
	  $tanggal=$_POST["tanggal"]; 
	  $id_outlet=$_POST["id_outlet"]; 
	  $obj->get_report($id_outlet,$tanggal);
	}	 	 
 				 			
}else if($request_method=="GET"){
	header("HTTP/1.0 405 Method Not Allowed");
	
	
}else{
	
}




?>