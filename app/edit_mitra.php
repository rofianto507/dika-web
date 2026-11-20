<?php 
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
$menu="menu_mitra"; 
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
	// Super admin boleh mengedit mitra mana pun (mitra-edit-<id>); mitra hanya profil usahanya sendiri (profil-usaha)
	$admin = ((string)$akses === "0");
	if(!$admin && !empty($_GET["nmr"]) && (int)$_GET["nmr"] !== (int)$id_mitra){
		header("Location: profil-usaha");
		exit;
	}
	$nmr = ($admin && !empty($_GET["nmr"])) ? (int)$_GET["nmr"] : (int)$id_mitra;
	$milik_sendiri = ((int)$nmr === (int)$id_mitra);
	$kembali = ($admin && !empty($_GET["nmr"])) ? "mitra" : "profil-usaha";
	$qry = "SELECT
    `tb_mitra`.*,
	tb_user.id as id_user
FROM
    `pato_db`.`tb_mitra`
    INNER JOIN `pato_db`.`tb_user` 
        ON (`tb_mitra`.`username` = `tb_user`.`username`) where tb_mitra.id=?";
	$stmt = $pdo->prepare($qry);
	$stmt->execute([$nmr]);
	$row = $stmt->fetch();
	if(!$row){
		http_response_code(404);
		echo "Data mitra tidak ditemukan.";
		exit;
	}
	$id_user=$row["id_user"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | <?php echo $kembali == "mitra" ? "Edit Mitra" : "Profil Usaha"; ?></title>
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
	                                        <i class="fa fa-edit bg-c-blue"></i>
	                                        <div class="d-inline">
	                                            <h5><?php echo $kembali == "mitra" ? "Mitra" : "Profil Usaha"; ?></h5>
	                                           <span><?php echo $kembali == "mitra" ? "Masukan data mitra" : "Nama, logo, dan kontak usaha Anda"; ?></span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                                <a href="<?php echo $kembali; ?>"><i class="feather icon-home"></i> <?php echo $kembali == "mitra" ? "Mitra" : "Profil Usaha"; ?></a>
	                                            </li>
	                                            <li class="breadcrumb-item">
	                                                <a href="#!"><?php echo $kembali == "mitra" ? "Edit Mitra" : "Ubah Data"; ?></a>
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
																$ekstensi_diperbolehkan	= array('png','jpg','jpeg');
																$nama_file = $_FILES['file']['name'];
																$x = explode('.', $nama_file);
																$ekstensi = strtolower(end($x));
																$ukuran	= $_FILES['file']['size'];
																$file_tmp = $_FILES['file']['tmp_name'];
																$currdate=date('Y_m_d_H_i_s');

																// username dan kode diambil dari data tersimpan, bukan dari form (tidak bisa dimanipulasi)
																$username=$row["username"];
																$nama=trim($_POST["nama"]);
																$kode=$admin ? trim($_POST["kode"]) : $row["kode"];
																$alamat=trim($_POST["alamat"]);
																$hp=trim($_POST["hp"]);
																$email=trim($_POST["email"]);
																$deskripsi=trim($_POST["deskripsi"]);
																$latitude=$_POST["latitude"];
																$longitude=$_POST["longitude"];
																$path=null;
																$pesan_gagal="";
																if($ukuran > 0){
																	if($ukuran >= 1024000){
																		$pesan_gagal="Ukuran file tidak boleh lebih dari 1 MB";
																	}else if(!in_array($ekstensi, $ekstensi_diperbolehkan, true) || @getimagesize($file_tmp) === false){
																		$pesan_gagal="File harus berupa gambar PNG, JPG, atau JPEG";
																	}else{
																		$path='foto_user/'.$currdate.'_'.preg_replace('/[^A-Za-z0-9._-]/', '_', basename($nama_file));
																		if(!move_uploaded_file($file_tmp, $path)){
																			$pesan_gagal="Gagal menyimpan file logo";
																		}
																	}
																}
																if($pesan_gagal != ""){
																	echo "<div class='alert alert-warning'><b>".e($pesan_gagal)."</b></div>";
																}else{
																	$logo_baru = $path ?: $row["logo"];
																	$stmt = $pdo->prepare("update tb_mitra set nama=?,kode=?,logo=?,alamat=?,hp=?,email=?,deskripsi=?,latitude=?,longitude=? where id=?");
																	$ok = $stmt->execute([$nama,$kode,$logo_baru,$alamat,$hp,$email,$deskripsi,$latitude,$longitude,$nmr]);
																	if($ok){
																		if($path){
																			$pdo->prepare("update tb_user set nama=?,foto=? where username=?")->execute([$nama,$path,$username]);
																		}else{
																			$pdo->prepare("update tb_user set nama=? where username=?")->execute([$nama,$username]);
																		}
																		// data di header ikut diperbarui jika mengubah profil sendiri
																		if($milik_sendiri){
																			$_SESSION["nama"]=$nama;
																			$_SESSION["alamat"]=$alamat;
																			$_SESSION["hp"]=$hp;
																			$_SESSION["email"]=$email;
																			$_SESSION["deskripsi"]=$deskripsi;
																			$_SESSION["kode"]=$kode;
																			if($path){ $_SESSION["logo"]=$path; }
																		}
																		echo "<meta http-equiv='refresh' content='1; url=".$kembali."'>";
																		echo "<div class='alert alert-success'><b>Berhasil update data.</b></div>";
																	}else{
																		echo "<div class='alert alert-danger'><b>Gagal update data.</b></div>";
																	}
																}
															}

															?> 
														<div class="card-block">
														 <div class="modal fade" id="modal-ganti-password" tabindex="-1" role="dialog">
														 <?php 
														if(isset($_POST["gantipassword"])){
														$password=(string)($_POST["password"] ?? "");
														$password2=(string)($_POST["password2"] ?? "");
														if(!csrf_valid()){
															$pesan_pw="Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.";
														}else if(strlen($password)<8){
															$pesan_pw="Gagal! Password minimal 8 karakter";
														}else if($password!==$password2){
															$pesan_pw="Gagal! Ketik Ulang Password Tidak Identik";
														}else{
															$stmt = $pdo->prepare("update tb_user set password=? where id=?");
															if($stmt->execute([hash_password($password),$id_user])){
																// sesi aplikasi kasir lama tidak berlaku lagi setelah password diganti
																$pdo->prepare("UPDATE tb_api_token SET revoked=1 WHERE id_user=?")->execute([$id_user]);
																$pesan_pw="Ubah Password Berhasil";
															}else{
																$pesan_pw="Ubah Password Gagal!";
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
                                                                    <input type="text" class="form-control" value="<?php echo e($row["username"]); ?>" name="username"   readonly >
                                                                </div>
                                                            </div> 
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Nama</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["nama"]); ?>" name="nama" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Kode</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["kode"]); ?>" name="kode" required <?php echo $admin ? "" : "readonly"; ?>>
																			<?php if(!$admin){ ?><small class="text-muted">Kode dipakai pada nomor transaksi dan kode produk, hanya bisa diubah oleh admin DIKA.</small><?php } ?>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Alamat</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["alamat"]); ?>" name="alamat" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Hp</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["hp"]); ?>" name="hp" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Email</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["email"]); ?>" name="email" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Deskripsi</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["deskripsi"]); ?>" name="deskripsi" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Logo</label>
                                                                <div class="col-sm-10">
																	<img id="output" src="<?php echo e($row["logo"]); ?>" style="width:300px;padding-bottom:5px;" />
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
                                                                    <input type="text" class="form-control"  value="<?php echo e($row["latitude"]); ?>" name="latitude" id="latitude" required readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Longitude</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control"  value="<?php echo e($row["longitude"]); ?>" name="longitude" id="longitude" required readonly>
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
	 $("#tipe").change(function(){
        var tipe = $("#tipe").val();
 
		if(tipe=="FOOD"){
			 $("#kode").val("<?php echo $row['kode'];  ?>F");
		}else if(tipe=="BEVERAGE"){
			$("#kode").val("<?php echo $row['kode'];  ?>B");
		}else{
			$("#kode").val("<?php echo $row['kode'];  ?>");
		}
            
        });
	</script>
	<script>
     
</script>
<script src="js/peta-lokasi.js"></script>
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>