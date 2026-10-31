<?php 
session_start();
include_once("../config/configuration.php");
$menu="menu_produk"; 
if($_SESSION["user"]!="" && $_SESSION["pass"]!=""){ 
$akses=$_SESSION["akses"];
	$alamat=$_SESSION["alamat"];
	 
	$username=$_SESSION["user"];
	$nama=$_SESSION["nama"];
	$logo=$_SESSION["logo"];
	$alamat=$_SESSION["alamat"];
	$kode=$_SESSION["kode"];
	$akses=$_SESSION["akses"];
	$id_mitra=$_SESSION["id_mitra"];
	$qry="SELECT*from tb_produk where id_mitra=? order by datecreated desc limit 1 ";
															$stmt = $pdo->prepare($qry);
															$stmt->execute([$id_mitra]);
															if($row = $stmt->fetch()){
																$no = $row['id']+1;
																	$nums_no=strlen($no);
																	if($nums_no=='1'){
																		$dNo='00000';
																	}else if($nums_no=='2'){
																		$dNo='0000';
																	}else if($nums_no=='3'){
																		$dNo='000';
																	}else if($nums_no=='4'){
																		$dNo='00';
																	}else if($nums_no=='5'){
																		$dNo='0';
																	}else{
																		$dNo='';
																	}
																	$kd=$kode.'-'.$dNo.$no;
															}else{
																	$kd=$kode.'-000001';
															}		
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Add Produk</title>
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
	                                            <h5>Produk</h5>
	                                            <span>Masukan data produk</span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                                <a href="produk"><i class="feather icon-home"></i> Produk</a>
	                                            </li>
	                                            <li class="breadcrumb-item">
	                                                <a href="#!">Add Produk</a>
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
														if($_POST["mitra"]){
													 															
															$ekstensi_diperbolehkan	= array('png','jpg','jpeg');
															$nama_file = $_FILES['file']['name'];

															$x = explode('.', $nama_file);
															$ekstensi = strtolower(end($x));
															$ukuran	= $_FILES['file']['size'];
															$file_tmp = $_FILES['file']['tmp_name'];
															$currdate=date('Y_m_d_H_i_s');
															
															$nama=addslashes($_POST["nama"]);
															$deskripsi=addslashes($_POST["deskripsi"]);
															$harga_modal=$_POST["harga_modal"];
															$kode=$_POST["kode"];
															$tipe=$_POST["tipe"];
															$harga_jual=$_POST["harga_jual"];
															$harga_grosir=$_POST["harga_jual"];
															$stok=$_POST["stok"];
															$id_uom=$_POST["id_uom"];
															$id_kategori=$_POST["id_kategori"];
															$path='foto_produk/'.$currdate.'_'.$kd.'_'.$nama_file;
															if($ukuran < 1024000){
																if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
																	$qry = "insert into tb_produk set tipe=?,kode=?,nama=?,deskripsi=?,foto=?,harga_modal=?,harga_jual=?,harga_grosir=?,stok=?,id_uom=?,id_kategori=?,id_mitra=?";
																	$stmt = $pdo->prepare($qry);	
																	if($stmt->execute([$tipe,$kode,$nama,$deskripsi,$path,$harga_modal,$harga_jual,$harga_grosir,$stok,$id_uom,$id_kategori,$id_mitra])){
																		move_uploaded_file($file_tmp, $path);
																		echo "<meta http-equiv='refresh' content='0; url=produk'>";
																		echo "<div class='alert alert-success alert-dismissable'>
																									  <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
																										<b>Berhasil menambah data.</b>
																									</div>";
																	}else{
																		echo "<div class='alert alert-danger alert-dismissable'>
																									  <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
																										<b>Gagal menambah data.</b>
																									</div>";
																	}
															}else{ 
																	echo "<div class='alert alert-warning alert-dismissable'>
																  <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
																	<b>Ekstensi file harus PNG, JPG, JPEG </b>
																</div>";
																}
															}else{
																 
															 
															echo "<div class='alert alert-warning alert-dismissable'>
																					  <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
																							<b>Ukuran file tidak boleh lebih dari 1 MB</b>
																					</div>";
														
																		}	 
														}
														?> 
														<div class="card-block">
															<form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Kode</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="kode" id="kode" value="<?php echo $kd; ?>" required readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Nama</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="nama" placeholder="Name" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Deskripsi</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="deskripsi" placeholder="Description" >
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Harga Modal</label>
                                                                <div class="col-sm-10">
                                                                    <input type="number" class="form-control" name="harga_modal" placeholder="Cost" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Harga Jual</label>
                                                                <div class="col-sm-10">
                                                                    <input type="number" class="form-control" name="harga_jual" placeholder="Price" required>
                                                                </div>
                                                            </div>
															 
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Stok</label>
                                                                <div class="col-sm-10">
                                                                    <input type="number" class="form-control" name="stok" value="0" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Satuan</label>
                                                                <div class="col-sm-10">                                                                 
																	  <select name="id_uom"  class="form-control select2" required>
																		<?php 
 
																	 
																		if($akses==0){
																			 $qrySatuan = "SELECT*from tb_uom where status=0 ";
																		 }else{
																			$qrySatuan = "SELECT*from tb_uom where status=0 and id_mitra in(0,$id_mitra)";
																		 }
																		$stmt = $pdo->prepare($qrySatuan);
																		$stmt->execute();
																		echo "<option value='1' selected>Pcs</option>";
																		while ($row2 = $stmt->fetch()) {
																			echo "<option value='".$row2['id']."'>".$row2['nama']."</option>";
																		}
																		 	
																		?>
																		</select>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Kategori</label>
                                                                <div class="col-sm-10">
                                                                      <select name="id_kategori"  class="form-control select2" required>
																		<?php 
																		 
																		$qrySatuan="select* from tb_kategori where status=0 and id_mitra=$id_mitra";
																		$stmt = $pdo->prepare($qrySatuan);
																		$stmt->execute();
																		echo "<option value='' selected>Pilih kategori</option>";
																		while ($row2 = $stmt->fetch()) {
																			echo "<option value='".$row2['id']."'>".$row2['nama']."</option>";
																		}
																		 	
																		?>
																		</select>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Tipe</label>
                                                                <div class="col-sm-10">                                                                 
																	  <select name="tipe" id="tipe"  class="form-control select2">
																		<?php 
																		 
																		echo "<option value='' selected></option>";
																	    echo "<option value='FOOD'>FOOD</option>";
																		echo "<option value='BEVERAGE'>BEVERAGE</option>";
																		 	
																		?>
																		</select>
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
	<script>
	 $("#tipe").change(function(){
        var tipe = $("#tipe").val();
 
		if(tipe=="FOOD"){
			 $("#kode").val("<?php echo $kd;  ?>F");
		}else if(tipe=="BEVERAGE"){
			$("#kode").val("<?php echo $kd;  ?>B");
		}else{
			$("#kode").val("<?php echo $kd;  ?>");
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