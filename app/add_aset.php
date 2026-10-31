<?php
include_once("_aset_awal.php");
$menu = "menu_aset";
$judul = "Aset";
$sub = "Masukan data aset";
$tombol = "";
$ikon = "fa fa-plus-square-o";
$remah = [["Aset","aset"],["Add Aset",null]];
$adalah_edit = false;
$daftar_outlet = aset_daftar_outlet($pdo);
$daftar_uom = aset_daftar_uom($pdo);
$daftar_lokasi = aset_daftar_lokasi($pdo);
$uom_awal = 0;
foreach($daftar_uom as $u){ if(strcasecmp($u["nama"], "Pcs") === 0){ $uom_awal = (int)$u["id"]; break; } }
if($super){
	$daftar_kategori = $pdo->query("SELECT tb_aset_kategori.id, CONCAT(tb_aset_kategori.nama,' (',tb_mitra.nama,')') AS nama FROM tb_aset_kategori INNER JOIN tb_mitra ON tb_mitra.id=tb_aset_kategori.id_mitra WHERE tb_aset_kategori.status=0 ORDER BY tb_mitra.nama, tb_aset_kategori.nama")->fetchAll();
}else{
	$daftar_kategori = aset_daftar_kategori($pdo, $id_mitra);
}
$v = ["nama" => "", "kode" => "", "merek" => "", "id_uom" => $uom_awal, "nilai_satuan" => "0", "tanggal_beli" => "", "pemasok" => "",
	"catatan" => "", "foto" => "", "id_outlet" => count($daftar_outlet) === 1 ? $daftar_outlet[0]["id"] : 0, "id_kategori" => 0, "id_lokasi" => 0, "detail_lokasi" => "", "jumlah_awal" => "1"];
$galat = null;

if($_SERVER["REQUEST_METHOD"] === "POST"){
	$v = array_merge($v, array_map(function($x){ return is_string($x) ? $x : ""; }, $_POST));
	if(!csrf_valid()){
		$galat = "Sesi formulir berakhir. Muat ulang halaman lalu coba lagi.";
	}else{
		[$data, $galat] = aset_baca_input($pdo, $_POST);
		$jumlah_awal = (string)($_POST["jumlah_awal"] ?? "");
		if($galat === null && (!preg_match('/^\d{1,7}$/', $jumlah_awal) || (int)$jumlah_awal > ASET_QTY_MAKS)){
			$galat = "Jumlah awal harus bilangan bulat 0 sampai ".aset_angka(ASET_QTY_MAKS);
		}
		$foto = null;
		if($galat === null){
			[$foto, $galat] = aset_simpan_foto($_FILES["foto"] ?? []);
		}
		if($galat === null){
			try{
				$kode = $data["kode"] !== "" ? $data["kode"] : "TMP".bin2hex(random_bytes(6));
				$pdo->prepare("INSERT INTO tb_aset SET id_mitra=?,id_outlet=?,id_kategori=?,id_lokasi=?,detail_lokasi=?,kode=?,nama=?,merek=?,id_uom=?,nilai_satuan=?,tanggal_beli=?,pemasok=?,foto=?,catatan=?,username=?")
					->execute([$data["id_mitra"], $data["id_outlet"], $data["id_kategori"], $data["id_lokasi"], $data["detail_lokasi"], $kode, $data["nama"], $data["merek"], $data["id_uom"], $data["nilai_satuan"], $data["tanggal_beli"], $data["pemasok"], $foto, $data["catatan"], $username]);
				$id_baru = (int)$pdo->lastInsertId();
				if($data["kode"] === ""){
					$pdo->prepare("UPDATE tb_aset SET kode=? WHERE id=?")->execute(["AST-".str_pad($id_baru, 5, "0", STR_PAD_LEFT), $id_baru]);
				}
				if((int)$jumlah_awal > 0){
					$g = aset_catat_mutasi($pdo, $id_baru, "MASUK", (int)$jumlah_awal, date("Y-m-d"), "Jumlah awal", $username);
					if($g !== null){
						aset_pesan("Aset tersimpan, tetapi jumlah awal gagal dicatat: $g", false);
						header("Location: aset-detail-$id_baru");
						exit;
					}
				}
				aset_pesan("Aset berhasil ditambahkan");
				header("Location: aset-detail-$id_baru");
				exit;
			}catch(PDOException $ex){
				aset_hapus_foto($foto);
				$galat = $ex->getCode() === "23000" ? "Kode aset sudah dipakai, gunakan kode lain" : "Gagal menyimpan aset";
				if($ex->getCode() !== "23000"){
					error_log("add_aset: ".$ex->getMessage());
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
