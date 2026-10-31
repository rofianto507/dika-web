<?php
include_once("_aset_awal.php");
$menu = "menu_aset";
$judul = "Daftar Aset";
$sub = "Piring, gelas, meja, peralatan, dan barang usaha lainnya";
$tombol = "<a href='aset-add' class='btn waves-effect waves-light btn-info btn-mini'><i class='fa fa-plus-square-o'></i> Tambah Aset</a>";
$pakai_tabel = true;

$sql = "SELECT tb_aset.*, tb_outlet.nama AS nama_outlet, tb_aset_kategori.nama AS nama_kategori,
	".aset_sql_baik()." AS baik, ".aset_sql_rusak()." AS rusak, ".aset_sql_hilang()." AS hilang
	FROM tb_aset
	INNER JOIN tb_outlet ON tb_outlet.id = tb_aset.id_outlet
	LEFT JOIN tb_aset_kategori ON tb_aset_kategori.id = tb_aset.id_kategori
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

include("_aset_atas.php");
?>
<div class="row">
	<div class="col-sm-12">
		<div class="card">
			<div class="card-block">
				<div class="bg-ringkas m-b-15">
					<b><?php echo aset_angka(count($daftar)); ?></b> jenis aset &nbsp;•&nbsp;
					Total nilai perolehan (baik + rusak): <b><?php echo aset_rupiah($total_nilai); ?></b>
				</div>
				<div class="dt-responsive table-responsive">
					<table class="table table-striped table-bordered nowrap tabel-aset">
						<thead>
							<tr>
								<th>Aksi</th>
								<th>Aset</th>
								<th>Kode</th>
								<th>Kategori</th>
								<th>Outlet</th>
								<th class="text-right">Baik</th>
								<th class="text-right">Rusak</th>
								<th class="text-right">Hilang</th>
								<th class="text-right">Nilai</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach($daftar as $r){ ?>
							<tr>
								<td>
									<div class="btn-group">
										<a href="aset-detail-<?php echo (int)$r["id"]; ?>" title="Detail dan mutasi"><i class="icon feather icon-eye f-w-600 f-16 m-r-15 text-c-green"></i></a>
										<a href="aset-edit-<?php echo (int)$r["id"]; ?>" title="Ubah data"><i class="icon feather icon-edit f-w-600 f-16 m-r-15 text-c-blue"></i></a>
										<a href="aset-delete-<?php echo (int)$r["id"]; ?>" title="Hapus data" onclick="return confirm('Hapus aset ini? Riwayat mutasinya tetap tersimpan.')"><i class="feather icon-trash-2 f-w-600 f-16 text-c-red"></i></a>
									</div>
								</td>
								<td>
									<?php if($r["foto"]){ ?><img class="aset-foto m-r-10" src="<?php echo e($r["foto"]); ?>" alt=""><?php } ?>
									<a href="aset-detail-<?php echo (int)$r["id"]; ?>"><?php echo e($r["nama"]); ?></a>
									<?php if($r["merek"]){ ?><br><small class="text-muted"><?php echo e($r["merek"]); ?></small><?php } ?>
								</td>
								<td><?php echo e($r["kode"]); ?></td>
								<td><?php echo e($r["nama_kategori"] ?? "-"); ?></td>
								<td><?php echo e($r["nama_outlet"]); ?></td>
								<td class="text-right" data-order="<?php echo (int)$r["baik"]; ?>"><?php echo aset_angka($r["baik"]); ?> <?php echo e($r["satuan"]); ?></td>
								<td class="text-right" data-order="<?php echo (int)$r["rusak"]; ?>"><?php echo $r["rusak"] > 0 ? "<span class='text-c-yellow'><b>".aset_angka($r["rusak"])."</b></span>" : "0"; ?></td>
								<td class="text-right" data-order="<?php echo (int)$r["hilang"]; ?>"><?php echo $r["hilang"] > 0 ? "<span class='text-c-red'><b>".aset_angka($r["hilang"])."</b></span>" : "0"; ?></td>
								<td class="text-right" data-order="<?php echo (float)(($r["baik"] + $r["rusak"]) * $r["nilai_satuan"]); ?>"><?php echo aset_rupiah(($r["baik"] + $r["rusak"]) * $r["nilai_satuan"]); ?></td>
							</tr>
						<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include("_aset_bawah.php"); ?>
