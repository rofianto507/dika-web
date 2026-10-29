<?php
session_start();
include("../config/configuration.php");
require_once("../config/tanggal.php");
require ("../vendor/autoload.php");
if($_SESSION["user"]!="" && $_SESSION["pass"]!=""){
$akses=$_SESSION["akses"];
	$alamat=$_SESSION["alamat"];
	$id=$_SESSION["id"];
	$id_mitra=$_SESSION["id_mitra"];
	$username=$_SESSION["user"];
	$nama=$_SESSION["nama"];
	$logo=$_SESSION["logo"];
	$from=$_GET["from"];
	$to=$_GET["to"];
	
	$datestart_str=strtoupper(get_tanggal(date_create($from)));
	$dateend_str=strtoupper(get_tanggal(date_create($to)));
  $filter_start=$from." 00:00:00";
 $filter_end=$to." 23:59:59";	

ob_start();
		//require ("../html2pdf/html2pdf.class.php");
		$now = date('Y-m-d');
		$time = date('H:i');
		$now_str=get_tanggal(date_create($now))." ".$time;
		$filename="SALES ".$from." - ".$to.".pdf";
		 
		$content = ob_get_clean();
	 
 
						 
		 
			$content .= "
				
					<table cellpadding='0' cellspacing='0' style=' font-size: 12px;border:0px solid; margin-left:20px;padding-top:10px;'>
						 
						<tr  style='border:0px solid; ' >			 
							<td rowspan='2' style='padding: 0px 0px 0px 0px;  width:150px; border:1px solid;  vertical-align: top;' ><p align='center'>$nama</p></td>							 
							<td style='padding: 0px 0px 5px 5px; width:555px;border:1px solid;' ><p align='center'><b>SALES REPORT</b><br/>$datestart_str - $dateend_str</p></td>							 
						</tr>
						 
						 
					</table> 
					<br/>				 
	  ";
	  $content .= "
					<table cellpadding='0' cellspacing='0' style=' font-size: 12px;border:1px solid; margin-left:20px;'>
						 
						<tr style='border:1px solid; font-weight: bold;' >			 
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:350px;  ' ><p align='left'>DESCRIPTION</p></td>							 
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:30px;  ' ><p align='right'>QTY</p></td>							 
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:120px;  ' ><p align='right'>COST</p></td>							 
							<td style='padding: 0px 5px 5px 10px;border:0px solid; width:130px; ' ><p align='right'>AMOUNT</p></td>							 
						</tr>
						<tr style='border:1px solid; font-weight: bold;' >			 
							<td colspan='4' style='padding: 0px 0px 5px 10px;border:1px solid;  ' ><p align='left'>FOOD</p></td>							 
							 						 
						</tr>
						";
		if($akses==0){ 
				$qry = "SELECT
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
        WHERE tb_produk.tipe='FOOD'
        GROUP BY tb_produk.id
        ORDER BY amount DESC";
				 }else{
					$qry = "SELECT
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
        WHERE tb_produk.`id_mitra`=$id_mitra AND tb_produk.tipe='FOOD'
        GROUP BY tb_produk.id
        ORDER BY amount DESC"; 
				 }
					$stmt = $pdo->prepare($qry);
				$stmt->execute();
				$total_amount=0;
				$total_qty=0;
				$total_cost=0;
				
				$gtt_amount=0;
				$gtt_qty=0;
				$gtt_cost=0;
				while ($row = $stmt->fetch()) {
				 $total_amount=$total_amount+$row["amount"];
				 $total_qty=$total_qty+$row["qty"];
				 $total_cost=$total_cost+$row["cost"];
					$desc=wordwrap($row["kategori"]." - ".$row["nama"],50,"<br />\n");
					$qty=number_format($row["qty"],0); 
					$cost=number_format($row["cost"],0); 
					$amount=number_format($row["amount"],0); 
						$content .= "
						<tr style='border:1px solid;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' ><p align='left'> $desc</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $qty</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $cost</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $amount</p></td>
						</tr>
						";
					}
					$gtt_amount=$total_amount;
					$gtt_qty=$total_qty;
					$gtt_cost=$total_cost;
					$total_amount=number_format($total_amount,0); 
					$total_cost=number_format($total_cost,0); 
					$total_qty=number_format($total_qty,0); 					
						$content .= "
					<tr style='border:1px solid; background-color:#dee2e6; font-weight:bold;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' ><p align='left'> SUBTOTAL FOOD</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_qty</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_cost</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_amount</p></td>
						</tr>
							<tr style='border:1px solid; font-weight: bold;' >			 
							<td colspan='4' style='padding: 0px 0px 5px 10px;border:1px solid;  ' ><p align='left'>BEVERAGE</p></td>							 
							 						 
						</tr>";
				if($akses==0){ 
				$qry = "SELECT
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
        WHERE  tb_produk.tipe='BEVERAGE'
        GROUP BY tb_produk.id
        ORDER BY amount DESC";
				 }else{
					$qry = "SELECT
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
        WHERE tb_produk.`id_mitra`=$id_mitra and tb_produk.tipe='BEVERAGE'
        GROUP BY tb_produk.id
        ORDER BY amount DESC"; 
				 }
					$stmt = $pdo->prepare($qry);
				$stmt->execute();
				$total_amount=0;
				$total_qty=0;
				$total_cost=0;
				while ($row = $stmt->fetch()) {
				 $total_amount=$total_amount+$row["amount"];
				 $total_qty=$total_qty+$row["qty"];
				 $total_cost=$total_cost+$row["cost"];
					$desc=wordwrap($row["kategori"]." - ".$row["nama"],50,"<br />\n");
					$qty=number_format($row["qty"],0); 
					$cost=number_format($row["cost"],0); 
					$amount=number_format($row["amount"],0); 
						$content .= "
						<tr style='border:1px solid;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' ><p align='left'> $desc</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $qty</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $cost</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $amount</p></td>
						</tr>
						";
					}
					$gtt_amount=$gtt_amount+$total_amount;
					$gtt_qty=$gtt_qty+$total_qty;
					$gtt_cost=$gtt_cost+$total_cost;
					$total_amount=number_format($total_amount,0); 
					$total_cost=number_format($total_cost,0); 
					$total_qty=number_format($total_qty,0); 
	 
						$content .= "
					<tr style='border:1px solid; background-color:#dee2e6; font-weight:bold;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' ><p align='left'> SUBTOTAL BEVERAGE</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_qty</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_cost</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_amount</p></td>
							</tr>
						<tr style='border:1px solid; font-weight: bold;' >			 
							<td colspan='4' style='padding: 0px 0px 5px 10px;border:1px solid;  ' ><p align='left'>LAIN-LAIN</p></td>							 
							 						 
						</tr>
						 ";	
						 if($akses==0){ 
				$qry = "SELECT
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
        WHERE  tb_produk.tipe=''
        GROUP BY tb_produk.id
        ORDER BY amount DESC";
				 }else{
					$qry = "SELECT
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
        WHERE tb_produk.`id_mitra`=$id_mitra and tb_produk.tipe=''
        GROUP BY tb_produk.id
        ORDER BY amount DESC"; 
				 }
					$stmt = $pdo->prepare($qry);
				$stmt->execute();
				$total_amount=0;
				$total_qty=0;
				$total_cost=0;
				while ($row = $stmt->fetch()) {
				 $total_amount=$total_amount+$row["amount"];
				 $total_qty=$total_qty+$row["qty"];
				 $total_cost=$total_cost+$row["cost"];
					$desc=wordwrap($row["kategori"]." - ".$row["nama"],50,"<br />\n");
					$qty=number_format($row["qty"],0); 
					$cost=number_format($row["cost"],0); 
					$amount=number_format($row["amount"],0); 
						$content .= "
						<tr style='border:1px solid;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' ><p align='left'> $desc</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $qty</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $cost</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $amount</p></td>
						</tr>
						";
					}
					$gtt_amount=$gtt_amount+$total_amount;
					$gtt_qty=$gtt_qty+$total_qty;
					$gtt_cost=$gtt_cost+$total_cost;
					$total_amount=number_format($total_amount,0); 
					$total_cost=number_format($total_cost,0); 
					$total_qty=number_format($total_qty,0); 
					$gtt_amount2=number_format($gtt_amount,0); 
					$gtt_qty=number_format($gtt_qty,0); 
					$gtt_cost=number_format($gtt_cost,0); 
					
						$content .= "
					<tr style='border:1px solid; background-color:#dee2e6; font-weight:bold;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' ><p align='left'> SUBTOTAL LAIN-LAIN</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_qty</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_cost</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_amount</p></td>
							</tr>
						 
						 ";	
					$content .= "
					<tr style='border:1px solid; background-color:#b7c0cd; font-weight:bold;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' ><p align='left'> AMOUNT TOTAL</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $gtt_qty</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $gtt_cost</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $gtt_amount2</p></td>
							</tr>
						 ";	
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
		$grand_total=$gtt_amount-$diskon+$pajak+$service;
		$diskon=number_format($diskon,0);
		$pajak=number_format($pajak,0);
		$service=number_format($service,0);
		$grand_total=number_format($grand_total,0);
		$content .= "
					<tr style='border:1px solid; background-color:#b7c0cd; font-weight:bold;' >				 						 
							<td colspan='3' style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'>DISCOUNT</p></td>							 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $diskon</p></td>
							</tr>
					<tr style='border:1px solid; background-color:#b7c0cd; font-weight:bold;' >				 						 
							<td colspan='3' style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'>TAX</p></td>							 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $pajak</p></td>
							</tr>
					<tr style='border:1px solid; background-color:#b7c0cd; font-weight:bold;' >				 						 
							<td colspan='3' style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'>SERVICE</p></td>							 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $service</p></td>
							</tr>
					<tr style='border:1px solid; background-color:#b7c0cd; font-weight:bold;' >				 						 
							<td colspan='3' style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'>GRAND TOTAL</p></td>							 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $grand_total</p></td>
							</tr>
						 ";	
				$content .= "</table> 
					<br/>				 
	  ";
				
	   
				 
 
					$content .= "
					<table cellpadding='0' cellspacing='0' style=' font-size: 14px;   position: absolute; bottom: 100px; '>
						<tr >			 
							<td style='padding: 0px 0px 0px 0px;width:100%; ' > <p align='center'>$now_str<br/>PATO | <b>$nama</b><br/>$alamat </p></td>
							 					 
						</tr>
						 
						 
			</table>
					";
	 
	
	try
	{
		//$html2pdf = new HTML2PDF('P', 'A4','en', false, 'ISO-8859-15',array(20, 20, 20, 5)); //setting ukuran kertas dan margin pada dokumen anda
		$html2pdf =  new \Spipu\Html2Pdf\Html2Pdf('P', 'F4', 'en', true, 'UTF-8', array(5, 0, 10, 0));
		// $html2pdf->setModeDebug();
		$html2pdf->setDefaultFont('arial');
		$html2pdf->writeHTML($content, isset($_GET['vuehtml']));
		$html2pdf->Output($filename);
	}
	catch(HTML2PDF_exception $e) { echo $e; }
	
	}else{
	header("Location:../index.php");
}
 
?>