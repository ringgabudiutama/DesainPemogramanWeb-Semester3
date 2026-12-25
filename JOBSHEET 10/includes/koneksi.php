<?php
// Koneksi ke PostgreSQL lewat PDO (sama seperti jobsheet-08).
// Sesuaikan user/password dengan PostgreSQL di komputermu.
$host = 'localhost';
$port = '5432';
$db   = 'simpus_mini';
$user = 'postgres';
$pass = 'Ringga27';

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    if (defined('KONEKSI_LUNAK')) {
        throw $e; // dipakai remember.php agar guard tidak mati saat DB down
    }
    die('Koneksi database gagal: ' . $e->getMessage());
}
