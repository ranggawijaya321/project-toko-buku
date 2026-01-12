<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Toko Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-page">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Toko Buku</span>
        <a href="auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">

    <!-- CARD SAMBUTAN -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="mb-1">
                Selamat datang,
                <b><?= htmlspecialchars($_SESSION['username']); ?></b> 👋
            </h4>
            <p class="text-muted mb-0">
                Login sebagai <b><?= $_SESSION['role']; ?></b>
            </p>
        </div>
    </div>

    <div class="row">

        <!-- CARD INFO -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Informasi</h5>
                    <p class="card-text text-muted">
                        Sistem ini digunakan untuk mengelola dan melihat daftar buku
                        yang tersedia pada Toko Buku Online.
                    </p>

                    <?php if ($_SESSION['role'] === 'admin') { ?>
                        <p>
                            Sebagai <b>Admin</b>, Anda dapat:
                        </p>
                        <ul>
                            <li>Menambah buku</li>
                            <li>Mengedit buku</li>
                            <li>Menghapus buku</li>
                        </ul>
                    <?php } else { ?>
                        <p>
                            Sebagai <b>User</b>, Anda dapat:
                        </p>
                        <ul>
                            <li>Melihat daftar buku</li>
                            <li>Membeli buku</li>
                        </ul>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- CARD AKSI -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"> Aksi Cepat</h5>
                    <p class="text-muted">
                        Gunakan tombol di bawah untuk melanjutkan.
                    </p>

                    <?php if ($_SESSION['role'] === 'admin') { ?>
                        <a href="buku/index.php" class="btn btn-primary w-100 mb-2">
                             Kelola Data Buku
                        </a>
                        <a href="buku/tambah.php" class="btn btn-success w-100">
                             Tambah Buku Baru
                        </a>
                    <?php } else { ?>
                        <a href="buku/index.php" class="btn btn-info w-100">
                             Lihat & Beli Buku
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
