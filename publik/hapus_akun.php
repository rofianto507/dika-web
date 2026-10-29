<?php
// Halaman publik permintaan hapus akun (syarat Google Play). Tanpa login; permintaan dicatat di
// tb_permintaan_hapus_akun dan diproses super admin. Dilindungi token CSRF, honeypot, dan pembatasan per IP.
session_start();
require_once __DIR__."/../config/configuration.php";
require_once __DIR__."/../config/auth.php";
require_once __DIR__."/../config/hapus_akun.php";
require __DIR__."/_tata_letak.php";

$ip = (string)($_SERVER["REMOTE_ADDR"] ?? "");
$sukses = false;
$galat = "";
$isian = ["username" => "", "nama" => "", "usaha" => "", "kontak" => "", "alasan" => ""];

if($_SERVER["REQUEST_METHOD"] === "POST"){
	foreach($isian as $k => $_){
		$isian[$k] = trim((string)($_POST[$k] ?? ""));
	}
	$kontak_ok = filter_var($isian["kontak"], FILTER_VALIDATE_EMAIL) || preg_match('/^\+?[0-9][0-9 .\-]{7,18}$/', $isian["kontak"]);
	if(!csrf_valid()){
		$galat = "Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.";
	}else if(!empty($_POST["website"])){
		$sukses = true; // kolom jebakan terisi (bot): pura-pura berhasil, tidak disimpan
	}else if(!preg_match('/^[A-Za-z0-9_.@\-]{3,64}$/', $isian["username"])){
		$galat = "Username tidak valid (3-64 karakter: huruf, angka, titik, garis bawah, strip, atau @).";
	}else if(!$kontak_ok){
		$galat = "Isi email atau nomor HP yang valid agar kami dapat menghubungi Anda.";
	}else if(mb_strlen($isian["alasan"]) > 500 || mb_strlen($isian["nama"]) > 100 || mb_strlen($isian["usaha"]) > 150 || mb_strlen($isian["kontak"]) > 150){
		$galat = "Salah satu isian terlalu panjang.";
	}else{
		$stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_permintaan_hapus_akun WHERE ip=? AND datecreated > (NOW() - INTERVAL 1 HOUR)");
		$stmt->execute([$ip]);
		if((int)$stmt->fetchColumn() >= 5){
			$galat = "Terlalu banyak permintaan dari jaringan Anda. Coba lagi satu jam lagi.";
		}else{
			// permintaan yang sama dan masih terbuka tidak dicatat dua kali
			$stmt = $pdo->prepare("SELECT 1 FROM tb_permintaan_hapus_akun WHERE username=? AND status=0 LIMIT 1");
			$stmt->execute([$isian["username"]]);
			if(!$stmt->fetchColumn()){
				catat_permintaan_hapus($pdo, $isian["username"], $isian["nama"], $isian["usaha"], $isian["kontak"], $isian["alasan"], "web", $ip);
			}
			$sukses = true; // jawaban sama apa pun hasilnya (tidak membocorkan ada/tidaknya akun)
		}
	}
}

awal_halaman("Hapus Akun", "Ajukan penghapusan akun DIKA dan data terkaitnya.");
?>
<h1>Hapus Akun DIKA</h1>
<p class="meta">Aplikasi DIKA Kasir &middot; <?php echo h(PENGEMBANG); ?></p>

<h2>Cara tercepat: dari aplikasi</h2>
<p>Buka aplikasi <b>DIKA Kasir</b> &rarr; menu <b>Akun</b> &rarr; <b>Hapus Akun</b>, lalu masukkan password untuk konfirmasi. Akun kasir langsung dihapus.</p>

<h2>Lewat formulir ini</h2>
<p>Gunakan formulir bila Anda tidak lagi dapat membuka aplikasi, atau bila Anda pemilik usaha. Permintaan diproses pengelola dalam <b>maksimal 30 hari</b>, dan kami dapat menghubungi Anda untuk memastikan identitas.</p>

<?php if($sukses){ ?>
<div class="ok"><b>Permintaan diterima.</b> Pengelola akan menghubungi Anda lewat kontak yang diisi dan memprosesnya dalam maksimal 30 hari.</div>
<?php }else{ ?>
<?php if($galat !== ""){ ?><div class="galat"><?php echo h($galat); ?></div><?php } ?>
<form method="post" action="<?php echo h(url("hapus-akun")); ?>" autocomplete="off">
<?php echo csrf_field(); ?>
<div class="sembunyi" aria-hidden="true"><label>Situs web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
<label for="username">Username akun DIKA *</label>
<input type="text" id="username" name="username" required maxlength="64" value="<?php echo h($isian["username"]); ?>">
<label for="nama">Nama Anda</label>
<input type="text" id="nama" name="nama" maxlength="100" value="<?php echo h($isian["nama"]); ?>">
<label for="usaha">Nama usaha / mitra</label>
<input type="text" id="usaha" name="usaha" maxlength="150" value="<?php echo h($isian["usaha"]); ?>">
<label for="kontak">Email atau nomor HP yang bisa dihubungi *</label>
<input type="text" id="kontak" name="kontak" required maxlength="150" value="<?php echo h($isian["kontak"]); ?>">
<label for="alasan">Alasan (opsional)</label>
<textarea id="alasan" name="alasan" maxlength="500"><?php echo h($isian["alasan"]); ?></textarea>
<button type="submit">Kirim permintaan</button>
</form>
<?php } ?>

<h2>Apa yang dihapus dan apa yang disimpan</h2>
<table>
<tr><th>Akun</th><th>Dihapus</th><th>Tetap disimpan</th></tr>
<tr><td>Kasir</td><td>Username (diganti kode acak), nama, foto profil, password, dan semua login perangkat.</td><td>Riwayat sesi dan transaksi sebagai catatan pembukuan mitra, tanpa identitas Anda.</td></tr>
<tr><td>Pemilik usaha</td><td>Akun login, data profil usaha, dan data usaha (produk, transaksi, pelanggan) bila Anda memintanya.</td><td>Catatan yang wajib disimpan menurut ketentuan perpajakan atau pembukuan, selama waktu yang diwajibkan. Salinan cadangan terhapus saat rotasi cadangan.</td></tr>
</table>
<p>Lihat juga <a href="<?php echo h(url("kebijakan-privasi")); ?>">Kebijakan Privasi</a>. Pertanyaan: <a href="mailto:<?php echo h(EMAIL_KONTAK); ?>"><?php echo h(EMAIL_KONTAK); ?></a>.</p>
<?php akhir_halaman(); ?>
