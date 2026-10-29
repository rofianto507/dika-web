<?php
require_once "model/penjualan.php";
$obj = new Penjualan();
$request_method=$_SERVER["REQUEST_METHOD"];
 
if ($request_method=="POST") {
	$tipe=$_GET["tipe"];
	if($tipe=="add"){ 
		$username=$_POST["username"];
		$id_mitra=$_POST["id_mitra"];
		$id_outlet=$_POST["id_outlet"];
		$id_sesi=$_POST["id_sesi"];
		$id_pelanggan=$_POST["id_pelanggan"];
		 
		$obj->add_penjualan($username,$id_mitra,$id_outlet,$id_sesi,$id_pelanggan); 
	}else if($tipe=="simpan2"){
		$id_penjualan=$_POST["id_penjualan"];
		$catatan=$_POST["catatan"]; 
		$dp=$_POST["dp"];
		$table=$_POST["table"];
		$cover=$_POST["cover"];
		$metode_bayar_dp=$_POST["metode_bayar_dp"]; 
		$obj->simpan_penjualan2($catatan,$id_penjualan,$dp,$metode_bayar_dp,$table,$cover); 
	}else if($tipe=="simpan"){
		$id_penjualan=$_POST["id_penjualan"];
		$catatan=$_POST["catatan"]; 
		$dp=$_POST["dp"];
 
		$metode_bayar_dp=$_POST["metode_bayar_dp"]; 
		$obj->simpan_penjualan($catatan,$id_penjualan,$dp,$metode_bayar_dp); 
	}else if($tipe=="draft"){
		$tanggal=$_POST["tanggal"];
		$id_mitra=$_POST["id_mitra"];
		$id_outlet=$_POST["id_outlet"];
		$page=$_GET["page"]; 
		$obj->penjualan_draft($id_mitra,$id_outlet,$tanggal,$page); 
	}else if($tipe=="riwayat"){
		$tanggal=$_POST["tanggal"];
		$id_mitra=$_POST["id_mitra"];
		$id_outlet=$_POST["id_outlet"];
		$page=$_GET["page"]; 
		$obj->riwayat_penjualan($id_mitra,$id_outlet,$tanggal,$page); 
	}else if($tipe=="cari"){
		$cari=$_POST["cari"];
		$id_mitra=$_POST["id_mitra"];
		$id_outlet=$_POST["id_outlet"];
		$page=$_GET["page"]; 
		$obj->cari_penjualan($id_mitra,$id_outlet,$cari,$page); 
	}else if($tipe=="bayar2"){
		$id_penjualan=$_POST["id_penjualan"];
		$id_pelanggan=$_POST["id_pelanggan"];
		$catatan=$_POST["catatan"];
		$diskon=$_POST["diskon"];
		$pajak=$_POST["pajak"];
		$service=$_POST["service"];
		$diterima=$_POST["diterima"];
		$kembalian=$_POST["kembalian"]; 
		$metode_bayar=$_POST["metode_bayar"]; 
		$table=$_POST["table"];
		$cover=$_POST["cover"];
		$obj->bayar_penjualan2($catatan,$diskon,$pajak,$service,$diterima,$kembalian,$id_penjualan,$metode_bayar,$id_pelanggan,$table,$cover); 
	}else if($tipe=="bayar"){
		$id_penjualan=$_POST["id_penjualan"];
		$id_pelanggan=$_POST["id_pelanggan"];
		$catatan=$_POST["catatan"];
		$diskon=$_POST["diskon"];
		$pajak=$_POST["pajak"];
		$service=$_POST["service"];
		$diterima=$_POST["diterima"];
		$kembalian=$_POST["kembalian"]; 
		$metode_bayar=$_POST["metode_bayar"]; 
		 
		$obj->bayar_penjualan($catatan,$diskon,$pajak,$service,$diterima,$kembalian,$id_penjualan,$metode_bayar,$id_pelanggan); 
	}
	 					 			
}else if($request_method=="GET"){
	header("HTTP/1.0 405 Method Not Allowed");
}else{
	
}




?>