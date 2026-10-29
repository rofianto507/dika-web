<?php
// Tata letak bersama untuk halaman publik (tanpa login): kebijakan privasi, hapus akun, dukungan.
// Data pengembang/kontak dipusatkan di sini agar konsisten dengan listing Google Play.
const PENGEMBANG = "CV Sel Studio";
const EMAIL_KONTAK = "selstudiojember@gmail.com";
const URL_SITUS = "https://dika.siivais.com";

// Awalan jalur situs (kosong di produksi, "/dika" di XAMPP lokal) agar tautan relatif ke akar situs benar di keduanya
$AWALAN = rtrim(dirname(dirname((string)($_SERVER["SCRIPT_NAME"] ?? ""))), "/\\");
function url($jalur){
	global $AWALAN;
	return $AWALAN."/".ltrim($jalur, "/");
}

function h($t){
	return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8');
}

function awal_halaman($judul, $deskripsi = ""){
	header("Content-Type: text/html; charset=utf-8");
	header("X-Content-Type-Options: nosniff");
	header("Referrer-Policy: strict-origin-when-cross-origin");
	?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo h($judul); ?> | DIKA</title>
<meta name="description" content="<?php echo h($deskripsi); ?>">
<link rel="icon" href="<?php echo h(url("files/assets/images/favicon.ico")); ?>" type="image/x-icon">
<style>
:root{--warna:#1b7fd1;--gelap:#14304a;--teks:#243447;--latar:#f4f7fb;--garis:#dbe4ee}
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;color:var(--teks);background:var(--latar);line-height:1.65}
header.atas{background:var(--gelap);color:#fff;padding:14px 16px}
header.atas .isi{max-width:820px;margin:0 auto;display:flex;align-items:center;gap:12px;flex-wrap:wrap}
header.atas img{width:36px;height:36px;border-radius:8px;background:#fff}
header.atas b{font-size:20px;letter-spacing:.5px}
header.atas nav{margin-left:auto;font-size:14px}
header.atas nav a{color:#cfe6fb;text-decoration:none;margin-left:14px;white-space:nowrap;display:inline-block}
main{max-width:820px;margin:20px auto;padding:0 16px 40px}
article{background:#fff;border:1px solid var(--garis);border-radius:10px;padding:22px 22px 12px}
h1{font-size:26px;margin:0 0 4px;color:var(--gelap)}
h2{font-size:19px;margin:26px 0 6px;color:var(--gelap)}
.meta{color:#6a7b8d;font-size:14px;margin:0 0 14px}
a{color:var(--warna)}
ul{padding-left:22px}li{margin:4px 0}
table{border-collapse:collapse;width:100%;font-size:14.5px;margin:8px 0 14px}
th,td{border:1px solid var(--garis);padding:8px 10px;text-align:left;vertical-align:top}
th{background:#eef4fa}
label{display:block;font-weight:600;margin:14px 0 4px}
input[type=text],input[type=email],textarea{width:100%;padding:10px;border:1px solid #b9c7d6;border-radius:8px;font:inherit}
textarea{min-height:90px;resize:vertical}
button{background:var(--warna);color:#fff;border:0;border-radius:8px;padding:11px 20px;font:inherit;font-weight:600;cursor:pointer;margin:16px 0 10px}
.catatan{background:#eef6ff;border-left:4px solid var(--warna);padding:10px 14px;border-radius:6px;margin:14px 0}
.ok{background:#e8f6ec;border-left:4px solid #2e9e50;padding:10px 14px;border-radius:6px;margin:14px 0}
.galat{background:#fdecea;border-left:4px solid #d94b3d;padding:10px 14px;border-radius:6px;margin:14px 0}
.sembunyi{position:absolute;left:-9999px;height:0;overflow:hidden}
footer{max-width:820px;margin:0 auto;padding:0 16px 30px;color:#6a7b8d;font-size:13px}
</style>
</head>
<body>
<header class="atas"><div class="isi"><img src="<?php echo h(url("logo.png")); ?>" alt="DIKA"><b>DIKA</b>
<nav><a href="<?php echo h(url("kebijakan-privasi")); ?>">Kebijakan Privasi</a><a href="<?php echo h(url("hapus-akun")); ?>">Hapus Akun</a><a href="<?php echo h(url("dukungan")); ?>">Dukungan</a></nav></div></header>
<main><article>
<?php
}

function akhir_halaman(){
	?>
</article></main>
<footer>&copy; <?php echo date("Y"); ?> <?php echo h(PENGEMBANG); ?>. Aplikasi DIKA Kasir dikembangkan dan dikelola oleh <?php echo h(PENGEMBANG); ?>.</footer>
</body>
</html>
<?php
}
?>
