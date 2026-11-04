<?php 
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
include_once("../config/keuangan.php");
$menu="menu_aruskas"; 
if(!empty($_SESSION["user"]) && !empty($_SESSION["pass"])){ 
	$akses=$_SESSION["akses"];
	$alamat=$_SESSION["alamat"];
	$id_mitra=$_SESSION["id_mitra"];
	$username=$_SESSION["user"];
	$nama=$_SESSION["nama"];
	$logo=$_SESSION["logo"];
	$kode=$_SESSION["kode"];
	$sumber = isset($_POST["rekap"]) ? $_POST : ["startdate" => date("Y-m-01"), "enddate" => date("Y-m-d")];
	$f = keu_filter($pdo, $akses, $id_mitra, $sumber);
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Laporan Arus Kas</title>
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
	                                        <i class="fa fa-exchange bg-c-blue"></i>
	                                        <div class="d-inline">
	                                            <h5>Laporan Arus Kas</h5>
	                                            <span>Semua uang masuk dan keluar, saldo awal sampai saldo akhir</span>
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
<?php $JUDUL = "Arus Kas"; $ak = keu_arus_kas($pdo, $f); ?>
<div class="card-header">
	<form action="" method="post" class="form-horizontal">
		<div class="row">
			<label class="form-label col-sm-12 col-lg-5 col-form-label"><h5><?php echo e($JUDUL." ".date("d/m/Y", strtotime($f["dari"]))." - ".date("d/m/Y", strtotime($f["sampai"]))); ?></h5><br/><?php echo e($f["nama_outlet"]); ?></label>
			<div class="col-sm-12 col-lg-7">
				<div class="input-group input-group-button">
					<select name="id_outlet" class="form-control">
						<option value="0">Semua outlet</option>
						<?php foreach(keu_daftar_outlet($pdo, $akses, $id_mitra) as $o){ ?>
							<option value="<?php echo (int)$o["id"]; ?>"<?php echo (int)$o["id"] === $f["id_outlet"] ? " selected" : ""; ?>><?php echo e($o["nama"]); ?></option>
						<?php } ?>
					</select>
					<input type="date" name="startdate" class="form-control" value="<?php echo e($f["dari"]); ?>" required>
					<input type="date" name="enddate" class="form-control" value="<?php echo e($f["sampai"]); ?>" required>
					<button class="btn btn-primary waves-effect waves-light" type="submit" name="rekap"><i class="fa fa-search"></i></button>
				</div>
			</div>
		</div>
	</form>
</div>
<div class="card-block">
<div class="dt-responsive table-responsive">
<table class="table table-bordered nowrap">
	<thead style="background-color:lightgrey;font-weight:bold;"><tr><td>Uraian</td><td style="width:160px;text-align:right">Nominal</td></tr></thead>
	<tbody>
	<tr style="background-color:#f4f6f8"><th>SALDO AWAL</th><th style="text-align:right"><?php echo e(keu_rp($ak["saldo_awal"])); ?></th></tr>
	<tr><td colspan="2"><b>KAS MASUK</b></td></tr>
	<?php foreach($ak["masuk"] as $jenis => $baris){ ?>
		<tr><td colspan="2" style="padding-left:15px"><i><?php echo e(KEU_JENIS_AKUN[$jenis] ?? $jenis); ?></i></td></tr>
		<?php foreach($baris as $r){ ?>
			<tr><td style="padding-left:30px"><?php echo e($r["nama"]); ?></td><td style="text-align:right"><?php echo e(keu_rp($r["total"])); ?></td></tr>
		<?php } ?>
	<?php } ?>
	<tr><th>Total Kas Masuk</th><th style="text-align:right"><?php echo e(keu_rp($ak["total_masuk"])); ?></th></tr>
	<tr><td colspan="2"><b>KAS KELUAR</b></td></tr>
	<?php foreach($ak["keluar"] as $jenis => $baris){ ?>
		<tr><td colspan="2" style="padding-left:15px"><i><?php echo e(KEU_JENIS_AKUN[$jenis] ?? $jenis); ?></i></td></tr>
		<?php foreach($baris as $r){ ?>
			<tr><td style="padding-left:30px"><?php echo e($r["nama"]); ?></td><td style="text-align:right"><?php echo e(keu_rp($r["total"])); ?></td></tr>
		<?php } ?>
	<?php } ?>
	<tr><th>Total Kas Keluar</th><th style="text-align:right">(<?php echo e(keu_rp($ak["total_keluar"])); ?>)</th></tr>
	<tr><th>Kenaikan (penurunan) kas</th><th style="text-align:right"><?php echo e(keu_rp($ak["total_masuk"] - $ak["total_keluar"])); ?></th></tr>
	</tbody>
	<tfoot><tr style="background-color:#e9f7ef"><th style="font-size:16px">SALDO AKHIR</th><th style="text-align:right;font-size:16px"><?php echo e(keu_rp($ak["saldo_akhir"])); ?></th></tr></tfoot>
</table>
</div>
<?php if($ak["per_metode"]){ ?>
<h6 style="font-weight:bold">Pendapatan per metode bayar</h6>
<table class="table table-sm table-bordered" style="max-width:420px">
	<?php foreach($ak["per_metode"] as $r){ ?>
		<tr><td><?php echo e($r["metode"]); ?></td><td style="text-align:right"><?php echo e(keu_rp($r["total"])); ?></td></tr>
	<?php } ?>
</table>
<?php } ?>
<?php if($ak["selisih_sesi"]){ ?>
<h6 style="font-weight:bold">Selisih kas laci per sesi</h6>
<div class="table-responsive"><table class="table table-sm table-bordered">
	<thead style="background-color:lightgrey"><tr><td>Sesi</td><td>Kasir</td><td>Tutup</td><td style="text-align:right">Kas awal</td><td style="text-align:right">Kas akhir</td><td style="text-align:right">Selisih</td></tr></thead>
	<?php foreach($ak["selisih_sesi"] as $r){ ?>
		<tr><td><a href="sesi-edit-<?php echo (int)$r["id"]; ?>"><?php echo e($r["kode"]); ?></a></td><td><?php echo e($r["username"]); ?></td><td><?php echo e(substr((string)$r["dateend"], 0, 16)); ?></td>
		<td style="text-align:right"><?php echo e(keu_rp($r["kas_awal"])); ?></td><td style="text-align:right"><?php echo e(keu_rp($r["kas_akhir"])); ?></td>
		<td style="text-align:right" class="<?php echo abs((float)$r["selisih"]) >= 1 ? "text-danger" : ""; ?>"><?php echo e(keu_rp($r["selisih"])); ?></td></tr>
	<?php } ?>
</table></div>
<?php } ?>
<blockquote class="blockquote blockquote-reverse" style="border-top: 1px dashed #eceeef;">
	<?php $qs = "from=".e($f["dari"])."&to=".e($f["sampai"])."&id_outlet=".(int)$f["id_outlet"]; ?>
	<a href="labarugidetail?<?php echo $qs; ?>" target="_blank" class="btn btn-primary waves-light"><i class='fa fa-list'></i> Detail Data</a>
	<a href="prtpdf-labarugi?<?php echo $qs; ?>&jenis=ak" target="_blank" class="btn waves-light" style="background-color:coral;border-color:red;color:white;"><i class='fa fa-file-pdf-o'></i> Print PDF</a>
	<a href="prtxls-labarugi?<?php echo $qs; ?>&jenis=ak" class="btn btn-success waves-light"><i class='fa fa-file-excel-o'></i> Export Excel</a>
</blockquote>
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
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>
