<?php
require_once "auth/auth.php";
include "config/koneksi.php";

$id = "";
$nama = "";
$jenis = "";
$alamat = "";
$no_handphone = "";

// Jika tombol edit diklik
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = mysqli_prepare($conn, 
        "SELECT * FROM pelanggan WHERE id_pelanggan = ?"
    );

    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);

    $hasil = mysqli_stmt_get_result($query);
    $data = mysqli_fetch_assoc($hasil);

    if ($data) {
        $nama = $data['nama_pelanggan'];
        $jenis = $data['id_jenis'];
        $alamat = $data['alamat'];
        $no_handphone = $data['no_handphone'];
    }
}

// Jika tombol simpan diklik
if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_pelanggan'];
    $jenis = $_POST['id_jenis'];
    $alamat = $_POST['alamat'];
    $no_handphone = $_POST['no_handphone'];

    if ($id == "") {
        $query = mysqli_prepare($conn, 
            "INSERT INTO pelanggan 
            (id_jenis, nama_pelanggan, alamat, no_handphone)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $query, "isss",
            $jenis, $nama, $alamat, $no_handphone
        );
    } else {
        $query = mysqli_prepare($conn, 
            "UPDATE pelanggan SET
            id_jenis = ?,
            nama_pelanggan = ?,
            alamat = ?,
            no_handphone = ?
            WHERE id_pelanggan = ?"
        );

        mysqli_stmt_bind_param(
            $query, "isssi",
            $jenis, $nama, $alamat, $no_handphone, $id
        );
    }

    if (mysqli_stmt_execute($query)) {
        header("Location: pelanggan.php");
        exit;
    } else {
        $pesan = "Data gagal disimpan: " . mysqli_error($conn);
    }
}

// Ambil jenis pelanggan
$jenis_pelanggan = mysqli_query($conn, 
    "SELECT * FROM jenis_pelanggan"
);
?>

<?php
$judul = "Form Pelanggan";
include "layout/header.php";
?>

<style>
    .form {
        background: white;
        padding: 25px;
        width: 350px;
        margin: auto;
        border-radius: 8px;
    }

    .form input, .form select, .form textarea {
        width: 100%;
        padding: 10px;
        margin: 8px 0 15px;
        box-sizing: border-box;
    }
</style>
<div class="form">
    <h2>Form Pelanggan</h2>

    <?php if (isset($pesan)) { ?>
        <p><?php echo htmlspecialchars($pesan); ?></p>
    <?php } ?>

    <form method="POST">
        <input type="hidden" name="id"
        value="<?php echo htmlspecialchars($id); ?>">

        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan"
        value="<?php echo htmlspecialchars($nama); ?>" required>

        <label>Jenis Pelanggan</label>
        <select name="id_jenis" required>
            <option value="">-- Pilih Jenis --</option>

            <?php while ($j = mysqli_fetch_assoc($jenis_pelanggan)) { ?>
                <option value="<?php echo $j['id_jenis']; ?>"
                <?php if ($jenis == $j['id_jenis']) echo "selected"; ?>>
                    <?php echo htmlspecialchars($j['jenis']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Alamat</label>
        <textarea name="alamat" required><?php echo htmlspecialchars($alamat); ?></textarea>

        <label>No Handphone</label>
        <input type="text" name="no_handphone"
        value="<?php echo htmlspecialchars($no_handphone); ?>" required>

        <button type="submit" name="simpan">Simpan</button>
        <a href="pelanggan.php">Kembali</a>
    </form>
</div>

<?php include "layout/footer.php"; ?>
