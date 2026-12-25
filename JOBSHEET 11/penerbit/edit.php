<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Edit Penerbit";
include __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/koneksi.php';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? null;
unset($_SESSION['errors'], $_SESSION['old']);

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: list.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM penerbit WHERE id = :id");
$stmt->execute(['id' => $id]);
$penerbit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$penerbit) {
    header('Location: list.php');
    exit;
}

if ($old) {
    $penerbit = array_merge($penerbit, $old);
}
?>
        <section>
            <h2>Edit Penerbit</h2>

            <?php if ($errors): ?>
            <div class="flash flash-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                    <li><?php echo e($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form id="form-tambah" class="form-edit" method="post" action="proses_edit.php">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="id" value="<?php echo (int) $penerbit['id']; ?>">
                <p>
                    <label for="nama">Nama Penerbit</label><br>
                    <input type="text" id="nama" name="nama" value="<?php echo e($penerbit['nama']); ?>" required>
                </p>
                <p>
                    <label for="kota">Kota</label><br>
                    <input type="text" id="kota" name="kota" value="<?php echo e($penerbit['kota']); ?>" required>
                </p>
                <p>
                    <label for="telepon">Telepon</label><br>
                    <input type="text" id="telepon" name="telepon" value="<?php echo e($penerbit['telepon']); ?>" required>
                </p>
                <p>
                    <label for="email">Email</label><br>
                    <input type="email" id="email" name="email" value="<?php echo e($penerbit['email']); ?>" required>
                </p>
                <p>
                    <button type="submit">Simpan Perubahan</button>
                    <a href="list.php" class="btn-batal">Batal</a>
                </p>
            </form>
        </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
