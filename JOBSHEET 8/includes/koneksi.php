<?php
$host = "localhost";
$port = "5432";
$db   = "simpus_mini";
$user = "postgres"; // huruf kecil semua, harus sama persis dengan nama role
$pass = "password_baru_kamu"; // ganti sesuai password yang kamu set di pgAdmin

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
