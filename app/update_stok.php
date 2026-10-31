<?php 
session_start();
include_once("../config/configuration.php");
$menu="menu_penambahan_stok"; 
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
	$id_outlet=$_GET["id_outlet"]; 
$nama_outlet=$_GET["nama_outlet"]; 
$id_produk=$_GET["id_produk"]; 
$nama_produk=$_GET["nama_produk"]; 
$qty=$_GET["qty"]; 	
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Update Stok</title>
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
 <!-- Select2 -->
  <link rel="stylesheet" href="../files/bower_components/select2/css/select2.min.css">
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
	                                            <h5>Update Stok <?php echo $nama_produk ?></h5>
	                                            <span>Masukan data qty penyesuaian stok <?php echo $nama_produk ?> di outlet <?php echo $nama_outlet ?></span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                                <a href="produk-edit-<?php echo $id_produk ?>"><i class="feather icon-home"></i> Data Produk</a>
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
													 															
														 
															$theoretical_qty=$_POST["theoretical_qty"];
															$real_qty=$_POST["real_qty"];
															$id_outlet=$_POST["id_outlet"];
															$id_produk=$_POST["id_produk"];
															$selisih=$real_qty-$theoretical_qty;
															if($selisih<0){
																$tipe="DEDUCTION";
															}else{
																$tipe="ADDITION";
															}																
															$catatan=$tipe." dari stok : ".$theoretical_qty." ke stok : ".$real_qty;  
														 
																 
																	$qry = "insert into tb_stok_adj set theoretical_qty=?,real_qty=?,id_mitra=?,id_outlet=?,id_produk=?,status=1";
																	$stmt = $pdo->prepare($qry);	
																	if($stmt->execute([$theoretical_qty,$real_qty,$id_mitra,$id_outlet,$id_produk])){
																		$stmt3 = $pdo->prepare("SELECT id from tb_stok_adj where id_produk=$id_produk order by datecreated desc limit 1");
																		$stmt3->execute();
																		$row3 = $stmt3->fetch();
																		$nmr=$row3["id"];
																		$qry2 = "insert into tb_stok set tipe=?,stok=?,id_mitra=?,id_outlet=?,id_produk=?,catatan=?,ref=?";
																		$stmt2 = $pdo->prepare($qry2);	
																		if($stmt2->execute([$tipe,abs($selisih),$id_mitra,$id_outlet,$id_produk,$catatan,$nmr])){ 
																			echo "<meta http-equiv='refresh' content='0; url=produk-edit-$id_produk'>";
																			echo "<div class='alert alert-success alert-dismissable'>
																										  <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
																											<b>Berhasil menambah data.</b>
																										</div>";
																		}
																	}else{
																		echo "<div class='alert alert-danger alert-dismissable'>
																									  <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
																										<b>Gagal menambah data.</b>
																									</div>";
																	}
														 
															 	 
														}
														?> 
														<div class="card-block">
															<form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
															 <div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Outlet</label>
                                                                <div class="col-sm-10">
                                                                      <select name="id_outlet"   class="form-control" required>
																		<?php 
																	 
																		echo "<option value='$id_outlet' selected>$nama_outlet</option>";
																		 
																		 	
																		?>
																		</select>
                                                                </div>
                                                            </div>
															 <div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Produk</label>
                                                                <div class="col-sm-10">                                                                 
																	  <select name="id_produk"   class="form-control" required>
																		<?php 
																		 
																		 echo "<option value='$id_produk' selected>$nama_produk</option>";
																		 	
																		?>
																		</select>
                                                                </div>
                                                            </div>
															
															 
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Theoritical Qty</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="theoretical_qty" value="<?php echo $qty; ?>" required readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Real Qty</label>
                                                                <div class="col-sm-10">
                                                                    <input type="number" class="form-control" name="real_qty" value="<?php echo $qty; ?>" required>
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
		  <!-- Select2 -->
<script src="../files/bower_components/select2/js/select2.full.min.js"></script>
<script>  
	
 $("#id_outlet").change(function(){
            var id_outlet = $("#id_outlet").val();
			console.log(id_outlet);
			 var id_mitra = <?php echo $id_mitra; ?>;
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "ambil-data-produk.php",
                data: "id_mitra="+id_mitra+"&id_outlet="+id_outlet,
                success: function(data){
                   $("#id_produk").html(data);
                }
            });
			 var id_produk = $("#id_produk").val();
			 console.log(id_produk);
			 $.ajax({
                type: "POST",
                dataType: "html",
                url: "ambil-data-stok.php",
                data: "id_produk="+id_produk+"&id_outlet="+id_outlet,
                success: function(data){
                   $("#theoretical_qty").val(data);
				     $("#real_qty").val(data);
                }
            });
        });
 $("#id_produk").change(function(){
            var id_produk = $("#id_produk").val();
			 var id_outlet = $("#id_outlet").val();
			 
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "ambil-data-stok.php",
                data: "id_produk="+id_produk+"&id_outlet="+id_outlet,
                success: function(data){
                   $("#theoretical_qty").val(data);
				     $("#real_qty").val(data);
                }
            });
        });
 $(function() {
	 $('.select2').select2() ;	
         });
</script>
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>