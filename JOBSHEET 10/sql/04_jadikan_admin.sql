-- Latihan 6.4 no.1: jadikan satu akun sebagai admin (ganti username-nya).
-- Setelah dijalankan, akun tsb harus Logout lalu Login lagi supaya role di session ikut berubah.
UPDATE users SET role = 'admin' WHERE username = 'GANTI_USERNAME';
