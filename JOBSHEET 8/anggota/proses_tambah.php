<?php
session_start();
require __DIR__ . '/../includes/koneksi.php';

$nama = trim($_POST['nama'] ?? '');
$no_anggota = trim($_POST['no_anggota'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');

if ($nama === '' || $no_anggota === '') {
    $_SESSION['flash'] = ['type' => 'error', 'pesan' => 'Nama dan No. Anggota wajib diisi.'];
    header('Location: tambah.php');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO anggota (nama, no_anggota, alamat, no_hp)
     VALUES (:nama, :no_anggota, :alamat, :no_hp)
     RETURNING id"
);

try {
    $stmt->execute([
        'nama' => $nama,
        'no_anggota' => $no_anggota,
        'alamat' => $alamat,
        'no_hp' => $no_hp,
    ]);
} catch (PDOException $e) {
    // Kode error 23505 = unique_violation di PostgreSQL.
    // Kita cek kodenya supaya pesan yang tampil beda untuk error UNIQUE
    // dibanding error database lain yang tak terduga.
    if ($e->getCode() === '23505') {
        $_SESSION['flash'] = ['type' => 'error', 'pesan' => 'No. Anggota sudah dipakai, gunakan nomor lain.'];
        header('Location: tambah.php');
        exit;
    }
    // Error lain yang tak terduga - tetap dihentikan, tapi lewat pesan
    // yang lebih rapi daripada halaman fatal error PHP mentah.
    $_SESSION['flash'] = ['type' => 'error', 'pesan' => 'Terjadi kesalahan saat menyimpan data.'];
    header('Location: tambah.php');
    exit;
}

$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Anggota berhasil ditambahkan.'];
header('Location: list.php');
exit;
