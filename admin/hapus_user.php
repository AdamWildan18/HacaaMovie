<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
  header("Location: ../login.php");
  exit;
}

if (isset($_GET['id'])) {
  $id = (int) $_GET['id'];
  mysqli_query($conn, "DELETE FROM users WHERE id = $id");
}

header("Location: users.php");
exit;
?>
