<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/koneksi.php';
require __DIR__ . '/../includes/remember.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

csrf_verify();

// Latihan 6.4 no.3: pembatasan percobaan gagal per username (disimpan di $_SESSION)
const MAKS_GAGAL = 5;       // setelah 5x gagal berturut-turut...
const DURASI_KUNCI = 60;    // ...login untuk username itu dikunci 60 detik
const MULAI_PERINGATAN = 3; // peringatan sisa percobaan mulai setelah gagal ke-3

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$kunci = strtolower($username);

$gagal = $_SESSION['gagal_login'][$kunci] ?? ['jumlah' => 0, 'kunci_sampai' => 0];

if ($gagal['kunci_sampai'] > time()) {
    $sisa = $gagal['kunci_sampai'] - time();
    $_SESSION['flash'] = ['type' => 'error', 'pesan' => "Terlalu banyak percobaan gagal. Coba lagi dalam {$sisa} detik."];
    header('Location: login.php');
    exit;
}
if ($gagal['kunci_sampai'] && $gagal['kunci_sampai'] <= time()) {
    $gagal = ['jumlah' => 0, 'kunci_sampai' => 0]; // masa kunci selesai, reset
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
$stmt->execute(['username' => $username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    unset($_SESSION['gagal_login'][$kunci]);
    session_regenerate_id(true); // cegah session fixation
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];

    // Latihan 6.4 no.2: "Ingat Saya"
    if (!empty($_POST['ingat'])) {
        try {
            rememberBuatToken($pdo, (int) $user['id']);
        } catch (Throwable $e) {
            // tabel remember_tokens belum dibuat? login tetap berhasil, tanpa "ingat"
        }
    }
    header('Location: ../index.php');
    exit;
}

// Gagal: hitung (username yang tidak ada ikut dihitung supaya perilakunya sama)
$gagal['jumlah']++;
$pesan = 'Username atau password salah.';
if ($gagal['jumlah'] >= MAKS_GAGAL) {
    $gagal['kunci_sampai'] = time() + DURASI_KUNCI;
    $pesan = 'Terlalu banyak percobaan gagal. Login dikunci ' . DURASI_KUNCI . ' detik.';
} elseif ($gagal['jumlah'] >= MULAI_PERINGATAN) {
    $pesan .= ' Peringatan: sisa ' . (MAKS_GAGAL - $gagal['jumlah']) . ' percobaan sebelum dikunci.';
}
$_SESSION['gagal_login'][$kunci] = $gagal;

$_SESSION['flash'] = ['type' => 'error', 'pesan' => $pesan];
header('Location: login.php');
exit;
