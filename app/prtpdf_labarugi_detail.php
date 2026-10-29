<?php
session_start();
include("../config/configuration.php");
require_once("../config/tanggal.php");
require ("../vendor/autoload.php");
if($_SESSION["user"]!="" && $_SESSION["pass"]!=""){
$akses=$_SESSION["akses"];
	$alamat=$_SESSION["alamat"];
	// $id=$_SESSION["id"];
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
		$filename="LABARUGI ".$from." - ".$to.".pdf";
		 
		$content = ob_get_clean();
	 
 
						 
		 
			$content .= "
				
					<table cellpadding='0' cellspacing='0' style=' font-size: 12px;border:0px solid; margin-left:20px;padding-top:10px;'>
						 
						<tr  style='border:0px solid; ' >			 
							<td rowspan='2' style='padding: 0px 0px 0px 0px;  width:150px; border:1px solid;  vertical-align: top;' ><p align='center'>$nama</p></td>							 
							<td style='padding: 0px 0px 5px 5px; width:555px;border:1px solid;' ><p align='center'><b>LABA RUGI DETAIL REPORT</b><br/>$datestart_str - $dateend_str</p></td>							 
						</tr>
						 
						 
					</table> 
					<br/>				 
	  ";

	  
	  $content .= "
	 					<table cellpadding='0' cellspacing='0' style=' font-size: 12px;border:0px solid; margin-left:20px;padding-top:10px;'>
						 
						<tr  style='border:0px solid; font-weight: bold;' >			 
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:350px;  ' ><p align='left'>PENDAPATAN</p></td>							 
							
						</tr>
						 
						 
					</table>	 	 
						
	  ";
	  $content .= "
					<table cellpadding='0' cellspacing='0' style=' font-size: 12px;border:1px solid; margin-left:20px;'>
						 
						<tr style='border:1px solid; background-color:#dee2e6; font-weight: bold;' >			 
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:362px;  ' ><p align='left'>URAIAN</p></td>							 
							<td style='padding: 0px 0px 5px 10px;border:0px solid; width:30px;  ' ><p align='right'>NOMINAL</p></td>							 
							<td style='padding: 0px 5px 5px 10px;border:0px solid; width:120px;  ' ><p align='right'>TOTAL</p></td>							 
						 
						</tr>
						 
						";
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
							$total_pendapatan=number_format($row["total"],0);
							$nama_akun=$row["nama_akun"];
					
						$content .= "
						<tr style='border:1px solid;' >				 
							<td style='padding: 0px 5px 10px 5px;border-top:1px solid;border-right:1px solid;' ><p align='left'>$nama_akun</p></td>
							<td style='padding: 0px 5px 10px 130px;border-top:1px solid;border-right:1px solid;' ><p align='right'> $total_pendapatan </p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'></p></td>
							
						</tr>
						";
					
										
						$content .= "
					<tr style='border:1px solid;  font-weight:bold;' >				 
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='left'>TOTAL PENDAPATAN</p></td>
							<td style='padding: 0px 5px 10px 10px;border-top:2px solid;border-right:1px solid;' ></td>
							<td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_pendapatan</p></td>
							
						</tr> 
						  
						 ";	
						  
				$content .= "</table> 
					<br/>				 
	  ";
						   }
	  $content .= "
	  <table cellpadding='0' cellspacing='0' style=' font-size: 12px;border:0px solid; margin-left:20px;padding-top:10px;'>
	  
	 <tr  style='border:0px solid; font-weight: bold;' >			 
		 <td style='padding: 0px 0px 5px 10px;border:0px solid; width:350px;  ' ><p align='left'>PENGELUARAN</p></td>							 
		 
	 </tr>
	  
	  
 </table>	 	 
	 
";
$content .= "
 <table cellpadding='0' cellspacing='0' style=' font-size: 12px;border:1px solid; margin-left:20px;'>
	  
	 <tr style='border:1px solid; background-color:#dee2e6; font-weight: bold;' >			 
		 <td style='padding: 0px 0px 5px 10px;border:0px solid; width:362px;  ' ><p align='left'>URAIAN</p></td>							 
		 <td style='padding: 0px 0px 5px 10px;border:0px solid; width:30px;  ' ><p align='right'>NOMINAL</p></td>							 
		 <td style='padding: 0px 5px 5px 10px;border:0px solid; width:120px;  ' ><p align='right'>TOTAL</p></td>							 
	  
	 </tr>
	  
	 ";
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
	    $total_pengeluaran=number_format($row["total"],0);
		$nama_akun=$row["nama_akun"];
	

	 $content .= "
	 <tr style='border:1px solid;' >				 
		 <td style='padding: 0px 5px 10px 5px;border-top:1px solid;border-right:1px solid;' ><p align='left'>$nama_akun</p></td>
		 <td style='padding: 0px 5px 10px 130px;border-top:1px solid;border-right:1px solid;' ><p align='right'> $total_pengeluaran </p></td>
		 <td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'></p></td>
		 
	 </tr>
	 ";
 
					 
	 $content .= "
 <tr style='border:1px solid;  font-weight:bold;' >				 
		 <td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='left'>TOTAL PENGELUARAN</p></td>
		 <td style='padding: 0px 5px 10px 10px;border-top:2px solid;border-right:1px solid;' ></td>
		 <td style='padding: 0px 5px 10px 10px;border-top:1px solid;' ><p align='right'> $total_pengeluaran</p></td>
		 
	 </tr> 
	   
	  ";	
	  }
$content .= "</table> 
 <br/>				 
";  

// $grand_total = $total_pendapatan - $total_pengeluaran;
// $grand_total = number_format($grand_total, 0);


$content .= "
<table cellpadding='0' cellspacing='0' style=' font-size: 14px;border:0px solid; margin-left:20px;padding-top:10px;'>

<tr  style='border:0px solid; font-weight: bold;' >			 
   <td style='padding: 0px 0px 5px 450px;border:0px solid; ' ><p align='left'>Total Laba Rugi : Rp  </p></td>							 
   
</tr>


</table>	 	 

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