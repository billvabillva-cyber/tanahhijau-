<?php
require_once 'config.php';

// Cek apakah user adalah admin
if(!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

if(!isset($_GET['id'])) {
    redirect('admin_dashboard.php');
}

$product_id = sanitize($_GET['id']);

// Buat koneksi database
$conn = getConnection();

// Ambil data produk untuk mendapatkan nama gambar
$query = "SELECT * FROM products WHERE id = '$product_id'";
$result = $conn->query($query);

if($result->num_rows > 0) {
    $product = $result->fetch_assoc();
    
    // Hapus gambar jika ada
    if($product['image'] && file_exists('uploads/' . $product['image'])) {
        unlink('uploads/' . $product['image']);
    }
    
    // Hapus dari database
    $delete_query = "DELETE FROM products WHERE id = '$product_id'";
    
    if($conn->query($delete_query)) {
        $_SESSION['success'] = 'Produk berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus produk!';
    }
}

$conn->close();

// Redirect kembali ke halaman sebelumnya
if(isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    redirect('admin_dashboard.php');
}
exit();
?>