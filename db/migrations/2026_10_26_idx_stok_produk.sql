-- Percepat penghitungan stok (SUM per produk) dan filter produk per mitra.
-- Dipakai halaman Produk (data_produk.php) dan API v2 (daftar produk & stok per outlet).
ALTER TABLE `tb_stok` ADD INDEX `idx_stok_produk` (`id_produk`, `tipe`, `id_outlet`, `status`, `stok`);
ALTER TABLE `tb_produk` ADD INDEX `idx_produk_mitra_status` (`id_mitra`, `status`);
