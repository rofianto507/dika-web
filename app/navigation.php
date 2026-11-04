<?php
include_once("../config/auth.php");
if(!isset($menu)){
	$menu = "";
}
// mitra yang dinonaktifkan: sesi login web yang masih berjalan ikut diakhiri (super admin dikecualikan)
if(isset($_SESSION["akses"]) && (string)$_SESSION["akses"] !== "0"){
	$cm = $pdo->prepare("SELECT status FROM tb_mitra WHERE id=?");
	$cm->execute([(int)$_SESSION["id_mitra"]]);
	if((string)$cm->fetchColumn() !== "0"){
		session_destroy();
		echo "<script>location.href='../';</script>";
		exit;
	}
}
$menu_uom="";
$menu_kasir="";
$menu_penjualan="";
$menu_shift="";
$menu_produk="";
$menu_kategori="";
$menu_pelanggan="";
$menu_mitra="";
$menu_pemasok="";
$menu_sesi="";
$menu_outlet="";
$menu_meja="";
$menu_aset="";
$menu_aset_kategori="";
$menu_aset_lokasi="";
$menu_struk="";
$menu_rekening="";
$menu_report_revenue="";
$menu_report_sales="";
$menu_report_bill="";
$menu_riwayat_stok="";
$menu_penyesuaian_stok="";
$menu_penambahan_stok="";
$menu_akun="";
$menu_hapus_akun="";
$menu_pendapatan="";
$menu_pengeluaran="";
$menu_grafik="";
$menu_labarugi="";
$menu_aruskas="";
$menu_sesi_tertunda="";

if($menu=="menu_uom"){
	$menu_uom="active";
}else if($menu=="menu_kasir"){
	$menu_kasir="active";
}else if($menu=="menu_penjualan"){
	$menu_penjualan="active";
}else if($menu=="menu_shift"){
	$menu_shift="active";
}else if($menu=="menu_produk"){
	$menu_produk="active";
}else if($menu=="menu_kategori"){
	$menu_kategori="active";
}else if($menu=="menu_pelanggan"){
	$menu_pelanggan="active";
}else if($menu=="menu_mitra"){
	$menu_mitra="active";
}else if($menu=="menu_pemasok"){
	$menu_pemasok="active";
}else if($menu=="menu_sesi"){
	$menu_sesi="active";
}else if($menu=="menu_produk"){
	$menu_produk="active";
}else if($menu=="menu_kategori"){
	$menu_kategori="active";
}else if($menu=="menu_outlet"){
	$menu_outlet="active";
}else if($menu=="menu_meja"){
	$menu_meja="active";
}else if($menu=="menu_aset"){
	$menu_aset="active";
}else if($menu=="menu_aset_kategori"){
	$menu_aset_kategori="active";
}else if($menu=="menu_aset_lokasi"){
	$menu_aset_lokasi="active";
}else if($menu=="menu_struk"){
	$menu_struk="active";
}else if($menu=="menu_rekening"){
	$menu_rekening="active";
}else if($menu=="menu_report_revenue"){
	$menu_report_revenue="active";
}else if($menu=="menu_report_sales"){
	$menu_report_sales="active";
}else if($menu=="menu_report_bill"){
	$menu_report_bill="active";
}else if($menu=="menu_riwayat_stok"){
	$menu_riwayat_stok="active";
}else if($menu=="menu_penyesuaian_stok"){
	$menu_penyesuaian_stok="active";
}else if($menu=="menu_penambahan_stok"){
	$menu_penambahan_stok="active";
}else if($menu=="menu_akun"){
	$menu_akun="active";
}else if($menu=="menu_hapus_akun"){
	$menu_hapus_akun="active";
}else if($menu=="menu_pendapatan"){
	$menu_pendapatan="active";
}else if($menu=="menu_pengeluaran"){
	$menu_pengeluaran="active";
}else if($menu=="menu_grafik"){
	$menu_grafik="active";
}else if($menu=="menu_aruskas"){
	$menu_aruskas="active";
}else if($menu=="menu_sesi_tertunda"){
	$menu_sesi_tertunda="active";
}else if($menu=="menu_labarugi"){
	$menu_labarugi="active";
}
// Hanya grup menu yang memuat halaman aktif yang dibuka; grup lain tertutup
$grup_menu = [
	["menu_pembelian", "menu_penjualan", "menu_sesi"],
	["menu_grafik", "menu_labarugi", "menu_aruskas", "menu_report_bill", "menu_report_revenue", "menu_report_sales"],
	["menu_penambahan_stok", "menu_penyesuaian_stok", "menu_riwayat_stok"],
	["menu_pendapatan", "menu_pengeluaran", "menu_sesi_tertunda"],
	["menu_aset", "menu_aset_kategori", "menu_aset_lokasi"],
	["menu_akun", "menu_hapus_akun", "menu_kasir", "menu_kategori", "menu_meja", "menu_mitra", "menu_outlet", "menu_pelanggan", "menu_produk", "menu_rekening", "menu_shift", "menu_struk", "menu_uom"]
];
$buka_grup = [];
foreach($grup_menu as $i => $daftar_menu){
	$buka_grup[$i] = in_array($menu, $daftar_menu, true) ? "active pcoded-trigger" : "";
}
 ?>
				 
						<!-- [ navigation menu ] start -->
						<nav class="pcoded-navbar">
							<div class="nav-list">
								<div class="pcoded-inner-navbar main-menu">
									 
									<ul class="pcoded-item pcoded-left-item">
									<li class="">
                                        <a href="index" class="waves-effect waves-dark">
        									<span class="pcoded-micon">
        										<i class="feather icon-pie-chart"></i>
        									</span>
                                            <span class="pcoded-mtext">Dashboard</span>
                                        </a>
                                    </li>
										<li class="pcoded-hasmenu <?php echo $buka_grup[0]; ?>">
											<a href="javascript:void(0)" class="waves-effect waves-dark">
												<span class="pcoded-micon"><i class="feather icon-monitor"></i></span>
												<span class="pcoded-mtext">Transaksi</span>
											</a>
											<ul class="pcoded-submenu">
												<li class="<?php echo $menu_sesi; ?>">
													<a href="sesi" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Sesi</span>
													</a>
												</li>
												<li class="<?php echo $menu_penjualan; ?>">
													<a href="penjualan" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Penjualan</span>
													</a>
												</li>
												<!--
												<li class="<?php //echo $menu_pembelian; ?>">
													<a href="pembelian" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Pembelian</span>
													</a>
												</li>
												-->												
											</ul>
										 
												
												 
											 
										</li> 
										<li class="pcoded-hasmenu <?php echo $buka_grup[1]; ?>">
											<a href="javascript:void(0)" class="waves-effect waves-dark">
												<span class="pcoded-micon"><i class="feather icon-printer"></i></span>
												<span class="pcoded-mtext">Laporan</span>
											</a>
											<ul class="pcoded-submenu">
												<li class="<?php echo $menu_report_sales; ?>">
													<a href="laporan-penjualan" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Sales Report</span>
													</a>
												</li>
												<li class="<?php echo $menu_report_revenue; ?>">
													<a href="laporan-pendapatan" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Revenue Report</span>
													</a>
												</li> 
												 <li class="<?php echo $menu_report_bill; ?>">
													<a href="laporan-tagihan" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Bill Control Report</span>
													</a>
												</li> 
												 <li class="<?php echo $menu_grafik; ?>">
													<a href="grafik-penjualan" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Grafik Penjualan</span>
													</a>
												</li> 
												 <li class="<?php echo $menu_labarugi; ?>">
													<a href="labarugi" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Laba Rugi</span>
													</a>
												</li> 
												 <li class="<?php echo $menu_aruskas; ?>">
													<a href="aruskas" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Arus Kas</span>
													</a>
												</li> 
											</ul>
										</li> 
										<?php if($akses!=0){ ?>
										<li class="pcoded-hasmenu <?php echo $buka_grup[2]; ?>">
											<a href="javascript:void(0)" class="waves-effect waves-dark">
												<span class="pcoded-micon"><i class="feather icon-grid"></i></span>
												<span class="pcoded-mtext">Stok</span>
											</a>
											<ul class="pcoded-submenu">
											<li class="<?php echo $menu_penambahan_stok; ?>">
													<a href="penambahan-stok" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Penambahan Stok</span>
													</a>
												</li> 
												<li class="<?php echo $menu_riwayat_stok; ?>">
													<a href="riwayat-stok" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Riwayat Stok</span>
													</a>
												</li>
												 <li class="<?php echo $menu_penyesuaian_stok; ?>">
													<a href="penyesuaian-stok" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Penyesuaian Stok</span>
													</a>
												</li> 
												 
											</ul>
										</li> 
										<?php } ?>
										<li class="pcoded-hasmenu <?php echo $buka_grup[3]; ?>">
											<a href="javascript:void(0)" class="waves-effect waves-dark">
												<span class="pcoded-micon"><i class="feather icon-server"></i></span>
												<span class="pcoded-mtext">Aruskas</span>
											</a>
											<ul class="pcoded-submenu">
												<li class="<?php echo $menu_pendapatan; ?>">
													<a href="pendapatan" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Pendapatan</span>
													</a>
												</li>
												<li class="<?php echo $menu_pengeluaran; ?>">
													<a href="pengeluaran" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Pengeluaran</span>
													</a>
												</li>
												<li class="<?php echo $menu_sesi_tertunda; ?>">
													<a href="sesi-belum-posting" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Sesi Belum Dijurnal</span>
													</a>
												</li>
												 										
											</ul>
										 
												
												 
											 
										</li>
										<li class="pcoded-hasmenu <?php echo $buka_grup[4]; ?>">
											<a href="javascript:void(0)" class="waves-effect waves-dark">
												<span class="pcoded-micon"><i class="feather icon-box"></i></span>
												<span class="pcoded-mtext">Aset</span>
											</a>
											<ul class="pcoded-submenu">
												<li class="<?php echo $menu_aset; ?>">
													<a href="aset" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Daftar Aset</span>
													</a>
												</li>
												<li class="<?php echo $menu_aset_kategori; ?>">
													<a href="aset-kategori" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Kategori Aset</span>
													</a>
												</li>
												<li class="<?php echo $menu_aset_lokasi; ?>">
													<a href="aset-lokasi" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Lokasi Aset</span>
													</a>
												</li>
											</ul>
										</li>
										<li class="pcoded-hasmenu <?php echo $buka_grup[5]; ?>">
											<a href="javascript:void(0)" class="waves-effect waves-dark">
												<span class="pcoded-micon">
													<i class="feather icon-layers"></i>
												</span>
												<span class="pcoded-mtext">Master Data</span>
												 
											</a>
											<ul class="pcoded-submenu">
												<li class="<?php echo $menu_produk; ?>">
													<a href="produk" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Produk</span>
													</a>
												</li>
												<li class="<?php echo $menu_kategori; ?>">
													<a href="kategori-produk" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Kategori Produk</span>
													</a>
												</li>
												<li class="<?php echo $menu_pelanggan; ?>">
													<a href="pelanggan" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Pelanggan</span>
													</a>
												</li>
												<li class="<?php echo $menu_outlet; ?>">
													<a href="outlet" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Outlet</span>
													</a>
												</li>
												<li class="<?php echo $menu_struk; ?>">
													<a href="struk" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Pengaturan Struk</span>
													</a>
												</li>
												 
											
												 
												<li class="<?php echo $menu_meja; ?>">
													<a href="meja" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Meja</span>
													</a>
												</li>
												 
												<li class="<?php echo $menu_kasir; ?>">
													<a href="kasir" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Kasir</span>
													</a>
												</li>
												
												<li class="<?php echo $menu_shift; ?>">
													<a href="shift" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Shift</span>
													</a>
												</li>
												<li class="<?php echo $menu_rekening; ?>">
													<a href="rekening" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Rekening</span>
													</a>
												</li>
											 
												<li class="<?php echo $menu_uom; ?>">
													<a href="uom" class="waves-effect waves-dark">
														<span class="pcoded-mtext">UOM</span>
													</a>
												</li>
												<?php if($akses==0){ ?>
												 <li class="<?php echo $menu_mitra; ?>">
													<a href="mitra" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Mitra</span>
													</a>
												</li>
												 <li class="<?php echo $menu_akun; ?>">
													<a href="akun" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Akun</span>
													</a>
												</li>
												 <li class="<?php echo $menu_hapus_akun; ?>">
													<a href="permintaan-hapus" class="waves-effect waves-dark">
														<span class="pcoded-mtext">Permintaan Hapus Akun</span>
													</a>
												</li>
												<?php }?>
											</ul>
										</li>
									</ul>
									 
								</div>
							</div>
						</nav>
						<script src="../files/assets/js/tampil-password.js?v=2" defer></script>
						<script>
						// Tautan hapus/konfirmasi dikirim sebagai POST + token CSRF (setelah dialog confirm disetujui)
						document.addEventListener('click', function(ev){
							var a = ev.target.closest ? ev.target.closest('a[href]') : null;
							if(!a || ev.defaultPrevented) return;
							var href = a.getAttribute('href');
							if(!/(^|\/)([a-z-]+-delete-\d+|(mitra|produk)-show-\d+|(delete_|confirm_|unconfirm_|tutup_)[a-z_]+\.php)/.test(href)) return;
							ev.preventDefault();
							var f = document.createElement('form');
							f.method = 'post';
							f.action = a.href;
							var t = document.createElement('input');
							t.type = 'hidden';
							t.name = 'csrf_token';
							t.value = '<?php echo csrf_token(); ?>';
							f.appendChild(t);
							document.body.appendChild(f);
							f.submit();
						});
						</script>


