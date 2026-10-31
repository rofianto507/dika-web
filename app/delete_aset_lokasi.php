<?php
// Hapus lokasi aset (soft delete). Aset di lokasi itu dilepas dari lokasi (detail lokasi tetap).
include_once("_aset_awal.php");
$id = (int)($_GET["nmr"] ?? 0);
wajib_aksi_sah($pdo, "tb_aset_lokasi", $id);
$pdo->beginTransaction();
$pdo->prepare("UPDATE tb_aset SET id_lokasi=NULL WHERE id_lokasi=?")->execute([$id]);
$pdo->prepare("UPDATE tb_aset_lokasi SET status=1 WHERE id=?")->execute([$id]);
$pdo->commit();
aset_pesan("Lokasi dihapus");
header("Location: aset-lokasi");
exit;
