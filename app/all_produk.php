<?php 
session_start();
include_once("../config/configuration.php");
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
 

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Semua Produk</title>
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
	                                        <i class="fa fa-cubes bg-c-blue"></i>
	                                        <div class="d-inline">
	                                            <h5>Produk  </h5>
	                                            <span>Disini dapat dilakukan pengaturan produk</span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                               <?php echo "<a href='produk-add' class='btn waves-effect waves-light btn-info btn-mini' ><i class='fa fa-plus-square-o'></i> Tambah Data</a>"; ?>
												   <?php echo "<a href='produk' class='btn waves-effect waves-light btn-success btn-mini' ><i class='fa fa-eye'></i> Data Aktif Saja</a><p>"; ?>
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
														 
														<div class="card-block">
													<?php if(!empty($_SESSION["flash"])){
														$flash = $_SESSION["flash"]; unset($_SESSION["flash"]);
														$tipe_flash = in_array($flash["tipe"], ["success", "warning", "danger"], true) ? $flash["tipe"] : "info";
														echo "<div class='alert alert-".$tipe_flash." alert-dismissible' role='alert'>".htmlspecialchars($flash["pesan"], ENT_QUOTES, 'UTF-8')."<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Tutup'></button></div>";
													} ?>															 
															 <div class="dt-responsive table-responsive">
		 
			<table id="basic-btn" class="table table-striped table-bordered nowrap">			
				<thead>  
                   <tr> 
					
				  <td>Aksi</td> 
				 
                      		<td>Kode</td> 		 						
						
						 <td>Nama</td> 
					 <td>Kategori</td> 
						<td>Harga jual</td> 
<td>Tipe</td> 	
<td>Status</td> 
<td>Qty On Hand</td> 							
						  <td>Datecreated</td>  
                   </tr>  
                </thead>
			<tbody></tbody>
			<tfoot>
            <tr>
                <th></th>
                <th></th>
				 <th></th>
				  <th></th>
				   <th></th>
				   	   <th></th>
                 <th></th>
				  <th></th>
				   <th></th>
            </tr>
        </tfoot>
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
	var MODE = 'semua';
	var teks = $.fn.dataTable.render.text();

	function aksi(data, type, row) {
		var id = parseInt(row.id, 10);
		var h = '<div class="btn-group">' +
			'<a href="produk-edit-' + id + '" title="Edit data"><i class="icon feather icon-edit f-w-600 f-16 m-r-15 text-c-blue"></i></a>';
		if (row.status === 0) {
			h += '<a href="produk-delete-' + id + '" title="Nonaktifkan (sembunyikan)" onclick="return confirm(\'Anda Yakin Menonaktifkan Data  ?\')"><i class="feather icon-eye-off f-w-600 f-16 m-r-15 text-c-yellow"></i></a>';
		} else {
			h += '<a href="produk-show-' + id + '" title="Aktifkan kembali" onclick="return confirm(\'Anda Yakin Mengaktifkan Data  ?\')"><i class="feather icon-eye f-w-600 f-16 m-r-15 text-c-green"></i></a>';
		}
		// hapus permanen untuk semua pemilik produk; server menolak bila produk sudah pernah terjual
		h += '<a href="delete_permanen_produk.php?nmr=' + id + '&kembali=produk-all" title="Hapus permanen" onclick="return confirm(\'Hapus produk ini secara permanen? Hanya produk yang belum pernah terjual yang bisa dihapus.\')"><i class="feather icon-trash f-w-600 f-16 text-c-red"></i></a>';
		return h + '</div>';
	}

	var tabel = $('#basic-btn').DataTable({
		processing: true,
		serverSide: true,
		searchDelay: 400,
		pageLength: 25,
		lengthMenu: [10, 25, 50, 100],
		order: [[8, 'desc']],
		ajax: {
			url: 'data_produk.php',
			data: function (d) {
				d.mode = MODE;
				d.kategori = $('#f-kategori').val() || '';
				d.tipe = $('#f-tipe').val() || '';
				d.status = $('#f-status').val() || '';
			},
			error: function (xhr) {
				if (xhr.status === 401) {
					window.location = '../';
					return;
				}
				$('#basic-btn_processing').hide();
				alert((xhr.responseJSON && xhr.responseJSON.error) || 'Gagal memuat data produk. Coba muat ulang halaman.');
			}
		},
		columns: [
			{ data: null, orderable: false, searchable: false, render: aksi },
			{ data: 'kode', render: teks, defaultContent: '' },
			{ data: 'nama', render: teks, defaultContent: '' },
			{ data: 'kategori', render: teks, defaultContent: '' },
			{ data: 'harga_jual' },
			{ data: 'tipe', render: teks, defaultContent: '' },
			{ data: 'status_teks' },
			{ data: 'on_hand' },
			{ data: 'datecreated', render: teks, defaultContent: '' }
		]
	});

	// Pilihan filter di footer tabel. Nilainya diambil dari server karena tabel hanya memuat satu halaman.
	function pilihan(kolom, id, daftar) {
		var sel = $('<select class="form-control"></select>').attr('id', id).append($('<option>').val('').text(''));
		$.each(daftar, function (_, v) {
			var nilai = $.isArray(v) ? v[0] : v;
			var label = $.isArray(v) ? v[1] : v;
			sel.append($('<option>').val(nilai).text(String(label).substr(0, 30)));
		});
		sel.on('change', function () { tabel.draw(); });
		$(tabel.column(kolom).footer()).empty().append(sel);
	}
	$.getJSON('data_produk.php', { aksi: 'filter', mode: MODE }, function (r) {
		pilihan(3, 'f-kategori', r.kategori || []);
		pilihan(5, 'f-tipe', r.tipe || []);
		// status hanya relevan di mode "semua"; di mode aktif semua baris AKTIF
		pilihan(6, 'f-status', [['aktif', 'AKTIF'], ['nonaktif', 'NON-AKTIF']]);
	});
});
</script> 
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>