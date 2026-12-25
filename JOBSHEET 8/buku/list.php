<?php
session_start();
require __DIR__ . '/../includes/koneksi.php';

$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    // Ada kata kunci pencarian -> pakai prepared statement karena
    // nilainya datang dari input pengguna ($_GET).
    $stmt = $pdo->prepare(
        "SELECT * FROM buku WHERE judul ILIKE :keyword ORDER BY id DESC"
    );
    $stmt->execute(['keyword' => '%' . $keyword . '%']);
    $daftarBuku = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Tidak ada kata kunci -> ambil semua, tidak perlu placeholder.
    $daftarBuku = $pdo->query("SELECT * FROM buku ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$pageTitle = "Daftar Buku";
require __DIR__ . '/../includes/header.php';
?>
<h1>Daftar Buku</h1>
<p><a href="tambah.php">+ Tambah Buku</a></p>

<form method="get" action="list.php" style="margin-bottom: 15px;">
    <input type="text" name="q" value="<?php echo htmlspecialchars($keyword); ?>" placeholder="Cari judul...">
    <button type="submit">Cari</button>
    <?php if ($keyword !== ''): ?>
        <a href="list.php">Reset</a>
    <?php endif; ?>
</form>

<?php if ($flash): ?>
<div class="flash flash-<?php echo htmlspecialchars($flash['type']); ?>">
    <?php echo htmlspecialchars($flash['pesan']); ?>
</div>
<?php endif; ?>

<table>
<thead>
<tr>
    <th>Judul</th><th>Pengarang</th><th>Tahun</th><th>ISBN</th><th>Stok</th><th>Kategori</th><th>Ditambahkan</th>
</tr>
</thead>
<tbody>
<?php foreach ($daftarBuku as $buku): ?>
<tr>
    <td><?php echo htmlspecialchars($buku['judul']); ?></td>
    <td><?php echo htmlspecialchars($buku['pengarang']); ?></td>
    <td><?php echo htmlspecialchars($buku['tahun']); ?></td>
    <td><?php echo htmlspecialchars($buku['isbn'] ?? '-'); ?></td>
    <td><?php echo htmlspecialchars($buku['stok']); ?></td>
    <td><?php echo htmlspecialchars($buku['kategori'] ?? '-'); ?></td>
    <td><?php echo isset($buku['tanggal_ditambahkan']) ? date('d/m/Y H:i', strtotime($buku['tanggal_ditambahkan'])) : '-'; ?></td>
</tr>
<?php endforeach; ?>
<?php if (empty($daftarBuku)): ?>
<tr><td colspan="7">Belum ada data buku.</td></tr>
<?php endif; ?>
</tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>

