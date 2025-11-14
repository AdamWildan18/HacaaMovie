<?php
session_start();
include 'config/db.php'; // koneksi database

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (empty($username) || empty($password) || empty($confirm)) {
        $message = "<div class='alert alert-danger'>Semua field harus diisi!</div>";
    } elseif ($password !== $confirm) {
        $message = "<div class='alert alert-danger'>Konfirmasi password tidak cocok!</div>";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($check) > 0) {
            $message = "<div class='alert alert-danger'>Username sudah digunakan!</div>";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_query($conn, "INSERT INTO users (username, password, level) VALUES ('$username', '$hashed', 'user')");
            if ($insert) {
                // auto login
                $_SESSION['user']  = $username;
                $_SESSION['level'] = 'user';

                // pesan sukses + auto redirect
                $message = "
                <div class='alert alert-success text-center'>
                    Registrasi berhasil! Anda akan dialihkan ke dashboard dalam 3 detik...
                </div>
                <script>
                    setTimeout(() => {
                        window.location.href = 'user/dashboard.php';
                    }, 3000);
                </script>";
            } else {
                $message = "<div class='alert alert-danger'>Terjadi kesalahan saat menyimpan data!</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register HacaaMovie</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex align-items-center py-4 bg-body-tertiary">
    <main class="form-signin w-100 m-auto">
        <form method="POST" action="">
            <h1 class="h3 mb-3 fw-normal text-center">Register HacaaMovie</h1>

            <?= $message ?>

            <div class="form-floating mb-3">
                <input type="text" class="form-control" name="username" placeholder="Username" required>
                <label>Username</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" name="password" placeholder="Password" required>
                <label>Password</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" name="confirm" placeholder="Konfirmasi Password" required>
                <label>Konfirmasi Password</label>
            </div>

            <button class="btn btn-success w-100 py-2" type="submit">Daftar</button>

            <p class="mt-3 mb-0 text-center">
                Sudah punya akun? <a href="login.php">Login</a>
            </p>

            <p class="mt-4 mb-3 text-body-secondary text-center">&copy; 2025 HacaaMovie</p>
        </form>
    </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
