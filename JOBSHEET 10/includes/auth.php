<?php
// Guard clause: di-include di baris paling atas setiap halaman yang
// membutuhkan login (sebelum header.php mengeluarkan output apa pun),
// agar header('Location: ...') masih bisa dipanggil.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Latihan 6.4 no.2: belum ada sesi tapi ada cookie "Ingat Saya" -> coba login otomatis
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    require __DIR__ . '/remember.php';
    cobaLoginDariCookie();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
