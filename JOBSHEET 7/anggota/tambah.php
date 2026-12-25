<?php
$page_title = "Tambah Anggota";
include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<section>
    <h2>Tambah Anggota</h2>

    <?php if ($flash): ?>
    <p class="flash flash-<?php echo $flash['type']; ?>"><?php echo $flash['pesan']; ?></p>
    <?php endif; ?>

    <form id="form-tambah" method="post" action="proses_tambah.php">
        <div>
            <label for="no_anggota">No Anggota:</label><br>
            <input type="text" id="no_anggota" name="no_anggota" placeholder="contoh: A005" required>
        </div>
        <div>
            <label for="nama">Nama Anggota:</label><br>
            <input type="text" id="nama" name="nama" required>
        </div>
        <div>
            <label for="alamat">Alamat:</label><br>
            <input type="text" id="alamat" name="alamat" required>
        </div>
        <div>
            <label for="no_hp">No HP:</label><br>
            <input type="text" id="no_hp" name="no_hp" required>
        </div>
        <div>
            <button type="submit" class="btn btn-detail" style="border:none; padding: 8px 15px; cursor:pointer;">Simpan</button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
