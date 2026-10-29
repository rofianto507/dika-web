-- Indeks untuk query yang sebelumnya memindai seluruh tabel (hasil audit EXPLAIN 2026-10-26).
-- Aman dijalankan ulang (IF NOT EXISTS). Tidak mengubah data.

-- API kasir: ringkasan sesi (id_sesi) dan daftar transaksi per outlet terbaru dulu
ALTER TABLE `tb_penjualan` ADD INDEX IF NOT EXISTS `idx_penjualan_sesi` (`id_sesi`, `status`);
ALTER TABLE `tb_penjualan` ADD INDEX IF NOT EXISTS `idx_penjualan_outlet_mitra` (`id_outlet`, `id_mitra`, `id`);

-- Riwayat per transaksi
ALTER TABLE `tb_riwayat_penjualan` ADD INDEX IF NOT EXISTS `idx_riwayat_penjualan` (`id_penjualan`);

-- Laba rugi (per outlet / semua outlet) dan jurnal dari sesi (src = id sesi)
ALTER TABLE `tb_aruskas` ADD INDEX IF NOT EXISTS `idx_aruskas_outlet_tipe_tgl` (`id_outlet`, `tipe`, `tanggal`);
ALTER TABLE `tb_aruskas` ADD INDEX IF NOT EXISTS `idx_aruskas_tipe_tgl` (`tipe`, `tanggal`);
ALTER TABLE `tb_aruskas` ADD INDEX IF NOT EXISTS `idx_aruskas_src` (`src`);

-- Jurnal stok menurut transaksi (ref = id penjualan / penyesuaian)
ALTER TABLE `tb_stok` ADD INDEX IF NOT EXISTS `idx_stok_ref` (`ref`);

-- Sesi kasir terbuka, login kasir, daftar kasir per outlet, pelanggan per mitra
ALTER TABLE `tb_sesi` ADD INDEX IF NOT EXISTS `idx_sesi_user_mitra_status` (`username`, `id_mitra`, `status`);
ALTER TABLE `tb_petugas` ADD INDEX IF NOT EXISTS `idx_petugas_username` (`username`);
ALTER TABLE `tb_petugas` ADD INDEX IF NOT EXISTS `idx_petugas_outlet` (`id_outlet`);
ALTER TABLE `tb_pelanggan` ADD INDEX IF NOT EXISTS `idx_pelanggan_mitra_status` (`id_mitra`, `status`);
