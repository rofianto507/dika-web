<?php 
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
$menu="menu_produk"; 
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
	$qry = "SELECT
    `tb_produk`.*
    , `tb_kategori`.`nama` AS nama_kategori
    ,tb_uom.nama AS nama_uom,
	(SELECT COALESCE(SUM(tb_stok.`stok`),0) FROM tb_stok WHERE tb_stok.`id_produk`=tb_produk.id AND tb_stok.`tipe`='ADDITION')
-(SELECT COALESCE(SUM(tb_stok.`stok`),0) FROM tb_stok WHERE tb_stok.`id_produk`=tb_produk.id AND tb_stok.`tipe`='DEDUCTION')
 AS on_hand
FROM
    `pato_db`.`tb_produk`
    left JOIN `pato_db`.`tb_kategori` 
        ON (`tb_produk`.`id_kategori` = `tb_kategori`.`id`)
    left JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`) where tb_produk.id=?";
	$stmt = $pdo->prepare($qry);
	$stmt->execute([$nmr]);
	$row = $stmt->fetch();
	// hanya pemilik produk (mitra) atau super admin; selain itu dianggap tidak ada
	if(!$row || (!$admin && (int)$row["id_mitra"] !== (int)$id_mitra)){
		http_response_code(404);
		echo "Produk tidak ditemukan.";
		exit;
	}
	$id_mitra_produk = (int)$row["id_mitra"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Edit Produk</title>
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
	                                                <a href="#!">Edit Produk</a>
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
	$nama_baru = trim((string)$_POST["nama"]);
	$deskripsi = trim((string)$_POST["deskripsi"]);
	$harga_modal = trim((string)$_POST["harga_modal"]);
	$harga_jual = trim((string)$_POST["harga_jual"]);
	$harga_grosir = isset($_POST["jual"]) ? trim((string)$_POST["jual"]) : $row["harga_grosir"];
	if($harga_grosir === ""){ $harga_grosir = null; }
	$id_uom = (int)$_POST["id_uom"];
	$id_kategori = (int)$_POST["id_kategori"];
	$kode_baru = trim((string)$_POST["kode"]);
	$tipe_baru = (string)$_POST["tipe"];
	$promo = !empty($_POST["promo"]) ? 1 : 0;
	$favorit = !empty($_POST["favorit"]) ? 1 : 0;
	// satuan: milik mitra produk atau bawaan (id_mitra 0); kategori: milik mitra produk (atau tetap kategori semula)
	$cekUom = $pdo->prepare("SELECT 1 FROM tb_uom WHERE id=? AND id_mitra IN (0,?)");
	$cekUom->execute([$id_uom, $id_mitra_produk]);
	$cekKat = $pdo->prepare("SELECT 1 FROM tb_kategori WHERE id=? AND id_mitra=?");
	$cekKat->execute([$id_kategori, $id_mitra_produk]);
	$cekKode = $pdo->prepare("SELECT 1 FROM tb_produk WHERE kode=? AND id_mitra=? AND id<>?");
	$cekKode->execute([$kode_baru, $id_mitra_produk, $nmr]);
	$ganti_foto = ($ukuran > 0);
	if($nama_baru === ""){
		echo "<div class='alert alert-warning'><b>Nama wajib diisi.</b></div>";
	}else if(!is_numeric($harga_modal) || !is_numeric($harga_jual) || (float)$harga_modal < 0 || (float)$harga_jual < 0 || ($harga_grosir !== null && (!is_numeric($harga_grosir) || (float)$harga_grosir < 0))){
		echo "<div class='alert alert-warning'><b>Harga harus berupa angka tidak negatif.</b></div>";
	}else if(!$cekUom->fetchColumn() && $id_uom !== (int)$row["id_uom"]){
		echo "<div class='alert alert-warning'><b>Satuan tidak valid.</b></div>";
	}else if(!$cekKat->fetchColumn() && $id_kategori !== (int)$row["id_kategori"]){
		echo "<div class='alert alert-warning'><b>Kategori tidak valid.</b></div>";
	}else if($kode_baru === "" || strlen($kode_baru) > 32 || $cekKode->fetchColumn()){
		echo "<div class='alert alert-warning'><b>Kode produk kosong, terlalu panjang, atau sudah dipakai produk lain.</b></div>";
	}else if(!in_array($tipe_baru, ["FOOD", "BEVERAGE", (string)$row["tipe"]], true)){
		echo "<div class='alert alert-warning'><b>Tipe tidak valid.</b></div>";
	}else if($ganti_foto && $ukuran >= 1024000){
		echo "<div class='alert alert-warning'><b>Ukuran file tidak boleh lebih dari 1 MB</b></div>";
	}else if($ganti_foto && (!in_array($ekstensi, $ekstensi_diperbolehkan, true) || @getimagesize($file_tmp) === false)){
		echo "<div class='alert alert-warning'><b>Foto harus berupa gambar PNG, JPG, atau JPEG</b></div>";
	}else{
		$path = $row["foto"];
		if($ganti_foto){
			$path = 'foto_produk/'.date('Y_m_d_H_i_s').'_'.bin2hex(random_bytes(6)).'.'.$ekstensi;
		}
		if($ganti_foto && !move_uploaded_file($file_tmp, $path)){
			echo "<div class='alert alert-danger'><b>Gagal menyimpan foto.</b></div>";
		}else{
			$qry = "UPDATE tb_produk SET kode=?,tipe=?,nama=?,deskripsi=?,harga_modal=?,harga_jual=?,harga_grosir=?,id_uom=?,id_kategori=?,is_promo=?,favorit=?,foto=? WHERE id=? AND id_mitra=?";
			$stmt = $pdo->prepare($qry);
			if($stmt->execute([$kode_baru,$tipe_baru,$nama_baru,$deskripsi,$harga_modal,$harga_jual,$harga_grosir,$id_uom,$id_kategori,$promo,$favorit,$path,$nmr,$id_mitra_produk])){
				echo "<meta http-equiv='refresh' content='0; url=produk'>";
				echo "<div class='alert alert-success'><b>Berhasil update data.</b></div>";
			}else{
				if($ganti_foto){
					@unlink($path);
				}
				echo "<div class='alert alert-danger'><b>Gagal update data.</b></div>";
			}
		}
	}
}
?> 
														<div class="card-block">
															<form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
								<?php echo csrf_field(); ?>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label"></label>
                                                                <div class="col-sm-10">
																	<?php 
																		if($row["is_promo"]==0){
																				$promo_val="";
																			}else{
																				$promo_val="checked";
																			}
																		if($row["favorit"]==0){
																				$favorit_val="";
																			}else{
																				$favorit_val="checked";
																			}
																			//$promo_val="checked";
																		?>
																	<div class="checkbox-color checkbox-primary">
																	  <input name="promo" id="promo" <?php echo $promo_val ?> type="checkbox" >
																	  <label class="form-label" for="promo">
																		Promo
																	  </label>
																	</div>
																	<div class="checkbox-color checkbox-primary">
																	  <input name="favorit" id="favorit" type="checkbox" <?php echo $favorit_val ?> >
																	  <label class="form-label" for="favorit">
																		Favorit
																	  </label>
																	</div>
																	<div class="pull-right">
																	 
																	  <label class="col-form-label">
																		Qty On Hand : <b id="on-hand-total"><?php echo e($row["on_hand"]); ?></b>
																	  </label>
																	</div>
																	  
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Kode</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["kode"]); ?>" name="kode" id="kode" readonly >
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Nama</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["nama"]); ?>" name="nama" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Deskripsi</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["deskripsi"]); ?>" name="deskripsi" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Harga Modal</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["harga_modal"]); ?>" name="harga_modal" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Harga Jual</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["harga_jual"]); ?>" name="harga_jual" required>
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
																			$qrySatuan = "SELECT*from tb_uom where status=0 and id_mitra in(0,$id_mitra_produk)";
																		 }
																		$stmt = $pdo->prepare($qrySatuan);
																		$stmt->execute();
																		echo "<option value='".(int)$row['id_uom']."' selected>".e($row['nama_uom'])."</option>";
																		while ($row2 = $stmt->fetch()) {
																			echo "<option value='".(int)$row2['id']."'>".e($row2['nama'])."</option>";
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
																		 
																		$qrySatuan="select* from tb_kategori where status=0 and id_mitra=$id_mitra_produk";
																		$stmt = $pdo->prepare($qrySatuan);
																		$stmt->execute();
																		echo "<option value='".(int)$row['id_kategori']."' selected>".e($row['nama_kategori'])."</option>";
																		while ($row2 = $stmt->fetch()) {
																			echo "<option value='".(int)$row2['id']."'>".e($row2['nama'])."</option>";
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
																		 
																		echo "<option value='".e($row['tipe'])."' selected>".e($row['tipe'])."</option>";
																	    echo "<option value='FOOD'>FOOD</option>";
																		echo "<option value='BEVERAGE'>BEVERAGE</option>";
																		 	
																		?>
																		</select>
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
														<div class="card-header">                                                     
																<div class="row">
																	<label class="form-label col-sm-6 col-lg-8 col-form-label"> <h5 style="margin:0;white-space:nowrap;">Data Stok (<span id="on-hand-judul" style="display:inline;font:inherit;color:inherit;margin:0;padding:0;"><?php echo e($row["on_hand"]); ?></span>)</h5></label>
																</div>
														</div>
														<div class="card-block">
														 <div class="dt-responsive table-responsive">
		 
																<table id="basic-btn0" class="table table-striped table-bordered nowrap">			
																	<thead style="font-weight:bold;">  
																	   <tr> 
																		<td style="width:50px;">Aksi</td>  
																		<td>Outlet</td>
																		<td>Qty On Hand</td>
																		<td>Tambah Stok</td>
																	 
																	   </tr>  
																	</thead> 
																	<?php
															 			
																	$qry = "SELECT tb_outlet.*,
(SELECT COALESCE(SUM(tb_stok.`stok`),0) FROM tb_stok WHERE tb_stok.`id_outlet`=tb_outlet.id AND tb_stok.`id_produk`=? AND tb_stok.`tipe`='ADDITION')
-(SELECT COALESCE(SUM(tb_stok.`stok`),0) FROM tb_stok WHERE tb_stok.`id_outlet`=tb_outlet.id AND tb_stok.`id_produk`=? AND tb_stok.`tipe`='DEDUCTION')
 AS on_hand
FROM tb_outlet WHERE tb_outlet.`id_mitra`=? AND tb_outlet.`status`=0";
	$stmt = $pdo->prepare($qry);
	$stmt->execute([$nmr, $nmr, $id_mitra_produk]);
	while ($row2 = $stmt->fetch()) {
		$params_stok = http_build_query(['id_outlet' => $row2['id'], 'nama_outlet' => $row2['nama'], 'nama_produk' => $row['nama'], 'qty' => $row2['on_hand'], 'id_produk' => $nmr]);
		echo '<tr>
			<td>
				<div class="btn-group">
					<a href="riwayat_stok.php?id_outlet='.(int)$row2['id'].'&id_produk='.$nmr.'" title="Riwayat stok"><i class="icon feather icon-eye f-w-600 f-16 m-r-15 text-c-blue"></i></a>
					<a href="update_stok.php?'.e($params_stok).'" title="Update stok"><i class="icon feather icon-package f-w-600 f-16 text-c-green"></i> Set Qty</a>
				</div>
			</td>
			<td>'.e($row2["nama"]).'</td>
			<td><b class="on-hand-outlet" data-outlet="'.(int)$row2['id'].'">'.e($row2["on_hand"]).'</b></td>
			<td>
				<div class="stok-cepat" data-outlet="'.(int)$row2['id'].'" style="display:flex;gap:4px;align-items:center;flex-wrap:wrap;">
					<button type="button" class="btn btn-outline-success btn-mini" data-tambah="1">+1</button>
					<button type="button" class="btn btn-outline-success btn-mini" data-tambah="5">+5</button>
					<button type="button" class="btn btn-outline-success btn-mini" data-tambah="10">+10</button>
					<input type="number" class="form-control" min="0.001" step="any" value="1" style="width:90px;height:28px;padding:2px 6px;" aria-label="Jumlah stok yang ditambah">
					<button type="button" class="btn btn-success btn-mini" data-tambah="input">Tambah</button>
					<span class="pesan-stok" style="font-size:12px;"></span>
				</div>
			</td>
		</tr>';
	}  
																?>
																 
																</table> 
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
 	<script>
	 $("#tipe").change(function(){
        var tipe = $("#tipe").val();
 
		if(tipe=="FOOD"){
			 $("#kode").val(<?php echo json_encode($row["kode"]."F"); ?>);
		}else if(tipe=="BEVERAGE"){
			$("#kode").val(<?php echo json_encode($row["kode"]."B"); ?>);
		}else{
			$("#kode").val(<?php echo json_encode($row["kode"]); ?>);
		}
            
        });
	</script>
	<script>
	// Tambah stok cepat per outlet: kirim ke tambah_stok_cepat.php lalu perbarui angka di halaman tanpa reload
	(function(){
		var TOKEN = <?php echo json_encode(csrf_token()); ?>;
		var ID_PRODUK = <?php echo (int)$nmr; ?>;
		function angka(v){ return (Math.round(v * 1000) / 1000).toString(); }
		document.querySelectorAll('.stok-cepat').forEach(function(box){
			var input = box.querySelector('input');
			var pesan = box.querySelector('.pesan-stok');
			function kirim(qty){
				if(!(qty > 0)){ pesan.style.color = '#c0392b'; pesan.textContent = 'Isi jumlah lebih dari 0'; return; }
				var tombol = box.querySelectorAll('button');
				tombol.forEach(function(t){ t.disabled = true; });
				pesan.style.color = '#666'; pesan.textContent = 'Menyimpan...';
				var f = new FormData();
				f.append('csrf_token', TOKEN); f.append('id_produk', ID_PRODUK); f.append('id_outlet', box.dataset.outlet); f.append('qty', qty);
				fetch('tambah_stok_cepat.php', {method: 'POST', body: f, credentials: 'same-origin'})
					.then(function(r){ return r.json().catch(function(){ return {ok: false, pesan: 'Respon tidak dikenali'}; }); })
					.then(function(d){
						if(d.ok){
							document.querySelector('.on-hand-outlet[data-outlet="' + box.dataset.outlet + '"]').textContent = angka(d.on_hand_outlet);
							document.getElementById('on-hand-total').textContent = angka(d.on_hand_total);
							document.getElementById('on-hand-judul').textContent = angka(d.on_hand_total);
							pesan.style.color = '#1e8e3e'; pesan.textContent = '+' + angka(d.ditambah) + ' tersimpan';
						}else{
							pesan.style.color = '#c0392b'; pesan.textContent = d.pesan || 'Gagal menyimpan';
						}
					})
					.catch(function(){ pesan.style.color = '#c0392b'; pesan.textContent = 'Koneksi gagal, coba lagi'; })
					.then(function(){ tombol.forEach(function(t){ t.disabled = false; }); });
			}
			box.addEventListener('click', function(e){
				var t = e.target.closest('button[data-tambah]');
				if(!t){ return; }
				kirim(t.dataset.tambah === 'input' ? parseFloat(input.value) : parseFloat(t.dataset.tambah));
			});
			input.addEventListener('keydown', function(e){
				if(e.key === 'Enter'){ e.preventDefault(); kirim(parseFloat(input.value)); }
			});
		});
	})();
	</script>
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>