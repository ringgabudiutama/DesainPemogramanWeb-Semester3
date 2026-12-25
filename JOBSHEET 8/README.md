# Jobsheet 8 — Koneksi PostgreSQL

## Persiapan (wajib sebelum dijalankan)

1. Pastikan PostgreSQL sudah terpasang & berjalan, ekstensi PHP `pdo_pgsql` aktif.
2. Buat database:
   ```
   createdb simpus_mini
   ```
   (atau lewat pgAdmin: klik kanan Databases → Create → Database → beri nama `simpus_mini`)
3. Jalankan skema:
   ```
   psql -d simpus_mini -f sql/01_buku_anggota.sql
   ```
   (atau lewat pgAdmin: buka Query Tool di database `simpus_mini`, tempel isi `sql/01_buku_anggota.sql`, jalankan dengan F5)
4. Sesuaikan `$user` dan `$pass` di `includes/koneksi.php` dengan kredensial PostgreSQL di komputermu (default: `postgres`/`postgres`).

## Menjalankan

```
php -S localhost:8000
```

Buka http://localhost:8000/index.php — kartu statistik harus menunjukkan 0 untuk Total Buku dan Total Anggota.

## Uji persistensi

Tambahkan satu buku lewat `buku/tambah.php`, lalu tutup browser sepenuhnya dan buka lagi `buku/list.php` — data harus tetap ada.
