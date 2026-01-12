<?php
include "../config/koneksi.php";

if (isset($_POST['daftar'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users (username,password)
                         VALUES ('$username','$password')");

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="auth-page">


<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="col-md-4">

        <div class="card shadow">
            <div class="card-body">
                <h4 class="text-center mb-3">Register</h4>

                <form method="post">
                    <input type="text" name="username" class="form-control mb-3"
                           placeholder="Username" required>

                    <input type="password" name="password" class="form-control mb-3"
                           placeholder="Password" required>

                    <button type="submit" name="daftar"
                            class="btn btn-success w-100">
                        Daftar
                    </button>
                </form>

                <p class="text-center mt-3">
                    Sudah punya akun?
                    <a href="login.php">Login</a>
                </p>
            </div>
        </div>

    </div>
</div>

</body>
</html>
