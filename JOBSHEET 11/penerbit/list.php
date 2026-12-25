<?php
require __DIR__ . '/../includes/auth.php';
// Latihan 4: entitas baru "penerbit" — pola CRUD 4 file yang sama dengan buku/ & anggota/
$page_title = "Daftar Penerbit";
include __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/koneksi.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$perPage = 5;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;
$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    $pola = '%' . $keyword . '%';
    $hitung = $pdo->prepare("SELECT COUNT(*) FROM penerbit WHERE nama ILIKE :kw1 OR kota ILIKE :kw2");
    $hitung->execute(['kw1' => $pola, 'kw2' => $pola]);
    $totalRows = $hitung->fetchColumn();

    $stmt = $pdo->prepare("SELECT * FROM penerbit WHERE (nama ILIKE :kw1 OR kota ILIKE :kw2) ORDER BY id DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue('kw1', $pola);
    $stmt->bindValue('kw2', $pola);
} else {
    $totalRows = $pdo->query("SELECT COUNT(*) FROM penerbit")->fetchColumn();
    $stmt = $pdo->prepare("SELECT * FROM penerbit ORDER BY id DESC LIMIT :limit OFFSET :offset");
}
$stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$daftarPenerbit = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalPages = max(1, (int) ceil($totalRows / $perPage));
?>
        <section>
            <h2>Daftar Penerbit</h2>

            <?php if ($flash): ?>
            <div class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></div>
            <?php endif; ?>

            <p><a href="tambah.php" class="btn-tambah">+ Tambah Penerbit</a></p>

            <div class="search-box">
                <form method="get" action="list.php">
                    <span>
                        <label for="search-input">Cari Nama / Kota</label><br>
                        <input type="text" id="search-input" name="q" value="<?php echo e($keyword); ?>" placeholder="Ketik nama atau kota...">
                    </span>
                    <button type="submit">Cari</button>
                </form>
            </div>

            <p class="info-hasil">
                Total: <?php echo $totalRows; ?> penerbit<?php echo e($keyword !== '' ? ' (hasil pencarian "' . $keyword . '")' : ''); ?>
                — halaman <?php echo $page; ?> dari <?php echo $totalPages; ?>
            </p>

            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kota</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daftarPenerbit) === 0): ?>
                    <tr>
                        <td colspan="5" class="kosong">Belum ada data penerbit.</td>
                    </tr>
                    <?php endif; ?>
                    <?php foreach ($daftarPenerbit as $penerbit): ?>
                    <tr>
                        <td data-label="Nama"><?php echo e($penerbit['nama']); ?></td>
                        <td data-label="Kota"><?php echo e($penerbit['kota']); ?></td>
                        <td data-label="Telepon"><?php echo e($penerbit['telepon']); ?></td>
                        <td data-label="Email"><?php echo e($penerbit['email']); ?></td>
                        <td data-label="Aksi">
                            <a href="edit.php?id=<?php echo (int) $penerbit['id']; ?>" class="btn-edit">Edit</a>
                            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                            <form class="form-hapus" method="post" action="hapus.php">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" value="<?php echo (int) $penerbit['id']; ?>">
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
