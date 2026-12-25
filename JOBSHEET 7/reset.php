<?php
// ==========================================================================
// reset.php - Mengosongkan seluruh $_SESSION secara manual
// ==========================================================================
// session_start() di sini membuka/melanjutkan session yang sedang aktif
// (session sudah dimulai lagi di sini karena file ini diakses langsung,
// bukan lewat include header.php).
session_start();

// session_unset() menghapus semua VARIABEL di $_SESSION untuk request
// saat ini (array $_SESSION jadi kosong seketika).
session_unset();

// session_destroy() menghancurkan SEMUA DATA session yang tersimpan di
// server (file session di disk server dihapus) untuk session_id ini.
// Bedanya dengan session_unset(): session_unset() cuma mengosongkan
// variabelnya, session_destroy() menghapus sesi itu sendiri sepenuhnya.
// Setelah dipanggil, PHP resmi merekomendasikan TIDAK memakai $_SESSION
// lagi sampai session_start() dipanggil ulang.
session_destroy();

// Mulai session BARU supaya kita masih bisa menitipkan flash message
// "berhasil direset" ke halaman berikutnya (index.php).
session_start();
$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Semua data berhasil direset.'];

header('Location: index.php');
exit;
