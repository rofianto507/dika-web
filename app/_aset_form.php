<?php
// Formulir bersama tambah/ubah aset. Dari halaman: $v (nilai isian), $adalah_edit (bool), $daftar_outlet, $daftar_kategori.
if(!defined("ASET_HALAMAN")){
	http_response_code(404);
	exit;
}
?>
<form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
	<?php echo csrf_field(); ?>
	<div class="row">
		<div class="col-md-6">
			<div class="form-group"><label>Nama aset *</label>
				<input type="text" class="form-control" name="nama" maxlength="100" required value="<?php echo e($v["nama"]); ?>" placeholder="Contoh: Piring makan"></div>
			<div class="form-group"><label>Kode (kosongkan untuk dibuat otomatis)</label>
				<input type="text" class="form-control" name="kode" maxlength="32" value="<?php echo e($v["kode"]); ?>" placeholder="Contoh: PRG-01"></div>
			<div class="form-group"><label>Outlet *</label>
				<select name="id_outlet" class="form-control" required>
					<option value="">- pilih outlet -</option>
					<?php foreach($daftar_outlet as $o){ ?>
						<option value="<?php echo (int)$o["id"]; ?>" <?php echo (int)$v["id_outlet"] === (int)$o["id"] ? "selected" : ""; ?>><?php echo e($o["nama"]); ?></option>
					<?php } ?>
				</select></div>
			<div class="form-group"><label>Kategori <small class="text-muted">(<a href="aset-kategori">kelola kategori</a>)</small></label>
				<select name="id_kategori" class="form-control">
					<option value="0">- tanpa kategori -</option>
					<?php foreach($daftar_kategori as $k){ ?>
						<option value="<?php echo (int)$k["id"]; ?>" <?php echo (int)$v["id_kategori"] === (int)$k["id"] ? "selected" : ""; ?>><?php echo e($k["nama"]); ?></option>
					<?php } ?>
				</select></div>
			<div class="form-group"><label>Merek / tipe</label>
				<input type="text" class="form-control" name="merek" maxlength="100" value="<?php echo e($v["merek"]); ?>"></div>
		</div>
		<div class="col-md-6">
			<div class="row">
				<div class="col-6"><div class="form-group"><label>Satuan</label>
					<input type="text" class="form-control" name="satuan" maxlength="32" value="<?php echo e($v["satuan"]); ?>" placeholder="pcs, unit, set"></div></div>
				<div class="col-6"><div class="form-group"><label>Nilai per satuan (Rp)</label>
					<input type="text" inputmode="numeric" class="form-control" name="nilai_satuan" value="<?php echo e($v["nilai_satuan"]); ?>"></div></div>
			</div>
			<div class="row">
				<div class="col-6"><div class="form-group"><label>Tanggal beli</label>
					<input type="date" class="form-control" name="tanggal_beli" value="<?php echo e($v["tanggal_beli"]); ?>"></div></div>
				<div class="col-6"><div class="form-group"><label>Pemasok / toko</label>
					<input type="text" class="form-control" name="pemasok" maxlength="100" value="<?php echo e($v["pemasok"]); ?>"></div></div>
			</div>
			<?php if(!$adalah_edit){ ?>
			<div class="form-group"><label>Jumlah awal *</label>
				<input type="number" class="form-control" name="jumlah_awal" min="0" max="1000000" step="1" required value="<?php echo e($v["jumlah_awal"]); ?>">
				<small class="text-muted">Dicatat sebagai mutasi "Masuk". Perubahan jumlah berikutnya lewat halaman detail.</small></div>
			<?php } ?>
			<div class="form-group"><label>Foto <?php echo $adalah_edit && $v["foto"] ? "(pilih berkas baru untuk mengganti)" : ""; ?></label>
				<input type="file" class="form-control" name="foto" accept="image/*">
				<?php if($adalah_edit && $v["foto"]){ ?><img src="<?php echo e($v["foto"]); ?>" class="aset-foto m-t-10" alt=""><?php } ?></div>
			<div class="form-group"><label>Catatan</label>
				<textarea class="form-control" name="catatan" rows="3" maxlength="500"><?php echo e($v["catatan"]); ?></textarea></div>
		</div>
	</div>
	<input type="submit" name="simpan" value="Simpan" class="btn btn-primary pull-right btn-mini" />
	<a href="aset" class="btn btn-danger pull-right btn-mini">Batal</a>
</form>
