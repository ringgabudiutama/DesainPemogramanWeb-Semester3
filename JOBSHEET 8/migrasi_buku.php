<?php
// Skrip migrasi: membaca data/buku.json (format lama jobsheet-06)
// lalu memasukkan semua isinya ke tabel buku lewat INSERT.
// Jalankan sekali saja lewat browser atau CLI: php migrasi_buku.php
// Menjalankannya dua kali akan menduplikasi data (skrip ini tidak
// mengecek data yang sudah ada) - itu risiko yang disengaja untuk
// dipelajari, bukan bug.

require __DIR__ . '/includes/koneksi.php';

$jsonPath = __DIR__ . '/data/buku.json';

if (!file_exists($jsonPath)) {
    die("File data/buku.json tidak ditemukan di: $jsonPath\n");
}

$json = file_get_contents($jsonPath);
$daftarBukuLama = json_decode($json, true);

if ($daftarBukuLama === null) {
    die("Gagal membaca JSON: " . json_last_error_msg() . "\n");
}

$stmt = $pdo->prepare(
    "INSERT INTO buku (judul, pengarang, tahun, isbn, stok, kategori)
     VALUES (:judul, :pengarang, :tahun, :isbn, :stok, :kategori)
     RETURNING id"
);

$jumlahBerhasil = 0;

foreach ($daftarBukuLama as $buku) {
    $stmt->execute([
        'judul' => $buku['judul'] ?? '',
        'pengarang' => $buku['pengarang'] ?? '',
        'tahun' => (int) ($buku['tahun'] ?? 0),
        'isbn' => $buku['isbn'] ?? '',
        'stok' => (int) ($buku['stok'] ?? 0),
        'kategori' => $buku['kategori'] ?? '',
    ]);
    $jumlahBerhasil++;
    echo "Berhasil migrasi: " . htmlspecialchars($buku['judul']) . "\n";
}

echo "\nSelesai. Total $jumlahBerhasil buku berhasil dipindahkan ke database.\n";
