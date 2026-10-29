<?php 
session_start();
include_once("../config/configuration.php");
$menu="menu_labarugi"; 
if($_SESSION["user"]!="" && $_SESSION["pass"]!=""){ 
$akses=$_SESSION["akses"];
	$alamat=$_SESSION["alamat"];
	$id_mitra=$_SESSION["id_mitra"];
	$username=$_SESSION["user"];
	$nama=$_SESSION["nama"];
	$logo=$_SESSION["logo"];
	$kode=$_SESSION["kode"];
	$akses=$_SESSION["akses"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Laporan Laba Rugi</title>
	<!-- HTML5 Shim and Respond.js IE10 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 10]>
		<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
		<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
		<!-- Meta -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="description" content="Admindek Bootstrap admin template made using Bootstrap 5 and it has huge amount of ready made feature, UI components, pages which completely fulfills any dashboard needs." />
		<meta name="keywords" content="flat ui, admin Admin , Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
		<meta name="author" content="colorlib" />
		<!-- Favicon icon -->
		<link rel="icon" href="../files/assets/images/favicon.ico" type="image/x-icon">
		    
    <!-- Font Awesome -->
    <link rel="stylesheet" type="text/css" href="../files/assets/icon/font-awesome/css/font-awesome.min.css">
		<!-- Google font-->
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet"><link href="https://fonts.googleapis.com/css?family=Quicksand:500,700" rel="stylesheet">
		<!-- Required Fremwork -->
		<link rel="stylesheet" type="text/css" href="../files/bower_components/bootstrap/css/bootstrap.min.css">
		<!-- waves.css -->
		<link rel="stylesheet" href="../files/assets/pages/waves/css/waves.min.css" type="text/css" media="all">
		<!-- feather icon -->
		<link rel="stylesheet" type="text/css" href="../files/assets/icon/feather/css/feather.css">
		<!-- Style.css -->
		<link rel="stylesheet" type="text/css" href="../files/assets/css/style.css">
		        <!-- Data Table Css -->
      <link rel="stylesheet" type="text/css" href="../files/bower_components/datatables.net-bs4/css/dataTables.bootstrap4.min.css">
      <link rel="stylesheet" type="text/css" href="../files/assets/pages/data-table/css/buttons.dataTables.min.css">
      <link rel="stylesheet" type="text/css" href="../files/bower_components/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css">
      <link rel="stylesheet" type="text/css" href="../files/assets/pages/data-table/extensions/buttons/css/buttons.dataTables.min.css">
	</head>

	<body>
		<!-- [ Pre-loader ] start -->
		<div class="loader-bg">
			<div class="loader-bar"></div>
		</div>
		<!-- [ Pre-loader ] end -->
		<div id="pcoded" class="pcoded">
			<div class="pcoded-overlay-box"></div>
			<div class="pcoded-container navbar-wrapper">
				<?php include("header.php"); ?>

				<div class="pcoded-main-container">
					<div class="pcoded-wrapper">
						<!-- [ navigation menu ] start -->
						 <?php include("navigation.php");?>
						<!-- [ navigation menu ] end -->
						<div class="pcoded-content">
							<!-- [ breadcrumb ] start -->
							<div class="page-header card">
	                            <div class="row align-items-end">
	                                <div class="col-lg-8">
	                                    <div class="page-header-title">
	                                        <i class="fa fa-file-text bg-c-blue"></i>
	                                        <div class="d-inline">
	                                            <h5>Laporan Laba Rugi</h5>
	                                            <span>Disini dapat melihat pelaporan laba rugi</span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                              <?php // echo "<a href='uom-add' class='btn waves-effect waves-light btn-info btn-mini' ><i class='fa fa-plus-square-o'></i> Tambah Data</a><p>"; ?>
	                                            </li>
	                                            
	                                        </ul>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
							<!-- [ breadcrumb ] end -->
							<div class="pcoded-inner-content">
								<div class="main-body">
									<div class="page-wrapper">
										<div class="page-body">
											<!-- [ page content ] start -->
											<div class="row">
												<div class="col-sm-12">
												
													<div class="card">
														<?php 
														 $str_outlet="-";
														 $id_outlet=1;
													if($akses!=0){
														 
														 $qrySatuan="select* from tb_outlet where status=0 and id_mitra=$id_mitra limit 1";
														 $stmt = $pdo->prepare($qrySatuan);
														 $stmt->execute();
														 $row3 = $stmt->fetch();
														 $str_outlet=$row3["nama"];
														 $id_outlet=$row3["id"];
													 }
													
													 
													$filter_str = date("d F Y", strtotime("now"));													 													
													$startdate = date("Y-m-d", strtotime("now"));
													$enddate = date("Y-m-d", strtotime("now"));
													$filter_start=$startdate." 00:00:00";
													$filter_end=$enddate." 23:59:59";													
													if(isset($_POST["rekap"])){
															$startdate =date("Y-m-d", strtotime($_POST['startdate']));	
															$enddate =date("Y-m-d", strtotime($_POST['enddate']));																
															$filter_str = date("d ", strtotime($_POST['startdate']))." - ".date("d F Y", strtotime($_POST['enddate']));	
															$filter_start=$startdate." 00:00:00";
															$filter_end=$enddate." 23:59:59";
															//outlet
															$id_outlet=$_POST["id_outlet"];
															$qrySatuan="select* from tb_outlet where status=0 and id=$id_outlet ";
															 $stmt = $pdo->prepare($qrySatuan);
															 $stmt->execute();
															 $row3 = $stmt->fetch();
															 $str_outlet=$row3["nama"];
														}
													 
												?>
                                                    <div class="card-header">
                                                       <form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
																<div class="row">
																	<label class="form-label col-sm-6 col-lg-7 col-form-label"> <h5><?php  echo "Laporan Laba Rugi ".$filter_str; ?> </h5><br/><?php echo $str_outlet; ?></label>
																	<div class="col-sm-6 col-lg-5">
																		<div class="input-group input-group-button">
																			<select name="id_outlet" class="form-control" required>
																				<?php 
																				if($akses==0){
																					$qrySatuan="select* from tb_outlet where status=0";
																				}else{
																					$qrySatuan="select* from tb_outlet where status=0 and id_mitra=$id_mitra";
																				}
																				$stmt = $pdo->prepare($qrySatuan);
																				$stmt->execute();
																			 
																				while ($row2 = $stmt->fetch()) {
																					echo "<option value='".$row2['id']."'>".$row2['nama']."</option>";
																				}
																					
																				?>
																			</select>
																			<input type="date" name="startdate"  class="form-control" required>     
																			<input type="date" name="enddate"  class="form-control" required>     
																			 <button class="btn btn-primary waves-effect waves-light" type="submit" name="rekap">
																				<i class="fa fa-search"></i>
																			</button>
																			 
																		</div>
																	</div>
																</div>
														</form>
                                                    </div> 
														<div class="card-block">
 <b style="font-weight:bold;">PENDAPATAN</b> 										
		 <div class="dt-responsive table-responsive">
			<table id="basic-btn1" class="table table-bordered nowrap">			
				<thead style="background-color:lightgrey;font-weight:bold;">  
                   <tr> 
				     
					<td style="padding-top:5px;padding-bottom:5px;">Uraian</td>
				 
					<td style="width:100px;padding-top:5px;padding-bottom:5px;">Nominal</td>
					<td style="width:120px;padding-top:5px;padding-bottom:5px;">Total</td> 
					 
					 
                   </tr>  
                </thead> 
				<?php
				 if($akses==0){ 
				 if(isset($_POST["rekap"])){
					 $qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun` ,SUM(tb_aruskas.`nominal`) AS total
	FROM `pato_db`.`tb_aruskas`
	INNER JOIN `pato_db`.`tb_akun` 
	ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
	WHERE tb_aruskas.tipe='PENDAPATAN' AND tb_aruskas.`id_outlet`=$id_outlet	
	AND tb_aruskas.`tanggal` BETWEEN '$startdate' AND '$enddate'	      
        GROUP BY tb_aruskas.id_akun
        ORDER BY tb_akun.nama ASC";
				 }else{
					 $qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun`,SUM(tb_aruskas.`nominal`) AS total
	FROM `pato_db`.`tb_aruskas`
	INNER JOIN `pato_db`.`tb_akun` 
	ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
	WHERE tb_aruskas.tipe='PENDAPATAN'  
	AND tb_aruskas.`tanggal` BETWEEN '$startdate' AND '$enddate'	      
        GROUP BY tb_aruskas.id_akun
        ORDER BY tb_akun.nama ASC";
				 }
				
				 }else{
					$qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun` ,SUM(tb_aruskas.`nominal`) AS total
	FROM `pato_db`.`tb_aruskas`
	INNER JOIN `pato_db`.`tb_akun` 
	ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
	WHERE tb_aruskas.tipe='PENDAPATAN' AND tb_aruskas.`id_outlet`=$id_outlet	
	AND tb_aruskas.`tanggal` BETWEEN '$startdate' AND '$enddate'	      
        GROUP BY tb_aruskas.id_akun
        ORDER BY tb_akun.nama ASC"; 
				 }
				 //echo $qry;
				$stmt = $pdo->prepare($qry);
				$stmt->execute();
				$total_pendapatan=0;
				while ($row = $stmt->fetch()) {
				 $total_pendapatan=$total_pendapatan+$row["total"];
                echo '
					
                     <tr> ';
				
				echo '
			 
					  <td style="padding-top:5px;padding-bottom:5px;">'.$row["nama_akun"].'</td>  		
					 
                     <td style="padding-top:5px;padding-bottom:5px;text-align: right;">'.number_format($row["total"],0).'</td> 
					 <td style="padding-top:5px;padding-bottom:5px;"> </td> 
					 
					 
					 
				  
                      </tr>  
                               ';  
                          }  
			?>
			<tfoot>
            <tr>
                
                
                 <th colspan="2" style="padding-top:5px;padding-bottom:5px;padding-left:30px;">Total Pendapatan</th>
				  <th style="padding-top:5px;padding-bottom:5px;text-align: right;"><?php echo number_format($total_pendapatan,0)  ?></th>
				  
				   
				 
				 
            </tr>
        </tfoot>
			</table> 
		</div>
		 <b style="font-weight:bold;">PENGELUARAN</b> 
		  <div class="dt-responsive table-responsive">
			<table id="basic-btn2" class="table table-bordered nowrap">			
				<thead style="background-color:lightgrey;font-weight:bold;">  
                   <tr> 
				     
					<td style="padding-top:5px;padding-bottom:5px;">Uraian</td>				 
					<td style="width:100px;padding-top:5px;padding-bottom:5px;">Nominal</td>
					<td style="width:120px;padding-top:5px;padding-bottom:5px;">Total</td> 
					 
					 
                   </tr>  
                </thead> 
				<?php
				 if($akses==0){ 
				  if(isset($_POST["rekap"])){
					  $qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun` ,SUM(tb_aruskas.`nominal`) AS total
	FROM `pato_db`.`tb_aruskas`
	INNER JOIN `pato_db`.`tb_akun` 
	ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
	WHERE tb_aruskas.tipe='PENGELUARAN' AND tb_aruskas.`id_outlet`=$id_outlet	
	AND tb_aruskas.`tanggal` BETWEEN '$startdate' AND '$enddate'	      
        GROUP BY tb_aruskas.id_akun
        ORDER BY tb_akun.nama ASC"; 
				  }else{
					 $qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun`,SUM(tb_aruskas.`nominal`) AS total 
	FROM `pato_db`.`tb_aruskas`
	INNER JOIN `pato_db`.`tb_akun` 
	ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
	WHERE tb_aruskas.tipe='PENGELUARAN'  
	AND tb_aruskas.`tanggal` BETWEEN '$startdate' AND '$enddate'	      
        GROUP BY tb_aruskas.id_akun
        ORDER BY tb_akun.nama ASC"; 
				  }
				
				 }else{
					$qry = "SELECT `tb_aruskas`.*, `tb_akun`.`nama` AS `nama_akun` ,SUM(tb_aruskas.`nominal`) AS total
	FROM `pato_db`.`tb_aruskas`
	INNER JOIN `pato_db`.`tb_akun` 
	ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)					 
	WHERE tb_aruskas.tipe='PENGELUARAN' AND tb_aruskas.`id_outlet`=$id_outlet	
	AND tb_aruskas.`tanggal` BETWEEN '$startdate' AND '$enddate'	      
        GROUP BY tb_aruskas.id_akun
        ORDER BY tb_akun.nama ASC"; 
				 }
				 
				$stmt = $pdo->prepare($qry);
				$stmt->execute();
				$total_pengeluaran=0;
				while ($row = $stmt->fetch()) {
				 $total_pengeluaran=$total_pengeluaran+$row["total"];
                echo '
					
                     <tr> ';
				
				echo '
			 
					  <td style="padding-top:5px;padding-bottom:5px;">'.$row["nama_akun"].'</td>  		
					 
                     <td style="padding-top:5px;padding-bottom:5px;text-align: right;">'.number_format($row["total"],0).'</td> 
					 <td style="padding-top:5px;padding-bottom:5px;"> </td> 
					 
					 
					 
				  
                      </tr>  
                               ';  
                          }  
			?>
			<tfoot>
            <tr>
                
            
                 <th colspan="2" style="padding-top:5px;padding-bottom:5px;padding-left:30px;">Total Pengeluaran</th>
				  <th style="padding-top:5px;padding-bottom:5px;text-align: right;"><?php echo number_format($total_pengeluaran,0)  ?></th>
				  
				   
				 
				 
            </tr>
        </tfoot>
			</table> 
		</div>
		<?php 
		 
		$grand_total=$total_pendapatan-$total_pengeluaran;
		?>
		<blockquote class="blockquote blockquote-reverse "  style="border-top: 1px dashed #eceeef;">
              <p class="m-b-0" style="font-weight:bold; font-size:16px;">Total Laba Rugi : Rp<?php echo number_format($grand_total,0)  ?></p>
			  
        </blockquote>
		 
		<blockquote class="blockquote blockquote-reverse" style="border-top: 1px dashed #eceeef;">
           <a href="labarugidetail?from=<?php echo $startdate."&to=".$enddate."&id_outlet=".$id_outlet; ?>" target="_blank"  class="btn btn-primary waves-light"><i class='fa fa-list'></i> Detail Data</a> 	   
			   <a href="prtpdf-labarugi?from=<?php echo $startdate."&to=".$enddate."&id_outlet=".$id_outlet; ; ?>" target="_blank" class="btn waves-light" style="background-color:coral;border-color:red;color:white;"><i class='fa fa-file-pdf-o'></i> Print PDF</a> 
				<a href="prtxls-labarugi?from=<?php echo $startdate."&to=".$enddate."&id_outlet=".$id_outlet; ; ?>" class="btn btn-success waves-light"><i class='fa fa-file-excel-o'></i> Export Excel</a> 			   
        </blockquote>
		
														</div>
														  
													</div>
												</div>
											</div>
											<!-- [ page content ] end -->
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- [ style Customizer ] start -->
						<div id="styleSelector">
						</div>
						<!-- [ style Customizer ] end -->
					</div>
				</div>
			</div>
		</div>
		<!-- Warning Section Starts -->
		<!-- Older IE warning message -->
    <!--[if lt IE 10]>
    <div class="ie-warning">
        <h1>Warning!!</h1>
        <p>You are using an outdated version of Internet Explorer, please upgrade
            <br/>to any of the following web browsers to access this website.
        </p>
        <div class="iew-container">
            <ul class="iew-download">
                <li>
                    <a href="http://www.google.com/chrome/">
                        <img src="../files/assets/images/browser/chrome.png" alt="Chrome">
                        <div>Chrome</div>
                    </a>
                </li>
                <li>
                    <a href="https://www.mozilla.org/en-US/firefox/new/">
                        <img src="../files/assets/images/browser/firefox.png" alt="Firefox">
                        <div>Firefox</div>
                    </a>
                </li>
                <li>
                    <a href="http://www.opera.com">
                        <img src="../files/assets/images/browser/opera.png" alt="Opera">
                        <div>Opera</div>
                    </a>
                </li>
                <li>
                    <a href="https://www.apple.com/safari/">
                        <img src="../files/assets/images/browser/safari.png" alt="Safari">
                        <div>Safari</div>
                    </a>
                </li>
                <li>
                    <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                        <img src="../files/assets/images/browser/ie.png" alt="">
                        <div>IE (9 & above)</div>
                    </a>
                </li>
            </ul>
        </div>
        <p>Sorry for the inconvenience!</p>
    </div>
    <![endif]-->
    <!-- Warning Section Ends -->
    <!-- Required Jquery -->
    <script type="text/javascript" src="../files/bower_components/jquery/js/jquery.min.js"></script>
    <script type="text/javascript" src="../files/bower_components/jquery-ui/js/jquery-ui.min.js"></script>
    <script type="text/javascript" src="../files/bower_components/popper.js/js/popper.min.js"></script>
    <script type="text/javascript" src="../files/bower_components/bootstrap/js/bootstrap.min.js"></script>
    <!-- waves js -->
    <script src="../files/assets/pages/waves/js/waves.min.js"></script>
    <!-- jquery slimscroll js -->
    <script type="text/javascript" src="../files/bower_components/jquery-slimscroll/js/jquery.slimscroll.js"></script>
    <script src="../files/assets/js/pcoded.min.js"></script>
    <script src="../files/assets/js/vertical/vertical-layout.min.js"></script>
    <!-- Custom js -->
    <script type="text/javascript" src="../files/assets/js/script.min.js"></script>
<!-- data-table js -->
<script src="../files/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="../files/bower_components/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="../files/assets/pages/data-table/js/jszip.min.js"></script>
 
<script src="../files/assets/pages/data-table/js/vfs_fonts.js"></script>
<script src="../files/assets/pages/data-table/extensions/buttons/js/dataTables.buttons.min.js"></script>
<script src="../files/assets/pages/data-table/extensions/buttons/js/buttons.flash.min.js"></script>
<script src="../files/assets/pages/data-table/extensions/buttons/js/jszip.min.js"></script>
<script src="../files/assets/pages/data-table/extensions/buttons/js/vfs_fonts.js"></script>
<script src="../files/assets/pages/data-table/extensions/buttons/js/buttons.colVis.min.js"></script>
<script src="../files/bower_components/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="../files/bower_components/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="../files/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../files/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="../files/bower_components/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
	<script>  
$(document).ready(function() {
    $('#basic-btn').DataTable( {
        "order": [[ 6, "desc" ]],
		 "pageLength": 25, 
		initComplete: function () {
            this.api().columns([2,3]).every( function () {
                var column = this;
                var select = $('<select class="form-control"><option value=""></option></select>')
                    .appendTo( $(column.footer()).empty() )
                    .on( 'change', function () {
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );
 
                        column
                            .search( val ? '^'+val+'$' : '', true, false )
                            .draw();
                    } );
 
                column.data().unique().sort().each( function ( d, j ) {
                    select.append( '<option value="'+d+'">'+d.substr(0,30)+'</option>' )
                } );
            } );
        }
    } );
} );

 </script> 
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>