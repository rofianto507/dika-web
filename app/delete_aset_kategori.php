<?php
// Hapus kategori aset (soft delete). Aset di dalamnya dilepas dari kategori.
include_once("_aset_awal.php");
$id = (int)($_GET["nmr"] ?? 0);
wajib_aksi_sah($pdo, "tb_aset_kategori", $id);
$pdo->beginTransaction();
$pdo->prepare("UPDATE tb_aset SET id_kategori=NULL WHERE id_kategori=?")->execute([$id]);
$pdo->prepare("UPDATE tb_aset_kategori SET status=1 WHERE id=?")->execute([$id]);
$pdo->commit();
aset_pesan("Kategori dihapus");
header("Location: aset-kategori");
exit;
