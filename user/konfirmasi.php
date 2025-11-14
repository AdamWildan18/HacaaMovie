<?php
include '../config/db.php';
include '../layouts/layouts.php';

if (!isset($_GET['id'])) {
  die('ID pemesanan tidak ditemukan.');
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "
  SELECT p.*, f.title, f.poster_url, f.ticket_price 
  FROM pemesanan p
  JOIN film f ON p.film_id = f.id
  WHERE p.id = $id
");
$pemesanan = mysqli_fetch_assoc($result);

if (!$pemesanan) {
  die('Data pemesanan tidak ditemukan.');
}

$title   = htmlspecialchars($pemesanan['title']);
$poster  = htmlspecialchars($pemesanan['poster_url']);
$nama    = htmlspecialchars($pemesanan['nama']);
$tanggal = htmlspecialchars($pemesanan['tanggal']);
$metode  = htmlspecialchars($pemesanan['metode']);
$kursi   = htmlspecialchars($pemesanan['kursi']);
$harga   = htmlspecialchars($pemesanan['ticket_price']);
$total   = htmlspecialchars($pemesanan['total_harga'] ?? 0);

// Hitung jumlah kursi dari data yang tersimpan
$jumlahKursi = count(array_filter(array_map('trim', explode(',', $kursi))));

ob_start();
?>

<div class="container my-5">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body p-5 text-center">
      <h2 class="mb-4 text-success">✅ Pemesanan Berhasil!</h2>
      <p class="text-muted mb-5">Berikut detail tiket Anda</p>

      <div class="row align-items-center">
        <div class="col-md-4 mb-3">
          <img src="<?= $poster ?>" class="img-fluid rounded" alt="<?= $title ?>">
        </div>
        <div class="col-md-8 text-start">
          <h3><?= $title ?></h3>
          <hr>
          <p><strong>Nama Pemesan:</strong> <?= $nama ?></p>
          <p><strong>Tanggal Tonton:</strong> <?= date('d M Y', strtotime($tanggal)) ?></p>
          <p><strong>Metode Pembayaran:</strong> <?= $metode ?></p>
          <p><strong>Kursi:</strong> <?= $kursi ?></p>
          <p><strong>Jumlah Tiket:</strong> <?= $jumlahKursi ?></p>
          <p><strong>Harga per Tiket:</strong> Rp<?= number_format($harga, 0, ',', '.') ?></p>
          <p class="fs-5"><strong>Total Bayar:</strong> 
            <span class="text-success fw-bold">Rp<?= number_format($total ?: ($jumlahKursi * $harga), 0, ',', '.') ?></span>
          </p>
        </div>
      </div>

      <hr class="my-4">

      <p class="text-secondary">Tunjukkan halaman ini saat masuk bioskop 🎟️</p>

      <div class="mt-4">
        <a href="index.php" class="btn btn-primary px-4">Kembali ke Beranda</a>
        <button onclick="window.print()" class="btn btn-outline-secondary px-4">🖨️ Cetak Tiket</button>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
renderLayout('Konfirmasi Tiket', $content);
?>
