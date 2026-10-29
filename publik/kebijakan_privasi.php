<?php
require __DIR__."/_tata_letak.php";
awal_halaman("Kebijakan Privasi", "Kebijakan privasi aplikasi DIKA Kasir dan sistem DIKA: data apa yang dikumpulkan, dipakai, disimpan, dan cara menghapus akun.");
?>
<h1>Kebijakan Privasi</h1>
<p class="meta">Berlaku sejak 29 Oktober 2026 &middot; Pengembang: <?php echo h(PENGEMBANG); ?></p>

<p>DIKA adalah sistem kasir (point of sale) dan pembukuan usaha. Pemilik usaha (disebut <b>mitra</b>) mengelola usahanya lewat situs web DIKA, dan kasir memakai aplikasi <b>DIKA Kasir</b> di Android untuk membuka sesi, mencatat penjualan, dan mencetak struk. Kebijakan ini menjelaskan data apa yang kami proses dan hak Anda atasnya.</p>

<h2>1. Data yang kami proses</h2>
<table>
<tr><th>Data</th><th>Isi</th><th>Tujuan</th></tr>
<tr><td>Akun pengguna</td><td>Username, nama, foto profil (bila ada), peran (pemilik usaha atau kasir), outlet, waktu login terakhir. Password disimpan hanya dalam bentuk hash (bcrypt) dan tidak dapat dibaca siapa pun, termasuk kami.</td><td>Masuk ke aplikasi dan mengatur hak akses</td></tr>
<tr><td>Data usaha yang dimasukkan mitra/kasir</td><td>Produk, harga, stok, kategori, outlet, meja, shift, sesi kasir, transaksi penjualan (waktu, item, total, metode bayar, nama kasir), serta data pelanggan opsional (nama, nomor HP, alamat) bila mitra memasukkannya.</td><td>Menjalankan fungsi kasir, laporan, dan pembukuan mitra</td></tr>
<tr><td>Data keamanan</td><td>Token masuk perangkat (disimpan dalam bentuk hash dan dapat dicabut), nama perangkat opsional, alamat IP, dan log server standar.</td><td>Menjaga sesi tetap aman dan mencegah penyalahgunaan</td></tr>
</table>
<p><b>Yang tidak kami kumpulkan:</b> lokasi, kontak telepon, galeri/kamera, mikrofon, dan data iklan. Aplikasi tidak menampilkan iklan, tidak memakai SDK analitik atau pelacak pihak ketiga, dan tidak menjual data.</p>

<h2>2. Izin pada aplikasi Android</h2>
<ul>
<li><b>Internet</b> &mdash; mengirim dan menerima data ke server DIKA.</li>
<li><b>Perangkat Bluetooth di sekitar (Bluetooth Connect)</b> &mdash; hanya untuk terhubung ke printer struk yang sudah dipasangkan. Nama printer yang Anda pilih disimpan di perangkat Anda sendiri; informasi Bluetooth tidak dikirim ke server.</li>
</ul>

<h2>3. Cara data dipakai dan dibagikan</h2>
<ul>
<li>Data dipakai untuk menjalankan layanan, menjaga keamanan, dan memberi dukungan.</li>
<li>Data usaha dan nama kasir hanya terlihat oleh mitra pemilik usaha tersebut dan pengelola sistem DIKA. Mitra satu tidak dapat melihat data mitra lain.</li>
<li>Kami tidak menjual data pribadi dan tidak membagikannya untuk iklan.</li>
<li>Data disimpan di server yang kami kelola pada penyedia hosting; penyedia tersebut hanya memproses atas nama kami. Data dapat diberikan bila diwajibkan hukum.</li>
<li>Data pelanggan toko (nama, HP, alamat) adalah milik mitra yang memasukkannya; mitra bertanggung jawab atas dasar hukum penggunaannya.</li>
</ul>

<h2>4. Penyimpanan dan keamanan</h2>
<p>Seluruh komunikasi aplikasi dan situs memakai HTTPS. Password di-hash, token masuk disimpan sebagai hash, dan akses data dibatasi per mitra. Tidak ada sistem yang sepenuhnya bebas risiko, tetapi kami terus memperbarui pengamanan.</p>

<h2>5. Lama penyimpanan dan penghapusan akun</h2>
<ul>
<li><b>Akun kasir:</b> dapat dihapus kapan saja dari aplikasi (menu <b>Akun &rarr; Hapus Akun</b>) atau lewat <a href="<?php echo h(url("hapus-akun")); ?>">formulir web</a>. Saat dihapus, username diganti kode acak, nama dan foto dikosongkan, password dibuang, dan semua login perangkat dicabut. Riwayat sesi dan transaksi tetap disimpan sebagai catatan pembukuan milik mitra, tetapi <b>tidak lagi dapat dihubungkan ke Anda</b>.</li>
<li><b>Akun pemilik usaha:</b> menyangkut seluruh data usaha, sehingga permintaan diproses pengelola dalam <b>maksimal 30 hari</b> setelah identitas dan kepemilikan dipastikan. Mitra dapat meminta data usahanya dihapus; catatan yang wajib disimpan menurut ketentuan perpajakan atau pembukuan dapat tetap dipertahankan sepanjang waktu yang diwajibkan.</li>
<li>Salinan cadangan keamanan basis data dapat masih memuat data sampai terhapus otomatis pada rotasi cadangan.</li>
</ul>

<h2>6. Hak Anda</h2>
<p>Anda dapat meminta akses, koreksi, atau penghapusan data pribadi Anda lewat <a href="<?php echo h(url("hapus-akun")); ?>">halaman hapus akun</a> atau email <a href="mailto:<?php echo h(EMAIL_KONTAK); ?>"><?php echo h(EMAIL_KONTAK); ?></a>. Kasir sebaiknya meminta koreksi data usaha kepada mitra tempatnya bekerja.</p>

<h2>7. Anak-anak</h2>
<p>DIKA ditujukan bagi pelaku usaha dan karyawannya, bukan untuk anak-anak.</p>

<h2>8. Perubahan kebijakan</h2>
<p>Bila kebijakan ini berubah, versi terbaru ditampilkan di halaman ini dengan tanggal berlaku yang baru.</p>

<h2>9. Kontak</h2>
<p><?php echo h(PENGEMBANG); ?><br>Email: <a href="mailto:<?php echo h(EMAIL_KONTAK); ?>"><?php echo h(EMAIL_KONTAK); ?></a><br>Situs: <a href="<?php echo h(URL_SITUS); ?>"><?php echo h(URL_SITUS); ?></a></p>
<?php akhir_halaman(); ?>
