<?php
// ==========================================================================
// debug_session.php - HALAMAN SEMENTARA UNTUK LATIHAN
// Tampilkan isi $_SESSION mentah supaya bisa "diintip" langsung.
// HAPUS FILE INI setelah selesai belajar - jangan dibawa ke produksi,
// karena membocorkan seluruh data session ke siapa pun yang tahu URL-nya.
// ==========================================================================
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Debug Session - SIMPUS-Mini</title>
    <style>
        body { font-family: monospace; background: #1e1e1e; color: #d4d4d4; padding: 20px; }
        h1 { color: #ffcc66; }
        pre { background: #272822; color: #f8f8f2; padding: 15px; border-radius: 6px; overflow-x: auto; }
        a { color: #66d9ef; }
    </style>
</head>
<body>
    <h1>Isi $_SESSION Saat Ini</h1>
    <p>Session ID: <?php echo session_id(); ?></p>
    <pre><?php print_r($_SESSION); ?></pre>
    <p><a href="index.php">&larr; Kembali ke Beranda</a></p>
</body>
</html>
