<?php
include_once("_aset_awal.php");
$menu = "menu_aset_lokasi";
$judul = "Lokasi Aset";
$sub = "Disini dapat dilakukan pengaturan lokasi letak aset di tiap outlet";
$ikon = "fa fa-map-marker";
$tombol = "<a href='aset-lokasi-add' class='btn waves-effect waves-light btn-info btn-mini'><i class='fa fa-plus-square-o'></i> Tambah Data</a><p>";
$pakai_tabel = true;

$sql = "SELECT l.*, tb_outlet.nama AS nama_outlet, (SELECT COUNT(*) FROM tb_aset a WHERE a.id_lokasi=l.id AND a.status=0) AS jumlah_aset
	FROM tb_aset_lokasi l INNER JOIN tb_outlet ON tb_outlet.id=l.id_outlet WHERE l.status=0";
$param = [];
if(!$super){
	$sql .= " AND l.id_mitra=?";
	$param[] = (int)$id_mitra;
}
$stmt = $pdo->prepare($sql." ORDER BY tb_outlet.nama, l.nama");
$stmt->execute($param);
$daftar = $stmt->fetchAll();

include("_aset_atas.php");
?>
<div class="row">
	<div class="col-sm-12">
		<div class="card">
			<div class="card-block">
				<div class="dt-responsive table-responsive">
					<table class="table table-striped table-bordered nowrap tabel-aset" data-urut="2">
						<thead>
							<tr>
								<td>Aksi</td>
								<td>Dibuat</td>
								<td>Nama</td>
								<td>Outlet</td>
								<td>Jumlah Aset</td>
							</tr>
						</thead>
						<tbody>
						<?php foreach($daftar as $k){ ?>
							<tr>
								<td>
									<div class="btn-group">
										<a href="aset-lokasi-edit-<?php echo (int)$k["id"]; ?>" title="Edit data"><i class="icon feather icon-edit f-w-600 f-16 m-r-15 text-c-blue"></i></a>
										<a href="aset-lokasi-delete-<?php echo (int)$k["id"]; ?>" title="Hapus data" onclick="return confirm('Anda Yakin Menghapus Data ?')"><i class="feather icon-trash-2 f-w-600 f-16 text-c-red"></i></a>
									</div>
								</td>
								<td><?php echo e($k["datecreated"]); ?></td>
								<td><?php echo e($k["nama"]); ?></td>
								<td><?php echo e($k["nama_outlet"]); ?></td>
								<td><?php echo aset_angka($k["jumlah_aset"]); ?></td>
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
