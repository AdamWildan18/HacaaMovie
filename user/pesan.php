<?php
// session_start();
// if (!isset($_SESSION['user_id'])) {
//   header('Location: ../login.php');
//   exit;
// }

include '../config/db.php';
include '../layouts/layouts.php';


if (!isset($_GET['id'])) {
  die('ID film tidak ditemukan.');
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM film WHERE id = $id");
$film = mysqli_fetch_assoc($result);

if (!$film) {
  die('Film tidak ditemukan.');
}

$title = htmlspecialchars($film['title']);
$poster = htmlspecialchars($film['poster_url']);
$desc = htmlspecialchars($film['description']);
$age = htmlspecialchars($film['age_rating']);
$price = htmlspecialchars($film['ticket_price']); // tambahkan kolom price di tabel film

// Ambil kursi yang sudah dipesan
$bookedSeats = [];
$q = mysqli_query($conn, "SELECT kursi FROM pemesanan WHERE film_id = $id");
while ($row = mysqli_fetch_assoc($q)) {
  $bookedSeats = array_merge($bookedSeats, explode(',', $row['kursi']));
}
$bookedSeats = array_map('trim', $bookedSeats);

ob_start();
?>

<style>
  .seat {
    width: 42px;
    height: 42px;
    border: 1px solid #6c757d;
    border-radius: 6px;
    text-align: center;
    line-height: 40px;
    cursor: pointer;
    user-select: none;
    transition: all 0.2s ease;
    background-color: #f8f9fa;
  }

  .seat.selected {
    background-color: #198754;
    color: white;
  }

  .seat.occupied {
    background-color: #dc3545;
    color: white;
    cursor: not-allowed;
  }

  .seat-row {
    display: flex;
    justify-content: center;
    gap: 6px;
    margin-bottom: 6px;
  }

  .aisle {
    width: 50px; /* jarak lorong */
  }

  .screen {
    background-color: #adb5bd;
    width: 70%;
    height: 25px;
    border-radius: 10px;
    margin: 30px auto 20px;
    text-align: center;
    color: white;
    font-size: 14px;
    line-height: 25px;
  }
</style>

<div class="container my-5">
  <div class="row">
    <div class="col-md-4 mb-4">
      <img src="<?= $poster ?>" class="img-fluid rounded" alt="<?= $title ?>">
    </div>
    <div class="col-md-8">
      <h2><?= $title ?></h2>
      <p><strong>Rating Umur:</strong> <?= $age ?>+</p>
      <p><?= nl2br($desc) ?></p>
      <p><strong>Harga Tiket:</strong> Rp<?= number_format($price, 0, ',', '.') ?></p>
      <hr>

      <h4>Pilih Kursi</h4>
      <div class="screen">LAYAR</div>

      <div id="seat-container">
        <?php
        $rows = range('A', 'J'); // Baris A–J
        $colsLeft = range(1, 7); // sisi kiri
        $colsRight = range(8, 14); // sisi kanan

        foreach ($rows as $row) {
          echo '<div class="seat-row">';
          foreach ($colsLeft as $col) {
            $seatCode = $row . $col;
            $occupied = in_array($seatCode, $bookedSeats) ? 'occupied' : '';
            echo "<div class='seat $occupied' data-seat='$seatCode'>$seatCode</div>";
          }
          echo '<div class="aisle"></div>';
          foreach ($colsRight as $col) {
            $seatCode = $row . $col;
            $occupied = in_array($seatCode, $bookedSeats) ? 'occupied' : '';
            echo "<div class='seat $occupied' data-seat='$seatCode'>$seatCode</div>";
          }
          echo '</div>';
        }
        ?>
      </div>

      <small class="text-muted d-block mt-3">
        🟩 = Tersedia | 🟥 = Sudah Dipesan | 🟩(hijau) = Dipilih
      </small>

      <div class="mt-4 border rounded p-3 bg-light">
        <p><strong>Kursi Terpilih:</strong> <span id="kursiDisplay">-</span></p>
        <p><strong>Jumlah Tiket:</strong> <span id="jumlahTiket">0</span></p>
        <p><strong>Total Bayar:</strong> <span id="totalHarga">Rp0</span></p>
      </div>

      <form action="proses_pesan.php" method="POST" id="formPemesanan" class="mt-4">
        <input type="hidden" name="film_id" value="<?= $id ?>">
        <input type="hidden" name="kursi" id="kursiTerpilih">
        <input type="hidden" name="total_harga" id="totalHargaInput">

        <div class="mb-3">
          <label for="nama" class="form-label">Nama Pemesan</label>
          <input type="text" class="form-control" id="nama" name="nama" required>
        </div>

        <div class="mb-3">
          <label for="tanggal" class="form-label">Tanggal Tonton</label>
          <input type="date" class="form-control" id="tanggal" name="tanggal" required>
        </div>

        <div class="mb-3">
          <label for="metode" class="form-label">Metode Pembayaran</label>
          <select class="form-select" id="metode" name="metode" required>
            <option value="">-- Pilih Metode --</option>
            <option value="Transfer Bank">Transfer Bank</option>
            <option value="E-Wallet">E-Wallet (Dana, OVO, Gopay)</option>
            <option value="Tunai">Tunai di Loket</option>
          </select>
        </div>

        <button type="submit" class="btn btn-primary">Kirim Pemesanan</button>
        <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

<script>
  const seats = document.querySelectorAll('.seat');
  const kursiInput = document.getElementById('kursiTerpilih');
  const kursiDisplay = document.getElementById('kursiDisplay');
  const jumlahTiket = document.getElementById('jumlahTiket');
  const totalHarga = document.getElementById('totalHarga');
  const totalHargaInput = document.getElementById('totalHargaInput');
  const hargaTiket = <?= $price ?>;

  let selectedSeats = [];

  seats.forEach(seat => {
    seat.addEventListener('click', () => {
      if (seat.classList.contains('occupied')) return;

      seat.classList.toggle('selected');
      const seatCode = seat.dataset.seat;

      if (selectedSeats.includes(seatCode)) {
        selectedSeats = selectedSeats.filter(s => s !== seatCode);
      } else {
        selectedSeats.push(seatCode);
      }

      // Update input dan tampilan
      kursiInput.value = selectedSeats.join(', ');
      kursiDisplay.textContent = selectedSeats.length > 0 ? selectedSeats.join(', ') : '-';
      jumlahTiket.textContent = selectedSeats.length;
      const total = selectedSeats.length * hargaTiket;
      totalHarga.textContent = "Rp" + total.toLocaleString('id-ID');
      totalHargaInput.value = total;
    });
  });
</script>

<?php
$content = ob_get_clean();
renderLayout('Pilih Kursi - ' . $title, $content);
?>
