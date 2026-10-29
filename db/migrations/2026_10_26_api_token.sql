-- Token login aplikasi kasir (API v2). Token asli hanya dikirim ke klien; yang disimpan hash SHA-256.
CREATE TABLE IF NOT EXISTS `tb_api_token` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `username` varchar(32) NOT NULL,
  `id_mitra` int(11) NOT NULL,
  `id_outlet` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `device` varchar(100) DEFAULT NULL,
  `datecreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_used` datetime DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `revoked` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
