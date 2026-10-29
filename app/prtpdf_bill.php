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
 $gtt_cover=0;
 $gtt_food=0;
 $gtt_beverage=0;
 $gtt_other=0;
 $gtt_pajak=0;
 $gtt_service=0;
 $gtt_diskon=0;
 $gtt_amount=0;

ob_start();
		//require ("../html2pdf/html2pdf.class.php");
		$now = date('Y-m-d');
		$time = date('H:i');
		$now_str=get_tanggal(date_create($now))." ".$time;
		$filename="BILL ".$from." - ".$to.".pdf";
		 
		$content = ob_get_clean();
	 
 
						 
		 
			$content .= "
				
					<table cellpadding='0' cellspacing='0' style=' font-size: 12px;border:0px solid; margin-left:40px;padding-top:10px;'>
						 
						<tr  style='border:0px solid; ' >			 
							<td rowspan='2' style='padding: 0px 0px 0px 0px;  width:250px; border:1px solid;  vertical-align: top;' ><b><p align='center'>$nama</p></b></td>							 
							<td style='padding: 0px 0px 5px 5px; width:860px;border:1px solid;' ><p align='center'><b>BILL CONTROL REPORT</b><br/>$datestart_str - $dateend_str</p></td>							 
						</tr>
						 
						 
					</table> 
					<br/>				 
	  ";
	  $content .= "
					<table cellpadding='0' cellspacing='0' style=' font-size: 12px;border:1px solid; margin-left:40px;'>
						 
						<tr style='border:1px solid; font-weight: bold;' >	
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:10px;  ' ><p align='left'>NO</p></td>
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:155px;  ' ><p align='left'>KODE</p></td>	
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:50px;  ' ><p align='left'>TABLE</p></td>
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:50px;  ' ><p align='left'>COVER</p></td>	
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:90px;  ' ><p align='right'>FOOD</p></td>							 
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:90px;  ' ><p align='right'>BEVERAGE</p></td>	
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:90px;  ' ><p align='right'>OTHER</p></td>		
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:90px;  ' ><p align='right'>TAX</p></td>		
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:90px;  ' ><p align='right'>SERVICE</p></td>		
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:90px;  ' ><p align='right'>DISCOUNT</p></td>									
							<td style='padding: 0px 5px 5px 10px;border:0px solid; width:90px; ' ><p align='right'>AMOUNT</p></td>							 
						</tr>
						<tr style='border:1px solid; font-weight: bold;' >			 
							<td colspan='11' style='padding: 0px 0px 5px 10px;border:1px solid;  ' ><p align='left'>TUNAI</p></td>							 
							 						 
						</tr>
						";
		if($akses==0){ 
				$qry = "SELECT 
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
WHERE tb_penjualan.`status`=1 AND tb_penjualan.metode_bayar='TUNAI'  AND tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end'";
				 }else{
					$qry = "SELECT 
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
WHERE tb_penjualan.`status`=1 AND tb_penjualan.id_mitra=$id_mitra AND tb_penjualan.metode_bayar='TUNAI' AND tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end'"; 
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
				$no=0;
				while ($row = $stmt->fetch()) {
					$no++;
					$amount=$row["food"]+$row["beverage"]+$row["other"]+$row["pajak"]+$row["service"]-$row["diskon"];
					$total_amount=$total_amount+$amount;
					$total_cover=$total_cover+$row["cover"];
					$total_food=$total_food+$row["food"];
					$total_beverage=$total_beverage+$row["beverage"];
					$total_other=$total_other+$row["other"];
					$total_pajak=$total_pajak+$row["pajak"];
					$total_service=$total_service+$row["service"];
					$total_diskon=$total_diskon+$row["diskon"];
					
					$food_str=number_format($row["food"],0);
					$beverage_str=number_format($row["beverage"],0);
					$other_str=number_format($row["other"],0);
					$pajak_str=number_format($row["pajak"],0);
					$service_str=number_format($row["service"],0);
					$diskon_str=number_format($row["diskon"],0);
					$amount_str=number_format($amount,0);
					
						$content .= "
						<tr style='border:1px solid;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' ><p align='left'> $no</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='left'> $row[kode]</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='left'> $row[meja]</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $row[cover]</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $food_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $beverage_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $other_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $pajak_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $service_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $diskon_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $amount_str</p></td>
						</tr>
						";
					}
					$gtt_cover=$gtt_cover+$total_cover;
					$gtt_food=$gtt_food+$total_food;
					$gtt_beverage=$gtt_beverage+$total_beverage;
					$gtt_other=$gtt_other+$total_other;
					$gtt_pajak=$gtt_pajak+$total_pajak;
					$gtt_service=$gtt_service+$total_service;
					$gtt_diskon=$gtt_diskon+$total_diskon;
					$gtt_amount=$gtt_amount+$total_amount;
					 
					$total_cover_str=number_format($total_cover,0); 
					$total_food_str=number_format($total_food,0); 
					$total_beverage_str=number_format($total_beverage,0); 	
					$total_other_str=number_format($total_other,0); 
					$total_pajak_str=number_format($total_pajak,0); 
					$total_service_str=number_format($total_service,0); 
					$total_diskon_str=number_format($total_diskon,0); 
					$total_amount_str=number_format($total_amount,0); 
						$content .= "
					<tr style='border:1px solid; background-color:#dee2e6; font-weight:bold;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' colspan='3' ><p align='left'> SUBTOTAL TUNAI</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_cover_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_food_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_beverage_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_other_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_pajak_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_service_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_diskon_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_amount_str</p></td>
						</tr>
							<tr style='border:1px solid; font-weight: bold;' >			 
							<td colspan='11' style='padding: 0px 0px 5px 10px;border:1px solid;  ' ><p align='left'>TRANSFER</p></td>							 
							 						 
						</tr>";
				 if($akses==0){ 
				$qry = "SELECT 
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
WHERE tb_penjualan.`status`=1 AND tb_penjualan.metode_bayar='TRANSFER'  AND tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end'";
				 }else{
					$qry = "SELECT 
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
WHERE tb_penjualan.`status`=1 AND tb_penjualan.id_mitra=$id_mitra AND tb_penjualan.metode_bayar='TRANSFER' AND tb_penjualan.`datecreated`  BETWEEN '$filter_start' AND '$filter_end'"; 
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
				$no=0;
				while ($row = $stmt->fetch()) {
					$no++;
					$amount=$row["food"]+$row["beverage"]+$row["other"]+$row["pajak"]+$row["service"]-$row["diskon"];
					$total_amount=$total_amount+$amount;
					$total_cover=$total_cover+$row["cover"];
					$total_food=$total_food+$row["food"];
					$total_beverage=$total_beverage+$row["beverage"];
					$total_other=$total_other+$row["other"];
					$total_pajak=$total_pajak+$row["pajak"];
					$total_service=$total_service+$row["service"];
					$total_diskon=$total_diskon+$row["diskon"];
					
					$food_str=number_format($row["food"],0);
					$beverage_str=number_format($row["beverage"],0);
					$other_str=number_format($row["other"],0);
					$pajak_str=number_format($row["pajak"],0);
					$service_str=number_format($row["service"],0);
					$diskon_str=number_format($row["diskon"],0);
					$amount_str=number_format($amount,0);
					
						$content .= "
						<tr style='border:1px solid;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' ><p align='left'> $no</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='left'> $row[kode]</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='left'> $row[meja]</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $row[cover]</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $food_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $beverage_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $other_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $pajak_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $service_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $diskon_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $amount_str</p></td>
						</tr>
						";
					}
					$gtt_cover=$gtt_cover+$total_cover;
					$gtt_food=$gtt_food+$total_food;
					$gtt_beverage=$gtt_beverage+$total_beverage;
					$gtt_other=$gtt_other+$total_other;
					$gtt_pajak=$gtt_pajak+$total_pajak;
					$gtt_service=$gtt_service+$total_service;
					$gtt_diskon=$gtt_diskon+$total_diskon;
					$gtt_amount=$gtt_amount+$total_amount;
					 
					$total_cover_str=number_format($total_cover,0); 
					$total_food_str=number_format($total_food,0); 
					$total_beverage_str=number_format($total_beverage,0); 	
					$total_other_str=number_format($total_other,0); 
					$total_pajak_str=number_format($total_pajak,0); 
					$total_service_str=number_format($total_service,0); 
					$total_diskon_str=number_format($total_diskon,0); 
					$total_amount_str=number_format($total_amount,0); 
						$content .= "
					<tr style='border:1px solid; background-color:#dee2e6; font-weight:bold;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' colspan='3' ><p align='left'> SUBTOTAL TRANSFER</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_cover_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_food_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_beverage_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_other_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_pajak_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_service_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_diskon_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_amount_str</p></td>
						</tr>
							 ";
					$gtt_cover_str=number_format($gtt_cover,0); 
					$gtt_food_str=number_format($gtt_food,0); 
					$gtt_beverage_str=number_format($gtt_beverage,0); 
					$gtt_other_str=number_format($gtt_other,0); 
					$gtt_pajak_str=number_format($gtt_pajak,0); 
					$gtt_service_str=number_format($gtt_service,0); 
					$gtt_diskon_str=number_format($gtt_diskon,0); 
					$gtt_amount_str=number_format($gtt_amount,0); 
					$content .= "
					<tr style='border:1px solid; background-color:#b7c0cd; font-weight:bold;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;border-right:1px solid;' colspan='3'><p align='left'> GRAND TOTAL</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $gtt_cover_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $gtt_food_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $gtt_beverage_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $gtt_other_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $gtt_pajak_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $gtt_service_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $gtt_diskon_str</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> Rp $gtt_amount_str</p></td>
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
		$html2pdf =  new \Spipu\Html2Pdf\Html2Pdf('L', 'F4', 'en', true, 'UTF-8', array(5, 0, 10, 0));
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