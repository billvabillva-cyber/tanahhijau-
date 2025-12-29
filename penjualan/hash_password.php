<?php
// Script untuk membuat hash password
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo "Password: " . $password . "<br>";
echo "Hash: " . $hashed_password . "<br><br>";

$password2 = 'user123';
$hashed_password2 = password_hash($password2, PASSWORD_DEFAULT);
echo "Password: " . $password2 . "<br>";
echo "Hash: " . $hashed_password2 . "<br>";

// Verifikasi
echo "<br>Verifikasi admin123: " . (password_verify('admin123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi') ? 'Benar' : 'Salah');
echo "<br>Verifikasi user123: " . (password_verify('user123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi') ? 'Benar' : 'Salah');
?>