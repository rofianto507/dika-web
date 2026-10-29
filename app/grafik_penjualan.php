<?php 
session_start();
include_once("../config/configuration.php");
$menu="menu_grafik"; 
if($_SESSION["user"]!="" && $_SESSION["pass"]!=""){ 
$akses=$_SESSION["akses"];
	$alamat=$_SESSION["alamat"];
	$id_mitra=$_SESSION["id_mitra"];
	$username=$_SESSION["user"];
	$nama=$_SESSION["nama"];
	$logo=$_SESSION["logo"];
	$alamat=$_SESSION["alamat"];
	$kode=$_SESSION["kode"];
	$akses=$_SESSION["akses"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Grafik Penjualan</title>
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
		<!-- Google font-->
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet"><link href="https://fonts.googleapis.com/css?family=Quicksand:500,700" rel="stylesheet">
		<!-- Required Fremwork -->
		<link rel="stylesheet" type="text/css" href="../files/bower_components/bootstrap/css/bootstrap.min.css">
		   <!-- waves.css -->
    <link rel="stylesheet" href="../files/assets/pages/waves/css/waves.min.css" type="text/css" media="all">
    <!-- font-awesome-n -->
    <link rel="stylesheet" type="text/css" href="../files/assets/css/font-awesome-n.min.css">
		<!-- feather icon -->
		<link rel="stylesheet" type="text/css" href="../files/assets/icon/feather/css/feather.css">
		<!-- Style.css -->
		<link rel="stylesheet" type="text/css" href="../files/assets/css/style.css">
		<link rel="stylesheet" type="text/css" href="../files/assets/css/widget.css">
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
				<!-- [ Header ] start -->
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
	                                        <i class="feather icon-watch bg-c-blue"></i>
	                                        <div class="d-inline">
	                                            <h5><?php echo $nama ?></h5>
	                                            <span><?php echo $alamat ?></span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                                <a href="index.html"><i class="feather icon-home"></i></a>
	                                            </li>
	                                            <li class="breadcrumb-item">
	                                                <a href="#!">Dashboard</a>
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
												<!-- product profit start -->
												<div class="col-lg-12">
                                                <!-- Owl corousel style 2 card start -->
                                                <div class="card">
												<?php 
													$filter_str = date("F Y", strtotime("now"));	
													$filter = date("Y-m", strtotime("now"));
																										
													if(isset($_POST["rekap"])){
															$filter =date("Y-m", strtotime($_POST['bulan']));															 
															$filter_str = date("F Y", strtotime($_POST['bulan']));				
														}
													 
													
													 
												?>
                                                    <div class="card-header">
                                                       <form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
																<div class="row">
																	<label class="form-label col-sm-6 col-lg-8 col-form-label"> <h5><?php  echo "Rekap ".$filter_str; ?> </h5></label>
																	<div class="col-sm-6 col-lg-4">
																		<div class="input-group input-group-button">
																			<input type="month" name="bulan" value="<?php echo $filter_str; ?>" class="form-control" placeholder="">                                                               
																			 <button class="btn btn-primary waves-effect waves-light" type="submit" name="rekap">
																				<i class="fa fa-search"></i>
																			</button>
																		</div>
																	</div>
																</div>
														</form>
                                                    </div>
													<div class="card-block">
													<?php 
														$tanggalAwal = date('Y-m', strtotime("$filter_str")) . '-01';
														$jumlahHari = date('t', strtotime($tanggalAwal));
														$label='';
														$total='';
														$jml_order=0;
														$total_order=0;
														$total_pabrik=0;
														$qty_order=0;
														for ($i = 0; $i < $jumlahHari; $i++) {
															$tanggal = date('Y-m-d', strtotime($tanggalAwal . " +$i day"));
															if($akses==0){
																$qry="SELECT  tb_penjualan.id  FROM tb_penjualan WHERE SUBSTR(datecreated,1,10)='$tanggal' AND `status`=1";
															}else{
																$qry="SELECT  tb_penjualan.id  FROM tb_penjualan WHERE SUBSTR(datecreated,1,10)='$tanggal' AND `status`=1 and id_mitra=$id_mitra";
															}
															
															$stmt = $pdo->prepare($qry);
															$stmt->execute();	
															$jml_order_temp=0;
															while($row = $stmt->fetch()){
																$id_order=$row["id"];
																$jml_order_temp++;
																if($akses==0){
																	$qry_produk="select id,harga_modal from tb_produk where status=0";
																}else{
																	$qry_produk="select id,harga_modal from tb_produk where status=0 and id_mitra=$id_mitra";
																}
																$stmt_produk = $pdo->prepare($qry_produk);
																$stmt_produk->execute();
																$qty_order_temp=0;
																$total_pabrik_temp=0;
																$total_order_temp=0;
																while($row_produk = $stmt_produk->fetch()){
																	$id_produk=$row_produk["id"];
																	$harga_pabrik=$row_produk["harga_modal"];
																	$qry_detail="SELECT qty,subtotal FROM tb_detail_penjualan WHERE `id_penjualan`=$id_order AND `id_produk`=$id_produk";
																	$stmt_detail = $pdo->prepare($qry_detail);
																	$stmt_detail->execute();
																	if($row_detail = $stmt_detail->fetch()){
																		$qty_order_temp=$qty_order_temp+$row_detail["qty"];
																		$total_order_temp=$total_order_temp+$row_detail["subtotal"];
																		$total_pabrik_temp=$total_pabrik_temp+($row_detail["qty"]*$harga_pabrik);
																		//echo $tanggal." : ".$total_pabrik_temp." - ".$total_order_temp." | ";
																	}
																}
																$qty_order=$qty_order+$qty_order_temp;
																$total_order=$total_order+$total_order_temp;
																$total_pabrik=$total_pabrik+$total_pabrik_temp;
															}
															$jml_order=$jml_order+$jml_order_temp;
															$total=$total."'".$jml_order_temp."',";
															$label=$label."'".$tanggal."',"; 
															$laba=$total_order-$total_pabrik;
															 
															
															
														}
													 
														 
														?>
														 <div class="box-body">
														  <canvas id="barChart" width="400" height="300"></canvas>
														</div> 
											 
										 
											</div>
											</div>
											</div>
											</div>
                                            <!-- product profit end -->
											<!--
											<div class="col-xl-4 col-md-4">
                                                <div class="card table-card" style="min-height:400px">
                                                    <div class="card-header">
                                                        <h5>Detail Penjualan</h5>
                                                        <div class="card-header-right">
                                                            <ul class="list-unstyled card-option">
                                                                <li class="first-opt"><i class="feather icon-chevron-left open-card-option"></i></li>
                                                                <li><i class="feather icon-maximize full-card"></i></li>
                                                                <li><i class="feather icon-minus minimize-card"></i></li>
                                                                <li><i class="feather icon-refresh-cw reload-card"></i></li>
                                                                <li><i class="feather icon-trash close-card"></i></li>
                                                                <li><i class="feather icon-chevron-left open-card-option"></i></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="table-responsive">
                                                            <table class="table table-hover m-b-0 without-header">
                                                                <tbody>
                                                                    <tr>
                                                                        <td>
                                                                            <div class="d-inline-block align-middle">                                                                               
                                                                                <div class="d-inline-block">                                                                                   
                                                                                     <p class="text-muted m-b-0">Penjualan Kotor</p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-end">
                                                                            <h6 class="f-w-100">Rp360.000</h6>
                                                                        </td>
                                                                    </tr>
																	<tr>
                                                                        <td>
                                                                            <div class="d-inline-block align-middle">                                                                               
                                                                                <div class="d-inline-block">                                                                                   
                                                                                     <p class="text-muted m-b-0">Potongan</p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-end">
                                                                            <h6 class="f-w-100">Rp24.000</h6>
                                                                        </td>
                                                                    </tr>
																	<tr>
                                                                        <td>
                                                                            <div class="d-inline-block align-middle">                                                                               
                                                                                <div class="d-inline-block">                                                                                   
                                                                                     <p class="text-muted m-b-0">Pajak</p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-end">
                                                                            <h6 class="f-w-100">Rp8.000</h6>
                                                                        </td>
                                                                    </tr>
																	<tr>
                                                                        <td>
                                                                            <div class="d-inline-block align-middle">                                                                               
                                                                                <div class="d-inline-block">                                                                                   
                                                                                      <h6>Total Penjualan</h6>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-end">
                                                                            <h6 class="f-w-700">Rp310.000</h6>
                                                                        </td>
                                                                    </tr>
                                                                     
                                                                    
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
											<div class="col-xl-4 col-md-4">
                                                <div class="card table-card"  style="min-height:400px">
                                                    <div class="card-header">
                                                        <h5>Produk Terlaris</h5>
                                                        <div class="card-header-right">
                                                            <ul class="list-unstyled card-option">
                                                                <li class="first-opt"><i class="feather icon-chevron-left open-card-option"></i></li>
                                                                <li><i class="feather icon-maximize full-card"></i></li>
                                                                <li><i class="feather icon-minus minimize-card"></i></li>
                                                                <li><i class="feather icon-refresh-cw reload-card"></i></li>
                                                                <li><i class="feather icon-trash close-card"></i></li>
                                                                <li><i class="feather icon-chevron-left open-card-option"></i></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="table-responsive">
                                                            <table class="table table-hover m-b-0 without-header">
                                                                <tbody>
                                                                    <tr>
                                                                        <td>
                                                                            <div class="d-inline-block align-middle">
                                                                                <img src="../files/assets/images/product/p1.jpg" alt="user image" class="img-radius img-40 align-top m-r-15">
                                                                                <div class="d-inline-block">
                                                                                    <h6>Dulux Cat Tembok RX</h6>
                                                                                    <p class="text-muted m-b-0">Rp60.000</p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-end">
                                                                            <h6 class="f-w-700">12</h6>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <div class="d-inline-block align-middle">
                                                                                <img src="../files/assets/images/product/p4.jpg" alt="user image" class="img-radius img-40 align-top m-r-15">
                                                                                <div class="d-inline-block">
                                                                                    <h6>Semen Tiga Roda</h6>
                                                                                    <p class="text-muted m-b-0">Rp46.000</p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-end">
                                                                            <h6 class="f-w-700">2</h6>
                                                                        </td>
                                                                    </tr> 
																	 
                                                                    
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
											<div class="col-xl-4 col-md-4">
                                                <div class="card table-card"  style="min-height:400px">
                                                    <div class="card-header">
                                                        <h5>Pelanggan Terbaik</h5>
                                                        <div class="card-header-right">
                                                            <ul class="list-unstyled card-option">
                                                                <li class="first-opt"><i class="feather icon-chevron-left open-card-option"></i></li>
                                                                <li><i class="feather icon-maximize full-card"></i></li>
                                                                <li><i class="feather icon-minus minimize-card"></i></li>
                                                                <li><i class="feather icon-refresh-cw reload-card"></i></li>
                                                                <li><i class="feather icon-trash close-card"></i></li>
                                                                <li><i class="feather icon-chevron-left open-card-option"></i></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="table-responsive">
                                                            <table class="table table-hover m-b-0 without-header">
                                                                <tbody>
                                                                    <tr>
                                                                        <td>
                                                                            <div class="d-inline-block align-middle">
                                                                                <img src="../files/assets/images/avatar-2.jpg" alt="user image" class="img-radius img-40 align-top m-r-15">
                                                                                <div class="d-inline-block">
                                                                                    <h6>Siti Condeimon</h6>
                                                                                    <p class="text-muted m-b-0">+6285608855332</p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-end">
                                                                            <h6 class="f-w-700">12</h6>
                                                                        </td>
                                                                    </tr>
                                                                     
																	 
                                                                    
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
											-->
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
	    <!-- Chart js -->
    <script type="text/javascript" src="../files/bower_components/chart.js/js/Chart.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0"></script>
	<script>
 	  
		 /*Bar chart*/
	var bar = document.getElementById("barChart").getContext('2d');
    
	var gradientFill = bar.createLinearGradient(500, 0, 100, 0);
	gradientFill.addColorStop(0, "#f3d3f7");
	gradientFill.addColorStop(0.5, "#fff");
	gradientFill.addColorStop(1, "#710193");
    var data1 = {
        labels: [<?php echo $label; ?>],
        datasets: [{
            label: "#Jumlah transaksi", 
			backgroundColor: 
               '#f3d3f7', 
			borderColor: 
				'#710193' 
				,
			fill: true,
			pointBackgroundColor : '#f3d3f7',
			pointBorderWidth: 2,
			pointBorderColor: '#710193',
			pointRadius:7,
			tension: 0.1,
            data: [<?php echo $total; ?>],
        } ]
    };
	var myBarChart = new Chart(bar, {
        type: 'line',
        data: data1,
        

        options: {
          scales: {
            yAxes: [{
              ticks: {
                beginAtZero: true
              }
            }]
          }
        }
    });
   

	</script>
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>