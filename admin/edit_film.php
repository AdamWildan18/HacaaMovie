<?php
session_start();
include '../layouts/admin_layout.php';
include '../config/db.php';

if (!isset($_SESSION['user'])) {
  header("Location: ../login.php");
  exit;
}

if (!isset($_GET['id'])) {
  header("Location: index_film.php");
  exit;
}

$id = (int) $_GET['id'];
$filmQuery = mysqli_query($conn, "SELECT * FROM film WHERE id = $id");

if (!$filmQuery || mysqli_num_rows($filmQuery) === 0) {
  die('<div class="alert alert-danger m-3">Film tidak ditemukan.</div>');
}

$film = mysqli_fetch_assoc($filmQuery);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $release_date = mysqli_real_escape_string($conn, $_POST['release_date']);
  $age_rating = (int) $_POST['age_rating'];
  $ticket_price = (int) $_POST['ticket_price'];
  $poster_url = mysqli_real_escape_string($conn, $_POST['poster_url']);

  $updateQuery = "
    UPDATE film SET 
      title = '$title',
      description = '$description',
      release_date = '$release_date',
      poster_url = '$poster_url',
      age_rating = $age_rating,
      ticket_price = $ticket_price
    WHERE id = $id
  ";

  if (mysqli_query($conn, $updateQuery)) {
    $message = '<div class="alert alert-success">✅ Film berhasil diperbarui!</div>';
  } else {
    $message = '<div class="alert alert-danger">❌ Gagal memperbarui film: ' . mysqli_error($conn) . '</div>';
  }
}

$content = '
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Film</h1>
    <a href="index_film.php" class="btn btn-sm btn-secondary mb-3">&laquo; Kembali</a>
  </div>

  ' . $message . '

  <form method="POST" class="bg-light p-4 rounded shadow-sm">
    <div class="mb-3">
      <label class="form-label">Judul Film</label>
      <input type="text" name="title" class="form-control" value="' . htmlspecialchars($film['title']) . '" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="description" class="form-control" rows="3" required>' . htmlspecialchars($film['description']) . '</textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Rilis</label>
      <input type="date" name="release_date" class="form-control" value="' . htmlspecialchars($film['release_date']) . '" required>
    </div>

    <div class="mb-3">
      <label class="form-label">URL Poster</label>
      <input type="url" name="poster_url" class="form-control" value="' . htmlspecialchars($film['poster_url']) . '" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Batas Usia</label>
      <input type="number" name="age_rating" class="form-control" min="0" value="' . htmlspecialchars($film['age_rating']) . '" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Harga Tiket</label>
      <input type="number" name="ticket_price" class="form-control" min="0" value="' . htmlspecialchars($film['ticket_price']) . '" required>
    </div>

    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    <a href="index_film.php" class="btn btn-secondary">Batal</a>
  </form>
</main>
';

renderAdminLayout('Edit Film', $content);
?>
