-- Footer struk per mitra (WiFi, media sosial, kebijakan retur, dll.) diatur di menu Master Data > Pengaturan Struk.
-- Baris UTAMA milik mitra menimpa baris UTAMA bawaan (id_mitra = 0). Kolom diperpanjang agar beberapa baris info muat.
ALTER TABLE `tb_struk` MODIFY `footer` varchar(500) DEFAULT NULL;
