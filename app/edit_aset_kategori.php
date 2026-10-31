<?php
include_once("_aset_awal.php");
$menu = "menu_aset_kategori";
$judul = "Kategori Aset";
$sub = "Masukan kategori aset untuk pengelompokan aset";
$ikon = "fa fa-pencil-square-o";
$remah = [["Kategori","aset-kategori"],["Edit Kategori",null]];
$tombol = "";
$id = (int)($_GET["nmr"] ?? 0);
if(!boleh_ubah($pdo, "tb_aset_kategori", $id)){
	aset_404();
}
$stmt = $pdo->prepare("SELECT * FROM tb_aset_kategori WHERE id=? AND status=0");
$stmt->execute([$id]);
$k = $stmt->fetch();
if(!$k){
	aset_404();
}
$galat = null;
$nama_kat = $k["nama"];
if($_SERVER["REQUEST_METHOD"] === "POST"){
	$nama_kat = trim((string)($_POST["nama"] ?? ""));
	if(!csrf_valid()){
		$galat = "Sesi formulir berakhir. Muat ulang halaman lalu coba lagi.";
	}else if($nama_kat === "" || mb_strlen($nama_kat) > 64){
		$galat = "Nama kategori wajib diisi (maksimal 64 karakter)";
	}else{
		$cek = $pdo->prepare("SELECT 1 FROM tb_aset_kategori WHERE id_mitra=? AND status=0 AND nama=? AND id<>?");
		$cek->execute([$k["id_mitra"], $nama_kat, $id]);
		if($cek->fetchColumn()){
			$galat = "Kategori dengan nama itu sudah ada";
		}else{
			$pdo->prepare("UPDATE tb_aset_kategori SET nama=? WHERE id=?")->execute([$nama_kat, $id]);
			aset_pesan("Kategori diperbarui");
			header("Location: aset-kategori");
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
				<label class="form-label col-sm-2 col-form-label">Nama</label>
				<div class="col-sm-10"><input type="text" class="form-control" name="nama" maxlength="64" required value="<?php echo e($nama_kat); ?>"></div>
			</div>
			<input type="submit" value="Simpan" class="btn btn-primary pull-right btn-mini" />
			<a href="aset-kategori" class="btn btn-danger pull-right btn-mini">Batal</a>
		</form>
	</div>
</div></div></div>
<?php include("_aset_bawah.php"); ?>
