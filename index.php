<?php
include "koneksi.php";

$pesan = "";

// Pesan setelah tambah pelanggan
if (isset($_GET['berhasil'])) {
    $pesan = "Pelanggan berhasil ditambahkan";
}

// TAMBAH KATEGORI
if (isset($_POST['tambah_kategori'])) {
    $nama = $_POST['nama_kategori'];

    mysqli_query($conn, "INSERT INTO kategori (nama_kategori)
    VALUES ('$nama')");

    $pesan = "Kategori berhasil ditambahkan";
}

// EDIT KATEGORI
if (isset($_POST['edit_kategori'])) {
    $id = $_POST['id_kategori'];
    $nama = $_POST['nama_kategori'];

    mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama'
    WHERE id_kategori='$id'");

    $pesan = "Kategori berhasil diubah";
}

// HAPUS KATEGORI
if (isset($_GET['hapus_kategori'])) {
    $id = $_GET['hapus_kategori'];

    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori='$id'");
    $pesan = "Kategori berhasil dihapus";
}

// TAMBAH PRODUK
if (isset($_POST['tambah_produk'])) {
    $nama = $_POST['nama_produk'];
    $kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO produk
    (id_kategori, nama_produk, harga, stok)
    VALUES ('$kategori', '$nama', '$harga', '$stok')");

    $pesan = "Produk berhasil ditambahkan";
}

// EDIT PRODUK
if (isset($_POST['edit_produk'])) {
    $id = $_POST['id_produk'];
    $nama = $_POST['nama_produk'];
    $kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "UPDATE produk SET
    nama_produk='$nama',
    id_kategori='$kategori',
    harga='$harga',
    stok='$stok'
    WHERE id_produk='$id'");

    $pesan = "Produk berhasil diubah";
}

// HAPUS PRODUK
if (isset($_GET['hapus_produk'])) {
    $id = $_GET['hapus_produk'];

    mysqli_query($conn, "DELETE FROM produk WHERE id_produk='$id'");
    $pesan = "Produk berhasil dihapus";
}

// TAMBAH JENIS PELANGGAN
if (isset($_POST['tambah_jenis'])) {
    $jenis = $_POST['jenis'];

    mysqli_query($conn, "INSERT INTO jenis_pelanggan (jenis)
    VALUES ('$jenis')");

    $pesan = "Jenis pelanggan berhasil ditambahkan";
}

// EDIT JENIS PELANGGAN
if (isset($_POST['edit_jenis'])) {
    $id = $_POST['id_jenis'];
    $jenis = $_POST['jenis'];

    mysqli_query($conn, "UPDATE jenis_pelanggan
    SET jenis='$jenis' WHERE id_jenis='$id'");

    $pesan = "Jenis pelanggan berhasil diubah";
}

// HAPUS JENIS PELANGGAN
if (isset($_GET['hapus_jenis'])) {
    $id = $_GET['hapus_jenis'];

    if (mysqli_query($conn, "DELETE FROM jenis_pelanggan
    WHERE id_jenis='$id'")) {
        $pesan = "Jenis pelanggan berhasil dihapus";
    } else {
        $pesan = "Jenis pelanggan masih digunakan oleh pelanggan";
    }
}

// TAMBAH PELANGGAN
if (isset($_POST['tambah_pelanggan'])) {
    $jenis = $_POST['id_jenis'];
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['no_handphone'];

    $simpan = mysqli_query($conn, "INSERT INTO pelanggan
    (id_jenis, nama_pelanggan, alamat, no_handphone)
    VALUES ('$jenis', '$nama', '$alamat', '$hp')");

    if ($simpan) {
        header("Location: index.php?berhasil=1");
        exit;
    } else {
        $pesan = "Gagal menyimpan pelanggan";
    }
}

// EDIT PELANGGAN
if (isset($_POST['edit_pelanggan'])) {
    $id = $_POST['id_pelanggan'];
    $jenis = $_POST['id_jenis'];
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['no_handphone'];

    mysqli_query($conn, "UPDATE pelanggan SET
    id_jenis='$jenis',
    nama_pelanggan='$nama',
    alamat='$alamat',
    no_handphone='$hp'
    WHERE id_pelanggan='$id'");

    $pesan = "Pelanggan berhasil diubah";
}

// HAPUS PELANGGAN
if (isset($_GET['hapus_pelanggan'])) {
    $id = $_GET['hapus_pelanggan'];

    mysqli_query($conn, "DELETE FROM pelanggan
    WHERE id_pelanggan='$id'");

    $pesan = "Pelanggan berhasil dihapus";
}

// AMBIL DATA KATEGORI
$data_kategori = mysqli_query($conn, "SELECT * FROM kategori");

// AMBIL DATA PRODUK
$data_produk = mysqli_query($conn, "
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    JOIN kategori ON produk.id_kategori = kategori.id_kategori
");

// AMBIL DATA JENIS PELANGGAN
$data_jenis = mysqli_query($conn, "SELECT * FROM jenis_pelanggan");

// AMBIL DATA PELANGGAN
$data_pelanggan = mysqli_query($conn, "
    SELECT pelanggan.*, jenis_pelanggan.jenis
    FROM pelanggan
    JOIN jenis_pelanggan
    ON pelanggan.id_jenis = jenis_pelanggan.id_jenis
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori dan Produk</title>

    <style>
        body {
            font-family: Arial;
            margin: 30px;
            background: #f2f2f2;
        }

        h2 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-bottom: 25px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #ddd;
        }

        input, select {
            padding: 8px;
            margin: 5px 0;
        }

        button {
            padding: 8px 15px;
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        a {
            color: red;
        }
    </style>
</head>

<body>

<h2>Data Kategori</h2>

<p><?php echo $pesan; ?></p>

<form method="POST">
    <input type="text" name="nama_kategori" placeholder="Nama Kategori" required>
    <button type="submit" name="tambah_kategori">Simpan</button>
</form>
<?php
if (isset($_GET['edit_kategori'])) {
    $id = $_GET['edit_kategori'];

    $hasil = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori='$id'");
    $edit = mysqli_fetch_assoc($hasil);
?>

<h3>Edit Kategori</h3>

<form method="POST">
    <input type="hidden" name="id_kategori"
    value="<?php echo $edit['id_kategori']; ?>">

    <input type="text" name="nama_kategori"
    value="<?php echo $edit['nama_kategori']; ?>" required>

    <button type="submit" name="edit_kategori">Update Kategori</button>
</form>

<?php } ?>

<br>

<table>
    <tr>
        <th>ID Kategori</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php while ($kategori = mysqli_fetch_assoc($data_kategori)) { ?>
    <tr>
        <td><?php echo $kategori['id_kategori']; ?></td>
        <td><?php echo $kategori['nama_kategori']; ?></td>
        <td>
    <a href="?edit_kategori=<?php echo $kategori['id_kategori']; ?>">Edit</a> |

    <a href="?hapus_kategori=<?php echo $kategori['id_kategori']; ?>"
    onclick="return confirm('Hapus kategori?')">Hapus</a>
</td>
    </tr>
    <?php } ?>
</table>

<h2>Data Produk</h2>

<form method="POST">
    <input type="text" name="nama_produk" placeholder="Nama Produk" required>
    <br>

    <select name="id_kategori" required>
        <option value="">Pilih Kategori</option>

        <?php
        $pilihan = mysqli_query($conn, "SELECT * FROM kategori");
        while ($k = mysqli_fetch_assoc($pilihan)) {
        ?>
            <option value="<?php echo $k['id_kategori']; ?>">
                <?php echo $k['nama_kategori']; ?>
            </option>
        <?php } ?>
    </select>
    <br>

    <input type="number" name="harga" placeholder="Harga" required>
    <br>

    <input type="number" name="stok" placeholder="Stok" required>
    <br>

    <button type="submit" name="tambah_produk">Simpan Produk</button>
</form>
<?php
if (isset($_GET['edit_produk'])) {
    $id = $_GET['edit_produk'];

    $hasil = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id'");
    $edit = mysqli_fetch_assoc($hasil);
?>

<h3>Edit Produk</h3>

<form method="POST">

    <input type="hidden" name="id_produk"
    value="<?php echo $edit['id_produk']; ?>">

    <input type="text" name="nama_produk"
    value="<?php echo $edit['nama_produk']; ?>" required>

    <select name="id_kategori" required>
        <?php
        $pilihan = mysqli_query($conn, "SELECT * FROM kategori");

        while ($k = mysqli_fetch_assoc($pilihan)) {
        ?>
            <option value="<?php echo $k['id_kategori']; ?>"
            <?php if ($k['id_kategori'] == $edit['id_kategori']) echo "selected"; ?>>
                <?php echo $k['nama_kategori']; ?>
            </option>
        <?php } ?>
    </select>

    <input type="number" name="harga"
    value="<?php echo $edit['harga']; ?>" required>

    <input type="number" name="stok"
    value="<?php echo $edit['stok']; ?>" required>

    <button type="submit" name="edit_produk">Update Produk</button>

</form>

<?php } ?>
<br>

<table>
    <tr>
        <th>ID Produk</th>
        <th>ID Kategori</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php while ($produk = mysqli_fetch_assoc($data_produk)) { ?>
    <tr>
        <td><?php echo $produk['id_produk']; ?></td>
        <td><?php echo $produk['id_kategori']; ?></td>
        <td><?php echo $produk['nama_produk']; ?></td>
        <td><?php echo $produk['harga']; ?></td>
        <td><?php echo $produk['stok']; ?></td>
        <td>
    <a href="?edit_produk=<?php echo $produk['id_produk']; ?>">Edit</a> |

    <a href="?hapus_produk=<?php echo $produk['id_produk']; ?>"
    onclick="return confirm('Hapus produk?')">Hapus</a>
</td>
    </tr>
    <?php } ?>
</table>
<h2>Data Jenis Pelanggan</h2>

<form method="POST">
    <input type="text" name="jenis"
    placeholder="Jenis Pelanggan (Member/Biasa)" required>

    <button type="submit" name="tambah_jenis">
        Simpan Jenis
    </button>
</form>

<?php
if (isset($_GET['edit_jenis'])) {
    $id = $_GET['edit_jenis'];

    $hasil = mysqli_query($conn,
    "SELECT * FROM jenis_pelanggan WHERE id_jenis='$id'");

    $edit = mysqli_fetch_assoc($hasil);
?>

<h3>Edit Jenis Pelanggan</h3>

<form method="POST">
    <input type="hidden" name="id_jenis"
    value="<?php echo $edit['id_jenis']; ?>">

    <input type="text" name="jenis"
    value="<?php echo $edit['jenis']; ?>" required>

    <button type="submit" name="edit_jenis">
        Update Jenis
    </button>
</form>

<?php } ?>

<br>

<table>
    <tr>
        <th>ID Jenis</th>
        <th>Jenis Pelanggan</th>
        <th>Aksi</th>
    </tr>

    <?php while ($jenis = mysqli_fetch_assoc($data_jenis)) { ?>
    <tr>
        <td><?php echo $jenis['id_jenis']; ?></td>
        <td><?php echo $jenis['jenis']; ?></td>
        <td>
            <a href="?edit_jenis=<?php echo $jenis['id_jenis']; ?>">Edit</a> |

            <a href="?hapus_jenis=<?php echo $jenis['id_jenis']; ?>"
            onclick="return confirm('Hapus jenis pelanggan?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>
<h2>Data Pelanggan</h2>

<form method="POST">

    <input type="text" name="nama_pelanggan"
    placeholder="Nama Pelanggan" required>
    <br>

    <select name="id_jenis" required>
        <option value="">Pilih Jenis Pelanggan</option>

        <?php
        $pilihan_jenis = mysqli_query($conn,
        "SELECT * FROM jenis_pelanggan");

        while ($j = mysqli_fetch_assoc($pilihan_jenis)) {
        ?>
            <option value="<?php echo $j['id_jenis']; ?>">
                <?php echo $j['jenis']; ?>
            </option>
        <?php } ?>
    </select>
    <br>

    <input type="text" name="alamat"
    placeholder="Alamat" required>
    <br>

    <input type="text" name="no_handphone"
    placeholder="Nomor Handphone" required>
    <br>

    <button type="submit" name="tambah_pelanggan">
        Simpan Pelanggan
    </button>

</form>

<?php
if (isset($_GET['edit_pelanggan'])) {
    $id = $_GET['edit_pelanggan'];

    $hasil = mysqli_query($conn,
    "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");

    $edit = mysqli_fetch_assoc($hasil);
?>

<h3>Edit Pelanggan</h3>

<form method="POST">

    <input type="hidden" name="id_pelanggan"
    value="<?php echo $edit['id_pelanggan']; ?>">

    <input type="text" name="nama_pelanggan"
    value="<?php echo $edit['nama_pelanggan']; ?>" required>
    <br>

    <select name="id_jenis" required>

        <?php
        $pilihan_jenis = mysqli_query($conn,
        "SELECT * FROM jenis_pelanggan");

        while ($j = mysqli_fetch_assoc($pilihan_jenis)) {
        ?>
            <option value="<?php echo $j['id_jenis']; ?>"
            <?php if ($j['id_jenis'] == $edit['id_jenis']) echo "selected"; ?>>

                <?php echo $j['jenis']; ?>

            </option>
        <?php } ?>

    </select>
    <br>

    <input type="text" name="alamat"
    value="<?php echo $edit['alamat']; ?>" required>
    <br>

    <input type="text" name="no_handphone"
    value="<?php echo $edit['no_handphone']; ?>" required>
    <br>

    <button type="submit" name="edit_pelanggan">
        Update Pelanggan
    </button>

</form>

<?php } ?>

<br>

<table>
    <tr>
        <th>ID Pelanggan</th>
        <th>Jenis Pelanggan</th>
        <th>Nama Pelanggan</th>
        <th>Alamat</th>
        <th>No. Handphone</th>
        <th>Aksi</th>
    </tr>

    <?php while ($pelanggan = mysqli_fetch_assoc($data_pelanggan)) { ?>
    <tr>
        <td><?php echo $pelanggan['id_pelanggan']; ?></td>
        <td><?php echo $pelanggan['jenis']; ?></td>
        <td><?php echo $pelanggan['nama_pelanggan']; ?></td>
        <td><?php echo $pelanggan['alamat']; ?></td>
        <td><?php echo $pelanggan['no_handphone']; ?></td>
        <td>
            <a href="?edit_pelanggan=<?php echo $pelanggan['id_pelanggan']; ?>">Edit</a> |
            <a href="?hapus_pelanggan=<?php echo $pelanggan['id_pelanggan']; ?>"
            onclick="return confirm('Hapus pelanggan?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>
</body>
</html>