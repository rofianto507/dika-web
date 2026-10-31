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
	$alamat=$_SESSION["alamat"];
	$kode=$_SESSION["kode"];
	$akses=$_SESSION["akses"];
	$nmr=(int)$_GET["nmr"];
	// hanya pemilik outlet (mitra) atau super admin yang boleh membuka/mengubah
	$admin = ((string)$akses === "0");
	$stmt = $pdo->prepare($admin ? "SELECT*from tb_outlet where id=?" : "SELECT*from tb_outlet where id=? and id_mitra=?");
	$stmt->execute($admin ? [$nmr] : [$nmr, $id_mitra]);
	$row = $stmt->fetch();
	if(!$row){
		http_response_code(404);
		echo "Outlet tidak ditemukan.";
		exit;
	}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Edit Outlet</title>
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
      <!-- Data Table Css -->
      <link rel="stylesheet" type="text/css" href="../files/bower_components/datatables.net-bs4/css/dataTables.bootstrap4.min.css">
      <link rel="stylesheet" type="text/css" href="../files/assets/pages/data-table/css/buttons.dataTables.min.css">
      <link rel="stylesheet" type="text/css" href="../files/bower_components/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css">
      <link rel="stylesheet" type="text/css" href="../files/assets/pages/data-table/extensions/buttons/css/buttons.dataTables.min.css">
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
	                                            <h5>Outlet</h5>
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
	                                                <a href="#!">Edit Outlet</a>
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
														if(isset($_POST["mitra"]) && !csrf_valid()){
															echo "<div class='alert alert-danger'><b>Sesi formulir kedaluwarsa.</b> Muat ulang halaman lalu coba lagi.</div>";
														}else if(isset($_POST["mitra"])){
															$nama=trim($_POST["nama"]);
															$alamat=trim($_POST["alamat"]);
															$hp=trim($_POST["hp"]);
															$pajak=persen_outlet($_POST["pajak"]);
															$service=persen_outlet($_POST["service"]);
															if($pajak === null || $service === null){
																echo "<div class='alert alert-warning'><b>Pajak dan service harus angka persen antara 0 dan 100.</b></div>";
															}else{
																$stmt = $pdo->prepare("update tb_outlet set nama=?,alamat=?,hp=?,pajak=?,service=? where id=?");
																if($stmt->execute([$nama,$alamat,$hp,$pajak,$service,$nmr])){
																	echo "<meta http-equiv='refresh' content='0; url=outlet'>";
																	echo "<div class='alert alert-success'><b>Berhasil update data.</b></div>";
																}else{
																	echo "<div class='alert alert-danger'><b>Gagal update data.</b></div>";
																}
															}
														}
														?> 
														<div class="card-block">
															<form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
																<?php echo csrf_field(); ?>
															 
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Nama</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["nama"]); ?>" name="nama" required>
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
                                                                <label class="form-label col-sm-2 col-form-label">Foto</label>
                                                                <div class="col-sm-10">
																	<img src="<?php echo $row["foto"]; ?>" style="width:300px;" />
                                                                    
                                                                </div>
                                                            </div>
																<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Pajak (%)</label>
                                                                <div class="col-sm-10">
                                                                    <input type="number" class="form-control" value="<?php echo e($row["pajak"]); ?>" name="pajak" min="0" max="100" step="0.01" required>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Service (%)</label>
                                                                <div class="col-sm-10">
                                                                    <input type="number" class="form-control" value="<?php echo e($row["service"]); ?>" name="service" min="0" max="100" step="0.01" required>
                                                                </div>
                                                            </div>
															  <div class="box-footer">
																<input type="submit" name="mitra" value="Simpan" class="btn btn-primary pull-right btn-mini" /> <a href="javascript:history.go(-1)" class="btn btn-danger pull-right btn-mini">Batal</a>  
																</div> 
															</form>
														</div>
														 <div class="card-header">
                                                     
																<div class="row">
																	<label class="form-label col-sm-6 col-lg-8 col-form-label"> <h5>Data Kasir</h5></label>
																	 
																</div>
													 
                                                    </div>
														<div class="card-block">
														 <div class="dt-responsive table-responsive">
		 
																<table id="basic-btn0" class="table table-striped table-bordered nowrap">			
																	<thead style="font-weight:bold;">  
																	   <tr> 
																		<td style="width:50px;">Aksi</td>  
																		<td>Username</td>
																		<td>Nama</td>
																		<td>Last Login</td>  
																	   </tr>  
																	</thead> 
																	<?php
															 			
																	$qry = "SELECT
    `tb_petugas`.*
	,tb_user.id as id_kasir
    , `tb_user`.`username`
    , `tb_user`.`nama`
    , `tb_user`.`foto`
	 ,(SELECT tb_sesi.`datestart` FROM tb_sesi WHERE tb_sesi.`username`=tb_petugas.`username` ORDER BY tb_sesi.`datestart` DESC LIMIT 1) AS lastin
FROM
    `pato_db`.`tb_petugas`
    INNER JOIN `pato_db`.`tb_user` 
        ON (`tb_petugas`.`username` = `tb_user`.`username`) where tb_petugas.`id_outlet`=".(int)$nmr."";
															 
																//	echo $qry;
																	
																	$stmt = $pdo->prepare($qry);
																	$stmt->execute();
																	while ($row2 = $stmt->fetch()) {
														 
																	  
																	echo '
				<td>
							<div class="btn-group">
								<a href="kasir-edit-'.$row2['id_kasir'].'" title="Edit data"><i class="icon feather icon-edit f-w-600 f-16 m-r-15 text-c-blue"></i></a>
								 
							</div>
						</td>
					  <td>'.$row2["username"].'</td>  	 
					 <td>'.$row2["nama"].'</td> 
					 <td>'.$row2["lastin"].'</td>  
					 
                      </tr>  
                               ';    
																			  }  
																?>
																 
																</table> 
															</div>
														</div>
														 <div class="card-header">
                                                     
																<div class="row">
																	<label class="form-label col-sm-6 col-lg-8 col-form-label"> <h5>Data Meja</h5></label>
																	 
																</div>
													 
                                                    </div>
													<div class="card-block">
														 <div class="dt-responsive table-responsive">
		 
																<table id="basic-btn2" class="table table-striped table-bordered nowrap">			
																	<thead style="font-weight:bold;">  
																	   <tr> 
																			<td style="width:50px;">Aksi</td>  
																	 
																		<td>Nama</td>
																	 
																	   </tr>  
																	</thead> 
																	<?php
															 			
																	$qry = "SELECT*from tb_table where tb_table.`id_outlet`=".(int)$nmr."";
															 
																//	echo $qry;
																	
																	$stmt = $pdo->prepare($qry);
																	$stmt->execute();
																	while ($row3 = $stmt->fetch()) {
														 
																	  
																	echo '
				<td>
							<div class="btn-group">
								<a href="meja-edit-'.$row3['id'].'" title="Edit data"><i class="icon feather icon-edit f-w-600 f-16 m-r-15 text-c-blue"></i></a>
								 
							</div>
						</td>
					   
					 <td>'.$row3["nama"].'</td> 
				 
					 
                      </tr>  
                               ';    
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
 <!-- data-table js -->
<script src="../files/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="../files/bower_components/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="../files/assets/pages/data-table/js/jszip.min.js"></script>
<script src="../files/assets/pages/data-table/js/pdfmake.min.js"></script>
<script src="../files/assets/pages/data-table/js/vfs_fonts.js"></script>
<script src="../files/assets/pages/data-table/extensions/buttons/js/dataTables.buttons.min.js"></script>
<script src="../files/assets/pages/data-table/extensions/buttons/js/buttons.flash.min.js"></script>
<script src="../files/assets/pages/data-table/extensions/buttons/js/jszip.min.js"></script>
<script src="../files/assets/pages/data-table/extensions/buttons/js/vfs_fonts.js"></script>
<script src="../files/assets/pages/data-table/extensions/buttons/js/buttons.colVis.min.js"></script>
<script src="../files/bower_components/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="../files/bower_components/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="../files/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../files/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="../files/bower_components/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
	<script>  
$(document).ready(function() {
    $('#basic-btn2').DataTable( {
        "order": [[ 0, "desc" ]],
		 "pageLength": 10,
		initComplete: function () {
            this.api().columns([]).every( function () {
                var column = this;
                var select = $('<select class="form-control"><option value=""></option></select>')
                    .appendTo( $(column.footer()).empty() )
                    .on( 'change', function () {
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );
 
                        column
                            .search( val ? '^'+val+'$' : '', true, false )
                            .draw();
                    } );
 
                column.data().unique().sort().each( function ( d, j ) {
                    select.append( '<option value="'+d+'">'+d.substr(0,30)+'</option>' )
                } );
            } );
        }
    } );
} );

 </script> 
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>