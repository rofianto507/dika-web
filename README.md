# DIKA (web)

Back-office dan API untuk aplikasi kasir DIKA. PHP native (PDO) + MariaDB.

- `app/` - back-office web untuk super admin dan mitra (Sesi, Penjualan, Produk, Stok, Kasir, Mitra, dst.)
- `api/v2/` - API untuk aplikasi kasir Flutter (token Bearer); `api/` lama masih ada untuk kompatibilitas
- `config/` - koneksi database dan helper bersama (`auth.php`, `batas_sesi.php`)
- `cron/` - skrip terjadwal (menutup sesi kasir yang lupa ditutup)
- `db/migrations/` - skrip SQL perubahan skema
- `files/`, `vendor/` - aset template Admindek dan pustaka pihak ketiga

## Menjalankan lokal
1. Salin proyek ke folder web (mis. `htdocs/dika`), impor database `pato_db`, jalankan skrip di `db/migrations/`.
2. Sesuaikan `config/configuration.php` (host, user, password database).
3. Buka `http://localhost/dika/`.

## Produksi
`config/configuration.php` di server berisi kredensial produksi; jangan menimpanya saat menarik pembaruan.
Cron penutup sesi: `*/15 * * * * www-data php /home/selstudio/dika/cron/tutup_sesi_otomatis.php`.

Aplikasi kasirnya ada di repositori `dika-mobile`.
