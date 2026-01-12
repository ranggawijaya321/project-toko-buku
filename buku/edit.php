<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

/* =========================
   AMBIL DATA BUKU
   ========================= */
$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM buku WHERE id = '$id'")
);

/* =========================
   PROSES UPDATE
   ========================= */
if (isset($_POST['update'])) {

    $judul       = $_POST['judul'];
    $penulis     = $_POST['penulis'];
    $harga       = $_POST['harga'];
    $kategori_id = $_POST['kategori_id'];

    $query = "UPDATE buku SET
                judul = '$judul',
                penulis = '$penulis',
                harga = '$harga',
                kategori_id = '$kategori_id'
              WHERE id = '$id'";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("GAGAL UPDATE: " . mysqli_error($conn));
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

<h3>Edit Buku</h3>

<form method="post">
    <div class="mb-2">
        <label>Judul Buku</label>
        <input type="text" name="judul"
               value="<?= $data['judul']; ?>"
               class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Penulis</label>
        <input type="text" name="penulis"
               value="<?= $data['penulis']; ?>"
               class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Harga</label>
        <input type="number" name="harga"
               value="<?= $data['harga']; ?>"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-control" required>
            <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?= $k['id']; ?>"
                    <?= $k['id'] == $data['kategori_id'] ? 'selected' : '' ?>>
                    <?= $k['nama_kategori']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <!-- INI KRUSIAL -->
    <button type="submit" name="update" class="btn btn-primary">
        Update
    </button>

    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php include "../template/footer.php"; ?>
