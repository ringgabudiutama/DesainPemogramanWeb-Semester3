<?php
// Otorisasi berbasis role: di-require SETELAH includes/auth.php.
// Hanya role 'admin' yang lolos; 'petugas' dikembalikan ke halaman daftar.
if (($_SESSION['role'] ?? '') !== 'admin') {
    $_SESSION['flash'] = ['type' => 'error', 'pesan' => 'Akses ditolak: hanya admin yang boleh menghapus data.'];
    header('Location: list.php');
    exit;
}
