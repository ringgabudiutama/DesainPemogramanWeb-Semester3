<?php
$page_title = "Beranda";
include __DIR__ . '/includes/header.php';

$totalBuku = count($_SESSION['buku'] ?? []);
$totalAnggota = count($_SESSION['anggota'] ?? []);

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<section>
    <h2>Selamat Datang di SIMPUS-Mini</h2>
    <p>Sistem Informasi Manajemen Perpustakaan Sederhana untuk mengelola data buku dan anggota secara efisien.</p>

    <?php if ($flash): ?>
    <p class="flash flash-<?php echo $flash['type']; ?>"><?php echo $flash['pesan']; ?></p>
    <?php endif; ?>
</section>

<section>
    <h2>Ringkasan</h2>
    <div class="stats-grid">
        <div class="card">
            <h3>Total Buku</h3>
            <p><?php echo $totalBuku; ?></p>
        </div>
        <div class="card">
            <h3>Total Anggota</h3>
            <p><?php echo $totalAnggota; ?></p>
        </div>
        <div class="card">
            <h3>Sedang Dipinjam</h3>
            <p>-</p>
        </div>
    </div>
</section>

<section>
    <h2>Kelola Data (Latihan)</h2>
    <p>Tombol ini menghapus <strong>seluruh</strong> data buku &amp; anggota yang tersimpan di <code>$_SESSION</code> (tanpa perlu menutup browser).</p>
    <form method="post" action="reset.php" onsubmit="return confirm('Yakin ingin mereset SEMUA data buku dan anggota?');">
        <button type="submit" class="btn btn-delete" style="border:none; padding: 8px 15px; cursor:pointer;">Reset Data</button>
    </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
