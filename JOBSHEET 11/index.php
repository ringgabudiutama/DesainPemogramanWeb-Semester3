<?php
$page_title = "Beranda";
include __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/koneksi.php';

$jumlahBuku = $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$jumlahAnggota = $pdo->query("SELECT COUNT(*) FROM anggota")->fetchColumn();
$jumlahPenerbit = $pdo->query("SELECT COUNT(*) FROM penerbit")->fetchColumn();
?>
        <section>
            <h2>Selamat Datang di SIMPUS-Mini</h2>
            <p>Sistem informasi perpustakaan mini — sekarang dengan CRUD penuh
               (Tambah, Tampil, Ubah, Hapus), pagination, dan pencarian sisi server.</p>
            <div class="ringkasan">
                <div class="kartu">
                    <h3>Buku</h3>
                    <p class="angka"><?php echo $jumlahBuku; ?></p>
                    <a href="buku/list.php">Kelola Buku &rarr;</a>
                </div>
                <div class="kartu">
                    <h3>Anggota</h3>
                    <p class="angka"><?php echo $jumlahAnggota; ?></p>
                    <a href="anggota/list.php">Kelola Anggota &rarr;</a>
                </div>
                <div class="kartu">
                    <h3>Penerbit</h3>
                    <p class="angka"><?php echo $jumlahPenerbit; ?></p>
                    <a href="penerbit/list.php">Kelola Penerbit &rarr;</a>
                </div>
            </div>
        </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
