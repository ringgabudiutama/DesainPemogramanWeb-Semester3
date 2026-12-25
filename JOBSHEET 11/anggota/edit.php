<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Edit Anggota";
include __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/koneksi.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? null;
unset($_SESSION['errors'], $_SESSION['old']);

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: list.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM anggota WHERE id = :id");
$stmt->execute(['id' => $id]);
$anggota = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$anggota) {
    header('Location: list.php');
    exit;
}

if ($old) {
    $anggota = array_merge($anggota, $old);
}
?>
        <section>
            <h2>Edit Anggota</h2>

            <?php if ($flash): ?>
            <div class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></div>
            <?php endif; ?>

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
                <input type="hidden" name="id" value="<?php echo (int) $anggota['id']; ?>">
                <p>
                    <label for="nama">Nama Lengkap</label><br>
                    <input type="text" id="nama" name="nama" value="<?php echo e($anggota['nama']); ?>" required>
                </p>
                <p>
                    <label for="email">Email</label><br>
                    <input type="email" id="email" name="email" value="<?php echo e($anggota['email']); ?>" required>
                </p>
                <p>
                    <label for="telepon">Telepon</label><br>
                    <input type="text" id="telepon" name="telepon" value="<?php echo e($anggota['telepon']); ?>" required>
                </p>
                <p>
                    <label for="jenis_kelamin">Jenis Kelamin</label><br>
                    <select id="jenis_kelamin" name="jenis_kelamin">
                        <?php foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $value => $label): ?>
                        <option value="<?php echo e($value); ?>" <?php echo $anggota['jenis_kelamin'] === $value ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>
                <p>
                    <label for="alamat">Alamat</label><br>
                    <textarea id="alamat" name="alamat" rows="3" required><?php echo e($anggota['alamat']); ?></textarea>
                </p>
                <p>
                    <button type="submit">Simpan Perubahan</button>
                    <a href="list.php" class="btn-batal">Batal</a>
                </p>
            </form>
        </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
