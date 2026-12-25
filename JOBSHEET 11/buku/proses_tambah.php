<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/koneksi.php';
csrf_verify();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah.php');
    exit;
}

$judul     = trim($_POST['judul'] ?? '');
$pengarang = trim($_POST['pengarang'] ?? '');
$tahun     = trim($_POST['tahun'] ?? '');
$isbn      = trim($_POST['isbn'] ?? '');
$stok      = trim($_POST['stok'] ?? '');
$kategori  = $_POST['kategori'] ?? '';

$errors = [];
if ($judul === '')     $errors[] = 'Judul wajib diisi.';
if ($pengarang === '') $errors[] = 'Pengarang wajib diisi.';
if (!ctype_digit($tahun) || (int) $tahun < 1900 || (int) $tahun > 2100) $errors[] = 'Tahun harus angka antara 1900–2100.';
if ($isbn === '')      $errors[] = 'ISBN wajib diisi.';
if (!ctype_digit($stok)) $errors[] = 'Stok harus angka 0 atau lebih.';
if (!in_array($kategori, ['fiksi', 'non-fiksi', 'referensi'], true)) $errors[] = 'Kategori tidak valid.';

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: tambah.php');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO buku (judul, pengarang, tahun, isbn, stok, kategori)
     VALUES (:judul, :pengarang, :tahun, :isbn, :stok, :kategori)"
);
$stmt->execute([
    'judul' => $judul,
    'pengarang' => $pengarang,
    'tahun' => (int) $tahun,
    'isbn' => $isbn,
    'stok' => (int) $stok,
    'kategori' => $kategori,
]);

$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Buku berhasil ditambahkan.'];
header('Location: list.php');
exit;
