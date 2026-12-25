<?php
session_start();
$pageTitle = "Tambah Buku";
require __DIR__ . '/../includes/header.php';
?>
<h1>Tambah Buku</h1>
<form action="proses_tambah.php" method="post">
    <label>Judul
        <input type="text" name="judul" required>
    </label>
    <label>Pengarang
        <input type="text" name="pengarang" required>
    </label>
    <label>Tahun
        <input type="number" name="tahun" required>
    </label>
    <label>ISBN
        <input type="text" name="isbn">
    </label>
    <label>Stok
        <input type="number" name="stok" value="0">
    </label>
    <label>Kategori
        <input type="text" name="kategori">
    </label>
    <button type="submit">Simpan</button>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
