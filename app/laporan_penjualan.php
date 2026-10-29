<?php 
session_start();
include_once("../config/configuration.php");
$menu="menu_report_sales"; 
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
	<title><?php echo $app_name; ?> | Laporan Penjualan</title>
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
	                                            <h5>Laporan Penjualan</h5>
	                                            <span>Disini dapat melihat pelaporan transaksi Penjualan</span>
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
														}
													 
												?>
                                                    <div class="card-header">
                                                       <form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
																<div class="row">
																	<label class="form-label col-sm-6 col-lg-7 col-form-label"> <h5><?php  echo "Sales Report ".$filter_str; ?> </h5></label>
																	<div class="col-sm-6 col-lg-5">
																		<div class="input-group input-group-button">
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
															 <div class="dt-responsive table-responsive">
		 
			<table id="basic-btn" class="table table-striped table-bordered nowrap">			
				<thead>  
                   <tr> 
				     
					<td>Kode</td>
					<td>Nama</td>
					<td>Kategori</td> 
					<td>Tipe</td> 
					<td>Qty</td>
					<td>Cost</td> 
					<td>Amount</td> 
					 
                   </tr>  
                </thead> 
				<?php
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
        WHERE tb_produk.`id_mitra`=$id_mitra 
        GROUP BY tb_produk.id
        ORDER BY amount DESC"; 
				 }
				//echo $qry;
				$stmt = $pdo->prepare($qry);
				$stmt->execute();
				$total_amount=0;
				while ($row = $stmt->fetch()) {
				 $total_amount=$total_amount+$row["amount"];
                echo '
					
                     <tr> ';
				
				echo '
			 
					  <td>'.$row["kode"].'</td>  		
					<td>'.$row["nama"].'</td>  	
				 <td>'.$row["kategori"].'</td> 
					<td>'.$row["tipe"].'</td>  	
                     <td>'.number_format($row["qty"],0).'</td> 
					 <td>'.number_format($row["cost"],0).'</td> 
					 <td>'.number_format($row["amount"],0).'</td> 
					 
					 
				  
                      </tr>  
                               ';  
                          }  
			?>
			<tfoot>
            <tr>
                
                <th></th>
                 <th></th>
				  <th></th>
				   <th></th>
				    <th></th>
				 <th></th>
				 <th></th>
				 
				 
            </tr>
        </tfoot>
			</table> 
		</div>
		<?php 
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
		$grand_total=$total_amount-$diskon+$pajak+$service;
		?>
		<blockquote class="blockquote blockquote-reverse "  style="border-top: 1px dashed #eceeef;">
              <p class="m-b-0" style="font-weight:bold">Total Amount : Rp<?php echo number_format($total_amount,0)  ?></p>
			  <p class="m-b-0">Discount : Rp<?php echo number_format($diskon,0)  ?></p>
			  <p class="m-b-0">Tax : Rp<?php echo number_format($pajak,0)  ?></p>
			  <p class="m-b-0">Service : Rp<?php echo number_format($service,0)  ?></p>
        </blockquote>
		<blockquote class="blockquote blockquote-reverse" style="border-top: 1px dashed #eceeef;">
              <p class="m-b-0" style="font-weight:bold">Grand Total : Rp<?php echo number_format($grand_total,0)  ?></p>
			  
        </blockquote>
		<blockquote class="blockquote blockquote-reverse" style="border-top: 1px dashed #eceeef;">
              
			   <a href="prtpdf-sales?from=<?php echo $startdate."&to=".$enddate; ?>" target="_blank" class="btn waves-light" style="background-color:coral;border-color:red;color:white;"><i class='fa fa-file-pdf-o'></i> Print PDF</a> 
				<a href="prtxls_sales.php?from=<?php echo $startdate."&to=".$enddate; ?>"  class="btn btn-success waves-light"><i class='fa fa-file-excel-o'></i> Export Excel</a> 			   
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