<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/koneksi.php';
csrf_verify();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah.php');
    exit;
}

$nama          = trim($_POST['nama'] ?? '');
$email         = trim($_POST['email'] ?? '');
$telepon       = trim($_POST['telepon'] ?? '');
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$alamat        = trim($_POST['alamat'] ?? '');

$errors = [];
if ($nama === '') $errors[] = 'Nama wajib diisi.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
if (!preg_match('/^[0-9+\- ]{8,20}$/', $telepon)) $errors[] = 'Telepon harus 8–20 digit angka.';
if (!in_array($jenis_kelamin, ['L', 'P'], true)) $errors[] = 'Jenis kelamin tidak valid.';
if ($alamat === '') $errors[] = 'Alamat wajib diisi.';

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: tambah.php');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO anggota (nama, email, telepon, jenis_kelamin, alamat)
     VALUES (:nama, :email, :telepon, :jenis_kelamin, :alamat)"
);
$stmt->execute([
    'nama' => $nama,
    'email' => $email,
    'telepon' => $telepon,
    'jenis_kelamin' => $jenis_kelamin,
    'alamat' => $alamat,
]);

$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Anggota berhasil ditambahkan.'];
header('Location: list.php');
exit;
