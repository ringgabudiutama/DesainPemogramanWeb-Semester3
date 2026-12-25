<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?php echo $pageTitle ?? 'SIMPUS-Mini'; ?></title>
<style>
    body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; color: #222; }
    nav { margin-bottom: 25px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
    nav a { margin-right: 15px; text-decoration: none; color: #2563eb; font-weight: bold; }
    .cards { display: flex; gap: 15px; }
    .card { background: #f1f5f9; border-radius: 8px; padding: 20px 30px; text-align: center; }
    .card h2 { margin: 0; font-size: 2rem; color: #2563eb; }
    table { border-collapse: collapse; width: 100%; margin-top: 15px; }
    th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; }
    th { background: #f8fafc; }
    form label { display: block; margin-bottom: 12px; }
    input[type=text], input[type=number] { padding: 6px; width: 100%; max-width: 300px; box-sizing: border-box; }
    button { padding: 8px 18px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
    .flash { padding: 10px 15px; border-radius: 6px; margin-bottom: 15px; }
    .flash-success { background: #dcfce7; color: #166534; }
    .flash-error { background: #fee2e2; color: #991b1b; }
</style>
</head>
<body>
<nav>
    <a href="/index.php">Beranda</a>
    <a href="/buku/list.php">Daftar Buku</a>
    <a href="/anggota/list.php">Daftar Anggota</a>
</nav>
