<?php
require_once "auth/auth.php";
include "config/koneksi.php";

// HAPUS DATA PELANGGAN
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $hapus = mysqli_prepare($conn,
        "DELETE FROM pelanggan WHERE id_pelanggan = ?"
    );

    mysqli_stmt_bind_param($hapus, "i", $id);

    if (mysqli_stmt_execute($hapus)) {
        header("Location: pelanggan.php");
        exit;
    } else {
        $pesan = "Data tidak bisa dihapus.";
    }
}

// AMBIL DATA PELANGGAN
$query = mysqli_query($conn, "
    SELECT pelanggan.*, jenis_pelanggan.jenis
    FROM pelanggan
    LEFT JOIN jenis_pelanggan
    ON pelanggan.id_jenis = jenis_pelanggan.id_jenis
");
?>

<?php
$judul = "Data Pelanggan";
include "layout/header.php";
?>
    <h2>Data Pelanggan</h2>

    <?php if (isset($pesan)) { ?>
        <p><?php echo $pesan; ?></p>
    <?php } ?>

    <a href="form_pelanggan.php">+ Tambah Pelanggan</a>
    |
   

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Jenis Pelanggan</th>
            <th>Alamat</th>
            <th>No Handphone</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['nama_pelanggan']); ?></td>
            <td><?php echo htmlspecialchars($data['jenis']); ?></td>
            <td><?php echo htmlspecialchars($data['alamat']); ?></td>
            <td><?php echo htmlspecialchars($data['no_handphone']); ?></td>
            <td>
                <a href="form_pelanggan.php?id=<?php echo $data['id_pelanggan']; ?>">Edit</a>
                |
                <a href="pelanggan.php?hapus=<?php echo $data['id_pelanggan']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>

    </table>

<?php include "layout/footer.php"; ?>