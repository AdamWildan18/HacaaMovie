<?php

// session_start();
// if (!isset($_SESSION['user_id'])) {
//   header('Location: ../login.php');
//   exit;
// }
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $film_id = intval($_POST['film_id']);
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
  $metode = mysqli_real_escape_string($conn, $_POST['metode']);
  $kursi = mysqli_real_escape_string($conn, $_POST['kursi']);

  if (empty($film_id) || empty($nama) || empty($tanggal) || empty($metode) || empty($kursi)) {
    die('Form tidak lengkap.');
  }

  // Simpan ke tabel pemesanan
  $query = "INSERT INTO pemesanan (film_id, nama, tanggal, metode, kursi)
            VALUES ('$film_id', '$nama', '$tanggal', '$metode', '$kursi')";

  if (mysqli_query($conn, $query)) {
    $last_id = mysqli_insert_id($conn);
    header("Location: konfirmasi.php?id=$last_id");
    exit;
  } else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
  }
} else {
  header("Location: index.php");
  exit;
}
?>
