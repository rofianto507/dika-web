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

header("Content-Disposition: attachment; filename=SALES ".$from." - ".$to.".xls");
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
<title>SALES REPORT</title>
<style> .str{ mso-number-format:\@; } </style>
</head>
<body>
 <table border="1">
						 
						<tr   >			 						 						 
							<td colspan="7"><p align='center'><b>SALES REPORT</b><br/><?php echo $datestart_str." - ".$dateend_str; ?></p></td>							 
						</tr>
						 
						 
					</table> 
					 
<table border="1">
	 
	<tr style="text-align:center; font-weight:bold;">
	<td>TYPE</td> 
	<td>KATEGORI</td> 
	<td>KODE</td> 
	<td>DESCRIPTION</td> 
					 <td>QTY</td>  
                       <td>COST</td>  						 						
						 <td>AMOUNT</td> 
						   
					
					 
	
	</tr>
	<?php
	if($akses==0){
	$qry="SELECT
tb_produk.id 
,tb_produk.`tipe`
,`tb_kategori`.`nama` AS kategori
   , `tb_produk`.kode
    , `tb_produk`.`nama`
    ,(SELECT
	    COALESCE(SUM(`tb_detail_penjualan`.`qty`),0)
	FROM
	    `pato_db`.`tb_detail_penjualan`
	    INNER JOIN `pato_db`.`tb_penjualan` 
		ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`) WHERE tb_detail_penjualan.`id_produk`=tb_produk.id AND tb_penjualan.status=1 AND 
		tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end')  AS qty
,(SELECT
	    COALESCE(SUM(`tb_detail_penjualan`.`qty`),0)
	FROM
	    `pato_db`.`tb_detail_penjualan`
	    INNER JOIN `pato_db`.`tb_penjualan` 
		ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`) WHERE tb_detail_penjualan.`id_produk`=tb_produk.id AND tb_penjualan.status=1 AND 
		tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end')*tb_produk.`harga_modal` AS cost
    ,(SELECT
	    COALESCE(SUM(`tb_detail_penjualan`.`subtotal`),0)
	FROM
	    `pato_db`.`tb_detail_penjualan`
	    INNER JOIN `pato_db`.`tb_penjualan` 
		ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`) WHERE tb_detail_penjualan.`id_produk`=tb_produk.id AND tb_penjualan.status=1 AND 
		tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end') AS amount
FROM
    `pato_db`.`tb_produk`
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
     
        GROUP BY tb_produk.id
        ORDER BY amount DESC";
	}else{
		$qry="SELECT
tb_produk.id 
,tb_produk.`tipe`
,`tb_kategori`.`nama` AS kategori
   , `tb_produk`.kode
    , `tb_produk`.`nama`
    ,(SELECT
	    COALESCE(SUM(`tb_detail_penjualan`.`qty`),0)
	FROM
	    `pato_db`.`tb_detail_penjualan`
	    INNER JOIN `pato_db`.`tb_penjualan` 
		ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`) WHERE tb_detail_penjualan.`id_produk`=tb_produk.id AND tb_penjualan.status=1 AND 
		tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end')  AS qty
,(SELECT
	    COALESCE(SUM(`tb_detail_penjualan`.`qty`),0)
	FROM
	    `pato_db`.`tb_detail_penjualan`
	    INNER JOIN `pato_db`.`tb_penjualan` 
		ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`) WHERE tb_detail_penjualan.`id_produk`=tb_produk.id AND tb_penjualan.status=1 AND 
		tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end')*tb_produk.`harga_modal` AS cost
    ,(SELECT
	    COALESCE(SUM(`tb_detail_penjualan`.`subtotal`),0)
	FROM
	    `pato_db`.`tb_detail_penjualan`
	    INNER JOIN `pato_db`.`tb_penjualan` 
		ON (`tb_detail_penjualan`.`id_penjualan` = `tb_penjualan`.`id`) WHERE tb_detail_penjualan.`id_produk`=tb_produk.id AND tb_penjualan.status=1 AND 
		tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end') AS amount
FROM
    `pato_db`.`tb_produk`
    INNER JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
        WHERE tb_produk.`id_mitra`=$id_mitra  
        GROUP BY tb_produk.id
        ORDER BY amount DESC";
	} 
	 $stmt = $pdo->prepare($qry);
	$stmt->execute();
	$no = 1;
	$total_amount=0;
	$qty=0;
	$cost=0;
	while ($row = $stmt->fetch()) {
		$total_amount=$total_amount+$row["amount"];
		$qty=$qty+$row["qty"];
		$cost=$cost+$row["cost"];
		 if($row["tipe"]==""){
			 $tipe="LAIN-LAIN";
		 }else{
			 $tipe=$row["tipe"];
		 }
		echo '
		<tr>
		 
			 <td>'.$tipe.'</td>  
			<td>'.$row["kategori"].'</td>  
			<td>'.$row["kode"].'</td>  
			 <td>'.$row["nama"].'</td>  
			 <td>'.$row["qty"].'</td> 
		  
			<td>'.$row["cost"].'</td> 
			<td>'.$row["amount"].'</td>  
		</tr>
		';
		$no++;
	}
	echo '
		<tr style="font-weight:bold;">
		 
			 <td colspan="4">AMOUNT TOTAL</td>  
		 
			 <td>'.$qty.'</td> 
		  
			<td>'.$cost.'</td> 
			<td>'.$total_amount.'</td>  
		</tr>
		';
		
	$qry2="SELECT 
 COALESCE(SUM(tb_penjualan.`diskon`),0) AS diskon,
 COALESCE(SUM(tb_penjualan.`pajak`),0) AS pajak,
 COALESCE(SUM(tb_penjualan.`service`),0) AS service
FROM tb_penjualan WHERE tb_penjualan.`datecreated` BETWEEN '$filter_start' AND '$filter_end'";
		$stmt2 = $pdo->prepare($qry2);
		$stmt2->execute();
		$row2 = $stmt2->fetch();
		$diskon=$row2["diskon"];	
		$pajak=$row2["pajak"];
		$service=$row2["service"];
		$total_amount=$total_amount-$diskon+$pajak+$service;
		echo '
		<tr>		 	 
			 <td colspan="6">DISCOUNT</td>  
			<td>'.$diskon.'</td>  
		</tr>
		<tr>		 	 
			 <td colspan="6">TAX</td>  
			<td>'.$pajak.'</td>  
		</tr>
		<tr>		 	 
			 <td colspan="6">SERVICE</td>  
			<td>'.$service.'</td>  
		</tr>
		<tr style="font-weight:bold; background-color:#eeeeee;">		 	 
			 <td colspan="6">GRAND TOTAL</td>  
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