<?php
// admin/tambah_film.php

session_start();
include '../layouts/admin_layout.php';
include '../config/db.php';

// Cek login
if (!isset($_SESSION['user'])) {
  header("Location: ../login.php");
  exit;
}

// Proses form jika disubmit
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $release_date = mysqli_real_escape_string($conn, $_POST['release_date']);
  $age_rating = (int)$_POST['age_rating'];
  $ticket_price = (int)$_POST['ticket_price'];
  $poster_url = mysqli_real_escape_string($conn, $_POST['poster_url']);

  $query = "INSERT INTO film (title, description, release_date, poster_url, age_rating, ticket_price)
            VALUES ('$title', '$description', '$release_date', '$poster_url', '$age_rating', '$ticket_price')";

  if (mysqli_query($conn, $query)) {
    $message = '<div class="alert alert-success">✅ Film berhasil ditambahkan!</div>';
  } else {
    $message = '<div class="alert alert-danger">❌ Gagal menambahkan film: ' . mysqli_error($conn) . '</div>';
  }
}

// Isi konten
$content = '
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tambah Film</h1>
    <a href="dashboard.php" class="btn btn-sm btn-secondary mb-3">&laquo; Kembali</a>
  </div>

  ' . $message . '

  <form method="POST" class="bg-light p-4 rounded shadow-sm">
    <div class="mb-3">
      <label class="form-label">Judul Film</label>
      <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="description" class="form-control" rows="3" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Rilis</label>
      <input type="date" name="release_date" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">URL Poster</label>
      <input type="url" name="poster_url" class="form-control" placeholder="https://example.com/poster.jpg" required>
      <div class="form-text">Masukkan URL gambar (bisa dari folder /uploads atau link eksternal)</div>
    </div>

    <div class="mb-3">
      <label class="form-label">Batas Usia</label>
      <input type="number" name="age_rating" class="form-control" min="0" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Harga Tiket</label>
      <input type="number" name="ticket_price" class="form-control" min="0" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
  </form>
</main>
';

renderAdminLayout('Tambah Film', $content);
?>
