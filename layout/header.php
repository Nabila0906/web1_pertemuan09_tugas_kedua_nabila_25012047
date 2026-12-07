<?php
// Dipakai bersama oleh semua halaman. Set $judul sebelum include file ini.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($judul ?? 'Aplikasi'); ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f2f2f2; }
        h2 { color: #333; }
        nav a { margin-right: 10px; color: #1a56db; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; background: white; margin: 20px 0; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #4CAF50; color: white; }
        input, select { padding: 8px; margin: 5px 0; }
        button { padding: 8px 15px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        .pesan { background: #e8f5e9; padding: 10px; border-left: 4px solid #4CAF50; }
        .hapus { color: red; }
    </style>
</head>
<body>
<nav>
    <a href="index.php">Dashboard</a> |
    <a href="kategori.php">Kategori</a> |
    <a href="produk.php">Produk</a> |
    <a href="jenis_pelanggan.php">Jenis Pelanggan</a> |
    <a href="pelanggan.php">Pelanggan</a> |
    <a href="auth/logout.php">Logout</a>
</nav>
<hr>