<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    require_once __DIR__ . '/../includes/remember.php';
    cobaLoginDariCookie();
}
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
$page_title = "Registrasi Petugas";
include __DIR__ . '/../includes/header.php';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);
?>
        <section>
            <h2>Registrasi Petugas</h2>

            <?php if ($flash): ?>
            <div class="flash flash-<?php echo $flash['type']; ?>"><?php echo htmlspecialchars($flash['pesan']); ?></div>
            <?php endif; ?>
            <?php if ($errors): ?>
            <div class="flash flash-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="post" action="proses_register.php">
                <p>
                    <label for="nama">Nama Lengkap</label><br>
                    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($old['nama'] ?? ''); ?>" required>
                </p>
                <p>
                    <label for="username">Username</label><br>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>" required>
                </p>
                <p>
                    <label for="password">Password (min. 6 karakter)</label><br>
                    <input type="password" id="password" name="password" minlength="6" required>
                </p>
                <p>
                    <button type="submit">Daftar</button>
                    <a href="login.php" class="btn-batal">Sudah punya akun? Login</a>
                </p>
            </form>
        </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
