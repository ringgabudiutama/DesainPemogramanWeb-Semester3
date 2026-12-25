# Security Checklist — SIMPUS-Mini (Jobsheet 11)

Audit terhadap kode Jobsheet 7–10. Setiap baris berisi kondisi sebelum, perbaikan, dan cara membuktikannya.

| # | Kerentanan | Ditemukan di | Sebelum | Sesudah (perbaikan + bukti) |
|---|-----------|--------------|---------|-----------------------------|
| 1 | SQL Injection | `buku/`, `anggota/`, `penerbit/`, `auth/` | Semua query sudah memakai prepared statement (`prepare()` + `:parameter`) sejak jobsheet-08. | **Diaudit ulang, sudah aman**, tanpa perubahan kode. Uji: login dengan username `' OR '1'='1` → tetap "Username atau password salah." |
| 2 | XSS | Semua halaman yang mencetak data DB / `$_GET` / `$_SESSION` | `echo $buku['judul'];` mencetak data apa adanya. | Semua output dibungkus `e()` (`includes/helpers.php`, `htmlspecialchars` + `ENT_QUOTES` + UTF-8), termasuk atribut `value="..."`, nilai pencarian, dan nama petugas di navbar. Uji: tambah buku berjudul `<script>alert(1)</script>` → tampil sebagai teks, tanpa pop-up. |
| 3 | CSRF | Semua form POST: login, register, tambah/edit/hapus buku, anggota, penerbit | Hanya dicek `REQUEST_METHOD === 'POST'`; form dari situs lain tetap diterima. | Token acak per sesi (`csrf_token()`, `random_bytes(32)`) disisipkan lewat `csrf_field()` dan diverifikasi `csrf_verify()` (`hash_equals`) di awal semua `proses_*.php` dan `hapus.php`. Uji: `curl -X POST .../buku/proses_tambah.php -d "judul=x"` tanpa token → HTTP 403. |
| 4 | Validasi & sanitasi input | `proses_*.php` | Validasi server-side (`trim`, cek kosong, `ctype_digit`, `in_array`) sudah ada. | **Diaudit ulang, sudah aman.** Tambahan: id di atribut `value` dicetak dengan `(int)`. |
| 5 | Session fixation | `auth/proses_login.php` | ID sesi sama sebelum dan sesudah login. | `session_regenerate_id(true)` tepat setelah `password_verify()` berhasil, sebelum `$_SESSION['user_id']` diisi. Sama untuk login otomatis lewat cookie "Ingat Saya". |
| 6 | Kebocoran pesan error (latihan 6.4 no.21) | `includes/koneksi.php` | Kegagalan koneksi menampilkan `$e->getMessage()` ke pengunjung (bisa memuat host, nama database, user). | Pesan ke pengunjung dibuat generik + HTTP 500; detail hanya ke `error_log()` (terminal `php -S`). Catatan produksi: set `display_errors = Off` di `php.ini` agar Warning/Notice PHP juga tidak tampil. |
| 7 | Defense in depth terhadap XSS (latihan 6.4 no.23) | `includes/header.php` | Tidak ada header keamanan. | `Content-Security-Policy: default-src 'self'; ...` (skrip inline diblokir, hanya `assets/js/app.js` yang jalan), plus `X-Content-Type-Options: nosniff` dan `X-Frame-Options: DENY`. |

## Catatan Implementasi

- **Urutan di halaman proses:** `auth.php` (guard login) → `csrf.php` → `koneksi.php` → `csrf_verify()`. Pengunjung yang belum login langsung di-redirect ke Login tanpa sempat diperiksa token.
- **Form pencarian (GET) tanpa token CSRF (latihan 6.4 no.20):** sengaja. GET hanya membaca data dan tidak mengubah apa pun, sedangkan CSRF berbahaya karena memicu perubahan data (tambah/ubah/hapus) atas nama korban. Aturan pendamping: aksi yang mengubah data tidak boleh lewat GET.
- **Logout lewat tautan GET** masih bisa dipicu situs lain (CSRF logout). Dampaknya kecil (hanya keluar sesi), tetapi versi produksi sebaiknya memakai form POST + token.
- **Hitungan gagal login** disimpan di `$_SESSION` sehingga bisa dilewati dengan menghapus cookie; produksi butuh penyimpanan di database/IP.
- Peran (`role`) di session baru berubah setelah user Logout lalu Login lagi.
