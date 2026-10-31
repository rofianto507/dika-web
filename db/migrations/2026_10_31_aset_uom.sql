-- Satuan aset mengambil dari master UOM (tb_uom), bukan teks bebas.
-- Untuk instalasi yang sudah membuat tb_aset dengan kolom `satuan` (aman diulang).
ALTER TABLE `tb_aset` ADD COLUMN IF NOT EXISTS `id_uom` int(11) DEFAULT NULL COMMENT 'satuan dari master tb_uom' AFTER `merek`;
ALTER TABLE `tb_aset` DROP COLUMN IF EXISTS `satuan`;
