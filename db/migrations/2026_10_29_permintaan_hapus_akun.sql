-- Permintaan hapus akun (formulir web publik dan aplikasi kasir). Diproses super admin di menu Permintaan Hapus.
CREATE TABLE IF NOT EXISTS `tb_permintaan_hapus_akun` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `usaha` varchar(150) DEFAULT NULL,
  `kontak` varchar(150) DEFAULT NULL,
  `alasan` varchar(500) DEFAULT NULL,
  `sumber` varchar(16) NOT NULL DEFAULT 'web',
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 baru, 1 selesai, 2 ditolak',
  `ip` varchar(45) DEFAULT NULL,
  `catatan` varchar(300) DEFAULT NULL,
  `datecreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `dateprocessed` datetime DEFAULT NULL,
  `diproses_oleh` varchar(32) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `ip_waktu` (`ip`,`datecreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
