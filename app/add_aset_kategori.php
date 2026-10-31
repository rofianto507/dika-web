<?php
include_once("_aset_awal.php");
$menu = "menu_aset_kategori";
$judul = "Kategori Aset";
$sub = "Masukan kategori aset untuk pengelompokan aset";
$ikon = "fa fa-plus-square-o";
$remah = [["Kategori","aset-kategori"],["Add Kategori",null]];
$tombol = "";
$galat = null;
$nama_kat = "";
$mitra_pilih = 0;

if($_SERVER["REQUEST_METHOD"] === "POST"){
	$nama_kat = trim((string)($_POST["nama"] ?? ""));
	$mitra_pilih = (int)($_POST["id_mitra"] ?? 0);
	$mitra_tujuan = $super ? $mitra_pilih : (int)$id_mitra;
	if(!csrf_valid()){
		$galat = "Sesi formulir berakhir. Muat ulang halaman lalu coba lagi.";
	}else if($nama_kat === "" || mb_strlen($nama_kat) > 64){
		$galat = "Nama kategori wajib diisi (maksimal 64 karakter)";
	}else{
		$cek = $pdo->prepare("SELECT 1 FROM tb_mitra WHERE id=? AND status=0");
		$cek->execute([$mitra_tujuan]);
		if(!$cek->fetchColumn()){
			$galat = "Mitra tidak valid";
		}else{
			$cek = $pdo->prepare("SELECT 1 FROM tb_aset_kategori WHERE id_mitra=? AND status=0 AND nama=?");
			$cek->execute([$mitra_tujuan, $nama_kat]);
			if($cek->fetchColumn()){
				$galat = "Kategori dengan nama itu sudah ada";
			}else{
				$pdo->prepare("INSERT INTO tb_aset_kategori SET id_mitra=?,nama=?")->execute([$mitra_tujuan, $nama_kat]);
				aset_pesan("Kategori ditambahkan");
				header("Location: aset-kategori");
				exit;
			}
		}
	}
}
$daftar_mitra = $super ? $pdo->query("SELECT id, nama FROM tb_mitra WHERE status=0 ORDER BY nama")->fetchAll() : [];
include("_aset_atas.php");
?>
<div class="row"><div class="col-sm-12"><div class="card">
	<div class="card-block">
		<?php if($galat !== null){ echo "<div class='alert alert-danger'>".e($galat)."</div>"; } ?>
		<form action="" method="post" class="form-horizontal">
			<?php echo csrf_field(); ?>
			<?php if($super){ ?>
			<div class="row mb-3">
				<label class="form-label col-sm-2 col-form-label">Mitra</label>
				<div class="col-sm-10"><select name="id_mitra" class="form-control" required>
					<option value="">- pilih mitra -</option>
					<?php foreach($daftar_mitra as $m){ ?><option value="<?php echo (int)$m["id"]; ?>" <?php echo $mitra_pilih === (int)$m["id"] ? "selected" : ""; ?>><?php echo e($m["nama"]); ?></option><?php } ?>
				</select></div>
			</div>
			<?php } ?>
			<div class="row mb-3">
				<label class="form-label col-sm-2 col-form-label">Nama</label>
				<div class="col-sm-10"><input type="text" class="form-control" name="nama" maxlength="64" required value="<?php echo e($nama_kat); ?>" placeholder="Contoh: Peralatan makan"></div>
			</div>
			<input type="submit" name="simpan" value="Simpan" class="btn btn-primary pull-right btn-mini" />
			<a href="aset-kategori" class="btn btn-danger pull-right btn-mini">Batal</a>
		</form>
	</div>
</div></div></div>
<?php include("_aset_bawah.php"); ?>
