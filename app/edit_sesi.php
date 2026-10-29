<?php 
session_start();
include_once("../config/configuration.php");
include_once("../config/auth.php");
include_once("../config/sesi.php");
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
	$akses=$_SESSION["akses"];
	$nmr=(int)$_GET["nmr"];
	// sesi harus milik mitra yang login (super admin boleh semua)
	$admin = ((string)$akses === "0");
	$stmt = $pdo->prepare("SELECT tb_sesi.*, tb_user.nama AS nama_kasir, tb_mitra.nama AS nama_mitra
		FROM tb_sesi
		LEFT JOIN tb_user ON tb_user.username = tb_sesi.username
		LEFT JOIN tb_mitra ON tb_mitra.id = tb_sesi.id_mitra
		WHERE tb_sesi.status IN (0,1) AND tb_sesi.id=?".($admin ? "" : " AND tb_sesi.id_mitra=?"));
	$stmt->execute($admin ? [$nmr] : [$nmr, $id_mitra]);
	$row = $stmt->fetch();
	if(!$row){
		http_response_code(404);
		echo "Sesi tidak ditemukan.";
		exit;
	}
	$tanggal=substr((string)$row["dateend"],0,10);
	$kode_sesi=$row["kode"];
	$status_jurnal=$row["status_jurnal"];
	$status_sesi=$row["status"];
	$id_mitra_sesi=(int)$row["id_mitra"];
	// angka keuangan dihitung di database, bukan dari form atau penjumlahan di browser
	$ringkas = ringkasan_sesi($pdo, $nmr);
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $app_name; ?> | Edit Sesi</title>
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
	                                            <h5>Sesi</h5>
	                                           <span>Masukan data sesi</span>
	                                        </div>
	                                    </div>
	                                </div>
	                                <div class="col-lg-4">
	                                    <div class="page-header-breadcrumb">
	                                        <ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
	                                            <li class="breadcrumb-item">
	                                                <a href="sesi"><i class="feather icon-home"></i> Sesi</a>
	                                            </li>
	                                            <li class="breadcrumb-item">
	                                                <a href="#!">Edit Sesi</a>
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
															$catatan=mb_substr(trim((string)$_POST["catatan"]),0,300);
															 
															$qry = "update tb_sesi set catatan=? where id=?";
															$stmt = $pdo->prepare($qry);	
															if($stmt->execute([$catatan,$nmr])){
																echo "<meta http-equiv='refresh' content='0; url=sesi'>";
																echo "<div class='alert alert-success alert-dismissable'>
																							  <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
																								<b>Berhasil update data.</b>
																							</div>";
															}else{
																echo "<div class='alert alert-danger alert-dismissable'>
																							  <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
																								<b>Gagal update data.</b>
																							</div>";
															}
																 
														}
														?> 
														<div class="card-block">
															<form action="" method="post" class="form-horizontal" enctype="multipart/form-data" >
															<?php echo csrf_field(); ?>
															 
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Kode</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["kode"]); ?>" name="kode" readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Mitra</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["nama_mitra"]); ?>"   readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
                                                                <label class="form-label col-sm-2 col-form-label">Kasir</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["nama_kasir"]); ?>"  readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
															     <label class="form-label col-sm-2 col-form-label">Mulai</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["datestart"]); ?>"  readonly>
                                                                </div>
                                                            </div>
															<div class="row mb-3">
															     <label class="form-label col-sm-2 col-form-label">Akhir</label>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" value="<?php echo e($row["dateend"]); ?>"  readonly>
                                                                </div>
                                                            </div>
															 <div class="row mb-3">
															     <label class="form-label col-sm-2 col-form-label">Catatan</label>
                                                                <div class="col-sm-10">
																	<Textarea name="catatan" class="form-control"><?php echo e($row["catatan"]); ?></Textarea>
                                                                    
                                                                </div>
                                                            </div>
															 
															  <div class="box-footer">
																<input type="submit" name="mitra" value="Simpan" class="btn btn-primary pull-right btn-mini" /> <a href="javascript:history.go(-1)" class="btn btn-danger pull-right btn-mini">Batal</a>  
																</div> 
															</form>
														</div>
														<div class="card-block">
														
														 <div class="dt-responsive table-responsive">
		 
																<table id="basic-btn0" class="table table-striped table-bordered nowrap">			
																	<thead style="font-weight:bold;">  
																	   <tr> 
																			<td>Aksi</td>  
																		<td>Kode</td>
																		<td>Tanggal</td>
																		<td>Transaksi</td> 
																		 
																		<td>Outlet</td>
																		<td>Pegawai</td> 
																		<td>Bayar</td> 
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
				 <div class="modal fade" id="modal-posted-jurnal" tabindex="-1" role="dialog">
														 <?php 
														$pesan_jurnal = "";
														if(isset($_POST["posting"])){
															$id_outlet=(int)($_POST["id_outlet"] ?? 0);
															$id_akun=(int)($_POST["id_akun"] ?? 0);
															$tgl=(string)($_POST["tanggal"] ?? "");
															$keterangan=mb_substr(trim((string)($_POST["keterangan"] ?? "")),0,300);
															$dt = DateTime::createFromFormat('Y-m-d', $tgl);
															$cek = $pdo->prepare("select 1 from tb_outlet where id=? and id_mitra=? and status=0");
															$cek->execute([$id_outlet, $id_mitra_sesi]);
															$outlet_ok = (bool)$cek->fetchColumn();
															$cek = $pdo->prepare("select 1 from tb_akun where id=? and status=0");
															$cek->execute([$id_akun]);
															$akun_ok = (bool)$cek->fetchColumn();
															if(!csrf_valid()){
																$pesan_jurnal = "Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.";
															}else if($status_sesi!=1){
																$pesan_jurnal = "Sesi belum ditutup, jurnal belum bisa diposting.";
															}else if($status_jurnal!=0){
																$pesan_jurnal = "Dokumen sudah posting ke jurnal";
															}else if(!$dt || $dt->format('Y-m-d') !== $tgl){
																$pesan_jurnal = "Tanggal tidak valid.";
															}else if(!$outlet_ok){
																$pesan_jurnal = "Outlet tidak valid.";
															}else if(!$akun_ok){
																$pesan_jurnal = "Akun tidak valid.";
															}else{
																// nominal = total transaksi LUNAS sesi ini yang dihitung server; nilai dari form diabaikan
																$pdo->beginTransaction();
																try{
																	$u = $pdo->prepare("update tb_sesi set status_jurnal=1 where id=? and status_jurnal=0");
																	$u->execute([$nmr]);
																	if($u->rowCount() !== 1){
																		throw new Exception("sudah diposting");
																	}
																	$pdo->prepare("insert into tb_aruskas set id_akun=?,nominal=?,tanggal=?,id_outlet=?,id_mitra=?,tipe=?,username=?,keterangan=?,src=?")
																		->execute([$id_akun,$ringkas["lunas_total"],$tgl,$id_outlet,$id_mitra_sesi,"PENDAPATAN",$username,$keterangan,$nmr]);
																	$pdo->commit();
																	echo "<script>alert('Berhasil Posting Jurnal');</script>";
																	echo "<meta http-equiv='refresh' content='0; url=sesi-edit-$nmr'>";
																}catch(Throwable $e){
																	$pdo->rollBack();
																	$pesan_jurnal = "Gagal Posting Jurnal!";
																}
															}
															if($pesan_jurnal !== ""){
																echo "<script>alert(".json_encode($pesan_jurnal).");</script>";
															}
														}
														?>
														 <form action="" method="post"  enctype="multipart/form-data" >
															<?php echo csrf_field(); ?>
															
															<div class="modal-dialog" role="document">
																<div class="modal-content">
																	 <div class="modal-header">
																		<h4 class="modal-title">Posting Jurnal <?php echo e($kode_sesi); ?></h4>
																		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
																		 
																		
																	</div>
																	<div class="modal-body">
																		<div class="row mb-3">
																			<label class="form-label col-sm-12 col-form-label">Nominal</label>
																			<div class="col-sm-12">
																				<input type="number" class="form-control"  name="nominal" value="<?php echo e($ringkas["lunas_total"]); ?>" required readonly>
																			</div>
																		</div>
																		<div class="row mb-3">
																			<label class="form-label col-sm-12 col-form-label">Tanggal</label>
																			<div class="col-sm-12">
																				<input type="date" class="form-control" value="<?php echo e($tanggal); ?>" name="tanggal" required>
																			</div>
																		</div>
																		<div class="row mb-3">
																			<label class="form-label col-sm-12 col-form-label">Akun</label>
																			<div class="col-sm-12">                                                                 
																				  <select name="id_akun"  class="form-control select2" required>
																					<?php 
																					 
																					$qrySatuan="select* from tb_akun where status=0";
																					$stmt = $pdo->prepare($qrySatuan);
																					$stmt->execute();
																					echo "<option value='' selected>Pilih Akun</option>";
																					while ($row2 = $stmt->fetch()) {
																						echo "<option value='".(int)$row2['id']."'>".e($row2['nama'])."</option>";
																					}
																						
																					?>
																					</select>
																			</div>
																		</div>
																		<div class="row mb-3">
																			<label class="form-label col-sm-12 col-form-label">Outlet</label>
																			<div class="col-sm-12">                                                                 
																				  <select name="id_outlet"  class="form-control select2" required>
																					<?php 
																					 
																					$qrySatuan="select* from tb_outlet where status=0 and id_mitra=?";
																					$stmt = $pdo->prepare($qrySatuan);
																					$stmt->execute([$id_mitra_sesi]);
																					echo "<option value='' selected>Pilih Outlet</option>";
																					while ($row2 = $stmt->fetch()) {
																						echo "<option value='".(int)$row2['id']."'>".e($row2['nama'])."</option>";
																					}
																						
																					?>
																					</select>
																			</div>
																		</div>
																		<div class="row mb-3">
																			<label class="form-label col-sm-12 col-form-label">Keterangan</label>
																			<div class="col-sm-12">
																				
																				<input type="text" class="form-control" value="Penjualan Sesi <?php echo e($kode_sesi); ?>" name="keterangan" required>
																			</div>
																		</div>
																	</div>
																	 <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default btn-mini waves-effect " data-bs-dismiss="modal">Close</button>
                                                                      
																				<input type="submit" name="posting" value="Simpan" class="btn btn-primary pull-right btn-mini waves-effect" /> 
                                                                            </div>
																</div>
															</div>
														 </form>
														 
														 </div>
				<blockquote class="blockquote blockquote-reverse" style="border-top: 1px dashed #eceeef;">
              <p class="m-b-0" style="font-weight:bold">Total Pendapatan : Rp<?php echo number_format($ringkas["lunas_total"],0)  ?> <small class="text-muted">(<?php echo (int)$ringkas["lunas_n"]; ?> transaksi lunas)</small></p>
				<?php if($ringkas["simpan_n"] > 0 || $ringkas["draft_n"] > 0){ ?>
				<p class="m-b-0 text-muted" style="font-size:12px">Tidak termasuk <?php echo (int)$ringkas["simpan_n"]; ?> tagihan disimpan belum lunas (Rp<?php echo number_format($ringkas["simpan_total"],0); ?>) dan <?php echo (int)$ringkas["draft_n"]; ?> draft.</p>
				<?php } ?>
			  
        </blockquote>
		<blockquote class="blockquote blockquote-reverse" style="border-top: 1px dashed #eceeef;">
             <?php if($status_jurnal==0 && $status_sesi==1){ ?> 		 
			   <button type="button" data-bs-toggle="modal" data-bs-target="#modal-posted-jurnal"   class="btn btn-success waves-effect"><i class='fa fa-upload'></i> Posting Jurnal</button> 
			 <?php }else if($status_jurnal==1){ ?>
<a href="edit_pendapatan_src.php?src=<?php echo $nmr; ?>" class="btn btn-primary waves-light"><i class='fa fa-tags'></i> Lihat Jurnal</a> 
			<?php } ?>			 
        </blockquote>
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
	var ID_SESI = <?php echo (int)$nmr; ?>;
	var teks = $.fn.dataTable.render.text();
	function rp(n) { return Number(n).toLocaleString('en-US', { maximumFractionDigits: 0 }); }

	function aksi(data, type, row) {
		return '<div class="btn-group"><a href="penjualan-edit-' + parseInt(row.id, 10) + '" title="Edit data"><i class="icon feather icon-edit f-w-600 f-16 m-r-15 text-c-blue"></i></a></div>';
	}

	var tabel = $('#basic-btn0').DataTable({
		processing: true,
		serverSide: true,
		searchDelay: 400,
		pageLength: 10,
		lengthMenu: [10, 25, 50, 100],
		order: [[2, 'desc']],
		ajax: {
			url: 'data_sesi.php',
			data: function (d) {
				d.aksi = 'transaksi';
				d.id = ID_SESI;
				d.outlet = $('#ft-outlet').val() || '';
				d.pegawai = $('#ft-pegawai').val() || '';
				d.bayar = $('#ft-bayar').val() || '';
				d.status = $('#ft-status').val() || '';
			},
			error: function (xhr) {
				if (xhr.status === 401) {
					window.location = '../';
					return;
				}
				$('#basic-btn0_processing').hide();
				alert((xhr.responseJSON && xhr.responseJSON.error) || 'Gagal memuat transaksi sesi. Coba muat ulang halaman.');
			}
		},
		columns: [
			{ data: null, orderable: false, searchable: false, render: aksi },
			{ data: 'kode', render: teks, defaultContent: '' },
			{ data: 'tanggal', render: teks, defaultContent: '' },
			{ data: 'total', render: function (d, t) { return t === 'display' ? rp(d) : d; } },
			{ data: 'outlet', render: teks, defaultContent: '' },
			{ data: 'pegawai', render: teks, defaultContent: '' },
			{ data: 'bayar', render: teks, defaultContent: '' },
			{ data: 'status_teks' }
		],
		// jumlah semua baris yang lolos filter (dihitung server, bukan hanya halaman yang tampil)
		footerCallback: function () {
			var api = this.api(), j = api.ajax.json();
			$(api.column(3).footer()).text(j && j.jumlah_terfilter !== undefined ? rp(j.jumlah_terfilter) : '');
		}
	});

	function pilihan(kolom, id, daftar) {
		var sel = $('<select class="form-control"></select>').attr('id', id).append($('<option>').val('').text(''));
		$.each(daftar, function (_, v) {
			var nilai = $.isArray(v) ? v[0] : v, label = $.isArray(v) ? v[1] : v;
			sel.append($('<option>').val(nilai).text(String(label).substr(0, 30)));
		});
		sel.on('change', function () { tabel.draw(); });
		$(tabel.column(kolom).footer()).empty().append(sel);
	}
	$.getJSON('data_sesi.php', { aksi: 'filter_transaksi', id: ID_SESI }, function (r) {
		pilihan(4, 'ft-outlet', r.outlet || []);
		pilihan(5, 'ft-pegawai', r.pegawai || []);
		pilihan(6, 'ft-bayar', r.bayar || []);
		pilihan(7, 'ft-status', [['0', 'Draft'], ['1', 'Lunas'], ['2', 'Disimpan']]);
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