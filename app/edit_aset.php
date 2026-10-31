<?php
include_once("_aset_awal.php");
$menu = "menu_aset";
$judul = "Aset";
$sub = "Masukan data aset (jumlah diubah lewat mutasi di halaman detail)";
$tombol = "";
$ikon = "fa fa-pencil-square-o";
$remah = [["Aset","aset"],["Edit Aset",null]];
$adalah_edit = true;
$id = (int)($_GET["nmr"] ?? 0);
if(!boleh_ubah($pdo, "tb_aset", $id)){
	aset_404();
}
$stmt = $pdo->prepare("SELECT * FROM tb_aset WHERE id=? AND status=0");
$stmt->execute([$id]);
$aset = $stmt->fetch();
if(!$aset){
	aset_404();
}
$daftar_outlet = aset_daftar_outlet($pdo);
$daftar_uom = aset_daftar_uom($pdo);
$daftar_lokasi = aset_daftar_lokasi($pdo);
if($super){
	$stmt = $pdo->prepare("SELECT id, nama FROM tb_aset_kategori WHERE id_mitra=? AND status=0 ORDER BY nama");
	$stmt->execute([$aset["id_mitra"]]);
	$daftar_kategori = $stmt->fetchAll();
}else{
	$daftar_kategori = aset_daftar_kategori($pdo, $id_mitra);
}
$v = [
	"nama" => $aset["nama"], "kode" => $aset["kode"], "merek" => (string)$aset["merek"], "id_uom" => (int)$aset["id_uom"],
	"nilai_satuan" => (string)(float)$aset["nilai_satuan"], "tanggal_beli" => (string)$aset["tanggal_beli"], "pemasok" => (string)$aset["pemasok"],
	"catatan" => (string)$aset["catatan"], "foto" => (string)$aset["foto"], "id_outlet" => $aset["id_outlet"], "id_kategori" => (int)$aset["id_kategori"], "id_lokasi" => (int)$aset["id_lokasi"], "detail_lokasi" => (string)$aset["detail_lokasi"],
];
$galat = null;

if($_SERVER["REQUEST_METHOD"] === "POST"){
	$foto_lama = $v["foto"];
	$v = array_merge($v, array_map(function($x){ return is_string($x) ? $x : ""; }, $_POST));
	$v["foto"] = $foto_lama;
	if(!csrf_valid()){
		$galat = "Sesi formulir berakhir. Muat ulang halaman lalu coba lagi.";
	}else{
		[$data, $galat] = aset_baca_input($pdo, $_POST);
		// aset tidak boleh berpindah ke mitra lain lewat pemilihan outlet
		if($galat === null && (int)$data["id_mitra"] !== (int)$aset["id_mitra"]){
			$galat = "Outlet harus milik mitra yang sama dengan aset ini";
		}
		$foto = null;
		if($galat === null){
			[$foto, $galat] = aset_simpan_foto($_FILES["foto"] ?? []);
		}
		if($galat === null){
			try{
				$kode = $data["kode"] !== "" ? $data["kode"] : $aset["kode"];
				$pdo->prepare("UPDATE tb_aset SET id_outlet=?,id_kategori=?,id_lokasi=?,detail_lokasi=?,kode=?,nama=?,merek=?,id_uom=?,nilai_satuan=?,tanggal_beli=?,pemasok=?,foto=?,catatan=? WHERE id=?")
					->execute([$data["id_outlet"], $data["id_kategori"], $data["id_lokasi"], $data["detail_lokasi"], $kode, $data["nama"], $data["merek"], $data["id_uom"], $data["nilai_satuan"], $data["tanggal_beli"], $data["pemasok"], $foto ?? $aset["foto"], $data["catatan"], $id]);
				if($foto !== null){
					aset_hapus_foto($aset["foto"]);
				}
				aset_pesan("Data aset berhasil diperbarui");
				header("Location: aset-detail-$id");
				exit;
			}catch(PDOException $ex){
				aset_hapus_foto($foto);
				$galat = $ex->getCode() === "23000" ? "Kode aset sudah dipakai, gunakan kode lain" : "Gagal menyimpan aset";
				if($ex->getCode() !== "23000"){
					error_log("edit_aset: ".$ex->getMessage());
				}
			}
		}
	}
}
include("_aset_atas.php");
?>
<div class="row"><div class="col-sm-12"><div class="card"><div class="card-block">
	<?php if($galat !== null){ echo "<div class='alert alert-danger'>".e($galat)."</div>"; } ?>
	<?php include("_aset_form.php"); ?>
</div></div></div></div>
<?php include("_aset_bawah.php"); ?>
