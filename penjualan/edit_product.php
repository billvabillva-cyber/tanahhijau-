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

// Ambil data produk
$query = "SELECT * FROM products WHERE id = '$product_id'";
$result = $conn->query($query);

if($result->num_rows == 0) {
    $conn->close();
    redirect('admin_dashboard.php');
}

$product = $result->fetch_assoc();

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $category = sanitize($_POST['category']);
    $price = sanitize($_POST['price']);
    $description = sanitize($_POST['description']);
    $whatsapp_link = sanitize($_POST['whatsapp_link']);
    $shopee_link = sanitize($_POST['shopee_link']);
    $is_recommended = isset($_POST['is_recommended']) ? 1 : 0;
    
    // Handle file upload
    $image = $product['image']; // keep existing image
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $file_type = $_FILES['image']['type'];
        
        if(in_array($file_type, $allowed_types)) {
            $image_name = time() . '_' . basename($_FILES['image']['name']);
            $target_dir = "uploads/";
            
            // Buat folder uploads jika belum ada
            if(!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            $target_file = $target_dir . $image_name;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                // Hapus gambar lama jika ada
                if($product['image'] && file_exists('uploads/' . $product['image'])) {
                    unlink('uploads/' . $product['image']);
                }
                $image = $image_name;
            }
        }
    }
    
    // Validasi
    if(empty($name) || empty($category) || empty($price)) {
        $error = 'Nama, kategori, dan harga harus diisi!';
    } elseif(!is_numeric($price) || $price <= 0) {
        $error = 'Harga harus berupa angka positif!';
    } else {
        // Update ke database
        $update_query = "UPDATE products SET 
                        name = '$name', 
                        category = '$category', 
                        price = '$price', 
                        description = '$description', 
                        image = '$image', 
                        whatsapp_link = '$whatsapp_link', 
                        shopee_link = '$shopee_link', 
                        is_recommended = '$is_recommended' 
                        WHERE id = '$product_id'";
        
        if($conn->query($update_query)) {
            $success = 'Produk berhasil diperbarui!';
            // Refresh data produk
            $query = "SELECT * FROM products WHERE id = '$product_id'";
            $result = $conn->query($query);
            $product = $result->fetch_assoc();
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Admin Tanah Hijau</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
<nav class="navbar">
    <div class="container">
        <a href="index.php" class="logo">Tanah <span>Hijau</span></a>
        <ul class="nav-links">
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="add_product.php"><i class="fas fa-plus"></i> Tambah Produk</a></li>
            <li>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
            </li>
            <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</nav>

    <!-- Edit Product Form -->
    <div class="container">
        <div class="form-container">
            <h2><i class="fas fa-edit"></i> Edit Produk</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <!-- Perbaiki bagian form di edit_product.php -->
<form method="POST" action="" enctype="multipart/form-data">
    <div class="form-group">
        <label for="name"><i class="fas fa-tag"></i> Nama Produk</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="category"><i class="fas fa-list"></i> Jenis Produk</label>
        <select id="category" name="category" required>
            <option value="buku" <?php echo ($product['category'] == 'buku') ? 'selected' : ''; ?>>Buku</option>
            <option value="pakaian" <?php echo ($product['category'] == 'pakaian') ? 'selected' : ''; ?>>Pakaian</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="price"><i class="fas fa-money-bill-wave"></i> Harga Produk</label>
        <input type="number" id="price" name="price" min="0" step="1000" value="<?php echo $product['price']; ?>" required>
    </div>
    
    <div class="form-group">
        <label for="description"><i class="fas fa-file-alt"></i> Detail Produk</label>
        <textarea id="description" name="description" rows="5"><?php echo htmlspecialchars($product['description']); ?></textarea>
    </div>
    
    <!-- Bagian Gambar dengan tampilan yang lebih baik -->
    <div class="form-group file-input-container">
        <label for="image" class="file-input-label"><i class="fas fa-image"></i> Foto Produk</label>
        
        <?php if($product['image']): ?>
            <div class="current-image">
                <p><strong>Gambar saat ini:</strong></p>
                <p>
                    <a href="uploads/<?php echo $product['image']; ?>" target="_blank" title="Klik untuk melihat gambar">
                        <i class="fas fa-external-link-alt"></i> <?php echo $product['image']; ?>
                    </a>
                </p>
                <?php if(file_exists('uploads/' . $product['image'])): ?>
                    <img src="uploads/<?php echo $product['image']; ?>" alt="Preview" style="max-width: 200px; max-height: 150px; margin-top: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <div class="file-input-wrapper">
            <input type="file" id="image" name="image" accept="image/*">
            <small class="file-input-info">Pilih file baru untuk mengubah gambar. Kosongkan jika tidak ingin mengubah gambar.</small>
        </div>
    </div>
    
    <div class="form-group">
        <label for="whatsapp_link"><i class="fab fa-whatsapp"></i> Link WhatsApp</label>
        <input type="url" id="whatsapp_link" name="whatsapp_link" value="<?php echo htmlspecialchars($product['whatsapp_link']); ?>" placeholder="https://wa.me/6281234567890">
    </div>
    
    <div class="form-group">
        <label for="shopee_link"><i class="fas fa-shopping-cart"></i> Link Shopee</label>
        <input type="url" id="shopee_link" name="shopee_link" value="<?php echo htmlspecialchars($product['shopee_link']); ?>" placeholder="https://shopee.co.id/nama-produk">
    </div>
    
    <!-- Bagian Checkbox yang diperbaiki -->
    <div class="checkbox-container">
        <label>
            <input type="checkbox" id="is_recommended" name="is_recommended" value="1" <?php echo ($product['is_recommended'] == 1) ? 'checked' : ''; ?>>
            <div>
                <span style="font-weight: 600; color: #2e7d32;">
                    <i class="fas fa-star"></i> Jadikan sebagai Produk Rekomendasi
                </span>
                <p style="font-size: 13px; color: #6c757d; margin: 5px 0 0 0;">
                    Produk rekomendasi akan ditampilkan di halaman utama untuk pengunjung.
                </p>
            </div>
        </label>
    </div>
    
    <button type="submit" class="btn btn-submit">
        <i class="fas fa-save"></i> Update Produk
    </button>
    <a href="admin_dashboard.php" class="btn btn-login" style="margin-top: 10px; display: inline-block; text-align: center;">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</form>
        </div>
    </div>
</body>
</html>
<?php
// Tutup koneksi
$conn->close();
?>