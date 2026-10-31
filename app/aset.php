<?php
include_once("_aset_awal.php");
$menu = "menu_aset";
$judul = "Daftar Aset";
$sub = "Disini dapat dilakukan pengaturan aset usaha seperti piring, gelas, meja, dan peralatan";
$tombol = "<a href='aset-add' class='btn waves-effect waves-light btn-info btn-mini'><i class='fa fa-plus-square-o'></i> Tambah Data</a><p>";
$pakai_tabel = true;
$js_halaman = "<script>$(function(){ $('#filter-lokasi').on('change', function(){ var v = $(this).val(); $('.tabel-aset').DataTable().column(3).search(v ? '^' + $.fn.dataTable.util.escapeRegex(v) + '$' : '', true, false).draw(); }); });</script>";

$sql = "SELECT tb_aset.*, tb_outlet.nama AS nama_outlet, tb_aset_kategori.nama AS nama_kategori, tb_uom.nama AS satuan, tb_aset_lokasi.nama AS nama_lokasi,
	".aset_sql_baik()." AS baik, ".aset_sql_rusak()." AS rusak, ".aset_sql_hilang()." AS hilang
	FROM tb_aset
	INNER JOIN tb_outlet ON tb_outlet.id = tb_aset.id_outlet
	LEFT JOIN tb_aset_kategori ON tb_aset_kategori.id = tb_aset.id_kategori
	LEFT JOIN tb_uom ON tb_uom.id = tb_aset.id_uom
	LEFT JOIN tb_aset_lokasi ON tb_aset_lokasi.id = tb_aset.id_lokasi
	WHERE tb_aset.status=0";
$param = [];
if(!$super){
	$sql .= " AND tb_aset.id_mitra=?";
	$param[] = (int)$id_mitra;
}
$sql .= " ORDER BY tb_aset.nama";
$stmt = $pdo->prepare($sql);
$stmt->execute($param);
$daftar = $stmt->fetchAll();

$total_nilai = 0;
foreach($daftar as $r){
	$total_nilai += ($r["baik"] + $r["rusak"]) * $r["nilai_satuan"];
}

$banyak_outlet = count(array_unique(array_column($daftar, "id_outlet"))) > 1;

include("_aset_atas.php");
?>
<div class="row">
	<div class="col-sm-12">
		<div class="card">
			<div class="card-block">
				<?php $nama_lokasi_unik = array_values(array_unique(array_filter(array_column($daftar, "nama_lokasi")))); sort($nama_lokasi_unik); if($nama_lokasi_unik){ ?>
				<div class="row m-b-10"><div class="col-md-4 col-sm-6">
					<select id="filter-lokasi" class="form-control">
						<option value="">Semua lokasi</option>
						<?php foreach($nama_lokasi_unik as $nl){ ?><option value="<?php echo e($nl); ?>"><?php echo e($nl); ?></option><?php } ?>
					</select>
				</div></div>
				<?php } ?>
				<div class="dt-responsive table-responsive">
					<table class="table table-striped table-bordered tabel-aset" style="width:100%" data-urut="1">
						<thead>
							<tr>
								<td>Aksi</td>
								<td>Nama</td>
								<td>Kategori</td>
								<td>Lokasi</td>
								<?php if($banyak_outlet){ ?><td>Outlet</td><?php } ?>
								<td>Baik</td>
								<td>Rusak</td>
								<td>Hilang</td>
								<td>Nilai</td>
							</tr>
						</thead>
						<tbody>
						<?php foreach($daftar as $r){ $nilai = ($r["baik"] + $r["rusak"]) * $r["nilai_satuan"]; ?>
							<tr>
								<td class="sk">
									<div class="btn-group">
										<a href="aset-edit-<?php echo (int)$r["id"]; ?>" title="Edit data"><i class="icon feather icon-edit f-w-600 f-16 m-r-15 text-c-blue"></i></a>
										<a href="aset-detail-<?php echo (int)$r["id"]; ?>" title="Detail dan mutasi"><i class="icon feather icon-clipboard f-w-600 f-16 m-r-15 text-c-green"></i></a>
										<a href="aset-delete-<?php echo (int)$r["id"]; ?>" title="Hapus data" onclick="return confirm('Anda Yakin Menghapus Data ?')"><i class="feather icon-trash-2 f-w-600 f-16 text-c-red"></i></a>
									</div>
								</td>
																<td><a href="aset-detail-<?php echo (int)$r["id"]; ?>"><?php echo e($r["nama"]); ?></a><?php if($r["merek"]){ echo " <small class='text-muted'>".e($r["merek"])."</small>"; } ?><br><small class='text-muted'><?php echo e($r["kode"]); ?></small></td>
								<td><?php echo e($r["nama_kategori"] ?? "-"); ?></td>
								<td data-search="<?php echo e($r["nama_lokasi"] ?? ""); ?>"><?php echo e($r["nama_lokasi"] ?? "-"); ?><?php if($r["detail_lokasi"]){ echo "<br><small class='text-muted'>".e($r["detail_lokasi"])."</small>"; } ?></td>
								<?php if($banyak_outlet){ ?><td><?php echo e($r["nama_outlet"]); ?></td><?php } ?>
								<td class="sk" data-order="<?php echo (int)$r["baik"]; ?>"><?php echo aset_angka($r["baik"]); ?> <?php echo e($r["satuan"] ?? ""); ?></td>
								<td class="sk" data-order="<?php echo (int)$r["rusak"]; ?>"><?php echo $r["rusak"] > 0 ? "<span class='text-c-yellow'>".aset_angka($r["rusak"])."</span>" : "0"; ?></td>
								<td class="sk" data-order="<?php echo (int)$r["hilang"]; ?>"><?php echo $r["hilang"] > 0 ? "<span class='text-c-red'>".aset_angka($r["hilang"])."</span>" : "0"; ?></td>
								<td class="sk" data-order="<?php echo (float)$nilai; ?>"><?php echo aset_rupiah($nilai); ?></td>
							</tr>
						<?php } ?>
						</tbody>
						<tfoot>
							<tr>
								<th colspan="<?php echo $banyak_outlet ? 8 : 7; ?>" class="text-right">Total nilai perolehan (baik + rusak)</th>
								<th><?php echo aset_rupiah($total_nilai); ?></th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include("_aset_bawah.php"); ?>
