<?php
// ob_start(): menahan output HTML agar header("Location: ...") di bawahnya
// tetap bisa jalan (edit.php me-redirect setelah header.php di-include)
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    require_once __DIR__ . '/remember.php';
    cobaLoginDariCookie();
}
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';

// Header keamanan tambahan (Latihan 6.4 no.4: Content-Security-Policy)
if (!headers_sent()) {
    header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
}

$sudahLogin = isset($_SESSION['user_id']);
$page_title = $page_title ?? 'SIMPUS-Mini';
// Halaman di subfolder buku/ atau anggota/ perlu awalan "../" ke root
$folder = basename(dirname($_SERVER['SCRIPT_NAME']));
$base = in_array($folder, ['buku', 'anggota', 'penerbit', 'auth'], true) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> — SIMPUS-Mini</title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>
<body>
    <header>
        <h1>SIMPUS-Mini</h1>
        <button type="button" class="nav-toggle" aria-label="Buka menu" aria-expanded="false">&#9776;</button>
        <nav>
            <ul>
                <li><a href="<?php echo $base; ?>index.php">Beranda</a></li>
                <li><a href="<?php echo $base; ?>buku/list.php">Daftar Buku</a></li>
                <?php if ($sudahLogin): ?>
                <li><a href="<?php echo $base; ?>buku/tambah.php">Tambah Buku</a></li>
                <li><a href="<?php echo $base; ?>anggota/list.php">Daftar Anggota</a></li>
                <li><a href="<?php echo $base; ?>anggota/tambah.php">Tambah Anggota</a></li>
                <li><a href="<?php echo $base; ?>penerbit/list.php">Penerbit</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <div class="auth-status">
            <?php if ($sudahLogin): ?>
            <span><?php echo e($_SESSION['nama']); ?></span>
            <a href="<?php echo $base; ?>auth/logout.php">Logout</a>
            <?php else: ?>
            <a href="<?php echo $base; ?>auth/login.php">Login</a>
            <?php endif; ?>
        </div>
    </header>
    <main>
