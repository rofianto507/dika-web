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

header("Content-Disposition: attachment; filename=REVENUE ".$from." - ".$to.".xls");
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
<title>REVENUE REPORT</title>
<style> .str{ mso-number-format:\@; } </style>
</head>
<body>
 <table border="1">
						 
						<tr   >			 						 						 
							<td colspan="4"><p align='center'><b>LABA RUGI REPORT</b><br/>LAPORAN LABA RUGI PER <?php echo $datestart_str." - ".$dateend_str; ?></p></td>							 
						</tr>
						 
						 
					</table> 
					 
<table border="1">
									 						 
							<td colspan="4"><p><b>PENDAPATAN</b></p></td>							 
						
	<tr style="text-align:center; font-weight:bold;">
	
				<td >URAIAN</td> 
					 <td>NOMINAL</td>  
                       <td>TOTAL</td>  						 						
						
						   
					
					 
	
	</tr>
	
	<?php
	 if($akses==0){ 
		if(isset($_POST["rekap"])){
			$qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun` ,SUM(tb_aruskas.`nominal`) AS total
FROM `pato_db`.`tb_aruskas`
INNER JOIN `pato_db`.`tb_akun` 
ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
WHERE tb_aruskas.tipe='PENDAPATAN' AND tb_aruskas.`id_outlet`=$id_outlet	
AND tb_aruskas.`tanggal` BETWEEN '$filter_start' AND '$filter_end'	      
GROUP BY tb_aruskas.id_akun
ORDER BY tb_akun.nama ASC";
		}else{
			$qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun`,SUM(tb_aruskas.`nominal`) AS total
FROM `pato_db`.`tb_aruskas`
INNER JOIN `pato_db`.`tb_akun` 
ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
WHERE tb_aruskas.tipe='PENDAPATAN'  
AND tb_aruskas.`tanggal` BETWEEN '$filter_start' AND '$filter_end'	      
GROUP BY tb_aruskas.id_akun
ORDER BY tb_akun.nama ASC";
		}
	   
		}else{
		   $qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun` ,SUM(tb_aruskas.`nominal`) AS total
FROM `pato_db`.`tb_aruskas`
INNER JOIN `pato_db`.`tb_akun` 
ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
WHERE tb_aruskas.tipe='PENDAPATAN' AND tb_aruskas.`id_outlet`=$id_outlet	
AND tb_aruskas.`tanggal` BETWEEN '$filter_start' AND '$filter_end'	      
GROUP BY tb_aruskas.id_akun
ORDER BY tb_akun.nama ASC"; 
		}
		//echo $qry;
	   $stmt = $pdo->prepare($qry);
	   $stmt->execute();
	   $total_pendapatan=0;
	   while ($row = $stmt->fetch()) {
		$total_pendapatan=$row["total"];
		$nama_akun=$row["nama_akun"];
		 }
		 echo '
					
                     <tr> ';
				
				echo '
			 
					  <td>'.$nama_akun.'</td> 
                     <td>'.number_format($total_pendapatan,0).'</td> 
                     <td></td> 
					
				  
                      </tr>  
                               ';  
                           
	echo '
		<tr style="font-weight:bold;">
		 
			 <td> TOTAL PENDAPATAN</td> 
			 <td></td> 
			 <td>'.number_format($total_pendapatan,0).'</td> 

			 </tr>
			 ';
			 ?>
 						 						 
							<td colspan="4"><p><b>PENGELUARAN</b></p></td>							 
					
			 <tr style="text-align:center; font-weight:bold;">
	
			 <td >URAIAN</td> 
				  <td>NOMINAL</td>  
					<td>TOTAL</td>  						 						
					 
						
				 
				  
 
 </tr>
			
			 <?php  
			 if($akses==0){ 
				if(isset($_POST["rekap"])){
					$qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun` ,SUM(tb_aruskas.`nominal`) AS total
		FROM `pato_db`.`tb_aruskas`
		INNER JOIN `pato_db`.`tb_akun` 
		ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
		WHERE tb_aruskas.tipe='PENGELUARAN' AND tb_aruskas.`id_outlet`=$id_outlet	
		AND tb_aruskas.`tanggal` BETWEEN '$filter_start' AND '$filter_end'	      
		GROUP BY tb_aruskas.id_akun
		ORDER BY tb_akun.nama ASC"; 
				}else{
				   $qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun`,SUM(tb_aruskas.`nominal`) AS total 
		FROM `pato_db`.`tb_aruskas`
		INNER JOIN `pato_db`.`tb_akun` 
		ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
		WHERE tb_aruskas.tipe='PENGELUARAN'  
		AND tb_aruskas.`tanggal` BETWEEN '$filter_start' AND '$filter_end'	      
		GROUP BY tb_aruskas.id_akun
		ORDER BY tb_akun.nama ASC"; 
				}
			  
			   }else{
				  $qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun` ,SUM(tb_aruskas.`nominal`) AS total
		FROM `pato_db`.`tb_aruskas`
		INNER JOIN `pato_db`.`tb_akun` 
		ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
		WHERE tb_aruskas.tipe='PENGELUARAN' AND tb_aruskas.`id_outlet`=$id_outlet	
		AND tb_aruskas.`tanggal` BETWEEN '$filter_start' AND '$filter_end'	      
		GROUP BY tb_aruskas.id_akun
		ORDER BY tb_akun.nama ASC"; 
			   }
			   
			  $stmt = $pdo->prepare($qry);
			  $stmt->execute();
			  $total_pengeluaran=0;
			
			  while ($row = $stmt->fetch()) {
				$total_pengeluaran=$row["total"];
				$nama_akun=$row["nama_akun"];
				
			}
			echo '
			 
			<td>'.$nama_akun.'</td> 
		   <td>'.number_format($total_pengeluaran,0).'</td> 
		   <td></td> 
		
			</tr>  
					 '; 
			echo '
		<tr style="font-weight:bold;">
		 
			 <td> TOTAL PENGELUARAN</td> 
			 <td></td> 
			 <td>'.number_format($total_pengeluaran,0).'</td> 

			 </tr>
			 ';
			
			?>
				<?php 
				$grand_total=$total_pendapatan-$total_pengeluaran;
				?>				 						 
				 <td colspan="3"><p align='right'><b>Laporan Laba Rugi : Rp <?php echo number_format($grand_total,0)?></b></p></td>							 
		
		 </table> 
		 
		 <?php  
// 	$qry2="SELECT 
//  COALESCE(SUM(tb_penjualan.`diskon`),0) AS diskon,
//  COALESCE(SUM(tb_penjualan.`pajak`),0) AS pajak,
//  COALESCE(SUM(tb_penjualan.`service`),0) AS service
// FROM tb_penjualan WHERE tb_penjualan.`datecreated` BETWEEN '$filter_start' AND '$filter_end'";
// 		$stmt2 = $pdo->prepare($qry2);
// 		$stmt2->execute();
// 		$row2 = $stmt2->fetch();
// 		$diskon=$row2["diskon"];	
// 		$pajak=$row2["pajak"];
// 		$service=$row2["service"];
		
// 		echo '
// 		<tr>		 	 
// 			 <td colspan="3">DISCOUNT</td>  
// 			<td>'.$diskon.'</td>  
// 		</tr>
// 		<tr>		 	 
// 			 <td colspan="3">TAX</td>  
// 			<td>'.$pajak.'</td>  
// 		</tr>
// 		<tr>		 	 
// 			 <td colspan="3">SERVICE</td>  
// 			<td>'.$service.'</td>  
// 		</tr>
// 		<tr style="font-weight:bold; background-color:#eeeeee;">		 	 
// 			 <td colspan="3">GRAND TOTAL</td>  
// 			<td>'.$total_amount.'</td>  
// 		</tr>
// 		';
	?>
</table>
</body>
</html>
<?php  
}else{
	header("Location:../index.php");
}

?>