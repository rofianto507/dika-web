<?php
// Bagian bawah halaman modul Aset: penutup tata letak + skrip.
// Variabel dari halaman: $pakai_tabel (bool), $js_halaman (skrip tambahan, HTML).
if(!defined("ASET_HALAMAN")){
	http_response_code(404);
	exit;
}
?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div id="styleSelector"></div>
				</div>
			</div>
		</div>
	</div>
	<script type="text/javascript" src="../files/bower_components/jquery/js/jquery.min.js"></script>
	<script type="text/javascript" src="../files/bower_components/jquery-ui/js/jquery-ui.min.js"></script>
	<script type="text/javascript" src="../files/bower_components/popper.js/js/popper.min.js"></script>
	<script type="text/javascript" src="../files/bower_components/bootstrap/js/bootstrap.min.js"></script>
	<script src="../files/assets/pages/waves/js/waves.min.js"></script>
	<script type="text/javascript" src="../files/bower_components/jquery-slimscroll/js/jquery.slimscroll.js"></script>
	<script src="../files/assets/js/pcoded.min.js"></script>
	<script src="../files/assets/js/vertical/vertical-layout.min.js"></script>
	<script type="text/javascript" src="../files/assets/js/script.min.js"></script>
	<?php if(!empty($pakai_tabel)){ ?>
	<script src="../files/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
	<script src="../files/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
	<script src="../files/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
	<script src="../files/bower_components/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
	<script>
	$(function(){
		$('.tabel-aset').each(function(){ $(this).DataTable({"pageLength": 25, "order": [[parseInt($(this).attr("data-urut") || 2, 10), "asc"]], "columnDefs": [{"orderable": false, "targets": 0}]}); });
	});
	</script>
	<?php } ?>
	<?php echo isset($js_halaman) ? $js_halaman : ""; ?>
</body>
</html>
