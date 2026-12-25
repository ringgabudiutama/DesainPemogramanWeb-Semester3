<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/koneksi.php';
csrf_verify();

// Hanya menerima POST — sama seperti buku/hapus.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

$id = $_POST['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM penerbit WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Penerbit berhasil dihapus.'];
}

header('Location: list.php');
exit;
