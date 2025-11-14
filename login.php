<?php
session_start();
include 'config/db.php';

$message = ''; // pesan sukses / error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user']  = $row['username'];
            $_SESSION['level'] = $row['level'];

            // arahkan berdasarkan level setelah delay 3 detik
            $redirect = ($row['level'] == 'admin') ? 'admin/dashboard.php' : 'user/dashboard.php';
            $message = "
            <div class='alert alert-success text-center'>
                Login berhasil! Anda akan diarahkan ke dashboard dalam 3 detik...
            </div>
            <script>
                setTimeout(() => {
                    window.location.href = '$redirect';
                }, 3000);
            </script>";
        } else {
            $message = "<div class='alert alert-danger text-center'>Password salah!</div>";
        }
    } else {
        $message = "<div class='alert alert-danger text-center'>User tidak ditemukan!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login HacaaMovie</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex align-items-center py-4 bg-body-tertiary">
  <main class="form-signin w-100 m-auto">
    <form method="POST" action="">
      <h1 class="h3 mb-3 fw-normal text-center">Masuk ke HacaaMovie</h1>

      <?= $message ?>

      <div class="form-floating mb-3">
        <input
          type="text"
          class="form-control"
          id="floatingInput"
          name="username"
          placeholder="Contoh123"
          required
        />
        <label for="floatingInput">Username</label>
      </div>

      <div class="form-floating mb-3">
        <input
          type="password"
          class="form-control"
          id="floatingPassword"
          name="password"
          placeholder="Password"
          required
        />
        <label for="floatingPassword">Password</label>
      </div>

      <button class="btn btn-primary w-100 py-2" type="submit">
        Sign in
      </button>

      <p class="mt-3 text-center">
        Belum punya akun? <a href="register.php">Daftar Sekarang</a>
      </p>

      <p class="mt-5 mb-3 text-body-secondary text-center">&copy; 2025 HacaaMovie</p>
    </form>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
