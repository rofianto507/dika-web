<?php
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
if($_SESSION["user"]!="" && $_SESSION["pass"]!="" && $_GET["nmr"]){
	$nmr=$_GET["nmr"];
	wajib_aksi_sah($pdo,"tb_stok_adj",$nmr);
 
		$qry = "DELETE FROM tb_stok WHERE ref=?";
		$stmt = $pdo->prepare($qry);	 	 
		if($stmt->execute([$nmr])){
			$qry = "update tb_stok_adj set status=0 WHERE id=?";
			$stmt = $pdo->prepare($qry);	
			if($stmt->execute([$nmr])){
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