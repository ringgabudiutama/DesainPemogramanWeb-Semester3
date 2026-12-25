<?php
session_start();

$no_anggota = trim($_POST['no_anggota'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');

$errors = [];

if ($no_anggota === '') {
    $errors[] = "No Anggota wajib diisi.";
} elseif (!preg_match('/^[A-Za-z][0-9]{2,}$/', $no_anggota)) {
    $errors[] = "No Anggota harus diawali 1 huruf lalu diikuti minimal 2 angka, contoh: A005.";
} else {
    // Cek duplikat: no_anggota harus unik di antara data yang sudah ada
    foreach ($_SESSION['anggota'] ?? [] as $item) {
        if (strcasecmp($item['no_anggota'], $no_anggota) === 0) {
            $errors[] = "No Anggota \"$no_anggota\" sudah dipakai anggota lain.";
            break;
        }
    }
}
if ($nama === '') {
    $errors[] = "Nama wajib diisi.";
}
if ($alamat === '') {
    $errors[] = "Alamat wajib diisi.";
} elseif (strlen($alamat) < 5) {
    $errors[] = "Alamat terlalu pendek (minimal 5 karakter).";
}
if ($no_hp === '') {
    $errors[] = "No HP wajib diisi.";
} elseif (!preg_match('/^[0-9+\- ]+$/', $no_hp)) {
    $errors[] = "No HP hanya boleh berisi angka, spasi, + atau -.";
} elseif (strlen(preg_replace('/\D/', '', $no_hp)) < 8) {
    $errors[] = "No HP terlalu pendek (minimal 8 digit angka).";
}

if (!empty($errors)) {
    $_SESSION['flash'] = ['type' => 'error', 'pesan' => implode(' ', $errors)];
    header('Location: tambah.php');
    exit;
}

if (!isset($_SESSION['anggota'])) {
    $_SESSION['anggota'] = [];
}

$_SESSION['anggota'][] = [
    'no_anggota' => $no_anggota,
    'nama' => $nama,
    'alamat' => $alamat,
    'no_hp' => $no_hp,
];

$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Anggota berhasil ditambahkan.'];
header('Location: list.php');
exit;
