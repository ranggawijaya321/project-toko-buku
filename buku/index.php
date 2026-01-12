<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";
include "../template/header.php";

$keyword = $_GET['keyword'] ?? '';
$kategoriFilter = $_GET['kategori'] ?? '';

$query = "
SELECT buku.*, kategori.nama_kategori
FROM buku
LEFT JOIN kategori ON buku.kategori_id = kategori.id
WHERE 1
";

if ($keyword != '') {
    $query .= " AND (buku.judul LIKE '%$keyword%' OR buku.penulis LIKE '%$keyword%')";
}

if ($kategoriFilter != '') {
    $query .= " AND buku.kategori_id = '$kategoriFilter'";
}

$data = mysqli_query($conn, $query);
$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<div class="admin-wrapper">
    <div class="container py-4">

        <div class="card p-4">
            <h3 class="mb-3">Data Buku</h3>

            <!-- TOMBOL TAMBAH (ADMIN SAJA) -->
            <?php if ($_SESSION['role'] === 'admin') { ?>
                <a href="tambah.php" class="btn btn-success mb-3">
                    + Tambah Buku
                </a>
            <?php } ?>

            <!-- FILTER -->
            <form method="get" class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" name="keyword" class="form-control"
                           placeholder="Cari judul / penulis"
                           value="<?= htmlspecialchars($keyword) ?>">
                </div>

                <div class="col-md-3">
                    <select name="kategori" class="form-control">
                        <option value="">Semua Kategori</option>
                        <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                            <option value="<?= $k['id'] ?>"
                                <?= $kategoriFilter == $k['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($k['nama_kategori']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary">Filter</button>
                    <a href="index.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <!-- TABLE -->
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center" style="width:140px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (mysqli_num_rows($data) == 0) { ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Data tidak ditemukan
                        </td>
                    </tr>
                <?php } ?>

                <?php $no = 1; while ($d = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($d['judul']) ?></td>
                        <td><?= htmlspecialchars($d['penulis']) ?></td>
                        <td><?= $d['nama_kategori'] ?? '-' ?></td>
                        <td>Rp <?= number_format($d['harga']) ?></td>

                        <!-- STOK INFINITE -->
                        <td class="text-center fs-5" title="Stok tidak dibatasi">♾</td>

                        <!-- AKSI -->
                        <td class="text-center">
                            <?php if ($_SESSION['role'] === 'admin') { ?>
                                <a href="edit.php?id=<?= $d['id'] ?>"
                                   class="btn btn-warning btn-sm mb-1">
                                    Edit
                                </a>
                                <a href="hapus.php?id=<?= $d['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus buku ini?')">
                                    Hapus
                                </a>
                            <?php } else { ?>
                                <button class="btn btn-success btn-sm"
                                    onclick="beliBuku('<?= htmlspecialchars($d['judul'], ENT_QUOTES); ?>')">
                                    Beli
                                </button>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<script>
function beliBuku(judul) {
    alert(
        'Buku "' + judul + '" berhasil dibeli!\n\n' +
        'Status: TERJUAL\n\n' +
        'Terima kasih sudah berbelanja.'
    );
    window.location.href = "../dashboard.php";
}
</script>

<?php include "../template/footer.php"; ?>
