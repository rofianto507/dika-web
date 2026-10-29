<?php
require __DIR__."/_tata_letak.php";
awal_halaman("Dukungan", "Bantuan penggunaan aplikasi DIKA Kasir dan kontak dukungan.");
?>
<h1>Dukungan DIKA</h1>
<p class="meta"><?php echo h(PENGEMBANG); ?></p>
<p>Butuh bantuan memakai aplikasi <b>DIKA Kasir</b> atau situs DIKA? Hubungi kami di <a href="mailto:<?php echo h(EMAIL_KONTAK); ?>"><?php echo h(EMAIL_KONTAK); ?></a>. Kami berusaha membalas dalam 1 &times; 24 jam pada hari kerja.</p>

<h2>Pertanyaan umum</h2>
<p><b>Saya tidak bisa masuk.</b> Akun kasir dibuat oleh pemilik usaha (mitra) lewat situs DIKA. Minta pemilik usaha memeriksa username dan mereset password Anda. Pastikan usahanya masih aktif.</p>
<p><b>Sesi saya tertutup sendiri.</b> Sesi yang berjalan lebih dari 18 jam ditutup otomatis agar laporan tidak bercampur antar hari; transaksinya tetap tersimpan. Aplikasi memberi peringatan 2 jam sebelum batas.</p>
<p><b>Printer struk tidak terdeteksi.</b> Pasangkan printer di pengaturan Bluetooth Android lebih dulu, lalu pilih di menu printer aplikasi dan izinkan akses perangkat Bluetooth di sekitar.</p>
<p><b>Bagaimana menghapus akun saya?</b> Lihat halaman <a href="<?php echo h(url("hapus-akun")); ?>">Hapus Akun</a>.</p>
<p><b>Data apa yang Anda simpan?</b> Lihat <a href="<?php echo h(url("kebijakan-privasi")); ?>">Kebijakan Privasi</a>.</p>
<?php akhir_halaman(); ?>
