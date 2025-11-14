<?php
session_start();
include '../layouts/admin_layout.php';
include '../config/db.php';

// Cek login
if (!isset($_SESSION['user'])) {
  header("Location: ../login.php");
  exit;
}

// Query semua user
$userQuery = mysqli_query($conn, "SELECT * FROM users");

if (!$userQuery) {
  die('Query gagal: ' . mysqli_error($conn));
}

$content = '
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manajemen Pengguna</h1>
    <a href="tambah_user.php" class="btn btn-sm btn-primary">+ Tambah Pengguna</a>
  </div>

  <div class="table-responsive small">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Dibuat</th>
          <th>Role</th>
          <th>Tindakan</th>
        </tr>
      </thead>
      <tbody>
';

$no = 1;
while ($user = mysqli_fetch_assoc($userQuery)) {
  $content .= '
    <tr>
      <td>' . $no++ . '</td>
      <td>' . htmlspecialchars($user['username']) . '</td>
      <td>' . htmlspecialchars($user['created_at']) . '</td>
      <td>' . htmlspecialchars($user['level']) . '</td>
      <td>
        <a href="edit_user.php?id=' . $user['id'] . '" class="btn btn-sm btn-warning">Edit</a>
        <a href="hapus_user.php?id=' . $user['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin hapus user ini?\')">Hapus</a>
      </td>
    </tr>
  ';
}

$content .= '
      </tbody>
    </table>
  </div>
</main>
';

renderAdminLayout('Manajemen User', $content);
?>
