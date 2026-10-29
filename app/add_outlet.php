<?php 
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
$menu="menu_outlet"; 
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
	<title><?php echo $app_name; ?> | Add Outlet</title>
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
	                                            <h5>Outlet </h5>
	                                            <span>Masukan data outlet</span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                                <a href="outlet"><i class="feather icon-home"></i> Outlet</a>
	                                            </li>
	                                            <li class="breadcrumb-item">
	                                                <a href="#!">Add Outlet</a>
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
																												// pajak & service dalam persen dari subtotal, dibatasi 0-100
														function persen_outlet($v){
															$v = str_replace(',', '.', trim((string)$v));
															if($v === '' || !is_numeric($v)){ return null; }
															$v = (float)$v;
															return ($v < 0 || $v > 100) ? null : round($v, 2);
														}
														$admin = ((string)$akses === "0");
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
															$path='foto_outlet/'.$currdate.'_'.$kode.'_'.preg_replace('/[^A-Za-z0-9._-]/', '_', basename($nama_file));
															// mitra hanya bisa menambah outlet untuk dirinya sendiri; super admin memilih mitra
															$id_mitra_baru = $admin ? (int)$_POST["id_mitra"] : (int)$id_mitra;
															$nama=trim($_POST["nama"]);
															$alamat=trim($_POST["alamat"]);
															$hp=trim($_POST["hp"]);
															$pajak=persen_outlet($_POST["pajak"]);
															$service=persen_outlet($_POST["service"]);
															if($pajak === null || $service === null){
																echo "<div class='alert alert-warning'><b>Pajak dan service harus angka persen antara 0 dan 100.</b></div>";
															}else if($id_mitra_baru <= 0){
																echo "<div class='alert alert-warning'><b>Pilih mitra terlebih dahulu.</b></div>";
															}else if($ukuran >= 1024000){
																echo "<div class='alert alert-warning'><b>Ukuran file tidak boleh lebih dari 1 MB</b></div>";
															}else if(!in_array($ekstensi, $ekstensi_diperbolehkan, true) || @getimagesize($file_tmp) === false){
																echo "<div class='alert alert-warning'><b>Foto harus berupa gambar PNG, JPG, atau JPEG</b></div>";
															}else if(!move_uploaded_file($file_tmp, $path)){
																echo "<div class='alert alert-danger'><b>Gagal menyimpan foto.</b></div>";
															}else{
																$stmt = $pdo->prepare("insert into tb_outlet set id_mitra=?,nama=?,alamat=?,hp=?,foto=?,pajak=?,service=?");
																if($stmt->execute([$id_mitra_baru,$nama,$alamat,$hp,$path,$pajak,$service])){
																	echo "<meta http-equiv='refresh' content='0; url=outlet'>";
																	echo "<div class='alert alert-success'><b>Berhasil menambah data.</b></div>";
																}else{
																	echo "<div class='alert alert-danger'><b>Gagal menambah data.</b></div>";
																}
															}
														}
														?> 
														<div class="card-block">
															<form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
																<?php echo csrf_field(); ?>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Mitra</label>
                                                                <div class="col-sm-10">                                                                 
																	  <?php if($admin){ ?>
																		<select name="id_mitra" class="form-control select2" required>
																			<option value="" selected disabled>Pilih mitra</option>
																			<?php
																			$stmt = $pdo->prepare("select id,nama from tb_mitra where status=0 order by nama");
																			$stmt->execute();
																			while ($row2 = $stmt->fetch()) {
																				echo "<option value='".(int)$row2['id']."'>".e($row2['nama'])."</option>";
																			}
																			?>
																		</select>
																		<?php }else{ ?>
																		<input type="text" class="form-control" value="<?php echo e($nama); ?>" readonly>
																		<?php } ?>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Nama</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="nama" required>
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
																<label class="form-label col-sm-2 col-form-label">Pajak (%)</label>
																<div class="col-sm-10">
																	<input type="number" class="form-control" name="pajak" value="0" min="0" max="100" step="0.01" required>
																	<small class="text-muted">Persen dari subtotal. Isi 0 bila tidak memungut pajak.</small>
																</div>
															</div>
															<div class="row mb-3">
																<label class="form-label col-sm-2 col-form-label">Service (%)</label>
																<div class="col-sm-10">
																	<input type="number" class="form-control" name="service" value="0" min="0" max="100" step="0.01" required>
																	<small class="text-muted">Persen dari subtotal. Isi 0 bila tidak memungut service.</small>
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