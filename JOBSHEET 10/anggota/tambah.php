<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Tambah Anggota";
include __DIR__ . '/../includes/header.php';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>
        <section>
            <h2>Tambah Anggota</h2>

            <?php if ($errors): ?>
            <div class="flash flash-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                    <li><?php echo $err; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form id="form-tambah" method="post" action="proses_tambah.php">
                <p>
                    <label for="nama">Nama Lengkap</label><br>
                    <input type="text" id="nama" name="nama" value="<?php echo $old['nama'] ?? ''; ?>" required>
                </p>
                <p>
                    <label for="email">Email</label><br>
                    <input type="email" id="email" name="email" value="<?php echo $old['email'] ?? ''; ?>" required>
                </p>
                <p>
                    <label for="telepon">Telepon</label><br>
                    <input type="text" id="telepon" name="telepon" value="<?php echo $old['telepon'] ?? ''; ?>" required>
                </p>
                <p>
                    <label for="jenis_kelamin">Jenis Kelamin</label><br>
                    <select id="jenis_kelamin" name="jenis_kelamin">
                        <?php foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $value => $label): ?>
                        <option value="<?php echo $value; ?>" <?php echo ($old['jenis_kelamin'] ?? '') === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>
                <p>
                    <label for="alamat">Alamat</label><br>
                    <textarea id="alamat" name="alamat" rows="3" required><?php echo $old['alamat'] ?? ''; ?></textarea>
                </p>
                <p>
                    <button type="submit">Simpan</button>
                    <a href="list.php" class="btn-batal">Batal</a>
                </p>
            </form>
        </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
