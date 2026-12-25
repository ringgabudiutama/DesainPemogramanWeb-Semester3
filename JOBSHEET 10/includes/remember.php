<?php
// "Ingat Saya": cookie berisi selector:validator. Yang disimpan di DB hanya
// hash SHA-256 dari validator, jadi kebocoran DB tidak langsung memberi
// cookie yang valid. Semua akses DB dibungkus try/catch supaya guard
// auth.php tetap mengalihkan ke Login walau PostgreSQL mati (bab 4 §4.6).
const REMEMBER_COOKIE = 'remember_me';
const REMEMBER_HARI = 30;

function rememberSetCookie(string $nilai, int $kedaluwarsa): void
{
    setcookie(REMEMBER_COOKIE, $nilai, [
        'expires'  => $kedaluwarsa,
        'path'     => '/',
        'httponly' => true,      // tidak terbaca JavaScript
        'samesite' => 'Lax',
    ]);
}

function rememberBuatToken(PDO $pdo, int $userId): void
{
    $selector  = bin2hex(random_bytes(9));
    $validator = bin2hex(random_bytes(32));
    $exp = time() + REMEMBER_HARI * 86400;

    $pdo->prepare("DELETE FROM remember_tokens WHERE expires_at < NOW()")->execute();
    $pdo->prepare("INSERT INTO remember_tokens (user_id, selector, token_hash, expires_at)
                   VALUES (:u, :s, :h, to_timestamp(:e))")
        ->execute(['u' => $userId, 's' => $selector, 'h' => hash('sha256', $validator), 'e' => $exp]);

    rememberSetCookie($selector . ':' . $validator, $exp);
}

function rememberHapusToken(): void
{
    if (isset($_COOKIE[REMEMBER_COOKIE])) {
        $selector = explode(':', $_COOKIE[REMEMBER_COOKIE])[0];
        try {
            if (!defined('KONEKSI_LUNAK')) define('KONEKSI_LUNAK', true);
            require __DIR__ . '/koneksi.php';
            $pdo->prepare("DELETE FROM remember_tokens WHERE selector = :s")->execute(['s' => $selector]);
        } catch (Throwable $e) {
            // DB mati: cookie tetap dihapus di bawah
        }
    }
    rememberSetCookie('', time() - 3600);
    unset($_COOKIE[REMEMBER_COOKIE]);
}

// Dipanggil kalau belum ada $_SESSION['user_id'] tapi cookie ada.
function cobaLoginDariCookie(): void
{
    if (isset($_SESSION['user_id']) || empty($_COOKIE[REMEMBER_COOKIE])) {
        return;
    }
    $bagian = explode(':', $_COOKIE[REMEMBER_COOKIE]);
    if (count($bagian) !== 2) {
        return;
    }
    [$selector, $validator] = $bagian;

    try {
        if (!defined('KONEKSI_LUNAK')) define('KONEKSI_LUNAK', true);
        require __DIR__ . '/koneksi.php';

        $stmt = $pdo->prepare("SELECT t.token_hash, u.id, u.nama, u.role
                               FROM remember_tokens t JOIN users u ON u.id = t.user_id
                               WHERE t.selector = :s AND t.expires_at > NOW()");
        $stmt->execute(['s' => $selector]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && hash_equals($row['token_hash'], hash('sha256', $validator))) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['role'] = $row['role'];
        } else {
            rememberSetCookie('', time() - 3600); // cookie tidak valid: buang
        }
    } catch (Throwable $e) {
        // DB tidak tersedia: anggap belum login, guard akan redirect ke Login
    }
}
