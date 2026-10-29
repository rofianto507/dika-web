<?php 
session_start();
include_once("../config/configuration.php");
include_once("../config/batas_sesi.php");
$menu="menu_sesi"; 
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
	<title><?php echo $app_name; ?> | Sesi</title>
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
	                                        <i class="fa fa-clock-o bg-c-blue"></i>
	                                        <div class="d-inline">
	                                            <h5>Sesi</h5>
	                                            <span>Disini dapat dilakukan pengaturan sesi transaksi kasir</span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                              <?php // echo "<a href='uom-add' class='btn waves-effect waves-light btn-info btn-mini' ><i class='fa fa-plus-square-o'></i> Tambah Data</a><p>"; ?>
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
<?php
if(!empty($_SESSION["flash"])){
	$flash = $_SESSION["flash"]; unset($_SESSION["flash"]);
	$tipe_flash = in_array($flash["tipe"], ["success", "warning", "danger"], true) ? $flash["tipe"] : "info";
	echo "<div class='alert alert-".$tipe_flash." alert-dismissible' role='alert'>".htmlspecialchars($flash["pesan"], ENT_QUOTES, 'UTF-8')."<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Tutup'></button></div>";
}
// sesi aktif yang sudah masuk masa peringatan (hampir melewati batas durasi) dan belum ditutup
$mulai_peringatan = (int)SESI_BATAS_JAM - (int)SESI_PERINGATAN_JAM;
$qp = "SELECT COUNT(*) FROM tb_sesi WHERE status=0 AND dateend IS NULL AND datestart <= (NOW() - INTERVAL ".$mulai_peringatan." HOUR)";
$prm = [];
if((string)$akses !== "0"){
	$qp .= " AND id_mitra=?";
	$prm[] = (int)$id_mitra;
}
$stmt_p = $pdo->prepare($qp);
$stmt_p->execute($prm);
$jml_peringatan = (int)$stmt_p->fetchColumn();
if($jml_peringatan > 0){
	echo "<div class='alert alert-warning' role='alert'><b>".$jml_peringatan." sesi belum ditutup lebih dari ".$mulai_peringatan." jam.</b> Sesi yang berjalan lebih dari ".(int)SESI_BATAS_JAM." jam ditutup otomatis oleh sistem. Tutup sekarang lewat ikon tutup di kolom Aksi, atau minta kasir menutup sesinya.</div>";
}
?>															 
															 <div class="dt-responsive table-responsive">
		 
			<table id="basic-btn" class="table table-striped table-bordered nowrap">			
				<thead>  
                   <tr> 
				    <td>Aksi</td>  
					<td>Kode</td> 
					<td>Mitra</td> 
					<td>Kasir</td> 
					<td>Datestart</td>  
					<td>Dateend</td>
						<td>Jml Trans</td>
					<td>Status</td>
					 
						 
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
	var teks = $.fn.dataTable.render.text();

	function aksi(data, type, row) {
		// hapus sesi belum tersedia (tidak ada handler di server), jadi hanya tombol edit/detail
		var h = '<div class="btn-group"><a href="sesi-edit-' + parseInt(row.id, 10) + '" title="Edit data"> <i class="icon feather icon-edit f-w-600 f-16 m-r-15 text-c-blue"></i></a>';
		// sesi aktif yang hampir/lewat batas durasi: pengelola bisa menutupnya (server memeriksa lagi)
		if (row.status === 0 && row.peringatan) {
			h += '<a href="tutup_paksa_sesi.php?nmr=' + parseInt(row.id, 10) + '" title="Tutup sesi (lupa ditutup kasir)" onclick="return confirm(\'Tutup sesi ini sekarang? Waktu tutup dicatat sesuai transaksi terakhir.\')"><i class="feather icon-power f-w-600 f-16 text-c-red"></i></a>';
		}
		return h + '</div>';
	}

	var tabel = $('#basic-btn').DataTable({
		processing: true,
		serverSide: true,
		searchDelay: 400,
		pageLength: 25,
		lengthMenu: [10, 25, 50, 100],
		order: [[4, 'desc']],
		ajax: {
			url: 'data_sesi.php',
			data: function (d) {
				d.status = $('#f-status').val() || '';
			},
			error: function (xhr) {
				if (xhr.status === 401) {
					window.location = '../';
					return;
				}
				$('#basic-btn_processing').hide();
				alert((xhr.responseJSON && xhr.responseJSON.error) || 'Gagal memuat data sesi. Coba muat ulang halaman.');
			}
		},
		columns: [
			{ data: null, orderable: false, searchable: false, render: aksi },
			{ data: 'kode', render: teks, defaultContent: '' },
			{ data: 'mitra', render: teks, defaultContent: '' },
			{ data: 'kasir', render: teks, defaultContent: '' },
			{ data: 'datestart', render: teks, defaultContent: '' },
			{ data: 'dateend', render: teks, defaultContent: '' },
			{ data: 'jml_transaksi' },
			{ data: 'status_teks', render: function (d, type, row) {
				if (type !== 'display' || row.status !== 0 || row.berjalan_menit === null) { return teks.display(d); }
				var j = Math.floor(row.berjalan_menit / 60), m = row.berjalan_menit % 60;
				var lama = j + ' j ' + m + ' mnt';
				if (!row.peringatan) { return teks.display('Aktif (' + lama + ')'); }
				var sisa = Math.floor(row.sisa_menit / 60) + ' j ' + (row.sisa_menit % 60) + ' mnt';
				var pesan = row.sisa_menit > 0 ? 'Aktif ' + lama + ' - ditutup otomatis dalam ' + sisa : 'Aktif ' + lama + ' - melewati batas, segera ditutup otomatis';
				return '<span class="text-c-yellow" style="font-weight:600">' + teks.display(pesan) + '</span>';
			} }
		]
	});

	// Filter status di footer tabel (nilai tetap: Aktif / Tutup)
	var sel = $('<select class="form-control" id="f-status"></select>').append($('<option>').val('').text(''))
		.append($('<option>').val('0').text('Aktif')).append($('<option>').val('1').text('Tutup'));
	sel.on('change', function () { tabel.draw(); });
	$(tabel.column(7).footer()).empty().append(sel);
});
</script> 
</body>

</html>
<?php
}else{
	header("Location:../");
}
?>