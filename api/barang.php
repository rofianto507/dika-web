<?php
require_once "model/produk.php";
$obj = new Produk();
$request_method=$_SERVER["REQUEST_METHOD"];
 
if ($request_method=="POST") {
	$tipe=$_GET["tipe"];
	$page=intval($_GET["page"]);
	if($tipe=="all"){ 	
		$id_mitra=$_POST["id_mitra"];
		$id_outlet=$_POST["id_outlet"];
		if(!empty($_POST["id_kategori"])){
			$id_kategori=$_POST["id_kategori"];
			$obj->get_produk_outlet_kategori($id_mitra,$id_outlet,$id_kategori,$page);
		}else{
			$obj->get_produk_outlet($id_mitra,$id_outlet,$page);
		}
	}else if($tipe=="cari"){
		$cari=$_POST["cari"];
		$id_mitra=$_POST["id_mitra"];
		$id_outlet=$_POST["id_outlet"];
		if(!empty($_POST["id_kategori"])){
			$id_kategori=$_POST["id_kategori"];
			$obj->get_produk_outlet_kategori_cari($id_mitra,$id_outlet,$id_kategori,$page,$cari);
		}else{
			$obj->get_produk_outlet_cari($id_mitra,$id_outlet,$page,$cari);
		} 
	}else if($tipe=="favorit"){
		$favorit=1;
		$id_mitra=$_POST["id_mitra"];
		$id_outlet=$_POST["id_outlet"];
		$obj->get_produk_favorit($id_mitra,$id_outlet,$page,$favorit);
	}else if($tipe=="add-stock"){
		$id_mitra=$_POST["id_mitra"];
		$id_outlet=$_POST["id_outlet"];
		$id_produk=$_POST["id_produk"];
		$qty=$_POST["qty"];
		$catatan=$_POST["catatan"];
		$obj->get_add_stock($id_mitra,$id_outlet,$id_produk,$qty,$catatan);
	} 
	 					 			
}else if($request_method=="GET"){
	header("HTTP/1.0 405 Method Not Allowed");
}else{
	
}




?>