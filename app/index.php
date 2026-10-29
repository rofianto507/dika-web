<?php 
session_start();
include_once("../config/configuration.php");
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
	<title><?php echo $app_name; ?> | Beranda</title>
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
															 $startDate = date('Y-m-01', strtotime($filter_str));
															$endDate   = date('Y-m-t', strtotime($filter_str));
															
															// 2. Siapkan Variabel Penampung
															$daily_stats = []; // Array untuk menampung data per tanggal
															$total_order = 0;  // Total Penjualan (Omzet)
															$total_modal = 0;  // Total Modal (HPP)
															$jml_order   = 0;  // Total Transaksi
															$qty_order   = 0;  // Total Barang Terjual
															
															// 3. Query Optimized (Hanya 1 Query Utama dengan JOIN)
															// Logika: Ambil data penjualan, join ke detail, join ke produk untuk ambil harga modal
															$sql = "SELECT
																	DATE(p.datecreated) as tgl,
																	COUNT(*) as total_transaksi,
																	-- omzet bersih = subtotal item dikurangi diskon transaksi (pajak & service bukan pendapatan usaha)
																	SUM(t.subtotal - p.diskon) as omzet,
																	SUM(t.qty) as items_sold,
																	SUM(t.hpp) as total_hpp
																FROM tb_penjualan p
																JOIN (SELECT dp.id_penjualan, SUM(dp.subtotal) as subtotal, SUM(dp.qty) as qty, SUM(dp.qty * prod.harga_modal) as hpp
																	FROM tb_detail_penjualan dp
																	JOIN tb_produk prod ON dp.id_produk = prod.id
																	GROUP BY dp.id_penjualan) t ON t.id_penjualan = p.id
																WHERE p.status = 1
																AND p.datecreated >= :start AND p.datecreated < DATE_ADD(:end, INTERVAL 1 DAY)"; // rentang langsung agar indeks tanggal terpakai
															// Tambahan filter jika bukan admin (akses != 0)
															if($akses != 0){
																$sql .= " AND p.id_mitra = :id_mitra";
															}

															$sql .= " GROUP BY DATE(p.datecreated)";

															$stmt = $pdo->prepare($sql);
															$stmt->bindParam(':start', $startDate);
															$stmt->bindParam(':end', $endDate);
															
															if($akses != 0){
																$stmt->bindParam(':id_mitra', $id_mitra);
															}
															
															$stmt->execute();
															
															// Masukkan hasil query ke array asosiatif biar mudah dipanggil
															while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
																$daily_stats[$row['tgl']] = $row;
																
																// Hitung Grand Total sekalian
																$jml_order   += $row['total_transaksi'];
																$total_order += $row['omzet'];
																$qty_order   += $row['items_sold'];
																$total_modal += $row['total_hpp'];
															}

															// 4. Siapkan Data untuk Chart (Looping Hari untuk Grafik)
															// Loop ini ringan karena tidak ada query database di dalamnya
															$jumlahHari = date('t', strtotime($startDate));
															$label_array = [];
															$data_array  = [];

															for ($i = 0; $i < $jumlahHari; $i++) {
																$currDate = date('Y-m-d', strtotime($startDate . " +$i day"));
																
																// Cek apakah ada data di tanggal ini dari hasil query tadi
																if(isset($daily_stats[$currDate])) {
																	$val = $daily_stats[$currDate]['total_transaksi'];
																} else {
																	$val = 0;
																}

																$label_array[] = "'".$currDate."'";
																$data_array[]  = "'".$val."'";
															}

															// Gabungkan array jadi string untuk ChartJS
															$label = implode(",", $label_array);
															$total = implode(",", $data_array); // Ini variabel data chart (jumlah transaksi)
															
															// Hitung Laba
															$laba = $total_order - $total_modal;
														 
															 
															?>
															 <div class="box-body">
															  <canvas id="barChart" width="400" height="300"></canvas>
															</div> 
												 
											<div class="row">											
												<div class="col-xl-3 col-md-6">
													<div class="card prod-p-card card-red">
														<div class="card-body">
															<div class="row align-items-center m-b-30">
																<div class="col">
																	<h6 class="m-b-5 text-white">Penjualan (setelah diskon)</h6>
																	<h3 class="m-b-0 f-w-700 text-white">Rp<?php echo number_format($total_order,0); ?></h3>
																</div>
																<div class="col-auto">
																	<i class="fas fa-money-bill-alt text-c-red f-18"></i>
																</div>
															</div>
															<a href="penjualan"><p class="m-b-0 text-white">Lihat detail</p></a>
														</div>
													</div>
												</div>
												<div class="col-xl-3 col-md-6">
													<div class="card prod-p-card card-blue">
														<div class="card-body">
															<div class="row align-items-center m-b-30">
																<div class="col">
																	<h6 class="m-b-5 text-white">Total Keuntungan</h6>
																	 <h3 class="m-b-0 f-w-700 text-white">Rp<?php echo number_format($laba,0); ?></h3>
																</div>
																<div class="col-auto">
																	<i class="fas fa-dollar-sign text-c-green f-18"></i>
																</div>
															</div>
															<a href=""><p class="m-b-0 text-white">Modal Rp<?php echo number_format($total_modal,0); ?> </p></a>
														</div>
													</div>
												</div>
											 
												<div class="col-xl-3 col-md-6">
													<div class="card prod-p-card card-green">
														<div class="card-body">
															<div class="row align-items-center m-b-30">
																<div class="col">
																	<h6 class="m-b-5 text-white">Total Transaksi</h6>
																	<h3 class="m-b-0 f-w-700 text-white"><?php echo number_format($jml_order,0); ?></h3>
																</div>
																<div class="col-auto">
																	<i class="fas fa-database text-c-blue f-18"></i>
																	
																</div>
															</div>
															<a href="penjualan"><p class="m-b-0 text-white">Lihat detail</p></a>
															
														</div>
													</div>
												</div>
												<div class="col-xl-3 col-md-6">
													<div class="card prod-p-card card-yellow">
														<div class="card-body">
															<div class="row align-items-center m-b-30">
																<div class="col">
																	<h6 class="m-b-5 text-white">Produk Terjual</h6>
																	<h3 class="m-b-0 f-w-700 text-white"><?php echo number_format($qty_order,0); ?></h3>
																</div>
																<div class="col-auto">
																	<i class="fas fa-tags text-c-yellow f-18"></i>
																</div>
															</div>
														   <a href="penjualan"><p class="m-b-0 text-white">Lihat detail</p></a>
														</div>
													</div>
												</div>
												</div>
												</div>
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