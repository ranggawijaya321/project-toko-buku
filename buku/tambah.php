<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}


include "../config/koneksi.php";

/* =========================
   PROSES SIMPAN DATA
   ========================= */
if (isset($_POST['simpan'])) {

    $judul       = $_POST['judul'];
    $penulis     = $_POST['penulis'];
    $harga       = $_POST['harga'];
    $kategori_id = $_POST['kategori_id'];

    $query = "INSERT INTO buku (judul, penulis, harga, kategori_id)
              VALUES ('$judul', '$penulis', '$harga', '$kategori_id')";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("GAGAL SIMPAN: " . mysqli_error($conn));
    }

    header("Location: index.php");
    exit;
}

/* =========================
   AMBIL DATA KATEGORI
   ========================= */
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

include "../template/header.php";
?>

<h3>Tambah Buku</h3>

<form method="post">
    <div class="mb-2">
        <label>Judul Buku</label>
        <input type="text" name="judul" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?= $k['id'] ?>">
                    <?= $k['nama_kategori'] ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <!-- INI PENTING -->
    <button type="submit" name="simpan" class="btn btn-success">
        Simpan
    </button>

    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php include "../template/footer.php"; ?>
