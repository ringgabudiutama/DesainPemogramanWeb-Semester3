<?php
session_start();
require __DIR__ . '/includes/koneksi.php';

$totalBuku = $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$totalAnggota = $pdo->query("SELECT COUNT(*) FROM anggota")->fetchColumn();

$pageTitle = "Beranda - SIMPUS-Mini";
require __DIR__ . '/includes/header.php';
?>
<h1>SIMPUS-Mini</h1>
<div class="cards">
    <div class="card">
        <h2><?php echo $totalBuku; ?></h2>
        <p>Total Buku</p>
    </div>
    <div class="card">
        <h2><?php echo $totalAnggota; ?></h2>
        <p>Total Anggota</p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
