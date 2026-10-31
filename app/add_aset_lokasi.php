<?php
include_once("_aset_awal.php");
$menu = "menu_aset_lokasi";
$judul = "Lokasi Aset";
$sub = "Masukan lokasi letak aset, misalnya Dapur, Area makan, atau Gudang";
$ikon = "fa fa-plus-square-o";
$remah = [["Lokasi","aset-lokasi"],["Add Lokasi",null]];
$tombol = "";
$galat = null;
$nama_lok = "";
$daftar_outlet = aset_daftar_outlet($pdo);
$outlet_pilih = count($daftar_outlet) === 1 ? (int)$daftar_outlet[0]["id"] : 0;

if($_SERVER["REQUEST_METHOD"] === "POST"){
	$nama_lok = trim((string)($_POST["nama"] ?? ""));
	$outlet_pilih = (int)($_POST["id_outlet"] ?? 0);
	$mitra_outlet = aset_mitra_outlet($pdo, $outlet_pilih);
	if(!csrf_valid()){
		$galat = "Sesi formulir berakhir. Muat ulang halaman lalu coba lagi.";
	}else if($nama_lok === "" || mb_strlen($nama_lok) > 64){
		$galat = "Nama lokasi wajib diisi (maksimal 64 karakter)";
	}else if($mitra_outlet === null){
		$galat = "Outlet tidak valid";
	}else{
		$cek = $pdo->prepare("SELECT 1 FROM tb_aset_lokasi WHERE id_outlet=? AND status=0 AND nama=?");
		$cek->execute([$outlet_pilih, $nama_lok]);
		if($cek->fetchColumn()){
			$galat = "Lokasi dengan nama itu sudah ada di outlet ini";
		}else{
			$pdo->prepare("INSERT INTO tb_aset_lokasi SET id_mitra=?,id_outlet=?,nama=?")->execute([$mitra_outlet, $outlet_pilih, $nama_lok]);
			aset_pesan("Lokasi ditambahkan");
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
				<div class="col-sm-10"><select name="id_outlet" class="form-control" required>
					<option value="">- pilih outlet -</option>
					<?php foreach($daftar_outlet as $o){ ?><option value="<?php echo (int)$o["id"]; ?>" <?php echo $outlet_pilih === (int)$o["id"] ? "selected" : ""; ?>><?php echo e($o["nama"]); ?></option><?php } ?>
				</select></div>
			</div>
			<div class="row mb-3">
				<label class="form-label col-sm-2 col-form-label">Nama</label>
				<div class="col-sm-10"><input type="text" class="form-control" name="nama" maxlength="64" required value="<?php echo e($nama_lok); ?>" placeholder="Contoh: Dapur"></div>
			</div>
			<input type="submit" name="simpan" value="Simpan" class="btn btn-primary pull-right btn-mini" />
			<a href="aset-lokasi" class="btn btn-danger pull-right btn-mini">Batal</a>
		</form>
	</div>
</div></div></div>
<?php include("_aset_bawah.php"); ?>
