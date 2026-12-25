<?php
// ob_start(): menahan output HTML agar header("Location: ...") di bawahnya
// tetap bisa jalan (edit.php me-redirect setelah header.php di-include)
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = $page_title ?? 'SIMPUS-Mini';
// Halaman di subfolder buku/ atau anggota/ perlu awalan "../" ke root
$folder = basename(dirname($_SERVER['SCRIPT_NAME']));
$base = in_array($folder, ['buku', 'anggota', 'penerbit'], true) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> — SIMPUS-Mini</title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>
<body>
    <header>
        <h1>SIMPUS-Mini</h1>
        <nav>
            <ul>
                <li><a href="<?php echo $base; ?>index.php">Beranda</a></li>
                <li><a href="<?php echo $base; ?>buku/list.php">Buku</a></li>
                <li><a href="<?php echo $base; ?>anggota/list.php">Anggota</a></li>
                <li><a href="<?php echo $base; ?>penerbit/list.php">Penerbit</a></li>
            </ul>
        </nav>
    </header>
    <main>
