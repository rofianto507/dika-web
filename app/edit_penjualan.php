<?php 
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
$menu="menu_penjualan"; 
if($_SESSION["user"]!="" && $_SESSION["pass"]!=""){ 
$akses=$_SESSION["akses"];
	$alamat=$_SESSION["alamat"];
	$id_mitra=$_SESSION["id_mitra"];
	$username=$_SESSION["user"];
	$nama=$_SESSION["nama"];
	$logo=$_SESSION["logo"];
	$nmr=(int)$_GET["nmr"];
	$admin = ((string)$akses === "0");
	$qry = "SELECT
    `tb_penjualan`.*
    , `tb_sesi`.`kode` AS kode_sesi
    , `tb_outlet`.`nama` AS nama_outlet
    , `tb_mitra`.`nama` AS nama_mitra
    , `tb_user`.`nama` AS nama_petugas
	,tb_pelanggan.nama as nama_pelanggan
	,tb_petugas.id_mitra AS id_mitra_petugas
	,coalesce((SELECT SUM(tb_detail_penjualan.`subtotal`)FROM tb_detail_penjualan WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id),0) AS subtotal
FROM
    `pato_db`.`tb_penjualan`
	INNER JOIN `pato_db`.`tb_pelanggan` 
        ON (`tb_penjualan`.`id_pelanggan` = `tb_pelanggan`.`id`)
    INNER JOIN `pato_db`.`tb_sesi` 
        ON (`tb_penjualan`.`id_sesi` = `tb_sesi`.`id`)
    INNER JOIN `pato_db`.`tb_petugas` 
        ON (`tb_sesi`.`username` = `tb_petugas`.`username`)
    INNER JOIN `pato_db`.`tb_outlet` 
        ON (`tb_petugas`.`id_outlet` = `tb_outlet`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_petugas`.`id_mitra` = `tb_mitra`.`id`)
    INNER JOIN `pato_db`.`tb_user` 
        ON (`tb_petugas`.`username` = `tb_user`.`username`) where tb_penjualan.id=?";
	$stmt = $pdo->prepare($qry);
	$stmt->execute([$nmr]);
	$row = $stmt->fetch();
	// hanya transaksi milik mitra yang login (atau super admin)
	if(!$row || (!$admin && (int)$row["id_mitra_petugas"] !== (int)$id_mitra)){
		http_response_code(404);
		echo "Transaksi tidak ditemukan.";
		exit;
	}
				if($row["status"]==1){
					$ket_status=" <input type='text' class='form-control' value='LUNAS' style='color:darkgreen;font-weight:bold;' readonly>";
					
				 }else{
					  $ket_status=" <input type='text' class='form-control' value='DRAFT' style='color:darkred; font-weight:bold;' readonly>";
				 }
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Edit Penjualan</title>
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
	                                            <h5>Penjualan  </h5>
	                                            <span>Data detail penjualan</span>
	                                        </div>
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
												<div class="col-lg-4">
												
													<div class="card">
														<?php
														if(isset($_POST["mitra"]) && !csrf_valid()){
																echo "<div class='alert alert-danger'><b>Sesi formulir kedaluwarsa.</b> Muat ulang halaman lalu coba lagi.</div>";
															}else if(isset($_POST["mitra"])){
																$catatan=trim((string)$_POST["catatan"]);
																$id_pelanggan=(int)$_POST["id_pelanggan"];
																// pelanggan harus aktif dan milik mitra transaksi ini (atau pelanggan umum id_mitra 0)
																$cekPel=$pdo->prepare("select 1 from tb_pelanggan where id=? and status=0 and id_mitra in (?,0)");
																$cekPel->execute([$id_pelanggan, $row["id_mitra_petugas"]]);
																if(!$cekPel->fetchColumn()){
																	echo "<div class='alert alert-danger'><b>Pelanggan tidak valid.</b></div>";
																}else{
																	$qry = "update tb_penjualan set catatan=?,id_pelanggan=? where id=?";
																	$stmt = $pdo->prepare($qry);
																	if($stmt->execute([$catatan,$id_pelanggan,$nmr])){
																		echo "<meta http-equiv='refresh' content='0; url=penjualan'>";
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
                                                                <label class="form-label col-sm-4 col-form-label">Status</label>
                                                                <div class="col-sm-8">
                                                                   <?php echo $ket_status; ?>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-4 col-form-label">Bayar</label>
                                                                <div class="col-sm-8">
                                                                    <input type="text" class="form-control" value="<?php echo $row["metode_bayar"]; ?>" name="metode_bayar" readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-4 col-form-label">Kode</label>
                                                                <div class="col-sm-8">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["kode"]); ?>" name="kode" readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-4 col-form-label">Tanggal</label>
                                                                <div class="col-sm-8">
                                                                    <input type="text" class="form-control" value="<?php echo $row["datecreated"]; ?>" name="tanggal" readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-4 col-form-label">Pelanggan</label>
                                                                <div class="col-sm-8">
                                                                     <select name="id_pelanggan"  class="form-control select2" required>
																		<?php 
																		 
																		if($akses==0){ 
																			$qry = "SELECT*from tb_pelanggan where status=0";
																		}else{
																			$qry = "SELECT*from tb_pelanggan where status=0 and id_mitra in($id_mitra,0)";
																		}
																		$stmt = $pdo->prepare($qry);
																		$stmt->execute();
																		echo "<option value='".(int)$row['id_pelanggan']."' selected>".e($row['nama_pelanggan'])."</option>";
																		while ($row2 = $stmt->fetch()) {
																			echo "<option value='".(int)$row2['id']."'>".e($row2['nama'])."</option>";
																		}
																		 	
																		?>
																		</select>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-4 col-form-label">Catatan</label>
                                                                <div class="col-sm-8">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["catatan"]); ?>" name="catatan" >
                                                                </div>
                                                            </div>
															  <div class="box-footer">
																<input type="submit" name="mitra" value="Simpan" class="btn btn-primary pull-right btn-mini" /> <a href="javascript:history.go(-1)" class="btn btn-danger pull-right btn-mini">Batal</a>  
																</div> 
															</form>
														</div>
													</div>
												</div>
												<div class="col-lg-8">
												
													<div class="card">
														<div class="card-block">															 
															 <div class="dt-responsive table-responsive">
		 
			<table id="basic-btn" class="table table-striped table-bordered nowrap">			
				<thead style="font-weight:bold;">  
                   <tr> 
					
				  <td>Produk</td> 
				 
                      		<td>Harga</td> 		 						
						
						 <td>Qty</td> 
					 <td style="text-align:end;">Subtotal</td> 
						 
                   </tr>  
                </thead> 
				<?php
				 
					$qry = "SELECT
    `tb_detail_penjualan`.*
    , `tb_produk`.`kode`
    , `tb_produk`.`nama` AS nama_produk
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`) where tb_detail_penjualan.id_penjualan=?";
				 
			//	echo $qry;
				
				$stmt = $pdo->prepare($qry);
				$stmt->execute([$nmr]);
				while ($row2 = $stmt->fetch()) {
				 
				  
                echo '
					
                     <tr> ';
				
				echo '
				 <td>'.e($row2["nama_produk"]).'</td>  	
					  <td>Rp'.number_format($row2['harga'],0).'</td>  		
				  <td>'.$row2["qty"].'</td>  
					 <td style="text-align:end;">Rp'.number_format($row2['subtotal'],0).'</td>
					 
                      </tr>  
                               ';  
                          }  
			?>
			<tfoot>
			 <tr>
                <td style="padding-top:5px;padding-bottom:5px;" colspan="3">Diskon (-)</td>            
				<td style="padding-top:5px;padding-bottom:5px;text-align:end;"> <?php echo 'Rp'.number_format($row['diskon'],0) ?></td>				    
            </tr>
			 <tr>
                <td style="padding-top:5px;padding-bottom:5px;" colspan="3">Pajak (+)</td>            
				<td style="padding-top:5px;padding-bottom:5px;text-align:end;"><?php echo 'Rp'.number_format($row['pajak'],0) ?></td>				    
            </tr>
			 <tr>
                <td style="padding-top:5px;padding-bottom:5px;" colspan="3">Service (+)</td>            
				<td style="padding-top:5px;padding-bottom:5px;text-align:end;"><?php echo 'Rp'.number_format($row['service'],0) ?></td>				    
            </tr>
			<?php  
			$total=$row['subtotal']-$row['diskon']+$row['pajak']+$row['service'];
			
			?>
            <tr>
                <th colspan="3">Total</th>            
				<th style="text-align:end;"><?php echo 'Rp'.number_format($total,0) ?></th>				    
            </tr>
			 <tr>
                <td style="padding-top:5px;padding-bottom:5px;" colspan="3">Diterima</td>            
				<td style="padding-top:5px;padding-bottom:5px;text-align:end;"><?php echo 'Rp'.number_format($row['diterima'],0) ?></td>				    
            </tr>
			<tr>
                <td style="padding-top:5px;padding-bottom:5px;" colspan="3">Kembalian</td>            
				<td style="padding-top:5px;padding-bottom:5px;text-align:end;"><?php echo 'Rp'.number_format($row['kembalian'],0) ?></td>				    
            </tr>
        </tfoot>
			</table> 
		</div>
														</div>
													</div>
													<div class="card latest-update-card">
                                                    <div class="card-header">
                                                        <h5>Riwayat Transaksi</h5>
                                                        
                                                    </div>
                                                    <div class="card-block">
                                                        <div class="scroll-widget">
                                                            <div class="latest-update-box">
															<?php
				 
																$qry = "SELECT
														`tb_riwayat_penjualan`.*
														, `tb_user`.`nama`
														, `tb_user`.`foto`
													FROM
														`pato_db`.`tb_riwayat_penjualan`
														INNER JOIN `pato_db`.`tb_user` 
															ON (`tb_riwayat_penjualan`.`username` = `tb_user`.`username`)where tb_riwayat_penjualan.id_penjualan=?
															order by tb_riwayat_penjualan.datecreated desc";
															 
														//	echo $qry;
															
															$stmt = $pdo->prepare($qry);
															$stmt->execute([$nmr]);
															while ($row2 = $stmt->fetch()) {
																?>
                                                                <div class="row p-t-20 p-b-30">
                                                                    <div class="col-auto text-end update-meta p-r-0">
                                                                        <img src="<?php echo $path."app/".$row2["foto"]; ?>" alt="user image" class="img-radius img-40 align-top m-r-15 update-icon">
                                                                    </div>
                                                                    <div class="col p-l-5">
                                                                        <a href="#!"><h6><?php echo e($row2["nama"]." ".$row2["riwayat"]); ?></h6></a>
                                                                        <p class="text-muted m-b-0"><?php echo $row2["datecreated"]; ?></p>
                                                                    </div>
                                                                </div>
															<?php } ?>
                                                              
                                                                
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
 
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>