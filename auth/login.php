<?php
session_start();
include "../config/koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        header("Location: ../dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="auth-page">


<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="col-md-4">

        <div class="card shadow">
            <div class="card-body">
                <h4 class="text-center mb-3">Login</h4>

                <?php if (isset($error)) { ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php } ?>

                <form method="post">
                    <input type="text" name="username" class="form-control mb-3"
                           placeholder="Username" required>

                    <input type="password" name="password" class="form-control mb-3"
                           placeholder="Password" required>

                    <button type="submit" name="login"
                            class="btn btn-primary w-100">
                        Login
                    </button>
                </form>

                <p class="text-center mt-3">
                    Belum punya akun?
                    <a href="register.php">Register</a>
                </p>
            </div>
        </div>

    </div>
</div>

</body>
</html>
