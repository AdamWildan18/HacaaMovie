<?php
// admin/dashboard.php

session_start();
include '../layouts/admin_layout.php';
include '../config/db.php';

// Cek login
if (!isset($_SESSION['user'])) {
  header("Location: ../login.php");
  exit;
}

// Query data film dan pengguna
$filmQuery = mysqli_query($conn, "SELECT * FROM film");
$userQuery = mysqli_query($conn, "SELECT * FROM users");

if (!$filmQuery || !$userQuery) {
  die('Query gagal: ' . mysqli_error($conn));
}

$jumlahFilm = mysqli_num_rows($filmQuery);
$jumlahUser = mysqli_num_rows($userQuery);

// Mulai isi konten HTML
$content = '
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Daftar Film</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
      <a href="tambah_film.php" class="btn btn-sm btn-primary d-flex align-items-center gap-1">
        +
        Tambah Film 
      </a>
    </div>
  </div>

  <div class="table-responsive small">
    <table class="table table-striped table-sm align-middle">
      <thead class="table-dark">
        <tr>
          <th scope="col">#</th>
          <th scope="col">Poster</th>
          <th scope="col">Judul</th>
          <th scope="col">Deskripsi</th>
          <th scope="col">Usia</th>
          <th scope="col">Harga</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
';

// Loop data film
$no = 1;
while ($film = mysqli_fetch_assoc($filmQuery)) {
  $id = htmlspecialchars($film['id']);
  $poster = htmlspecialchars($film['poster_url']);
  $title = htmlspecialchars($film['title']);
  $desc = htmlspecialchars($film['description']);
  $age = htmlspecialchars($film['age_rating']);
  $price = htmlspecialchars($film['ticket_price']);

  $content .= '
        <tr>
          <td>' . $no++ . '</td>
          <td><img src="' . $poster . '" style="width: 40px; border-radius: 4px;" alt="' . $title . '"></td>
          <td>' . $title . '</td>
          <td>' . substr($desc, 0, 50) . '...</td>
          <td>' . $age . '+</td>
          <td>' . $price . '</td>
          <td>
            <a href="edit_film.php?id=' . $id . '" class="btn btn-sm btn-warning">Edit</a>
            <a href="hapus_film.php?id=' . $id . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin ingin menghapus film ini?\')">Hapus</a>
          </td>
        </tr>
  ';
}

// Tutup tabel dan main
$content .= '
      </tbody>
    </table>
  </div>
</main>
';

// Render layout admin
renderAdminLayout('Dashboard - Film', $content);
?>
