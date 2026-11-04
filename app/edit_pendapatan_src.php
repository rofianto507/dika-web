<?php 
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
$menu="menu_sesi"; 
if($_SESSION["user"]!="" && $_SESSION["pass"]!=""){ 
$akses=$_SESSION["akses"];
	$alamat=$_SESSION["alamat"];
	$id_mitra=$_SESSION["id_mitra"];
	$username=$_SESSION["user"];
	$nama=$_SESSION["nama"];
	$logo=$_SESSION["logo"];
	$src=(string)$_GET["src"];
	$admin = ((string)$akses === "0");
	$qry = "SELECT
	`tb_aruskas`.*
	, `tb_akun`.`nama` AS `nama_akun`
	, `tb_outlet`.`nama` AS `nama_outlet`
	, `tb_mitra`.`nama` AS `nama_mitra`
FROM
	`pato_db`.`tb_aruskas`
	INNER JOIN `pato_db`.`tb_akun` 
		ON (`tb_aruskas`.`id_akun` = `tb_akun`.`id`)
	INNER JOIN `pato_db`.`tb_mitra` 
		ON (`tb_aruskas`.`id_mitra` = `tb_mitra`.`id`)
	INNER JOIN `pato_db`.`tb_outlet` 
		ON (`tb_aruskas`.`id_outlet` = `tb_outlet`.`id`) where tb_aruskas.src=?".($admin ? "" : " and tb_aruskas.id_mitra=?")." limit 1";
	$stmt = $pdo->prepare($qry);
	$stmt->execute($admin ? [$src] : [$src, $id_mitra]);
	$row = $stmt->fetch();
	// hanya pemilik jurnal (mitra) atau super admin; selain itu dianggap tidak ada
	if($src === "" || !$row){
		http_response_code(404);
		echo "Data tidak ditemukan.";
		exit;
	}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Edit Pendapatan</title>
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
	                                        <i class="fa fa-edit bg-c-blue"></i>
	                                        <div class="d-inline">
	                                            <h5> Pendapatan </h5>
	                                            <span> Masuk data pendapatan</span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                                <a href="pendapatan"><i class="feather icon-home"></i> Pendapatan</a>
	                                            </li>
	                                            <li class="breadcrumb-item">
	                                                <a href="#!">Edit Pendapatan</a>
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
														if(isset($_POST["mitra"]) && !csrf_valid()){
																echo "<div class='alert alert-danger'><b>Sesi formulir kedaluwarsa.</b> Muat ulang halaman lalu coba lagi.</div>";
															}else if(isset($_POST["mitra"])){
																$id_akun=(int)$_POST["id_akun"];
																$keterangan=trim((string)$_POST["keterangan"]);
																$tanggal=(string)$_POST["tanggal"];
																$id_outlet=(int)$_POST["id_outlet"];
																// akun harus akun pendapatan aktif; outlet harus milik mitra jurnal ini
																$cekAkun=$pdo->prepare("select 1 from tb_akun where id=? and status=0 and kategori='PENDAPATAN'");
																$cekAkun->execute([$id_akun]);
																$cekOutlet=$pdo->prepare("select 1 from tb_outlet where id=? and id_mitra=?");
																$cekOutlet->execute([$id_outlet, $row["id_mitra"]]);
																$tglOk=preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) && strtotime($tanggal) !== false;
																if(!$cekAkun->fetchColumn() || !$cekOutlet->fetchColumn() || $keterangan === "" || !$tglOk){
																	echo "<div class='alert alert-danger'><b>Data tidak valid.</b></div>";
																}else{
																	// nominal tidak bisa diubah dari form; kondisi id_mitra mencegah mengubah jurnal mitra lain
																	$qry = "update tb_aruskas set id_akun=?,keterangan=CONCAT(?, IF(metode IS NULL OR metode='', '', CONCAT(' - ', metode))),tanggal=?,id_outlet=? where src=? and id_mitra=?";
																	$stmt = $pdo->prepare($qry);
																	if($stmt->execute([$id_akun,$keterangan,$tanggal,$id_outlet,$src,$row["id_mitra"]])){
																		echo "<meta http-equiv='refresh' content='0; url=pendapatan'>";
																		echo "<div class='alert alert-success alert-dismissable'><b>Berhasil menyimpan data.</b></div>";
																	}else{
																		echo "<div class='alert alert-danger alert-dismissable'><b>Gagal menyimpan data.</b></div>";
																	}
																}
															}
															?> 
														<div class="card-block">
															<form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
								<?php echo csrf_field(); ?>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Username</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["username"]); ?>" name="username" readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Akun</label>
                                                                <div class="col-sm-10">                                                                 
																	  <select name="id_akun"  class="form-control select2" required>
																		<?php 
																		 
																		$qrySatuan="select* from tb_akun where status=0 and kategori='PENDAPATAN'" ;
																		$stmt = $pdo->prepare($qrySatuan);
																		$stmt->execute();
																		echo "<option value='".(int)$row['id_akun']."' selected>".e($row['nama_akun'])."</option>";
																		while ($row2 = $stmt->fetch()) {
																			echo "<option value='".$row2['id']."'>".$row2['nama']."</option>";
																		}
																		 	
																		?>
																		</select>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Keterangan</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["keterangan"]); ?>" name="keterangan" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Nominal</label>
                                                                <div class="col-sm-10">
                                                                    <input type="number" class="form-control" value="<?php $sm=$pdo->prepare("select coalesce(sum(nominal),0) from tb_aruskas where src=? and id_mitra=?"); $sm->execute([$src,$row["id_mitra"]]); echo e($sm->fetchColumn()); ?>" name="nominal" readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Tanggal</label>
                                                                <div class="col-sm-10">
                                                                    <input type="date" class="form-control" value="<?php echo $row["tanggal"]; ?>" name="tanggal" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Outlet</label>
                                                                <div class="col-sm-10">                                                                 
																	  <select name="id_outlet"  class="form-control select2" required>
																		<?php 
																		 
																		$qrySatuan="select* from tb_outlet where status=0 and id_mitra=$id_mitra";
																		$stmt = $pdo->prepare($qrySatuan);
																		$stmt->execute();
																		echo "<option value='".(int)$row['id_outlet']."' selected>".e($row['nama_outlet'])."</option>";
																		while ($row2 = $stmt->fetch()) {
																			echo "<option value='".$row2['id']."'>".$row2['nama']."</option>";
																		}
																		 	
																		?>
																		</select>
                                                                </div>
                                                            </div>
													
															  <div class="box-footer">
																  <input type="submit" name="mitra" value="Simpan" class="btn btn-primary pull-right btn-mini" /> <a href="javascript:history.go(-1)" class="btn btn-danger pull-right btn-mini">Kembali</a>  
																</div> 
															</form>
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
 
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>