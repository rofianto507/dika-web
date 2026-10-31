-- Modul Aset (piring, gelas, meja, kulkas, dll). Menu utama "Aset" di back-office.
-- Jumlah aset tidak disimpan langsung: dihitung dari buku besar tb_aset_mutasi (pola sama dengan tb_stok).
CREATE TABLE IF NOT EXISTS `tb_aset_kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_mitra` int(11) NOT NULL,
  `nama` varchar(64) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 aktif, 1 dihapus',
  `datecreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_mitra` (`id_mitra`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tb_aset` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_mitra` int(11) NOT NULL,
  `id_outlet` int(11) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `kode` varchar(32) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `merek` varchar(100) DEFAULT NULL,
  `id_uom` int(11) DEFAULT NULL COMMENT 'satuan dari master tb_uom',
  `nilai_satuan` double NOT NULL DEFAULT 0 COMMENT 'harga perolehan per satuan',
  `tanggal_beli` date DEFAULT NULL,
  `pemasok` varchar(100) DEFAULT NULL,
  `foto` varchar(300) DEFAULT NULL,
  `catatan` varchar(500) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 aktif, 1 dihapus',
  `username` varchar(32) DEFAULT NULL,
  `datecreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `mitra_kode` (`id_mitra`,`kode`),
  KEY `outlet_status` (`id_outlet`,`status`),
  KEY `kategori` (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tipe: MASUK (+baik) | RUSAK (baik->rusak) | PERBAIKI (rusak->baik) | HILANG (baik->hilang)
--       BUANG (rusak dihapus dari catatan) | KOREKSI (+/- baik, hasil opname)
CREATE TABLE IF NOT EXISTS `tb_aset_mutasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_aset` int(11) NOT NULL,
  `id_mitra` int(11) NOT NULL,
  `tipe` varchar(16) NOT NULL,
  `qty` int(11) NOT NULL COMMENT 'positif; khusus KOREKSI boleh negatif',
  `tanggal` date NOT NULL,
  `catatan` varchar(300) DEFAULT NULL,
  `username` varchar(32) DEFAULT NULL,
  `datecreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `aset_tanggal` (`id_aset`,`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
