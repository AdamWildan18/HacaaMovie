<?php
// admin/hapus_film.php

session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
  header("Location: ../login.php");
  exit;
}

if (!isset($_GET['id'])) {
  header("Location: dashboard.php");
  exit;
}

$id = (int)$_GET['id'];

// Hapus data
$query = "DELETE FROM film WHERE id = $id";
if (mysqli_query($conn, $query)) {
  header("Location: dashboard.php?msg=deleted");
  exit;
} else {
  die('Gagal menghapus data: ' . mysqli_error($conn));
}
?>
