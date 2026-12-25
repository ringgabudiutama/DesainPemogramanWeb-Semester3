<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/koneksi.php';
csrf_verify();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

$id            = $_POST['id'] ?? null;
$nama          = trim($_POST['nama'] ?? '');
$email         = trim($_POST['email'] ?? '');
$telepon       = trim($_POST['telepon'] ?? '');
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$alamat        = trim($_POST['alamat'] ?? '');

if (!$id) {
    header('Location: list.php');
    exit;
}

// Validasi identik dengan proses_tambah.php
$errors = [];
if ($nama === '') $errors[] = 'Nama wajib diisi.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
if (!preg_match('/^[0-9+\- ]{8,20}$/', $telepon)) $errors[] = 'Telepon harus 8–20 digit angka.';
if (!in_array($jenis_kelamin, ['L', 'P'], true)) $errors[] = 'Jenis kelamin tidak valid.';
if ($alamat === '') $errors[] = 'Alamat wajib diisi.';

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: edit.php?id=' . urlencode($id));
    exit;
}

// WHERE id = :id WAJIB ada — tanpa ini SEMUA baris ikut berubah!
$stmt = $pdo->prepare(
    "UPDATE anggota SET nama = :nama, email = :email, telepon = :telepon,
     jenis_kelamin = :jenis_kelamin, alamat = :alamat WHERE id = :id"
);
$stmt->execute([
    'nama' => $nama,
    'email' => $email,
    'telepon' => $telepon,
    'jenis_kelamin' => $jenis_kelamin,
    'alamat' => $alamat,
    'id' => $id,
]);

$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Anggota berhasil diperbarui.'];
header('Location: list.php');
exit;
