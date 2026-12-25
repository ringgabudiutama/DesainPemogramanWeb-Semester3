<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Tambah Penerbit";
include __DIR__ . '/../includes/header.php';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>
        <section>
            <h2>Tambah Penerbit</h2>

            <?php if ($errors): ?>
            <div class="flash flash-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                    <li><?php echo e($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form id="form-tambah" method="post" action="proses_tambah.php">
                <?php echo csrf_field(); ?>
                <p>
                    <label for="nama">Nama Penerbit</label><br>
                    <input type="text" id="nama" name="nama" value="<?php echo e($old['nama'] ?? ''); ?>" required>
                </p>
                <p>
                    <label for="kota">Kota</label><br>
                    <input type="text" id="kota" name="kota" value="<?php echo e($old['kota'] ?? ''); ?>" required>
                </p>
                <p>
                    <label for="telepon">Telepon</label><br>
                    <input type="text" id="telepon" name="telepon" value="<?php echo e($old['telepon'] ?? ''); ?>" required>
                </p>
                <p>
                    <label for="email">Email</label><br>
                    <input type="email" id="email" name="email" value="<?php echo e($old['email'] ?? ''); ?>" required>
                </p>
                <p>
                    <button type="submit">Simpan</button>
                    <a href="list.php" class="btn-batal">Batal</a>
                </p>
            </form>
        </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
