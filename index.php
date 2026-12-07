<?php
// index.php = pintu depan. Tugasnya: cek login, lalu menghubungkan ke halaman lain.
require_once "auth/auth.php";
include "config/koneksi.php";

function hitung($conn, $tabel) {
    $r = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $tabel");
    return mysqli_fetch_assoc($r)['total'];
}

$judul = "Dashboard";
include "layout/header.php";
?>

<h2>Dashboard</h2>

<table>
    <tr><th>Menu</th><th>Jumlah Data</th><th>Aksi</th></tr>
    <tr>
        <td>Kategori</td>
        <td><?php echo hitung($conn, 'kategori'); ?></td>
        <td><a href="kategori.php">Kelola</a></td>
    </tr>
    <tr>
        <td>Produk</td>
        <td><?php echo hitung($conn, 'produk'); ?></td>
        <td><a href="produk.php">Kelola</a></td>
    </tr>
    <tr>
        <td>Jenis Pelanggan</td>
        <td><?php echo hitung($conn, 'jenis_pelanggan'); ?></td>
        <td><a href="jenis_pelanggan.php">Kelola</a></td>
    </tr>
    <tr>
        <td>Pelanggan</td>
        <td><?php echo hitung($conn, 'pelanggan'); ?></td>
        <td><a href="pelanggan.php">Kelola</a></td>
    </tr>
</table>

<?php include "layout/footer.php"; ?>