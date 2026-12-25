<?php
$page_title = "Daftar Buku";
include __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/koneksi.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ===== Pagination & pencarian sisi server =====
// Latihan 2: diubah dari 5 menjadi 10 baris per halaman
$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;
$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    // Latihan 3: pencarian di judul ATAU pengarang (pakai OR).
    // Placeholder dibuat dua (:kw1, :kw2) karena PDO tidak menjamin
    // placeholder bernama yang sama boleh dipakai dua kali.
    $pola = '%' . $keyword . '%';
    $hitung = $pdo->prepare("SELECT COUNT(*) FROM buku WHERE judul ILIKE :kw1 OR pengarang ILIKE :kw2");
    $hitung->execute(['kw1' => $pola, 'kw2' => $pola]);
    $totalRows = $hitung->fetchColumn();

    $stmt = $pdo->prepare("SELECT * FROM buku WHERE (judul ILIKE :kw1 OR pengarang ILIKE :kw2) ORDER BY id DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue('kw1', $pola);
    $stmt->bindValue('kw2', $pola);
} else {
    $totalRows = $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
    $stmt = $pdo->prepare("SELECT * FROM buku ORDER BY id DESC LIMIT :limit OFFSET :offset");
}
$stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$daftarBuku = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalPages = max(1, (int) ceil($totalRows / $perPage));

$labelKategori = ['fiksi' => 'Fiksi', 'non-fiksi' => 'Non-Fiksi', 'referensi' => 'Referensi'];
?>
        <section>
            <h2>Daftar Buku</h2>

            <?php if ($flash): ?>
            <div class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></div>
            <?php endif; ?>

            <p><a href="tambah.php" class="btn-tambah">+ Tambah Buku</a></p>

            <div class="search-box">
                <form method="get" action="list.php">
                    <span>
                        <label for="search-input">Cari Judul / Pengarang</label><br>
                        <!-- Catatan: $keyword sengaja belum di-escape (diperbaiki di Jobsheet 11) -->
                        <input type="text" id="search-input" name="q" value="<?php echo e($keyword); ?>" placeholder="Ketik judul atau pengarang...">
                    </span>
                    <button type="submit">Cari</button>
                </form>
            </div>

            <p class="info-hasil">
                Total: <?php echo $totalRows; ?> buku<?php echo e($keyword !== '' ? ' (hasil pencarian "' . $keyword . '")' : ''); ?>
                — halaman <?php echo $page; ?> dari <?php echo $totalPages; ?>
            </p>

            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Tahun</th>
                        <th>ISBN</th>
                        <th>Stok</th>
                        <th>Kategori</th>
                        <?php if ($sudahLogin): ?><th>Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daftarBuku) === 0): ?>
                    <tr>
                        <td colspan="7" class="kosong">Belum ada data buku.</td>
                    </tr>
                    <?php endif; ?>
                    <?php foreach ($daftarBuku as $buku): ?>
                    <tr>
                        <td data-label="Judul"><?php echo e($buku['judul']); ?></td>
                        <td data-label="Pengarang"><?php echo e($buku['pengarang']); ?></td>
                        <td data-label="Tahun"><?php echo e($buku['tahun']); ?></td>
                        <td data-label="ISBN"><?php echo e($buku['isbn']); ?></td>
                        <td data-label="Stok"><?php echo e($buku['stok']); ?></td>
                        <td data-label="Kategori"><?php echo e($labelKategori[$buku['kategori']] ?? $buku['kategori']); ?></td>
                        <?php if ($sudahLogin): ?>
                        <td data-label="Aksi">
                            <a href="edit.php?id=<?php echo (int) $buku['id']; ?>" class="btn-edit">Edit</a>
                            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                            <form class="form-hapus" method="post" action="hapus.php">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" value="<?php echo (int) $buku['id']; ?>">
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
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
