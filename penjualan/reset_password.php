<?php
require_once 'config.php';

// Reset password admin
$new_password = 'admin123';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$update_query = "UPDATE users SET password = '$hashed_password' WHERE email = 'admin@tanahhijau.com'";

if($conn->query($update_query)) {
    echo "Password admin berhasil direset!<br>";
    echo "Email: admin@tanahhijau.com<br>";
    echo "Password baru: admin123<br>";
} else {
    echo "Gagal reset password: " . $conn->error;
}

// Reset password user
$new_password2 = 'user123';
$hashed_password2 = password_hash($new_password2, PASSWORD_DEFAULT);

$update_query2 = "UPDATE users SET password = '$hashed_password2' WHERE email = 'user@example.com'";

if($conn->query($update_query2)) {
    echo "<br>Password user berhasil direset!<br>";
    echo "Email: user@example.com<br>";
    echo "Password baru: user123";
} else {
    echo "<br>Gagal reset password user: " . $conn->error;
}
?>