<?php 
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
$menu="menu_mitra"; 
if($_SESSION["user"]!="" && $_SESSION["pass"]!=""){ 
$akses=$_SESSION["akses"];
	// Halaman khusus super admin; mitra diarahkan ke profil usahanya sendiri
	if((string)$akses !== "0"){ header("Location: profil-usaha"); exit; }
	$alamat=$_SESSION["alamat"];
	$id_mitra=$_SESSION["id_mitra"];
	$username=$_SESSION["user"];
	$nama=$_SESSION["nama"];
	$logo=$_SESSION["logo"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Add Mitra</title>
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
		<!-- Peta lokasi: Leaflet (di-host sendiri) + OpenStreetMap -->
		<script src="../files/bower_components/leaflet/dist/leaflet.js"></script>
		<link rel="stylesheet" href="../files/bower_components/leaflet/dist/leaflet.css" />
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
	                                        <i class="fa fa-plus-square-o bg-c-blue"></i>
	                                        <div class="d-inline">
	                                            <h5>Mitra</h5>
	                                            <span>Masukan data mitra</span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                                <a href="mitra"><i class="feather icon-home"></i> Mitra</a>
	                                            </li>
	                                            <li class="breadcrumb-item">
	                                                <a href="#!">Add Mitra</a>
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
	$ekstensi_diperbolehkan = array('png','jpg','jpeg');
	$nama_file = (string)$_FILES['file']['name'];
	$ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
	$ukuran = (int)$_FILES['file']['size'];
	$file_tmp = $_FILES['file']['tmp_name'];
	$username = trim((string)$_POST["username"]);
	$kode = trim((string)$_POST["kode"]);
	$alamat = trim((string)$_POST["alamat"]);
	$hp = trim((string)$_POST["hp"]);
	$email = trim((string)$_POST["email"]);
	$deskripsi = trim((string)$_POST["deskripsi"]);
	$latitude = trim((string)$_POST["latitude"]);
	$longitude = trim((string)$_POST["longitude"]);
	$password_plain = (string)$_POST["password"];
	$nama = trim((string)$_POST["nama"]);
	$cekUser = $pdo->prepare("SELECT 1 FROM tb_user WHERE username=?");
	$cekUser->execute([$username]);
	$cekKode = $pdo->prepare("SELECT 1 FROM tb_mitra WHERE kode=?");
	$cekKode->execute([$kode]);
	if(!preg_match('/^[A-Za-z0-9_.-]{3,32}$/', $username)){
		echo "<div class='alert alert-warning'><b>Username 3-32 karakter: huruf, angka, titik, garis bawah, atau strip.</b></div>";
	}else if($cekUser->fetchColumn()){
		echo "<div class='alert alert-warning'><b>Gagal menambah data.</b> Username sudah terdaftar di sistem</div>";
	}else if(strlen($password_plain) < 8){
		echo "<div class='alert alert-warning'><b>Password minimal 8 karakter.</b></div>";
	}else if($nama === "" || $kode === "" || strlen($kode) > 32){
		echo "<div class='alert alert-warning'><b>Nama dan kode wajib diisi (kode maksimal 32 karakter).</b></div>";
	}else if($cekKode->fetchColumn()){
		echo "<div class='alert alert-warning'><b>Kode mitra sudah dipakai mitra lain.</b></div>";
	}else if($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)){
		echo "<div class='alert alert-warning'><b>Format email tidak valid.</b></div>";
	}else if(!is_numeric($latitude) || !is_numeric($longitude) || abs((float)$latitude) > 90 || abs((float)$longitude) > 180){
		echo "<div class='alert alert-warning'><b>Koordinat tidak valid.</b></div>";
	}else if($ukuran <= 0 || $ukuran >= 1024000){
		echo "<div class='alert alert-warning'><b>Ukuran file tidak boleh lebih dari 1 MB</b></div>";
	}else if(!in_array($ekstensi, $ekstensi_diperbolehkan, true) || @getimagesize($file_tmp) === false){
		echo "<div class='alert alert-warning'><b>Logo harus berupa gambar PNG, JPG, atau JPEG</b></div>";
	}else{
		$path = 'foto_user/'.date('Y_m_d_H_i_s').'_'.bin2hex(random_bytes(6)).'.'.$ekstensi;
		if(!move_uploaded_file($file_tmp, $path)){
			echo "<div class='alert alert-danger'><b>Gagal menyimpan foto.</b></div>";
		}else{
			try{
				$pdo->beginTransaction();
				$pdo->prepare("INSERT INTO tb_mitra SET username=?,nama=?,kode=?,logo=?,alamat=?,hp=?,email=?,deskripsi=?,latitude=?,longitude=?")->execute([$username,$nama,$kode,$path,$alamat,$hp,$email,$deskripsi,$latitude,$longitude]);
				$id_mitra_baru = (int)$pdo->lastInsertId();
				$pdo->prepare("INSERT INTO tb_user SET username=?,password=?,nama=?,foto=?,akses=1")->execute([$username,hash_password($password_plain),$nama,$path]);
				// outlet pertama dibuat otomatis dari data mitra
				$pdo->prepare("INSERT INTO tb_outlet SET id_mitra=?,nama=?,alamat=?,foto=?,hp=?")->execute([$id_mitra_baru,$nama,$alamat,$path,$hp]);
				$pdo->commit();
				echo "<meta http-equiv='refresh' content='0; url=mitra'>";
				echo "<div class='alert alert-success'><b>Berhasil menambah data.</b></div>";
			}catch(Throwable $e){
				if($pdo->inTransaction()){
					$pdo->rollBack();
				}
				@unlink($path);
				error_log("tambah mitra: ".$e->getMessage());
				echo "<div class='alert alert-danger'><b>Gagal menambah data.</b></div>";
			}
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
                                                                    <input type="text" class="form-control" name="username" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Password</label>
                                                                <div class="col-sm-10">
                                                                    <input type="password" class="form-control" name="password" required minlength="8">
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Nama</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="nama" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Kode</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="kode" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Alamat</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="alamat" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Hp</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="hp" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Email</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="email" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Deskripsi</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="deskripsi" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Foto</label>
                                                                <div class="col-sm-10">
                                                                   
																	  <input type="file" class="form-control"   name="file" required accept="image/*" onchange="loadFile(event)" />
																	  <img id="output" style="width:300px;padding-top:5px;"/>
																		<script>
																		  var loadFile = function(event) {
																			var output = document.getElementById('output');
																			output.src = URL.createObjectURL(event.target.files[0]);
																			output.onload = function() {
																			  URL.revokeObjectURL(output.src) // free memory
																			}
																		  };
																		</script>
                                                                </div>
                                                            </div>
															<hr/>
															<p id="warning"></p>															
															<div class="row mb-3">
                                                            
                                                                <div class="col-sm-12">
                                                                     <div id='map' style='  top: 0; bottom: 0; width: 100%; height: 300px;'></div>
																	  
                                                                </div>
																
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Latitude</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control"  value="-8.124438085032061" name="latitude" id="latitude" required readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Longitude</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control"  value="113.22437595903621" name="longitude" id="longitude" required readonly>
                                                                </div>
                                                            </div> 
															  <div class="box-footer">
																<input type="submit" name="mitra" value="Simpan" class="btn btn-primary pull-right btn-mini" /> <a href="javascript:history.go(-1)" class="btn btn-danger pull-right btn-mini">Batal</a>  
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
	<script>
			

 $(function() {
            $( "#tanggal" ).datepicker({
				format: 'yyyy-mm-dd'
			});	
         });
</script>
<script src="js/peta-lokasi.js"></script>
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>