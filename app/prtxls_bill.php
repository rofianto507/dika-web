<?php
session_start();
if($_SESSION["user"]!="" && $_SESSION["pass"]!=""){ 
include_once("../config/configuration.php");
require_once("../config/tanggal.php");
header("Content-type: application/vnd-ms-excel");
 $now = date('YmdHis');
// Mendefinisikan nama file ekspor "hasil-export.xls"
$from=$_GET["from"];
	$to=$_GET["to"];
	$datestart_str=strtoupper(get_tanggal(date_create($from)));
	$dateend_str=strtoupper(get_tanggal(date_create($to)));
  $filter_start=$from." 00:00:00";
 $filter_end=$to." 23:59:59";	

header("Content-Disposition: attachment; filename=BILL ".$from." - ".$to.".xls");
$akses=$_SESSION["akses"];
	$alamat=$_SESSION["alamat"];
	$id=$_SESSION["id"];
	$id_mitra=$_SESSION["id_mitra"];
	$username=$_SESSION["user"];
	$nama=$_SESSION["nama"];
	$logo=$_SESSION["logo"];
	
?>
<!doctype html>
<html>
<head>
<title>BILL REPORT</title>
<style> .str{ mso-number-format:\@; } </style>
</head>
<body>
 <table border="1">
						 
						<tr   >			 						 						 
							<td colspan="11"><p align='center'><b>BILL REPORT</b><br/>LAPORAN TAGIHAN PER <?php echo $datestart_str." - ".$dateend_str; ?></p></td>							 
						</tr>
						 
						 
					</table> 
					 
<table border="1">
	 
	<tr style="text-align:center; font-weight:bold;">
	<td >METODE BAYAR</td>
	<td >KODE</td> 
	<td>TABLE</td>  
    <td>COVER</td>  						 						
	<td>FOOD</td> 
	<td>BEVERAGE</td>					   
	<td>OTHER</td>				
	<td>TAX</td>				 
	<td>SERVICE</td>
	<td>DISCOUNT</td>
	<td>AMOUNT</td>
	</tr>
	<?php
	if($akses==0){
	$qry="SELECT 
tb_penjualan.id,

tb_penjualan.`kode`, 
tb_penjualan.`metode_bayar`,
tb_penjualan.`meja`,
tb_penjualan.`cover`,
tb_penjualan.`pajak`,
tb_penjualan.`service`,
tb_penjualan.`diskon`,
(SELECT COALESCE(SUM(tb_detail_penjualan.`subtotal`),0) FROM `tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`) WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id AND tb_produk.`tipe`='FOOD') AS food,
 (SELECT COALESCE(SUM(tb_detail_penjualan.`subtotal`),0) FROM `tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`) WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id AND tb_produk.`tipe`='BEVERAGE') AS beverage,
 (SELECT COALESCE(SUM(tb_detail_penjualan.`subtotal`),0) FROM `tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`) WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id AND tb_produk.`tipe`='') AS other
FROM tb_penjualan 
WHERE tb_penjualan.`status`=1 AND  tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end'";
	}else{
		$qry="SELECT 
tb_penjualan.id,

tb_penjualan.`kode`, 
tb_penjualan.`metode_bayar`,
tb_penjualan.`meja`,
tb_penjualan.`cover`,
tb_penjualan.`pajak`,
tb_penjualan.`service`,
tb_penjualan.`diskon`,
(SELECT COALESCE(SUM(tb_detail_penjualan.`subtotal`),0) FROM `tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`) WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id AND tb_produk.`tipe`='FOOD') AS food,
 (SELECT COALESCE(SUM(tb_detail_penjualan.`subtotal`),0) FROM `tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`) WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id AND tb_produk.`tipe`='BEVERAGE') AS beverage,
 (SELECT COALESCE(SUM(tb_detail_penjualan.`subtotal`),0) FROM `tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`) WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id AND tb_produk.`tipe`='') AS other
FROM tb_penjualan 
WHERE tb_penjualan.`status`=1 AND tb_penjualan.id_mitra=$id_mitra AND tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end'";
	} 
	 $stmt = $pdo->prepare($qry);
	$stmt->execute();
	$total_cover=0;
	$total_food=0;
	$total_beverage=0;
	$total_other=0;
	$total_pajak=0;
	$total_service=0;
	$total_diskon=0;
	$total_amount=0;
	while ($row = $stmt->fetch()) {
		$amount=$row["food"]+$row["beverage"]+$row["other"]+$row["pajak"]+$row["service"]-$row["diskon"];
		$total_amount=$total_amount+$amount;
		$total_cover=$total_cover+$row["cover"];
		$total_food=$total_food+$row["food"];
		$total_beverage=$total_beverage+$row["beverage"];
		$total_other=$total_other+$row["other"];
		$total_pajak=$total_pajak+$row["pajak"];
		$total_service=$total_service+$row["service"];
		$total_diskon=$total_diskon+$row["diskon"];
		 
		echo '
		<tr>
			 <td>'.$row["metode_bayar"].'</td>   
			<td>'.$row["kode"].'</td> 
			<td>'.$row["meja"].'</td>  
			<td>'.$row["cover"].'</td>  
			<td>'.$row["food"].'</td>  
			<td>'.$row["beverage"].'</td>  
			<td>'.$row["other"].'</td>  
			<td>'.$row["pajak"].'</td>  
			<td>'.$row["service"].'</td>  
			<td>'.$row["diskon"].'</td>  
			<td>'.$amount.'</td>  
		</tr>
		';
		$no++;
	}
	 echo '
	 
		<tr style="font-weight:bold; background-color:#eeeeee;">		 	 
			 <td colspan="3">GRAND TOTAL</td>  
			<td>'.$total_cover.'</td>  
			<td>'.$total_food.'</td>  
			<td>'.$total_beverage.'</td>  
			<td>'.$total_other.'</td>  
			<td>'.$total_pajak.'</td>  
			<td>'.$total_service.'</td>  
			<td>'.$total_diskon.'</td>
<td>'.$total_amount.'</td>  			
		</tr>
		';
	?>
</table>
</body>
</html>
<?php  
}else{
	header("Location:../index.php");
}

?>