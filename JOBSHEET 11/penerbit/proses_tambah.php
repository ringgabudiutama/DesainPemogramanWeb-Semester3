<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/koneksi.php';
csrf_verify();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah.php');
    exit;
}

$nama    = trim($_POST['nama'] ?? '');
$kota    = trim($_POST['kota'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');
$email   = trim($_POST['email'] ?? '');

$errors = [];
if ($nama === '') $errors[] = 'Nama penerbit wajib diisi.';
if ($kota === '') $errors[] = 'Kota wajib diisi.';
if (!preg_match('/^[0-9+\- ]{8,20}$/', $telepon)) $errors[] = 'Telepon harus 8–20 digit angka.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: tambah.php');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO penerbit (nama, kota, telepon, email) VALUES (:nama, :kota, :telepon, :email)"
);
$stmt->execute(['nama' => $nama, 'kota' => $kota, 'telepon' => $telepon, 'email' => $email]);

$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Penerbit berhasil ditambahkan.'];
header('Location: list.php');
exit;
