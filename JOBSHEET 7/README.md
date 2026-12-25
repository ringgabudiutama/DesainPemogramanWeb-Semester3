# Jobsheet 7 — PHP Dasar & Form Handling (SIMPUS-Mini)

## Cara Menjalankan

File `.php` **wajib** diproses lewat PHP interpreter, tidak bisa dibuka
langsung dengan `file://`.

```
php -S localhost:8000
```

Jalankan perintah ini dari dalam folder `jobsheet-07/`, lalu buka
`http://localhost:8000/index.php`.

Path CSS/JS/menu dihitung relatif otomatis (variabel `$base` di
`includes/header.php`), sehingga proyek ini juga tetap benar diakses lewat
Laragon meskipun document root Apache-nya bukan folder `jobsheet-07/`
langsung (misalnya `http://dp2026.test/kode-praktikum/jobsheet-07/`).

## Menguji Fitur

1. Klik "Tambah Buku", isi form dengan data valid, klik "Simpan" — kamu akan
   diarahkan ke `list.php` dengan pesan hijau di atas tabel, dan buku baru
   muncul di baris terakhir.
2. Refresh halaman `list.php` — pesan hijau tadi sudah tidak muncul lagi
   (flash message hanya tampil sekali), tapi data buku tetap ada.
3. Submit form kosong — pesan merah muncul di `tambah.php`, tidak ada data
   baru yang tersimpan.
4. Nonaktifkan JavaScript di pengaturan browser, submit form kosong lagi —
   validasi server (`proses_tambah.php`) tetap bekerja meski JavaScript mati
   total.
5. Tutup browser sepenuhnya (bukan cuma tab-nya), buka lagi — data yang tadi
   ditambahkan akan hilang, karena `$_SESSION` bersifat sementara (akan
   diganti database sungguhan mulai Jobsheet 8).

## Struktur Folder

```
jobsheet-07/
├── index.php                    # Beranda, kini file PHP
├── includes/
│   ├── header.php                # bagian atas HTML + navbar, dipakai ulang
│   └── footer.php                # bagian bawah HTML + footer, dipakai ulang
├── assets/
│   ├── css/style.css             # + gaya .flash
│   └── js/app.js
├── buku/
│   ├── list.php                  # render dari $_SESSION
│   ├── tambah.php                # form method="post" + action
│   └── proses_tambah.php         # validasi server + simpan ke $_SESSION
├── anggota/
│   ├── list.php
│   ├── tambah.php
│   └── proses_tambah.php
└── README.md
```
