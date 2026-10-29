-- Daftar sesi per mitra terbaru dulu (halaman Sesi: WHERE id_mitra=? AND status IN (0,1) ORDER BY datestart DESC)
ALTER TABLE `tb_sesi` ADD INDEX IF NOT EXISTS `idx_sesi_mitra_status_mulai` (`id_mitra`, `status`, `datestart`);
