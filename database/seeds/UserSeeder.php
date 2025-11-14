<?php
function UserSeeder($conn) {
    echo "🚀 Menjalankan UserSeeder...<br>";

    $data = [
        ['HacaaBedegong', password_hash('Bedegong123', PASSWORD_DEFAULT), 'admin'],
    ];

    foreach ($data as $u) {
        [$username, $password, $level] = $u;

        // Cek apakah user sudah ada
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($check) === 0) {
            mysqli_query($conn, "INSERT INTO users (username, password, level) 
                                 VALUES ('$username', '$password', '$level')");
            echo "✅ User '$username' berhasil ditambahkan.<br>";
        } else {
            echo "⚠️ User '$username' sudah ada.<br>";
        }
    }
}
?>
