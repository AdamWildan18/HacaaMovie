<?php
// admin/dashboard.php

session_start();
include '../layouts/admin_layout.php';
include '../config/db.php';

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

// Mulai isi konten
$content = '
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
      <div class="btn-group me-2">
        <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
        <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
      </div>
      <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1">
        <svg class="bi" aria-hidden="true"><use xlink:href="#calendar3"></use></svg>
        This week
      </button>
    </div>
  </div>

  <!-- Statistik -->
  <div class="container text-center border p-4 mb-4 rounded shadow-sm bg-light">
    <div class="row">
      <div class="col">
        <h5>Jumlah Film</h5>
        <p class="fs-4 fw-bold">' . $jumlahFilm . '</p>
      </div>
      <div class="col">
        <h5>Jumlah Pengguna</h5>
        <p class="fs-4 fw-bold">' . $jumlahUser . '</p>
      </div>
    </div>
  </div>

  <h2 class="mb-3">Daftar Film</h2>
  <div class="row row-cols-1 row-cols-md-4 g-4">';

// Loop film
mysqli_data_seek($filmQuery, 0); // reset pointer
while ($film = mysqli_fetch_assoc($filmQuery)) {
  $poster = htmlspecialchars($film['poster_url']);
  $title = htmlspecialchars($film['title']);
  $desc = htmlspecialchars($film['description']);

  $content .= '
    <div class="col">
      <div class="card h-100 shadow-sm">
        <img src="' . $poster . '" class="card-img-top" alt="' . $title . '">
        <div class="card-body">
          <h5 class="card-title">' . $title . '</h5>
          <p class="card-text">' . substr($desc, 0, 80) . '...</p>
        </div>
      </div>
    </div>';
}

$content .= '
      </tbody>
    </table>
  </div>
</main>';

renderAdminLayout('Dashboard - Tiketing', $content);
?>
