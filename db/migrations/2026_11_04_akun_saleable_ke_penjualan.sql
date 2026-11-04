-- Akun pendapatan "Saleable" (lama, tidak dipakai lagi) digabung ke "Penjualan" (2026-11-04). Aman dijalankan ulang.
-- "Saleable" kategori PENGELUARAN (belanja barang dagangan) tidak disentuh.

UPDATE tb_aruskas a
  JOIN tb_akun lama ON lama.id = a.id_akun AND lama.nama = 'Saleable' AND lama.kategori = 'PENDAPATAN'
  JOIN tb_akun baru ON baru.nama = 'Penjualan' AND baru.kategori = 'PENDAPATAN' AND baru.status = 0
   SET a.id_akun = baru.id;

DELETE FROM tb_akun
 WHERE nama = 'Saleable' AND kategori = 'PENDAPATAN'
   AND NOT EXISTS (SELECT 1 FROM tb_aruskas x WHERE x.id_akun = tb_akun.id);
