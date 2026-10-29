<?php
require_once "model/detail_penjualan.php";
$obj = new DetailPenjualan();
$request_method=$_SERVER["REQUEST_METHOD"];
 
if ($request_method=="POST") {
	$tipe=$_GET["tipe"];
	if($tipe=="add"){
		$id_penjualan=$_POST["id_penjualan"];
		$id_produk=$_POST["id_produk"];
		$harga=$_POST["harga"];
		$qty=$_POST["qty"];
		$subtotal=$_POST["subtotal"];
		$catatan=$_POST["catatan"]; 
		$obj->add_detail_penjualan($id_penjualan,$id_produk,$harga,$qty,$subtotal,$catatan); 
	}else if($tipe=="get"){
		$id_penjualan=$_POST["id_penjualan"];
		$obj->get_detail_penjualan($id_penjualan); 
	}else if($tipe=="update"){
		$id_penjualan=$_POST["id_penjualan"];
		$id_produk=$_POST["id_produk"];
		$harga=$_POST["harga"];
		$qty=$_POST["qty"];
		$subtotal=$_POST["subtotal"];
		$catatan=$_POST["catatan"]; 
		if($qty==0){
			$obj->delete_detail_penjualan($id_penjualan,$id_produk); 
		}else{
			$obj->update_detail_penjualan($id_penjualan,$id_produk,$harga,$qty,$subtotal,$catatan); 
		}
	}else if($tipe=="get-produk"){
		$id_penjualan=$_POST["id_penjualan"];
		$id_produk=$_POST["id_produk"];
		$obj->get_detail_penjualan_produk($id_penjualan,$id_produk); 
	}
}else if($request_method=="GET"){
	header("HTTP/1.0 405 Method Not Allowed");
}else{
	
}




?>