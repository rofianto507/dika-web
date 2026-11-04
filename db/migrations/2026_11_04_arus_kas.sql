-- Arus kas, laba rugi, dan kas per sesi (2026-11-04). Aman dijalankan ulang.
-- Jalankan di MariaDB 10.3+: ADD COLUMN IF NOT EXISTS dan UPDATE yang idempoten.

-- 1. Kas laci per sesi: modal awal, uang fisik saat tutup, selisih
ALTER TABLE tb_sesi
  ADD COLUMN IF NOT EXISTS kas_awal double NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS kas_akhir double NULL,
  ADD COLUMN IF NOT EXISTS selisih double NULL;

-- 2. Jurnal kas: metode bayar (tunai/transfer/...) untuk rincian arus kas
ALTER TABLE tb_aruskas
  ADD COLUMN IF NOT EXISTS metode varchar(32) NULL;

-- 3. HPP: harga modal produk saat item dijual (foto harga, tidak ikut berubah bila harga modal diubah)
ALTER TABLE tb_detail_penjualan
  ADD COLUMN IF NOT EXISTS harga_modal double NULL;

UPDATE tb_detail_penjualan d JOIN tb_produk p ON p.id = d.id_produk
   SET d.harga_modal = p.harga_modal
 WHERE d.harga_modal IS NULL;

-- 4. Jenis akun: menentukan masuk laba rugi atau hanya arus kas
--    PENJUALAN, OPERASIONAL = masuk laba rugi
--    PERSEDIAAN (belanja barang dagangan, diganti HPP), ASET, MODAL, PRIVE = hanya arus kas
ALTER TABLE tb_akun
  ADD COLUMN IF NOT EXISTS jenis varchar(16) NOT NULL DEFAULT 'OPERASIONAL';

UPDATE tb_akun SET jenis = 'PENJUALAN'  WHERE nama IN ('Penjualan', 'Saleable') AND kategori = 'PENDAPATAN';
UPDATE tb_akun SET jenis = 'PERSEDIAAN' WHERE nama = 'Saleable' AND kategori = 'PENGELUARAN';
UPDATE tb_akun SET jenis = 'ASET'       WHERE nama = 'Asetable';
UPDATE tb_akun SET jenis = 'MODAL'      WHERE nama = 'Modal';
UPDATE tb_akun SET jenis = 'PRIVE'      WHERE nama = 'Pribadi';

-- 5. Pengeluaran yang salah memakai akun "Saleable" pendapatan dipindah ke "Saleable" pengeluaran
UPDATE tb_aruskas a
  JOIN tb_akun lama ON lama.id = a.id_akun AND lama.nama = 'Saleable' AND lama.kategori = 'PENDAPATAN'
  JOIN tb_akun baru ON baru.nama = 'Saleable' AND baru.kategori = 'PENGELUARAN' AND baru.status = 0
   SET a.id_akun = baru.id
 WHERE a.tipe = 'PENGELUARAN';

-- 6. Sesi tempat DP diterima. Tagihan yang disimpan lalu dilunasi di sesi lain: DP masuk kas sesi pertama,
--    sisanya masuk kas sesi pelunasan. NULL (data lama) = sama dengan id_sesi.
ALTER TABLE tb_penjualan
  ADD COLUMN IF NOT EXISTS id_sesi_dp int(11) NULL;
