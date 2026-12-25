<?php
require __DIR__ . '/includes/koneksi.php';
echo "Database yang dipakai aplikasi: <b>$db</b><br><br>";

$perintah = [
  "ALTER TABLE anggota ADD COLUMN IF NOT EXISTS email VARCHAR(150) NOT NULL DEFAULT ''",
  "ALTER TABLE anggota ADD COLUMN IF NOT EXISTS telepon VARCHAR(20) NOT NULL DEFAULT ''",
  "ALTER TABLE anggota ADD COLUMN IF NOT EXISTS jenis_kelamin CHAR(1) NOT NULL DEFAULT 'L'",
  "CREATE TABLE IF NOT EXISTS users (id SERIAL PRIMARY KEY, nama VARCHAR(255) NOT NULL, username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, role VARCHAR(20) NOT NULL DEFAULT 'petugas')",
  "CREATE TABLE IF NOT EXISTS remember_tokens (id SERIAL PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE, selector VARCHAR(32) NOT NULL UNIQUE, token_hash VARCHAR(64) NOT NULL, expires_at TIMESTAMP NOT NULL)",
];
foreach ($perintah as $q) {
    try { $pdo->exec($q); echo "OK: " . substr($q, 0, 60) . "...<br>"; }
    catch (Throwable $e) { echo "GAGAL: " . $e->getMessage() . "<br>"; }
}

// Kolom lama yang NOT NULL (mis. no_anggota) dilonggarkan supaya form tambah tidak gagal
$aman = ['id','nama','email','telepon','jenis_kelamin','alamat'];
$kolom = $pdo->query("SELECT column_name FROM information_schema.columns WHERE table_name='anggota' AND is_nullable='NO'")->fetchAll(PDO::FETCH_COLUMN);
foreach ($kolom as $k) {
    if (!in_array($k, $aman)) { $pdo->exec("ALTER TABLE anggota ALTER COLUMN \"$k\" DROP NOT NULL"); echo "Dilonggarkan: $k<br>"; }
}

echo "<br>Kolom anggota sekarang: " . implode(', ', $pdo->query("SELECT column_name FROM information_schema.columns WHERE table_name='anggota'")->fetchAll(PDO::FETCH_COLUMN));