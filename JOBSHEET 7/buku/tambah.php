<?php
$page_title = "Tambah Buku";
include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<section>
    <h2>Tambah Buku</h2>

    <?php if ($flash): ?>
    <p class="flash flash-<?php echo $flash['type']; ?>"><?php echo $flash['pesan']; ?></p>
    <?php endif; ?>

    <form id="form-tambah" method="post" action="proses_tambah.php">
        <div>
            <label for="judul">Judul Buku:</label><br>
            <input type="text" id="judul" name="judul" required>
        </div>
        <div>
            <label for="pengarang">Pengarang:</label><br>
            <input type="text" id="pengarang" name="pengarang" required>
        </div>
        <div>
            <label for="tahun">Tahun Terbit:</label><br>
            <input type="number" id="tahun" name="tahun" min="1900" max="2026" required>
        </div>
        <div>
            <label for="isbn">ISBN:</label><br>
            <input type="text" id="isbn" name="isbn">
        </div>
        <div>
            <label for="stok">Stok:</label><br>
            <input type="number" id="stok" name="stok" min="0" required>
        </div>
        <div>
            <label for="kategori">Kategori:</label><br>
            <input type="text" id="kategori" name="kategori">
        </div>
        <div>
            <button type="submit" class="btn btn-detail" style="border:none; padding: 8px 15px; cursor:pointer;">Simpan</button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
