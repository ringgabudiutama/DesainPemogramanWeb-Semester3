<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/koneksi.php';
csrf_verify();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

$id        = $_POST['id'] ?? null;
$judul     = trim($_POST['judul'] ?? '');
$pengarang = trim($_POST['pengarang'] ?? '');
$tahun     = trim($_POST['tahun'] ?? '');
$isbn      = trim($_POST['isbn'] ?? '');
$stok      = trim($_POST['stok'] ?? '');
$kategori  = $_POST['kategori'] ?? '';

if (!$id) {
    header('Location: list.php');
    exit;
}

// Validasi identik dengan proses_tambah.php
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
    header('Location: edit.php?id=' . urlencode($id));   // kembali ke form edit, bukan tambah.php
    exit;
}

// WHERE id = :id WAJIB ada — tanpa ini SEMUA baris ikut berubah!
$stmt = $pdo->prepare(
    "UPDATE buku SET judul = :judul, pengarang = :pengarang, tahun = :tahun,
     isbn = :isbn, stok = :stok, kategori = :kategori WHERE id = :id"
);
$stmt->execute([
    'judul' => $judul,
    'pengarang' => $pengarang,
    'tahun' => (int) $tahun,
    'isbn' => $isbn,
    'stok' => (int) $stok,
    'kategori' => $kategori,
    'id' => $id,
]);

$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Buku berhasil diperbarui.'];
header('Location: list.php');
exit;
