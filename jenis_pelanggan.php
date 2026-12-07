<?php
require_once "auth/auth.php";
include "config/koneksi.php";

$pesan = "";

// SIMPAN (tambah / edit)
if (isset($_POST['simpan'])) {
    $id    = $_POST['id_jenis'];
    $jenis = $_POST['jenis'];

    if ($id === "") {
        $stmt = mysqli_prepare($conn, "INSERT INTO jenis_pelanggan (jenis) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $jenis);
        mysqli_stmt_execute($stmt);
        $pesan = "Jenis pelanggan berhasil ditambahkan";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE jenis_pelanggan SET jenis = ? WHERE id_jenis = ?");
        mysqli_stmt_bind_param($stmt, "si", $jenis, $id);
        mysqli_stmt_execute($stmt);
        $pesan = "Jenis pelanggan berhasil diubah";
    }
}

// HAPUS
if (isset($_GET['hapus'])) {
    try {
        $stmt = mysqli_prepare($conn, "DELETE FROM jenis_pelanggan WHERE id_jenis = ?");
        mysqli_stmt_bind_param($stmt, "i", $_GET['hapus']);
        mysqli_stmt_execute($stmt);
        $pesan = "Jenis pelanggan berhasil dihapus";
    } catch (mysqli_sql_exception $e) {
        $pesan = "Jenis pelanggan masih digunakan oleh pelanggan";
    }
}

// DATA UNTUK FORM EDIT
$edit = ['id_jenis' => '', 'jenis' => ''];
if (isset($_GET['edit'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM jenis_pelanggan WHERE id_jenis = ?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['edit']);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: $edit;
}

// DATA UNTUK TABEL
$data = mysqli_query($conn, "SELECT * FROM jenis_pelanggan");

$judul = "Data Jenis Pelanggan";
include "layout/header.php";
?>

<h2>Data Jenis Pelanggan</h2>

<?php if ($pesan) { ?><p class="pesan"><?php echo $pesan; ?></p><?php } ?>

<form method="POST">
    <input type="hidden" name="id_jenis" value="<?php echo htmlspecialchars($edit['id_jenis']); ?>">
    <input type="text" name="jenis" placeholder="Jenis Pelanggan (Member/Biasa)"
           value="<?php echo htmlspecialchars($edit['jenis']); ?>" required>
    <button type="submit" name="simpan"><?php echo $edit['id_jenis'] === '' ? 'Simpan' : 'Update'; ?></button>
    <?php if ($edit['id_jenis'] !== '') { ?><a href="jenis_pelanggan.php">Batal</a><?php } ?>
</form>

<table>
    <tr><th>ID</th><th>Jenis Pelanggan</th><th>Aksi</th></tr>
    <?php while ($j = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $j['id_jenis']; ?></td>
        <td><?php echo htmlspecialchars($j['jenis']); ?></td>
        <td>
            <a href="?edit=<?php echo $j['id_jenis']; ?>">Edit</a> |
            <a class="hapus" href="?hapus=<?php echo $j['id_jenis']; ?>"
               onclick="return confirm('Hapus jenis pelanggan?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

<?php include "layout/footer.php"; ?>