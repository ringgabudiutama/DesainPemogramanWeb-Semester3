<?php
session_start();
$pageTitle = "Tambah Anggota";
require __DIR__ . '/../includes/header.php';
?>
<h1>Tambah Anggota</h1>
<form action="proses_tambah.php" method="post">
    <label>Nama
        <input type="text" name="nama" required>
    </label>
    <label>No. Anggota
        <input type="text" name="no_anggota" required>
    </label>
    <label>Alamat
        <input type="text" name="alamat">
    </label>
    <label>No. HP
        <input type="text" name="no_hp">
    </label>
    <button type="submit">Simpan</button>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
