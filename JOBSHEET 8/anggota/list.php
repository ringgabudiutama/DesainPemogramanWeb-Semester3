<?php
session_start();
require __DIR__ . '/../includes/koneksi.php';

$daftarAnggota = $pdo->query("SELECT * FROM anggota ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$pageTitle = "Daftar Anggota";
require __DIR__ . '/../includes/header.php';
?>
<h1>Daftar Anggota</h1>
<p><a href="tambah.php">+ Tambah Anggota</a></p>

<?php if ($flash): ?>
<div class="flash flash-<?php echo htmlspecialchars($flash['type']); ?>">
    <?php echo htmlspecialchars($flash['pesan']); ?>
</div>
<?php endif; ?>

<table>
<thead>
<tr>
    <th>Nama</th><th>No. Anggota</th><th>Alamat</th><th>No. HP</th>
</tr>
</thead>
<tbody>
<?php foreach ($daftarAnggota as $anggota): ?>
<tr>
    <td><?php echo htmlspecialchars($anggota['nama']); ?></td>
    <td><?php echo htmlspecialchars($anggota['no_anggota']); ?></td>
    <td><?php echo htmlspecialchars($anggota['alamat'] ?? '-'); ?></td>
    <td><?php echo htmlspecialchars($anggota['no_hp'] ?? '-'); ?></td>
</tr>
<?php endforeach; ?>
<?php if (empty($daftarAnggota)): ?>
<tr><td colspan="4">Belum ada data anggota.</td></tr>
<?php endif; ?>
</tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>
