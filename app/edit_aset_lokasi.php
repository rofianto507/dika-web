<?php
include_once("_aset_awal.php");
$menu = "menu_aset_lokasi";
$judul = "Lokasi Aset";
$sub = "Masukan lokasi letak aset, misalnya Dapur, Area makan, atau Gudang";
$ikon = "fa fa-pencil-square-o";
$remah = [["Lokasi","aset-lokasi"],["Edit Lokasi",null]];
$tombol = "";
$id = (int)($_GET["nmr"] ?? 0);
if(!boleh_ubah($pdo, "tb_aset_lokasi", $id)){
	aset_404();
}
$stmt = $pdo->prepare("SELECT l.*, tb_outlet.nama AS nama_outlet FROM tb_aset_lokasi l INNER JOIN tb_outlet ON tb_outlet.id=l.id_outlet WHERE l.id=? AND l.status=0");
$stmt->execute([$id]);
$l = $stmt->fetch();
if(!$l){
	aset_404();
}
$galat = null;
$nama_lok = $l["nama"];
if($_SERVER["REQUEST_METHOD"] === "POST"){
	$nama_lok = trim((string)($_POST["nama"] ?? ""));
	if(!csrf_valid()){
		$galat = "Sesi formulir berakhir. Muat ulang halaman lalu coba lagi.";
	}else if($nama_lok === "" || mb_strlen($nama_lok) > 64){
		$galat = "Nama lokasi wajib diisi (maksimal 64 karakter)";
	}else{
		$cek = $pdo->prepare("SELECT 1 FROM tb_aset_lokasi WHERE id_outlet=? AND status=0 AND nama=? AND id<>?");
		$cek->execute([$l["id_outlet"], $nama_lok, $id]);
		if($cek->fetchColumn()){
			$galat = "Lokasi dengan nama itu sudah ada di outlet ini";
		}else{
			$pdo->prepare("UPDATE tb_aset_lokasi SET nama=? WHERE id=?")->execute([$nama_lok, $id]);
			aset_pesan("Lokasi diperbarui");
			header("Location: aset-lokasi");
			exit;
		}
	}
}
include("_aset_atas.php");
?>
<div class="row"><div class="col-sm-12"><div class="card">
	<div class="card-block">
		<?php if($galat !== null){ echo "<div class='alert alert-danger'>".e($galat)."</div>"; } ?>
		<form action="" method="post" class="form-horizontal">
			<?php echo csrf_field(); ?>
			<div class="row mb-3">
				<label class="form-label col-sm-2 col-form-label">Outlet</label>
				<div class="col-sm-10"><input type="text" class="form-control" value="<?php echo e($l["nama_outlet"]); ?>" disabled><small class="text-muted">Outlet tidak dapat diubah. Buat lokasi baru bila ingin di outlet lain.</small></div>
			</div>
			<div class="row mb-3">
				<label class="form-label col-sm-2 col-form-label">Nama</label>
				<div class="col-sm-10"><input type="text" class="form-control" name="nama" maxlength="64" required value="<?php echo e($nama_lok); ?>"></div>
			</div>
			<input type="submit" value="Simpan" class="btn btn-primary pull-right btn-mini" />
			<a href="aset-lokasi" class="btn btn-danger pull-right btn-mini">Batal</a>
		</form>
	</div>
</div></div></div>
<?php include("_aset_bawah.php"); ?>
