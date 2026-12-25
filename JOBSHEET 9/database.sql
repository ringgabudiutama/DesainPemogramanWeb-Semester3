






-- Database SIMPUS-Mini (jobsheet-08 + data contoh untuk uji pagination jobsheet-09)
-- Jalankan dulu: CREATE DATABASE simpus_mini;  lalu sambung ke database tsb dan jalankan file ini.

DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS anggota;
DROP TABLE IF EXISTS penerbit;

CREATE TABLE buku (
    id        SERIAL PRIMARY KEY,
    judul     VARCHAR(200) NOT NULL,
    pengarang VARCHAR(150) NOT NULL,
    tahun     INTEGER      NOT NULL,
    isbn      VARCHAR(20)  NOT NULL,
    stok      INTEGER      NOT NULL DEFAULT 0 CHECK (stok >= 0),
    kategori  VARCHAR(20)  NOT NULL CHECK (kategori IN ('fiksi', 'non-fiksi', 'referensi'))
);

CREATE TABLE anggota (
    id            SERIAL PRIMARY KEY,
    nama          VARCHAR(150) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    telepon       VARCHAR(20)  NOT NULL,
    jenis_kelamin CHAR(1)      NOT NULL CHECK (jenis_kelamin IN ('L', 'P')),
    alamat        TEXT         NOT NULL
);

-- 8 buku (lebih dari 5) supaya pagination muncul 2 halaman
INSERT INTO buku (judul, pengarang, tahun, isbn, stok, kategori) VALUES
('Laskar Pelangi',            'Andrea Hirata',          2005, '9789793062792', 5, 'fiksi'),
('Bumi',                      'Tere Liye',              2014, '9786020332956', 3, 'fiksi'),
('Bumi Manusia',              'Pramoedya Ananta Toer',  1980, '9789799731234', 2, 'fiksi'),
('Sapiens',                   'Yuval Noah Harari',      2011, '9780062316097', 4, 'non-fiksi'),
('Filosofi Teras',            'Henry Manampiring',      2018, '9786024125189', 6, 'non-fiksi'),
('Kamus Besar Bahasa Indonesia','Badan Bahasa',         2016, '9789790693951', 1, 'referensi'),
('Atomic Habits',             'James Clear',            2018, '9780735211292', 7, 'non-fiksi'),
('Ensiklopedia Sains',        'Tim Penyusun',           2019, '9786020000011', 2, 'referensi');

-- 7 anggota supaya pagination anggota juga muncul
INSERT INTO anggota (nama, email, telepon, jenis_kelamin, alamat) VALUES
('Andi Pratama',   'andi@example.com',   '081234567801', 'L', 'Jl. Soekarno Hatta 9, Malang'),
('Budi Santoso',   'budi@example.com',   '081234567802', 'L', 'Jl. Veteran 12, Malang'),
('Citra Lestari',  'citra@example.com',  '081234567803', 'P', 'Jl. Ijen 5, Malang'),
('Dewi Anggraini', 'dewi@example.com',   '081234567804', 'P', 'Jl. Kawi 20, Malang'),
('Eko Saputra',    'eko@example.com',    '081234567805', 'L', 'Jl. Semeru 3, Malang'),
('Fitri Handayani','fitri@example.com',  '081234567806', 'P', 'Jl. Bromo 7, Malang'),
('Gilang Ramadhan','gilang@example.com', '081234567807', 'L', 'Jl. Arjuno 15, Malang');

-- ===== Latihan 4: entitas baru "penerbit" dengan pola CRUD yang sama =====
CREATE TABLE penerbit (
    id      SERIAL PRIMARY KEY,
    nama    VARCHAR(150) NOT NULL,
    kota    VARCHAR(100) NOT NULL,
    telepon VARCHAR(20)  NOT NULL,
    email   VARCHAR(150) NOT NULL
);

INSERT INTO penerbit (nama, kota, telepon, email) VALUES
('Gramedia Pustaka Utama', 'Jakarta',    '0215365001', 'info@gramedia.example'),
('Bentang Pustaka',        'Yogyakarta', '0274889248', 'info@bentang.example'),
('Mizan',                  'Bandung',    '0227834310', 'info@mizan.example'),
('Republika Penerbit',     'Jakarta',    '0217803747', 'info@republika.example'),
('Kompas Gramedia',        'Jakarta',    '0215483008', 'info@kompas.example'),
('Erlangga',               'Jakarta',    '0218717006', 'info@erlangga.example'),
('Andi Publisher',         'Yogyakarta', '0274561881', 'info@andi.example');
