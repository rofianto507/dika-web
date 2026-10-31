<?php
// Pengaturan footer struk per mitra (dibaca aplikasi kasir lewat API v2 GET struk).
// Memakai kerangka halaman modul Aset (_aset_*) untuk tata letak, login, dan pesan.
include_once("_aset_awal.php");
$menu = "menu_struk";
$judul = "Pengaturan Struk";
$sub = "Atur tulisan di bagian bawah struk: ucapan terima kasih, WiFi, media sosial, kebijakan retur, dan lainnya";
$ikon = "fa fa-file-text-o";
$tombol = "";

const STRUK_FOOTER_MAKS = 500;
const STRUK_FOOTER_BARIS_MAKS = 10;
const STRUK_FOOTER_BAWAAN = "Terima kasih atas kunjungan Anda";

// Super admin mengatur footer bawaan (id_mitra 0) yang dipakai mitra yang belum mengatur sendiri
$mitra_footer = $super ? 0 : (int)$id_mitra;

function struk_ambil($pdo, $id_mitra){
	$stmt = $pdo->prepare("SELECT id, footer FROM tb_struk WHERE id_mitra=? AND status=0 AND UPPER(title)='UTAMA' ORDER BY id LIMIT 1");
	$stmt->execute([$id_mitra]);
	return $stmt->fetch();
}

// Rapikan isian: baris kosong berlebih dibuang, tulisan "Powered by ..." lama diabaikan aplikasi
function struk_rapikan($teks){
	$teks = str_replace(["\r\n", "\r"], "\n", (string)$teks);
	$teks = preg_replace('/[^\P{C}\n]/u', '', $teks);
	$baris = array_values(array_filter(array_map('trim', explode("\n", $teks)), function($b){ return $b !== ""; }));
	return implode("\n", $baris);
}

$baris_mitra = struk_ambil($pdo, $mitra_footer);
$baris_bawaan = $mitra_footer === 0 ? $baris_mitra : struk_ambil($pdo, 0);
$footer_bawaan = $baris_bawaan && trim((string)$baris_bawaan["footer"]) !== "" ? $baris_bawaan["footer"] : STRUK_FOOTER_BAWAAN;
$isi = $baris_mitra ? (string)$baris_mitra["footer"] : "";
$galat = null;

if($_SERVER["REQUEST_METHOD"] === "POST"){
	$isi = struk_rapikan($_POST["footer"] ?? "");
	$kembalikan = isset($_POST["kembalikan"]);
	if(!csrf_valid()){
		$galat = "Sesi formulir berakhir. Muat ulang halaman lalu coba lagi.";
	}else if(($kembalikan || $isi === "") && $mitra_footer !== 0){
		if($baris_mitra){
			$pdo->prepare("UPDATE tb_struk SET status=1 WHERE id=?")->execute([$baris_mitra["id"]]);
		}
		aset_pesan("Footer dikembalikan ke bawaan");
		header("Location: struk");
		exit;
	}else if(mb_strlen($isi) > STRUK_FOOTER_MAKS){
		$galat = "Footer maksimal ".STRUK_FOOTER_MAKS." karakter";
	}else if(count(explode("\n", $isi)) > STRUK_FOOTER_BARIS_MAKS){
		$galat = "Footer maksimal ".STRUK_FOOTER_BARIS_MAKS." baris";
	}else{
		if($baris_mitra){
			$pdo->prepare("UPDATE tb_struk SET footer=? WHERE id=?")->execute([$isi === "" ? null : $isi, $baris_mitra["id"]]);
		}else{
			$pdo->prepare("INSERT INTO tb_struk SET title='UTAMA', footer=?, id_mitra=?")->execute([$isi === "" ? null : $isi, $mitra_footer]);
		}
		aset_pesan("Footer struk disimpan. Kasir melihat perubahan setelah membuka ulang aplikasi.");
		header("Location: struk");
		exit;
	}
}

include("_aset_atas.php");
?>
<div class="row">
	<div class="col-lg-7">
		<div class="card"><div class="card-block">
			<?php if($galat !== null){ echo "<div class='alert alert-danger'>".e($galat)."</div>"; } ?>
			<form action="" method="post" class="form-horizontal">
				<?php echo csrf_field(); ?>
				<div class="row mb-3">
					<label class="form-label col-sm-3 col-form-label">Footer struk</label>
					<div class="col-sm-9">
						<textarea class="form-control" name="footer" id="footer" rows="8" maxlength="<?php echo STRUK_FOOTER_MAKS; ?>" placeholder="<?php echo e($footer_bawaan); ?>"><?php echo e($isi); ?></textarea>
						<small class="text-muted d-block m-t-5">
							Satu baris di sini menjadi satu baris (rata tengah) di struk; baris panjang dipotong otomatis per kata.
							Maksimal <?php echo STRUK_FOOTER_BARIS_MAKS; ?> baris dan <?php echo STRUK_FOOTER_MAKS; ?> karakter
							(<span id="hitung">0</span>/<?php echo STRUK_FOOTER_MAKS; ?>).
							Emoji dan huruf khusus tidak bisa dicetak printer thermal; gunakan huruf biasa.
							<?php if($mitra_footer === 0){ ?><br><b>Anda super admin:</b> ini footer bawaan untuk mitra yang belum mengatur sendiri.<?php } else { ?><br>Kosongkan untuk memakai footer bawaan: <i><?php echo e($footer_bawaan); ?></i><?php } ?>
						</small>
					</div>
				</div>
				<div class="row mb-3">
					<label class="form-label col-sm-3 col-form-label">Contoh isi</label>
					<div class="col-sm-9">
						<button type="button" class="btn btn-outline-primary btn-mini m-b-5 contoh" data-isi="Terima kasih atas kunjungan Anda">Ucapan</button>
						<button type="button" class="btn btn-outline-primary btn-mini m-b-5 contoh" data-isi="WiFi: NamaWifi / pass: 12345678">WiFi</button>
						<button type="button" class="btn btn-outline-primary btn-mini m-b-5 contoh" data-isi="IG/TikTok: @namausaha">Media sosial</button>
						<button type="button" class="btn btn-outline-primary btn-mini m-b-5 contoh" data-isi="Pesan antar WA 0812-xxxx-xxxx">Pesan antar</button>
						<button type="button" class="btn btn-outline-primary btn-mini m-b-5 contoh" data-isi="Barang yang sudah dibeli tidak dapat ditukar">Retur</button>
						<small class="text-muted d-block">Klik untuk menambahkan baris contoh, lalu sesuaikan isinya.</small>
					</div>
				</div>
				<input type="submit" name="simpan" value="Simpan" class="btn btn-primary pull-right btn-mini" />
				<?php if($mitra_footer !== 0 && $baris_mitra){ ?>
				<input type="submit" name="kembalikan" value="Kembalikan ke bawaan" class="btn btn-default pull-right btn-mini m-r-5" onclick="return confirm('Hapus footer milik usaha Anda dan kembali ke footer bawaan?')" />
				<?php } ?>
			</form>
		</div></div>
	</div>
	<div class="col-lg-5">
		<div class="card"><div class="card-block">
			<h6 class="m-b-10">Pratinjau bagian bawah struk (kertas 58 mm)</h6>
			<pre id="pratinjau" style="font-family:monospace;font-size:13px;line-height:1.4;background:#fff;border:1px solid #e3e6ea;border-radius:6px;padding:12px;white-space:pre;overflow-x:auto;margin:0"></pre>
			<small class="text-muted d-block m-t-5">Bagian "DIKA - Digital Kasir" dan waktu cetak selalu ditambahkan aplikasi di paling bawah, di bawah logo DIKA kecil.</small>
		</div></div>
	</div>
</div>
<?php
$js_halaman = <<<'JS'
<script>
(function(){
	var w = 32, ta = document.getElementById('footer'), out = document.getElementById('pratinjau'), hitung = document.getElementById('hitung');
	var bawaan = ta.getAttribute('placeholder');
	function bungkus(t){
		var hasil = [], baris = '';
		t.trim().split(/\s+/).forEach(function(k){
			if(!k) return;
			while(k.length > w){ if(baris){ hasil.push(baris); baris=''; } hasil.push(k.substr(0,w)); k = k.substr(w); }
			if(!baris) baris = k; else if((baris + ' ' + k).length <= w) baris += ' ' + k; else { hasil.push(baris); baris = k; }
		});
		if(baris) hasil.push(baris);
		return hasil;
	}
	function tengah(t){ return Array(Math.floor((w - t.length) / 2) + 1).join(' ') + t; }
	function ascii(t){ return t.replace(/[^\x20-\x7E]/g, '?'); }
	function gambar(){
		var isi = ta.value.trim() === '' ? bawaan : ta.value;
		isi = isi.replace(/[\s.,;:-]*powered\s+by\s+\S+/ig, '');
		var baris = [Array(w + 1).join('-')];
		isi.split(/\r?\n/).forEach(function(l){ l = l.trim(); if(l) bungkus(ascii(l)).forEach(function(b){ baris.push(tengah(b)); }); });
		baris.push(tengah('[ logo DIKA ]'), tengah('DIKA - Digital Kasir'), tengah('Dicetak 31/10/26 17:45'));
		out.textContent = baris.join('\n');
		hitung.textContent = ta.value.length;
	}
	ta.addEventListener('input', gambar);
	document.querySelectorAll('.contoh').forEach(function(b){
		b.addEventListener('click', function(){
			ta.value = (ta.value.trim() === '' ? '' : ta.value.replace(/\s+$/, '') + '\n') + b.getAttribute('data-isi');
			ta.focus(); gambar();
		});
	});
	gambar();
})();
</script>
JS;
include("_aset_bawah.php");
?>
