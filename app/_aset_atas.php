<?php
// Bagian atas halaman modul Aset: <head>, header, navigasi, judul halaman.
// Variabel dari halaman: $judul, $sub, $menu, $tombol (HTML opsional), $pakai_tabel (bool).
if(!defined("ASET_HALAMAN")){
	http_response_code(404);
	exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<title><?php echo e($app_name); ?> | <?php echo e($judul); ?></title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<link rel="icon" href="../files/assets/images/favicon.ico" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="../files/assets/icon/font-awesome/css/font-awesome.min.css">
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet"><link href="https://fonts.googleapis.com/css?family=Quicksand:500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../files/bower_components/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="../files/assets/pages/waves/css/waves.min.css" type="text/css" media="all">
	<link rel="stylesheet" type="text/css" href="../files/assets/icon/feather/css/feather.css">
	<link rel="stylesheet" type="text/css" href="../files/assets/css/style.css">
	<?php if(!empty($pakai_tabel)){ ?>
	<link rel="stylesheet" type="text/css" href="../files/bower_components/datatables.net-bs4/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="../files/assets/pages/data-table/css/buttons.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../files/bower_components/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="../files/assets/pages/data-table/extensions/buttons/css/buttons.dataTables.min.css">
	<?php } ?>
	<style>.aset-foto{width:56px;height:56px;object-fit:cover;border-radius:6px}.aset-foto-besar{max-width:300px;max-height:300px;border-radius:8px}.bg-ringkas{background:#f4f8fa;border-radius:8px;padding:12px 16px}.tabel-aset>thead>tr>td,.tabel-aset>tbody>tr>td,.tabel-aset>tfoot>tr>th{padding-left:.55rem;padding-right:.55rem}.tabel-aset td{white-space:normal!important}.tabel-aset td.sk{white-space:nowrap!important}.aset-info td{white-space:normal;word-break:break-word;vertical-align:top}.aset-info td:first-child{width:38%;color:#6c757d}</style>
</head>
<body>
	<div class="loader-bg"><div class="loader-bar"></div></div>
	<div id="pcoded" class="pcoded">
		<div class="pcoded-overlay-box"></div>
		<div class="pcoded-container navbar-wrapper">
			<?php include("header.php"); ?>
			<div class="pcoded-main-container">
				<div class="pcoded-wrapper">
					<?php include("navigation.php"); ?>
					<div class="pcoded-content">
						<div class="page-header card">
							<div class="row align-items-end">
								<div class="col-lg-8">
									<div class="page-header-title">
										<i class="<?php echo e(isset($ikon) ? $ikon : "fa fa-cubes"); ?> bg-c-blue"></i>
										<div class="d-inline">
											<h5><?php echo e($judul); ?></h5>
											<span><?php echo e($sub); ?></span>
										</div>
									</div>
								</div>
								<div class="col-lg-4">
									<div class="page-header-breadcrumb">
										<ul class=" breadcrumb breadcrumb-title breadcrumb-padding">
											<?php if(!empty($remah)){ foreach($remah as $i => $r){ ?>
											<li class="breadcrumb-item"><a href="<?php echo e($r[1] ?: "#!"); ?>"><?php echo $i === 0 ? '<i class="feather icon-home"></i> ' : ""; echo e($r[0]); ?></a></li>
											<?php } }else{ ?>
											<li class="breadcrumb-item"><?php echo isset($tombol) ? $tombol : ""; ?></li>
											<?php } ?>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<div class="pcoded-inner-content">
							<div class="main-body">
								<div class="page-wrapper">
									<div class="page-body">
										<?php echo aset_pesan_html(); ?>
