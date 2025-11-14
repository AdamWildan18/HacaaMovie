<?php
session_start();
include '../layouts/admin_layout.php';
include '../config/db.php';

if (!isset($_SESSION['user'])) {
  header("Location: ../login.php");
  exit;
}

if (!isset($_GET['id'])) {
  header("Location: users.php");
  exit;
}

$id = (int) $_GET['id'];
$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");

if (!$userQuery || mysqli_num_rows($userQuery) === 0) {
  die('<div class="alert alert-danger m-3">User tidak ditemukan.</div>');
}

$user = mysqli_fetch_assoc($userQuery);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $role = mysqli_real_escape_string($conn, $_POST['role']);
  
  $updatePassword = '';
  if (!empty($_POST['password'])) {
    $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $updatePassword = ", password = '$hashed'";
  }

  $updateQuery = "UPDATE users SET name = '$name', email = '$email', role = '$role' $updatePassword WHERE id = $id";

  if (mysqli_query($conn, $updateQuery)) {
    $message = '<div class="alert alert-success">✅ Data pengguna berhasil diperbarui.</div>';
  } else {
    $message = '<div class="alert alert-danger">❌ Gagal memperbarui: ' . mysqli_error($conn) . '</div>';
  }
}

$content = '
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Pengguna</h1>
    <a href="manage_users.php" class="btn btn-sm btn-secondary mb-3">&laquo; Kembali</a>
  </div>

  ' . $message . '

  <form method="POST" class="bg-light p-4 rounded shadow-sm">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" value="' . htmlspecialchars($user['username']) . '" required>
    </div>


    <div class="mb-3">
      <label class="form-label">Password (kosongkan jika tidak diubah)</label>
      <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Role</label>
      <select name="level" class="form-select">
        <option value="user" ' . ($user['level'] == 'user' ? 'selected' : '') . '>User</option>
        <option value="admin" ' . ($user['level'] == 'admin' ? 'selected' : '') . '>Admin</option>
      </select>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
  </form>
</main>
';

renderAdminLayout('Edit Pengguna', $content);
?>
