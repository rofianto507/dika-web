<?php
// Formulir bersama tambah/ubah aset (tata letak horizontal seperti form Produk).
// Dari halaman: $v (nilai isian), $adalah_edit (bool), $daftar_outlet, $daftar_kategori, $daftar_uom.
if(!defined("ASET_HALAMAN")){
	http_response_code(404);
	exit;
}
if(!function_exists("aset_baris")){
	function aset_baris($label, $isi, $catatan = ""){
		echo '<div class="row mb-3"><label class="form-label col-sm-2 col-form-label">'.$label.'</label><div class="col-sm-10">'.$isi
			.($catatan !== "" ? '<small class="text-muted">'.$catatan.'</small>' : '').'</div></div>';
	}
}
?>
<form action="" method="post" class="form-horizontal" enctype="multipart/form-data">
	<?php echo csrf_field(); ?>
	<?php
	aset_baris("Kode", '<input type="text" class="form-control" name="kode" maxlength="32" value="'.e($v["kode"]).'" placeholder="Kosongkan untuk dibuat otomatis, contoh: PRG-01">');
	aset_baris("Nama", '<input type="text" class="form-control" name="nama" maxlength="100" required value="'.e($v["nama"]).'" placeholder="Contoh: Piring makan">');
	$opsi = '<option value="">- pilih outlet -</option>';
	foreach($daftar_outlet as $o){
		$opsi .= '<option value="'.(int)$o["id"].'"'.((int)$v["id_outlet"] === (int)$o["id"] ? " selected" : "").'>'.e($o["nama"]).'</option>';
	}
	aset_baris("Outlet", '<select name="id_outlet" class="form-control" required>'.$opsi.'</select>');
	$opsi = '<option value="0">- tanpa kategori -</option>';
	foreach($daftar_kategori as $k){
		$opsi .= '<option value="'.(int)$k["id"].'"'.((int)$v["id_kategori"] === (int)$k["id"] ? " selected" : "").'>'.e($k["nama"]).'</option>';
	}
	aset_baris("Kategori", '<select name="id_kategori" class="form-control">'.$opsi.'</select>', 'Belum ada kategori yang sesuai? <a href="aset-kategori-add">Tambah kategori</a>');
	aset_baris("Merek / Tipe", '<input type="text" class="form-control" name="merek" maxlength="100" value="'.e($v["merek"]).'">');
	$opsi = '<option value="">- pilih satuan -</option>';
	foreach($daftar_uom as $u){
		$opsi .= '<option value="'.(int)$u["id"].'"'.((int)$v["id_uom"] === (int)$u["id"] ? " selected" : "").'>'.e($u["nama"]).'</option>';
	}
	aset_baris("Satuan", '<select name="id_uom" class="form-control" required>'.$opsi.'</select>', 'Diambil dari master UOM. Satuan belum ada? <a href="uom-add">Tambah satuan</a>');
	aset_baris("Nilai per Satuan", '<input type="text" inputmode="numeric" class="form-control" name="nilai_satuan" value="'.e($v["nilai_satuan"]).'" placeholder="Harga beli per satuan (Rp)">');
	aset_baris("Tanggal Beli", '<input type="date" class="form-control" name="tanggal_beli" value="'.e($v["tanggal_beli"]).'">');
	aset_baris("Pemasok / Toko", '<input type="text" class="form-control" name="pemasok" maxlength="100" value="'.e($v["pemasok"]).'">');
	if(!$adalah_edit){
		aset_baris("Jumlah Awal", '<input type="number" class="form-control" name="jumlah_awal" min="0" max="1000000" step="1" required value="'.e($v["jumlah_awal"]).'">', 'Dicatat sebagai mutasi "Masuk". Perubahan jumlah berikutnya lewat halaman detail aset.');
	}
	$pratinjau = ($adalah_edit && $v["foto"]) ? '<img id="output" src="'.e($v["foto"]).'" style="width:300px;padding-top:5px;" alt="">' : '<img id="output" style="width:300px;padding-top:5px;" alt="">';
	aset_baris("Foto", '<input type="file" class="form-control" name="foto" accept="image/*" onchange="var o=document.getElementById(\'output\');o.src=window.URL.createObjectURL(event.target.files[0]);">'.$pratinjau, $adalah_edit && $v["foto"] ? "Pilih berkas baru untuk mengganti foto." : "");
	aset_baris("Catatan", '<textarea class="form-control" name="catatan" rows="3" maxlength="500">'.e($v["catatan"]).'</textarea>');
	?>
	<input type="submit" name="simpan" value="Simpan" class="btn btn-primary pull-right btn-mini" />
	<a href="aset" class="btn btn-danger pull-right btn-mini">Batal</a>
</form>
