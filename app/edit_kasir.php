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
	$alamat=$_SESSION["alamat"];
	$kode=$_SESSION["kode"];
	$akses=$_SESSION["akses"];
	$nmr=(int)$_GET["nmr"];
		$admin = ((string)$akses === "0");
		// hanya akun kasir (akses 2) milik mitra yang login; super admin boleh semua kasir
		$qry = "SELECT tb_user.*, pt.id_outlet, pt.id_mitra AS id_mitra_petugas
			, tb_mitra.nama AS nama_mitra, tb_outlet.nama AS nama_outlet
			FROM tb_user
			INNER JOIN tb_petugas pt ON pt.id=(SELECT MAX(p2.id) FROM tb_petugas p2 WHERE p2.username=tb_user.username)
			INNER JOIN tb_outlet ON tb_outlet.id=pt.id_outlet
			INNER JOIN tb_mitra ON tb_mitra.id=pt.id_mitra
			WHERE tb_user.id=? AND tb_user.akses=2".($admin ? "" : " AND pt.id_mitra=?");
		$stmt = $pdo->prepare($qry);
		$stmt->execute($admin ? [$nmr] : [$nmr, $id_mitra]);
		$row = $stmt->fetch();
		if(!$row){
			http_response_code(404);
			echo "Kasir tidak ditemukan.";
			exit;
		}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Edit Kasir</title>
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
		<link rel="stylesheet" type="text/css" href="../files/assets/css/component.css">
 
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
	                                                <a href="#!">Edit Kasir</a>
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
	$id_outlet = (int)$_POST["id_outlet"];
	$nama_baru = trim((string)$_POST["nama"]);
	// outlet baru harus aktif dan milik mitra kasir ini
	$cekOutlet = $pdo->prepare("SELECT 1 FROM tb_outlet WHERE id=? AND status=0 AND id_mitra=?");
	$cekOutlet->execute([$id_outlet, $row["id_mitra_petugas"]]);
	$ganti_foto = ($ukuran > 0);
	if(!$cekOutlet->fetchColumn()){
		echo "<div class='alert alert-warning'><b>Pilih outlet yang valid.</b></div>";
	}else if($nama_baru === ""){
		echo "<div class='alert alert-warning'><b>Nama wajib diisi.</b></div>";
	}else if($ganti_foto && $ukuran >= 1024000){
		echo "<div class='alert alert-warning'><b>Ukuran file tidak boleh lebih dari 1 MB</b></div>";
	}else if($ganti_foto && (!in_array($ekstensi, $ekstensi_diperbolehkan, true) || @getimagesize($file_tmp) === false)){
		echo "<div class='alert alert-warning'><b>Foto harus berupa gambar PNG, JPG, atau JPEG</b></div>";
	}else{
		$path = $row["foto"];
		$foto_lama = (string)$row["foto"];
		if($ganti_foto){
			$path = 'foto_user/'.date('Y_m_d_H_i_s').'_'.bin2hex(random_bytes(6)).'.'.$ekstensi;
		}
		if($ganti_foto && !move_uploaded_file($file_tmp, $path)){
			echo "<div class='alert alert-danger'><b>Gagal menyimpan foto.</b></div>";
		}else{
			try{
				$pdo->beginTransaction();
				$pdo->prepare("UPDATE tb_user SET nama=?,foto=? WHERE id=?")->execute([$nama_baru, $path, $nmr]);
				$pdo->prepare("UPDATE tb_petugas SET id_outlet=? WHERE username=? AND id_mitra=?")->execute([$id_outlet, $row["username"], $row["id_mitra_petugas"]]);
				$pdo->commit();
				echo "<meta http-equiv='refresh' content='0; url=kasir'>";
				echo "<div class='alert alert-success'><b>Berhasil update data.</b></div>";
			}catch(Throwable $e){
				if($pdo->inTransaction()){
					$pdo->rollBack();
				}
				if($ganti_foto){
					@unlink($path);
				}
				error_log("edit kasir $nmr: ".$e->getMessage());
				echo "<div class='alert alert-danger'><b>Gagal update data.</b></div>";
			}
		}
	}
}
?> 
														<div class="card-block">
														 <div class="modal fade" id="modal-ganti-password" tabindex="-1" role="dialog">
														 <?php 
														if(isset($_POST["gantipassword"])){
	$password=(string)$_POST["password"];
	$password2=(string)$_POST["password2"];
	if(!csrf_valid()){
		$pesan_pw = "Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.";
	}else if(strlen($password) < 8){
		$pesan_pw = "Password minimal 8 karakter";
	}else if($password !== $password2){
		$pesan_pw = "Ketik Ulang Password Tidak Identik";
	}else{
		$stmt = $pdo->prepare("UPDATE tb_user SET password=? WHERE id=?");
		if($stmt->execute([hash_password($password),$nmr])){
			// sesi aplikasi kasir lama tidak berlaku lagi setelah password diganti
			$pdo->prepare("UPDATE tb_api_token SET revoked=1 WHERE id_user=?")->execute([$nmr]);
			$pesan_pw = "Ubah Password Berhasil";
		}else{
			$pesan_pw = "Ubah Password Gagal!";
		}
	}
	echo "<script>alert(".json_encode($pesan_pw).");</script>";
}
?>
														 <form action="" method="post"  enctype="multipart/form-data" >
								<?php echo csrf_field(); ?>
															
															<div class="modal-dialog" role="document">
																<div class="modal-content">
																	 <div class="modal-header">
																		<h4 class="modal-title">Ganti Password <?php echo e($row["nama"]); ?></h4>
																		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
																		 
																		
																	</div>
																	<div class="modal-body">
																		<div class="row mb-3">
																			<label class="form-label col-sm-12 col-form-label">Password Baru</label>
																			<div class="col-sm-12">
																				<input type="password" class="form-control"  name="password" required>
																			</div>
																		</div>
																		<div class="row mb-3">
																			<label class="form-label col-sm-12 col-form-label">Ketik Ulang Password</label>
																			<div class="col-sm-12">
																				<input type="password" class="form-control"  name="password2" required>
																			</div>
																		</div>
																	</div>
																	 <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default btn-mini waves-effect " data-bs-dismiss="modal">Close</button>
                                                                      
																				<input type="submit" name="gantipassword" value="Simpan" class="btn btn-primary pull-right btn-mini waves-effect" /> 
                                                                            </div>
																</div>
															</div>
														 </form>
														 
														 </div>
															<form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
								<?php echo csrf_field(); ?>
														<div class="row mb-3">
                                                               
                                                                <div class="col-sm-12">
                                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#modal-ganti-password"   class="btn btn-warning pull-right btn-mini waves-effect">Ganti Password</button> 
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Username</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["username"]); ?>" readonly >
                                                                </div>
                                                            </div>
															 
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Outlet</label>
                                                                <div class="col-sm-10">                                                                 
																	  <select name="id_outlet"  class="form-control select2" required>
																		<?php 
																		 
																		$stmt = $pdo->prepare("select id,nama from tb_outlet where status=0 and id_mitra=? and id<>?");
											$stmt->execute([$row["id_mitra_petugas"], $row["id_outlet"]]);
																		echo "<option value='".(int)$row['id_outlet']."' selected>".e($row['nama_outlet'])."</option>";
																		while ($row2 = $stmt->fetch()) {
																			echo "<option value='".(int)$row2['id']."'>".e($row2['nama'])."</option>";
																		}
																		 	
																		?>
																		</select>
                                                                </div>
                                                            </div>
															 
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Nama</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["nama"]); ?>" name="nama" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Foto</label>
                                                                <div class="col-sm-10">
																	<img id="output" src="<?php echo e($row["foto"]); ?>" style="width:300px;padding-bottom:5px;" />
																<input type="file" class="form-control"   name="file" accept="image/*" onchange="loadFile(event)" />
																	  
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