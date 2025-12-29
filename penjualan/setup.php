<?php
// Koneksi ke MySQL
$host = 'localhost';
$user = 'root';
$pass = ''; // Sesuaikan dengan password MySQL Anda

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi MySQL gagal: " . $conn->connect_error);
}

// Buat database
$sql = "CREATE DATABASE IF NOT EXISTS tanah_hijau_db";
if ($conn->query($sql) === TRUE) {
    echo "✓ Database berhasil dibuat<br>";
} else {
    echo "✗ Error membuat database: " . $conn->error . "<br>";
}

// Pilih database
$conn->select_db('tanah_hijau_db');

// Buat tabel users
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "✓ Tabel users berhasil dibuat<br>";
} else {
    echo "✗ Error membuat tabel users: " . $conn->error . "<br>";
}

// Buat tabel products
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('buku', 'pakaian') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    whatsapp_link VARCHAR(255),
    shopee_link VARCHAR(255),
    is_recommended BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "✓ Tabel products berhasil dibuat<br>";
} else {
    echo "✗ Error membuat tabel products: " . $conn->error . "<br>";
}

// Insert admin user (password plain text)
$sql = "INSERT IGNORE INTO users (username, email, password, user_type) 
        VALUES ('Admin', 'admin@tanahhijau.com', 'admin123', 'admin')";
        
if ($conn->query($sql) === TRUE) {
    echo "✓ Admin user berhasil dibuat<br>";
    echo "&nbsp;&nbsp;&nbsp;&nbsp;Email: <strong>admin@tanahhijau.com</strong><br>";
    echo "&nbsp;&nbsp;&nbsp;&nbsp;Password: <strong>admin123</strong><br>";
} else {
    echo "✗ Error membuat admin: " . $conn->error . "<br>";
}

// Insert sample user
$sql = "INSERT IGNORE INTO users (username, email, password) 
        VALUES ('John Doe', 'user@example.com', 'user123')";
        
if ($conn->query($sql) === TRUE) {
    echo "✓ Sample user berhasil dibuat<br>";
    echo "&nbsp;&nbsp;&nbsp;&nbsp;Email: <strong>user@example.com</strong><br>";
    echo "&nbsp;&nbsp;&nbsp;&nbsp;Password: <strong>user123</strong><br>";
} else {
    echo "✗ Error membuat user: " . $conn->error . "<br>";
}

// Insert sample products
$products = [
    "('Buku Tanaman Organik', 'buku', 85000, 'Buku panduan lengkap menanam tanaman organik untuk pemula.', 'buku1.jpg', 'https://wa.me/6281234567890', 'https://shopee.co.id/buku-tanaman-organik', TRUE)",
    "('Kaun Hijau Organik', 'pakaian', 120000, 'Kaun berkualitas tinggi dari bahan organik, nyaman dan ramah lingkungan.', 'kaun1.jpg', 'https://wa.me/6281234567890', 'https://shopee.co.id/kaun-hijau-organik', TRUE)",
    "('Panduan Berkebun Modern', 'buku', 95000, 'Teknik berkebun modern untuk hasil maksimal.', 'buku2.jpg', 'https://wa.me/6281234567890', 'https://shopee.co.id/panduan-berkebun-modern', FALSE)",
    "('Kemeja Linen Organik', 'pakaian', 185000, 'Kemeja pria dari linen organik, cocok untuk kegiatan outdoor.', 'kemeja1.jpg', 'https://wa.me/6281234567890', 'https://shopee.co.id/kemeja-linen-organik', TRUE)"
];

echo "✓ Menambahkan sample produk:<br>";
foreach ($products as $product) {
    $sql = "INSERT IGNORE INTO products (name, category, price, description, image, whatsapp_link, shopee_link, is_recommended) VALUES $product";
    if ($conn->query($sql) === TRUE) {
        echo "&nbsp;&nbsp;&nbsp;&nbsp;✓ Produk berhasil ditambahkan<br>";
    } else {
        echo "&nbsp;&nbsp;&nbsp;&nbsp;✗ Error menambahkan produk: " . $conn->error . "<br>";
    }
}

echo "<br><h2 style='color: green;'>✅ Setup selesai!</h2>";
echo "<p>Sistem siap digunakan. Klik link di bawah untuk login:</p>";
echo "<a href='login.php' style='display: inline-block; background: #2e7d32; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px;'>Login Sekarang</a>";

// TIDAK menutup koneksi di sini
// $conn->close(); // JANGAN gunakan ini
?>