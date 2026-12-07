<?php
require_once "auth/auth.php";
include "config/koneksi.php";

$pesan = "";

// SIMPAN (tambah / edit)
if (isset($_POST['simpan'])) {
    $id   = $_POST['id_kategori'];
    $nama = $_POST['nama_kategori'];

    if ($id === "") {
        $stmt = mysqli_prepare($conn, "INSERT INTO kategori (nama_kategori) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama);
        mysqli_stmt_execute($stmt);
        $pesan = "Kategori berhasil ditambahkan";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?");
        mysqli_stmt_bind_param($stmt, "si", $nama, $id);
        mysqli_stmt_execute($stmt);
        $pesan = "Kategori berhasil diubah";
    }
}

// HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    try {
        $stmt = mysqli_prepare($conn, "DELETE FROM kategori WHERE id_kategori = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $pesan = "Kategori berhasil dihapus";
    } catch (mysqli_sql_exception $e) {
        $pesan = "Kategori masih digunakan oleh produk";
    }
}

// DATA UNTUK FORM EDIT
$edit = ['id_kategori' => '', 'nama_kategori' => ''];
if (isset($_GET['edit'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM kategori WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['edit']);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $edit = mysqli_fetch_assoc($hasil) ?: $edit;
}

// DATA UNTUK TABEL
$data = mysqli_query($conn, "SELECT * FROM kategori");

$judul = "Data Kategori";
include "layout/header.php";
?>

<h2>Data Kategori</h2>

<?php if ($pesan) { ?><p class="pesan"><?php echo $pesan; ?></p><?php } ?>

<form method="POST">
    <input type="hidden" name="id_kategori" value="<?php echo htmlspecialchars($edit['id_kategori']); ?>">
    <input type="text" name="nama_kategori" placeholder="Nama Kategori"
           value="<?php echo htmlspecialchars($edit['nama_kategori']); ?>" required>
    <button type="submit" name="simpan"><?php echo $edit['id_kategori'] === '' ? 'Simpan' : 'Update'; ?></button>
    <?php if ($edit['id_kategori'] !== '') { ?><a href="kategori.php">Batal</a><?php } ?>
</form>

<table>
    <tr><th>ID</th><th>Nama Kategori</th><th>Aksi</th></tr>
    <?php while ($k = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $k['id_kategori']; ?></td>
        <td><?php echo htmlspecialchars($k['nama_kategori']); ?></td>
        <td>
            <a href="?edit=<?php echo $k['id_kategori']; ?>">Edit</a> |
            <a class="hapus" href="?hapus=<?php echo $k['id_kategori']; ?>"
               onclick="return confirm('Hapus kategori?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

<?php include "layout/footer.php"; ?>