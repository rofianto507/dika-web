<?php
include("../config/configuration.php");
 
if (isset($_POST['id_produk'])) {
    $id_produk = $_POST["id_produk"];
	 $id_outlet = $_POST["id_outlet"];
	if($id_outlet==""){
		echo "0";
	}else{
	  $qry="SELECT(SELECT COALESCE(SUM(tb_stok.`stok`),0) FROM tb_stok WHERE tb_stok.`id_produk`=$id_produk AND tb_stok.`id_outlet`=$id_outlet AND tb_stok.`tipe`='ADDITION')
-(SELECT COALESCE(SUM(tb_stok.`stok`),0) FROM tb_stok WHERE tb_stok.`id_produk`=$id_produk AND tb_stok.`id_outlet`=$id_outlet AND tb_stok.`tipe`='DEDUCTION') AS on_hand";
	  $stmt = $pdo->prepare($qry);
	  $stmt->execute();
	  if ($row2 = $stmt->fetch()) {
			echo $row2["on_hand"];
		}
																	 
	}
     
}else{
	echo "0";
}
 
?>