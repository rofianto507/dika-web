<?php 
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
$menu="menu_kasir"; 
if($_SESSION["user"]!="" && $_SESSION["pass"]!=""){ 
$akses=$_SESSION["akses"];
	$alamat=$_SESSION["alamat"];
	$id_mitra=$_SESSION["id_mitra"];
	$username=$_SESSION["user"];
	$nama=$_SESSION["nama"];
	$logo=$_SESSION["logo"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Add Kasir</title>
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
	                                        <i class="fa fa-plus-square-o bg-c-blue"></i>
	                                        <div class="d-inline">
	                                            <h5>Kasir</h5>
	                                            <span>Masukan data kasir</span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                                <a href="kasir"><i class="feather icon-home"></i> Kasir</a>
	                                            </li>
	                                            <li class="breadcrumb-item">
	                                                <a href="#!">Add Kasir</a>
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
	$id_outlet = (int)$_POST["id_outlet"];
	$password_plain = (string)$_POST["password"];
	$nama = trim((string)$_POST["nama"]);
	// outlet harus aktif dan milik mitra yang login (super admin boleh outlet mana saja)
	$admin = ((string)$akses === "0");
	$cekOutlet = $pdo->prepare($admin ? "SELECT id_mitra FROM tb_outlet WHERE id=? AND status=0" : "SELECT id_mitra FROM tb_outlet WHERE id=? AND status=0 AND id_mitra=?");
	$cekOutlet->execute($admin ? [$id_outlet] : [$id_outlet, $id_mitra]);
	$id_mitra_outlet = $cekOutlet->fetchColumn();
	$cekUser = $pdo->prepare("SELECT 1 FROM tb_user WHERE username=?");
	$cekUser->execute([$username]);
	if($id_mitra_outlet === false){
		echo "<div class='alert alert-warning'><b>Pilih outlet yang valid.</b></div>";
	}else if(!preg_match('/^[A-Za-z0-9_.-]{3,32}$/', $username)){
		echo "<div class='alert alert-warning'><b>Username 3-32 karakter: huruf, angka, titik, garis bawah, atau strip.</b></div>";
	}else if($cekUser->fetchColumn()){
		echo "<div class='alert alert-warning'><b>Gagal menambah data.</b> Username sudah terdaftar di sistem</div>";
	}else if(strlen($password_plain) < 8){
		echo "<div class='alert alert-warning'><b>Password minimal 8 karakter.</b></div>";
	}else if($nama === ""){
		echo "<div class='alert alert-warning'><b>Nama wajib diisi.</b></div>";
	}else if($ukuran <= 0 || $ukuran >= 1024000){
		echo "<div class='alert alert-warning'><b>Ukuran file tidak boleh lebih dari 1 MB</b></div>";
	}else if(!in_array($ekstensi, $ekstensi_diperbolehkan, true) || @getimagesize($file_tmp) === false){
		echo "<div class='alert alert-warning'><b>Foto harus berupa gambar PNG, JPG, atau JPEG</b></div>";
	}else{
		$path = 'foto_user/'.date('Y_m_d_H_i_s').'_'.bin2hex(random_bytes(6)).'.'.$ekstensi;
		if(!move_uploaded_file($file_tmp, $path)){
			echo "<div class='alert alert-danger'><b>Gagal menyimpan foto.</b></div>";
		}else{
			try{
				$pdo->beginTransaction();
				$pdo->prepare("INSERT INTO tb_user SET username=?,password=?,nama=?,foto=?,akses=2")->execute([$username, hash_password($password_plain), $nama, $path]);
				$pdo->prepare("INSERT INTO tb_petugas SET username=?,id_mitra=?,id_outlet=?")->execute([$username, $id_mitra_outlet, $id_outlet]);
				$pdo->commit();
				echo "<meta http-equiv='refresh' content='0; url=kasir'>";
				echo "<div class='alert alert-success'><b>Berhasil menambah data.</b></div>";
			}catch(Throwable $e){
				if($pdo->inTransaction()){
					$pdo->rollBack();
				}
				@unlink($path);
				error_log("tambah kasir: ".$e->getMessage());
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
                                                                <label class="form-label col-sm-2 col-form-label">Outlet</label>
                                                                <div class="col-sm-10">                                                                 
																	  <select name="id_outlet"  class="form-control select2" required>
																		<?php 
																		 
																		$qrySatuan="select* from tb_outlet where status=0 and id_mitra=$id_mitra";
																		$stmt = $pdo->prepare($qrySatuan);
																		$stmt->execute();
																		echo "<option value='' selected disabled>Pilih outlet</option>";
																		while ($row2 = $stmt->fetch()) {
																			echo "<option value='".(int)$row2['id']."'>".e($row2['nama'])."</option>";
																		}
																		 	
																		?>
																		</select>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Username</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="username" required maxlength="32" pattern="[A-Za-z0-9_.\-]{3,32}">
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
 
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>