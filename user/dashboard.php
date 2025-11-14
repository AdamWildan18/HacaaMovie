<?php
include '../config/db.php';
include '../layouts/layouts.php';

$result = mysqli_query($conn, "SELECT * FROM film");
$content = '<div class="row row-cols-1 row-cols-md-4 g-4">';

while ($film = mysqli_fetch_assoc($result)) {
  $id = htmlspecialchars($film['id']);
  $title = htmlspecialchars($film['title']);
  $desc = htmlspecialchars($film['description']);
  $poster = htmlspecialchars($film['poster_url']);
  $age = htmlspecialchars($film['age_rating']);
  $price = number_format($film['ticket_price'], 0, ',', '.'); // format harga Rp

  $content .= '
  <div class="col">
    <div class="card h-100 shadow-sm">
      <img src="' . $poster . '" class="card-img-top" alt="' . $title . '">
      <div class="card-body d-flex flex-column justify-content-between">
        <div>
          <h5 class="card-title">' . $title . '</h5>
          <p class="card-text">' . substr($desc, 0, 80) . '...</p>
          <p class="badge bg-secondary">Rating Umur: ' . $age . '+</p>
          <p class="fw-bold text-success mt-2">Rp ' . $price . '</p>
        </div>
        <div class="mt-3 d-flex gap-2">
          <a href="pesan.php?id=' . $id . '" class="btn btn-primary flex-grow-1">Pesan</a>
          <button type="button" class="btn btn-outline-secondary flex-grow-1" data-bs-toggle="modal" data-bs-target="#filmModal' . $id . '">
            Detail
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Detail Film -->
  <div class="modal fade" id="filmModal' . $id . '" tabindex="-1" aria-labelledby="filmModalLabel' . $id . '" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="filmModalLabel' . $id . '">' . $title . '</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-4">
              <img src="' . $poster . '" class="img-fluid rounded" alt="' . $title . '">
            </div>
            <div class="col-md-8">
              <p><strong>Rating Umur:</strong> ' . $age . '+</p>
              <p class="text-success fw-bold">Harga Tiket: Rp ' . $price . '</p>
              <p>' . nl2br($desc) . '</p>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <a href="pesan.php?id=' . $id . '" class="btn btn-primary">Pesan Sekarang</a>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>';
}

$content .= '</div>';

renderLayout('Beranda', $content);
?>
