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
$page_title = "Login";
include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
        <section>
            <h2>Login Petugas</h2>

            <?php if ($flash): ?>
            <div class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></div>
            <?php endif; ?>

            <form method="post" action="proses_login.php">
                <?php echo csrf_field(); ?>
                <p>
                    <label for="username">Username</label><br>
                    <input type="text" id="username" name="username" required>
                </p>
                <p>
                    <label for="password">Password</label><br>
                    <input type="password" id="password" name="password" required>
                </p>
                <p>
                    <label><input type="checkbox" name="ingat" value="1"> Ingat saya (30 hari)</label>
                </p>
                <p>
                    <button type="submit">Login</button>
                </p>
                <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
            </form>
        </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
