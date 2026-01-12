<?php
session_start();

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Toko Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container text-center mt-5">
    <h1 class="mb-3"> Toko Buku Online</h1>
    <p class="text-muted">Website manajemen data buku</p>

    <a href="auth/login.php" class="btn btn-primary me-2">
        Login
    </a>
    <a href="auth/register.php" class="btn btn-success">
        Register
    </a>
</div>

</body>
</html>
