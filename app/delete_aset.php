<?php
// Hapus aset (soft delete: status=1). Riwayat mutasi tetap tersimpan untuk audit.
include_once("_aset_awal.php");
$id = (int)($_GET["nmr"] ?? 0);
wajib_aksi_sah($pdo, "tb_aset", $id);
$pdo->prepare("UPDATE tb_aset SET status=1 WHERE id=?")->execute([$id]);
aset_pesan("Aset dihapus dari daftar");
header("Location: aset");
exit;
