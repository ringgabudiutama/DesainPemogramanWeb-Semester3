<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Daftar Anggota";
include __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/koneksi.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ===== Pagination & pencarian sisi server =====
$perPage = 5;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;
$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    // Latihan 3 (diterapkan juga di anggota): cari di nama ATAU email
    $pola = '%' . $keyword . '%';
    $hitung = $pdo->prepare("SELECT COUNT(*) FROM anggota WHERE nama ILIKE :kw1 OR email ILIKE :kw2");
    $hitung->execute(['kw1' => $pola, 'kw2' => $pola]);
    $totalRows = $hitung->fetchColumn();

    $stmt = $pdo->prepare("SELECT * FROM anggota WHERE (nama ILIKE :kw1 OR email ILIKE :kw2) ORDER BY id DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue('kw1', $pola);
    $stmt->bindValue('kw2', $pola);
} else {
    $totalRows = $pdo->query("SELECT COUNT(*) FROM anggota")->fetchColumn();
    $stmt = $pdo->prepare("SELECT * FROM anggota ORDER BY id DESC LIMIT :limit OFFSET :offset");
}
$stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$daftarAnggota = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalPages = max(1, (int) ceil($totalRows / $perPage));

$labelJK = ['L' => 'Laki-laki', 'P' => 'Perempuan'];
?>
        <section>
            <h2>Daftar Anggota</h2>

            <?php if ($flash): ?>
            <div class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></div>
            <?php endif; ?>

            <p><a href="tambah.php" class="btn-tambah">+ Tambah Anggota</a></p>

            <div class="search-box">
                <form method="get" action="list.php">
                    <span>
                        <label for="search-input">Cari Nama / Email</label><br>
                        <!-- Catatan: $keyword sengaja belum di-escape (diperbaiki di Jobsheet 11) -->
                        <input type="text" id="search-input" name="q" value="<?php echo e($keyword); ?>" placeholder="Ketik nama atau email...">
                    </span>
                    <button type="submit">Cari</button>
                </form>
            </div>

            <p class="info-hasil">
                Total: <?php echo $totalRows; ?> anggota<?php echo e($keyword !== '' ? ' (hasil pencarian "' . $keyword . '")' : ''); ?>
                — halaman <?php echo $page; ?> dari <?php echo $totalPages; ?>
            </p>

            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daftarAnggota) === 0): ?>
                    <tr>
                        <td colspan="6" class="kosong">Belum ada data anggota.</td>
                    </tr>
                    <?php endif; ?>
                    <?php foreach ($daftarAnggota as $anggota): ?>
                    <tr>
                        <td data-label="Nama"><?php echo e($anggota['nama']); ?></td>
                        <td data-label="Email"><?php echo e($anggota['email']); ?></td>
                        <td data-label="Telepon"><?php echo e($anggota['telepon']); ?></td>
                        <td data-label="Jenis Kelamin"><?php echo e($labelJK[$anggota['jenis_kelamin']] ?? $anggota['jenis_kelamin']); ?></td>
                        <td data-label="Alamat"><?php echo e($anggota['alamat']); ?></td>
                        <td data-label="Aksi">
                            <a href="edit.php?id=<?php echo (int) $anggota['id']; ?>" class="btn-edit">Edit</a>
                            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                            <form class="form-hapus" method="post" action="hapus.php">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" value="<?php echo (int) $anggota['id']; ?>">
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <nav class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="list.php?page=<?php echo $i; ?><?php echo e($keyword !== '' ? '&q=' . urlencode($keyword) : ''); ?>"
                   class="<?php echo $i === $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </nav>
        </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
