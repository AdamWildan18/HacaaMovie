<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/seeds/FilmSeeder.php';

echo "<h3>Menjalankan semua seeder...</h3>";

FilmSeeder($conn);

echo "<hr><div style='color:green'>✅ Semua seeder selesai dijalankan!</div>";
?>
