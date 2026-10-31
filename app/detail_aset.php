<?php
include_once("_aset_awal.php");
$menu = "menu_aset";
$id = (int)($_GET["nmr"] ?? 0);
if(!boleh_ubah($pdo, "tb_aset", $id)){
	aset_404();
}
$stmt = $pdo->prepare("SELECT tb_aset.*, tb_outlet.nama AS nama_outlet, tb_aset_kategori.nama AS nama_kategori, tb_uom.nama AS satuan, tb_aset_lokasi.nama AS nama_lokasi
	FROM tb_aset INNER JOIN tb_outlet ON tb_outlet.id=tb_aset.id_outlet
	LEFT JOIN tb_aset_kategori ON tb_aset_kategori.id=tb_aset.id_kategori
	LEFT JOIN tb_uom ON tb_uom.id=tb_aset.id_uom
	LEFT JOIN tb_aset_lokasi ON tb_aset_lokasi.id=tb_aset.id_lokasi
	WHERE tb_aset.id=? AND tb_aset.status=0");
$stmt->execute([$id]);
$a = $stmt->fetch();
if(!$a){
	aset_404();
}
[$baik, $rusak, $hilang] = aset_hitung($pdo, $id);
$stmt = $pdo->prepare("SELECT * FROM tb_aset_mutasi WHERE id_aset=? ORDER BY tanggal DESC, id DESC LIMIT 200");
$stmt->execute([$id]);
$mutasi = $stmt->fetchAll();

$judul = $a["nama"];
$sub = "Kode ".$a["kode"]." • ".$a["nama_outlet"];
$tombol = "<a href='aset-edit-".$id."' class='btn waves-effect waves-light btn-info btn-mini'><i class='fa fa-pencil'></i> Ubah</a> <a href='aset' class='btn btn-default btn-mini'>Kembali</a><p>";
include("_aset_atas.php");
?>
<div class="row">
	<div class="col-12">
		<div class="card"><div class="card-block">
			<div class="row text-center">
				<div class="col-6 col-md-3 m-b-10"><div class="bg-ringkas"><small>Baik</small><h4 class="m-b-0"><?php echo aset_angka($baik); ?></h4></div></div>
				<div class="col-6 col-md-3 m-b-10"><div class="bg-ringkas"><small>Rusak</small><h4 class="m-b-0 text-c-yellow"><?php echo aset_angka($rusak); ?></h4></div></div>
				<div class="col-6 col-md-3 m-b-10"><div class="bg-ringkas"><small>Hilang</small><h4 class="m-b-0 text-c-red"><?php echo aset_angka($hilang); ?></h4></div></div>
				<div class="col-6 col-md-3 m-b-10"><div class="bg-ringkas"><small>Nilai (baik + rusak)</small><h4 class="m-b-0" style="white-space:nowrap"><?php echo aset_rupiah(($baik + $rusak) * $a["nilai_satuan"]); ?></h4></div></div>
			</div>
		</div></div>
	</div>
</div>
<div class="row">
	<div class="col-xl-5">
		<div class="card"><div class="card-block">
			<h6 class="m-b-15">Informasi aset</h6>
			<?php if($a["foto"]){ ?><p><img class="aset-foto-besar" src="<?php echo e($a["foto"]); ?>" alt=""></p><?php } ?>
			<table class="table table-sm aset-info">
				<tr><td>Kategori</td><td><?php echo e($a["nama_kategori"] ?? "-"); ?></td></tr>
				<tr><td>Lokasi</td><td><?php echo e($a["nama_lokasi"] ?? "-"); ?><?php if($a["detail_lokasi"]){ echo "<br><small class='text-muted'>".e($a["detail_lokasi"])."</small>"; } ?></td></tr>
				<tr><td>Merek / tipe</td><td><?php echo e($a["merek"] ?: "-"); ?></td></tr>
				<tr><td>Satuan</td><td><?php echo e($a["satuan"] ?? "-"); ?></td></tr>
				<tr><td>Nilai per satuan</td><td><?php echo aset_rupiah($a["nilai_satuan"]); ?></td></tr>
				<tr><td>Tanggal beli</td><td><?php echo $a["tanggal_beli"] ? e(date("d/m/Y", strtotime($a["tanggal_beli"]))) : "-"; ?></td></tr>
				<tr><td>Pemasok</td><td><?php echo e($a["pemasok"] ?: "-"); ?></td></tr>
				<tr><td>Catatan</td><td><?php echo nl2br(e($a["catatan"] ?: "-")); ?></td></tr>
			</table>
		</div></div>
	</div>
	<div class="col-xl-7">
		<div class="card"><div class="card-block">
			<h6 class="m-b-15">Catat mutasi</h6>
			<form action="aset-mutasi" method="post">
				<?php echo csrf_field(); ?>
				<input type="hidden" name="id_aset" value="<?php echo $id; ?>">
				<div class="form-group"><select name="tipe" class="form-control" required>
					<?php foreach(ASET_TIPE as $kode_tipe => $label){ ?><option value="<?php echo e($kode_tipe); ?>"><?php echo e($label); ?></option><?php } ?>
				</select></div>
				<div class="row">
					<div class="col-sm-6"><div class="form-group"><input type="number" name="qty" class="form-control" step="1" required placeholder="Jumlah"></div></div>
					<div class="col-sm-6"><div class="form-group"><input type="date" name="tanggal" class="form-control" required value="<?php echo date("Y-m-d"); ?>" max="<?php echo date("Y-m-d"); ?>"></div></div>
				</div>
				<div class="form-group"><input type="text" name="catatan" class="form-control" maxlength="300" placeholder="Catatan (opsional), misalnya pecah saat acara"></div>
				<button type="submit" class="btn btn-primary pull-right btn-mini">Simpan</button>
			</form>
		</div></div>
	</div>
</div>
<div class="row">
	<div class="col-12">
		<div class="card"><div class="card-block">
			<h6 class="m-b-15">Riwayat mutasi</h6>
			<div class="table-responsive">
				<table class="table table-sm table-striped">
					<thead><tr><th>Tanggal</th><th>Jenis</th><th class="text-right">Jumlah</th><th>Catatan</th></tr></thead>
					<tbody>
					<?php if(!$mutasi){ echo "<tr><td colspan='4' class='text-center text-muted'>Belum ada mutasi</td></tr>"; } ?>
					<?php foreach($mutasi as $m){ ?>
						<tr>
							<td style="white-space:nowrap"><?php echo e(date("d/m/Y", strtotime($m["tanggal"]))); ?></td>
							<td><?php echo e(ASET_TIPE[$m["tipe"]] ?? $m["tipe"]); ?></td>
							<td class="text-right"><?php echo ($m["tipe"] === "KOREKSI" && $m["qty"] > 0 ? "+" : "").aset_angka($m["qty"]); ?></td>
							<td style="white-space:normal"><?php echo e($m["catatan"] ?? ""); ?><?php if(!empty($m["username"])){ echo "<br><small class='text-muted'>oleh ".e($m["username"])."</small>"; } ?></td>
						</tr>
					<?php } ?>
					</tbody>
				</table>
			</div>
		</div></div>
	</div>
</div>
<?php include("_aset_bawah.php"); ?>
