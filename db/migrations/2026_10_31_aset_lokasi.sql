-- Lokasi aset: master per outlet (Dapur, Area makan, Gudang, ...) + detail lokasi bebas pada aset.
CREATE TABLE IF NOT EXISTS `tb_aset_lokasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_mitra` int(11) NOT NULL,
  `id_outlet` int(11) NOT NULL,
  `nama` varchar(64) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 aktif, 1 dihapus',
  `datecreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `outlet_status` (`id_outlet`,`status`),
  KEY `id_mitra` (`id_mitra`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `tb_aset` ADD COLUMN IF NOT EXISTS `id_lokasi` int(11) DEFAULT NULL COMMENT 'tb_aset_lokasi' AFTER `id_kategori`;
ALTER TABLE `tb_aset` ADD COLUMN IF NOT EXISTS `detail_lokasi` varchar(150) DEFAULT NULL AFTER `id_lokasi`;
