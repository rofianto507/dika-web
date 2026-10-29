<?php
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
if($_SESSION["user"]!="" && $_SESSION["pass"]!="" && $_GET["nmr"]){
	$nmr=$_GET["nmr"];
	wajib_aksi_sah($pdo,"tb_stok_adj",$nmr);
	$id_mitra=$_GET["id_mitra"];
	$id_outlet=$_GET["id_outlet"];
	$id_produk=$_GET["id_produk"];
	$theoretical_qty=$_GET["theoretical_qty"];
	$real_qty=$_GET["real_qty"];
	$selisih=$real_qty-$theoretical_qty;
	if($selisih<0){
		$tipe="DEDUCTION";
	}else{
		$tipe="ADDITION";
	}																
	$catatan=$tipe." dari stok : ".$theoretical_qty." ke stok : ".$real_qty; 
 
		$qry = "update tb_stok_adj set status=1 WHERE id=?";
		$stmt = $pdo->prepare($qry);	 	 
		if($stmt->execute([$nmr])){
			$qry2 = "insert into tb_stok set tipe=?,stok=?,id_mitra=?,id_outlet=?,id_produk=?,catatan=?,ref=?";
			$stmt2 = $pdo->prepare($qry2);	
			if($stmt2->execute([$tipe,abs($selisih),$id_mitra,$id_outlet,$id_produk,$catatan,$nmr])){ 
				echo "<meta http-equiv='refresh' content='0; url=penyesuaian-stok'>";
			}
		}else{
		echo "<center><div class='alert alert-warning alert-dismissable'>
                  <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<b>Data yang dihapus tidak ada!!</b>  
			</div><center>";
	}
}else{ 
echo "<center><div class='alert alert-warning alert-dismissable'>
                  <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
					<b>Session telah habis. Silakan login kembali untuk melakukan hapus data.</b>
			</div><center>";
header("Location:../");
}
?>