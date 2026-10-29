<?php
include("../config/configuration.php");
 
if (isset($_POST['id_outlet'])) {
    $id_mitra = $_POST["id_mitra"];
	 $id_outlet = $_POST["id_outlet"];
	if($id_outlet==""){
		echo "";
	}else{
	  $qry="SELECT tb_produk.id,tb_produk.nama,
(SELECT COALESCE(SUM(tb_stok.`stok`),0) FROM tb_stok WHERE tb_stok.`id_produk`=tb_produk.id AND tb_stok.`id_outlet`=$id_outlet AND tb_stok.`tipe`='ADDITION')
-(SELECT COALESCE(SUM(tb_stok.`stok`),0) FROM tb_stok WHERE tb_stok.`id_produk`=tb_produk.id AND tb_stok.`id_outlet`=$id_outlet AND tb_stok.`tipe`='DEDUCTION')
 AS on_hand
 FROM tb_produk WHERE tb_produk.`id_mitra`=$id_mitra AND tb_produk.status=0";
	  $stmt = $pdo->prepare($qry);
	  $stmt->execute();
	  	echo "<option value=''>Pilih Produk</option>";
	  while ($row2 = $stmt->fetch()) {
			echo "<option value='".$row2['id']."'>".$row2['nama']." (".$row2['on_hand'].")</option>";
		}
																	 
	}
     
}
 
?>