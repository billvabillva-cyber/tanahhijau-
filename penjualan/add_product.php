<?php
require_once 'config.php';

// Cek apakah user adalah admin
if(!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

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
    $image = '';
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
                $image = $image_name;
            } else {
                $error = 'Gagal mengupload gambar.';
            }
        } else {
            $error = 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF.';
        }
    }
    
    // Validasi
    if(empty($name) || empty($category) || empty($price)) {
        $error = 'Nama, kategori, dan harga harus diisi!';
    } elseif(!is_numeric($price) || $price <= 0) {
        $error = 'Harga harus berupa angka positif!';
    } else {
        // Buat koneksi database
        $conn = getConnection();
        
        // Insert ke database
        $query = "INSERT INTO products (name, category, price, description, image, whatsapp_link, shopee_link, is_recommended) 
                  VALUES ('$name', '$category', '$price', '$description', '$image', '$whatsapp_link', '$shopee_link', '$is_recommended')";
        
        if($conn->query($query)) {
            $success = 'Produk berhasil ditambahkan!';
            // Reset form setelah sukses
            $_POST = array();
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi!';
        }
        
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin Tanah Hijau</title>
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

    <!-- Add Product Form -->
    <div class="container">
        <div class="form-container">
            <h2><i class="fas fa-plus"></i> Tambah Produk Baru</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name"><i class="fas fa-tag"></i> Nama Produk</label>
                    <input type="text" id="name" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="category"><i class="fas fa-list"></i> Jenis Produk</label>
                    <select id="category" name="category" required>
                        <option value="">Pilih Kategori</option>
                        <option value="buku" <?php echo (isset($_POST['category']) && $_POST['category'] == 'buku') ? 'selected' : ''; ?>>Buku</option>
                        <option value="pakaian" <?php echo (isset($_POST['category']) && $_POST['category'] == 'pakaian') ? 'selected' : ''; ?>>Pakaian</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="price"><i class="fas fa-money-bill-wave"></i> Harga Produk</label>
                    <input type="number" id="price" name="price" min="0" step="1000" value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description"><i class="fas fa-file-alt"></i> Detail Produk</label>
                    <textarea id="description" name="description" rows="5"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image"><i class="fas fa-image"></i> Foto Produk</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label for="whatsapp_link"><i class="fab fa-whatsapp"></i> Link WhatsApp</label>
                    <input type="url" id="whatsapp_link" name="whatsapp_link" value="<?php echo isset($_POST['whatsapp_link']) ? htmlspecialchars($_POST['whatsapp_link']) : ''; ?>" placeholder="https://wa.me/6281234567890">
                </div>
                
                <div class="form-group">
                    <label for="shopee_link"><i class="fas fa-shopping-cart"></i> Link Shopee</label>
                    <input type="url" id="shopee_link" name="shopee_link" value="<?php echo isset($_POST['shopee_link']) ? htmlspecialchars($_POST['shopee_link']) : ''; ?>" placeholder="https://shopee.co.id/nama-produk">
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 10px;">
                        <input type="checkbox" id="is_recommended" name="is_recommended" value="1" <?php echo (isset($_POST['is_recommended']) && $_POST['is_recommended'] == '1') ? 'checked' : ''; ?>>
                        <span>Jadikan sebagai produk rekomendasi</span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-submit">Tambah Produk</button>
                <a href="admin_dashboard.php" class="btn btn-login" style="margin-top: 10px; display: inline-block; text-align: center;">Kembali ke Dashboard</a>
            </form>
        </div>
    </div>
</body>
</html>