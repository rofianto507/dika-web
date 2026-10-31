<?php
include_once("_aset_awal.php");
$menu = "menu_aset_kategori";
$judul = "Kategori Aset";
$sub = "Kelompok aset, misalnya Peralatan makan, Furnitur, atau Elektronik";
$tombol = "";
$pakai_tabel = true;
$galat = null;

if($_SERVER["REQUEST_METHOD"] === "POST"){
	$nama_kat = trim((string)($_POST["nama"] ?? ""));
	$mitra_tujuan = $super ? (int)($_POST["id_mitra"] ?? 0) : (int)$id_mitra;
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

$sql = "SELECT k.*, tb_mitra.nama AS nama_mitra, (SELECT COUNT(*) FROM tb_aset a WHERE a.id_kategori=k.id AND a.status=0) AS jumlah_aset
	FROM tb_aset_kategori k INNER JOIN tb_mitra ON tb_mitra.id=k.id_mitra WHERE k.status=0";
$param = [];
if(!$super){
	$sql .= " AND k.id_mitra=?";
	$param[] = (int)$id_mitra;
}
$stmt = $pdo->prepare($sql." ORDER BY k.nama");
$stmt->execute($param);
$daftar = $stmt->fetchAll();
$daftar_mitra = $super ? $pdo->query("SELECT id, nama FROM tb_mitra WHERE status=0 ORDER BY nama")->fetchAll() : [];

include("_aset_atas.php");
?>
<div class="row">
	<div class="col-lg-4">
		<div class="card"><div class="card-block">
			<h6>Tambah kategori</h6>
			<?php if($galat !== null){ echo "<div class='alert alert-danger'>".e($galat)."</div>"; } ?>
			<form action="" method="post">
				<?php echo csrf_field(); ?>
				<?php if($super){ ?>
				<div class="form-group"><select name="id_mitra" class="form-control" required>
					<option value="">- pilih mitra -</option>
					<?php foreach($daftar_mitra as $m){ ?><option value="<?php echo (int)$m["id"]; ?>"><?php echo e($m["nama"]); ?></option><?php } ?>
				</select></div>
				<?php } ?>
				<div class="form-group"><input type="text" name="nama" class="form-control" maxlength="64" required placeholder="Nama kategori"></div>
				<button type="submit" class="btn btn-primary btn-mini">Simpan</button>
			</form>
		</div></div>
	</div>
	<div class="col-lg-8">
		<div class="card"><div class="card-block">
			<div class="dt-responsive table-responsive">
				<table class="table table-striped table-bordered nowrap tabel-aset">
					<thead><tr><th>Aksi</th><th>Kategori</th><?php if($super){ echo "<th>Mitra</th>"; } ?><th class="text-right">Jumlah aset</th></tr></thead>
					<tbody>
					<?php foreach($daftar as $k){ ?>
						<tr>
							<td><div class="btn-group">
								<a href="aset-kategori-edit-<?php echo (int)$k["id"]; ?>" title="Ubah"><i class="icon feather icon-edit f-w-600 f-16 m-r-15 text-c-blue"></i></a>
								<a href="aset-kategori-delete-<?php echo (int)$k["id"]; ?>" title="Hapus" onclick="return confirm('Hapus kategori ini? Aset di dalamnya tetap ada tanpa kategori.')"><i class="feather icon-trash-2 f-w-600 f-16 text-c-red"></i></a>
							</div></td>
							<td><?php echo e($k["nama"]); ?></td>
							<?php if($super){ echo "<td>".e($k["nama_mitra"])."</td>"; } ?>
							<td class="text-right"><?php echo aset_angka($k["jumlah_aset"]); ?></td>
						</tr>
					<?php } ?>
					</tbody>
				</table>
			</div>
		</div></div>
	</div>
</div>
<?php include("_aset_bawah.php"); ?>
