<?php
require_once "auth/auth.php";
include "config/koneksi.php";

$pesan = "";

// SIMPAN (tambah / edit)
if (isset($_POST['simpan'])) {
    $id       = $_POST['id_produk'];
    $nama     = $_POST['nama_produk'];
    $kategori = $_POST['id_kategori'];
    $harga    = $_POST['harga'];
    $stok     = $_POST['stok'];

    if ($id === "") {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO produk (id_kategori, nama_produk, harga, stok) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isii", $kategori, $nama, $harga, $stok);
        mysqli_stmt_execute($stmt);
        $pesan = "Produk berhasil ditambahkan";
    } else {
        $stmt = mysqli_prepare($conn,
            "UPDATE produk SET id_kategori = ?, nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
        mysqli_stmt_bind_param($stmt, "isiii", $kategori, $nama, $harga, $stok, $id);
        mysqli_stmt_execute($stmt);
        $pesan = "Produk berhasil diubah";
    }
}

// HAPUS
if (isset($_GET['hapus'])) {
    $stmt = mysqli_prepare($conn, "DELETE FROM produk WHERE id_produk = ?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['hapus']);
    mysqli_stmt_execute($stmt);
    $pesan = "Produk berhasil dihapus";
}

// DATA UNTUK FORM EDIT
$edit = ['id_produk' => '', 'id_kategori' => '', 'nama_produk' => '', 'harga' => '', 'stok' => ''];
if (isset($_GET['edit'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id_produk = ?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['edit']);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: $edit;
}

// DATA UNTUK DROPDOWN DAN TABEL
$pilihan_kategori = mysqli_query($conn, "SELECT * FROM kategori");
$data = mysqli_query($conn, "
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    JOIN kategori ON produk.id_kategori = kategori.id_kategori
");

$judul = "Data Produk";
include "layout/header.php";
?>

<h2>Data Produk</h2>

<?php if ($pesan) { ?><p class="pesan"><?php echo $pesan; ?></p><?php } ?>

<form method="POST">
    <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($edit['id_produk']); ?>">

    <input type="text" name="nama_produk" placeholder="Nama Produk"
           value="<?php echo htmlspecialchars($edit['nama_produk']); ?>" required><br>

    <select name="id_kategori" required>
        <option value="">Pilih Kategori</option>
        <?php while ($k = mysqli_fetch_assoc($pilihan_kategori)) { ?>
            <option value="<?php echo $k['id_kategori']; ?>"
                <?php if ($k['id_kategori'] == $edit['id_kategori']) echo "selected"; ?>>
                <?php echo htmlspecialchars($k['nama_kategori']); ?>
            </option>
        <?php } ?>
    </select><br>

    <input type="number" name="harga" placeholder="Harga"
           value="<?php echo htmlspecialchars($edit['harga']); ?>" required><br>

    <input type="number" name="stok" placeholder="Stok"
           value="<?php echo htmlspecialchars($edit['stok']); ?>" required><br>

    <button type="submit" name="simpan"><?php echo $edit['id_produk'] === '' ? 'Simpan Produk' : 'Update Produk'; ?></button>
    <?php if ($edit['id_produk'] !== '') { ?><a href="produk.php">Batal</a><?php } ?>
</form>

<table>
    <tr><th>ID</th><th>Kategori</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php while ($p = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $p['id_produk']; ?></td>
        <td><?php echo htmlspecialchars($p['nama_kategori']); ?></td>
        <td><?php echo htmlspecialchars($p['nama_produk']); ?></td>
        <td><?php echo $p['harga']; ?></td>
        <td><?php echo $p['stok']; ?></td>
        <td>
            <a href="?edit=<?php echo $p['id_produk']; ?>">Edit</a> |
            <a class="hapus" href="?hapus=<?php echo $p['id_produk']; ?>"
               onclick="return confirm('Hapus produk?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

<?php include "layout/footer.php"; ?>