<?php
session_start();
include '../layouts/layouts.php';
include '../config/db.php';

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $age_rating = mysqli_real_escape_string($conn, $_POST['age_rating']);
    $ticket_price = mysqli_real_escape_string($conn, $_POST['ticket_price']);
    $poster_url = mysqli_real_escape_string($conn, $_POST['poster_url']);

    $query = "INSERT INTO film (title, description, age_rating, ticket_price, poster_url) 
              VALUES ('$title', '$description', '$age_rating', '$ticket_price', '$poster_url')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php?success=1");
        exit;
    } else {
        $error = "Gagal menambahkan data: " . mysqli_error($conn);
    }
}

$content = '
<main class="container mt-4">
  <h2>Tambah Film Baru</h2>
  <a href="dashboard.php" class="btn btn-secondary mb-3">← Kembali</a>

  ' . (isset($error) ? '<div class="alert alert-danger">' . $error . '</div>' : '') . '

  <form method="POST" class="border p-4 rounded shadow-sm bg-light">
    <div class="mb-3">
      <label for="title" class="form-label">Judul Film</label>
      <input type="text" class="form-control" id="title" name="title" required>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Deskripsi</label>
      <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
    </div>

    <div class="mb-3">
      <label for="age_rating" class="form-label">Batas Usia</label>
      <input type="number" class="form-control" id="age_rating" name="age_rating" required min="0">
    </div>

    <div class="mb-3">
      <label for="ticket_price" class="form-label">Harga Tiket</label>
      <input type="number" class="form-control" id="ticket_price" name="ticket_price" required min="0">
    </div>

    <div class="mb-3">
      <label for="poster_url" class="form-label">Poster URL</label>
      <input type="text" class="form-control" id="poster_url" name="poster_url" placeholder="contoh: uploads/poster.jpg" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Film</button>
  </form>
</main>
';

renderLayout('Tambah Film - Tiketing', $content);
?>
