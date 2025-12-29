<?php
require_once 'config.php';

if(!isset($_GET['id'])) {
    redirect('index.php');
}

$product_id = sanitize($_GET['id']);

// Buat koneksi database
$conn = getConnection();

$query = "SELECT * FROM products WHERE id = '$product_id'";
$result = $conn->query($query);

if($result->num_rows == 0) {
    $conn->close();
    redirect('index.php');
}

$product = $result->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Tanah Hijau</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">Tanah <span>Hijau</span></a>
            <ul class="nav-links">
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="index.php#products"><i class="fas fa-box"></i> Jenis Produk</a></li>
                <li><a href="index.php#recommendations"><i class="fas fa-star"></i> Rekomendasi</a></li>
                <?php if(isLoggedIn()): ?>
                    <?php if(isAdmin()): ?>
                        <li><a href="admin_dashboard.php" class="btn btn-login"><i class="fas fa-user-shield"></i> Admin</a></li>
                    <?php else: ?>
                        <li><a href="user_dashboard.php" class="btn btn-login"><i class="fas fa-user"></i> Dashboard</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php" class="btn btn-register"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn btn-login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="register.php" class="btn btn-register"><i class="fas fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Product Detail -->
    <div class="product-detail-container">
        <div class="product-detail">
            <div class="product-detail-image">
                <img src="<?php echo $product['image'] ? 'uploads/' . $product['image'] : 'https://via.placeholder.com/500x400?text=' . urlencode($product['name']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            
            <div class="product-detail-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="product-category">
                    <i class="fas fa-tag"></i> <?php echo ucfirst($product['category']); ?>
                </div>
                <div class="product-price-large">
                    Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                </div>
                
                <div class="product-description">
                    <h3>Deskripsi Produk</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                
                <div class="product-actions">
                    <?php if($product['whatsapp_link']): ?>
                        <a href="<?php echo htmlspecialchars($product['whatsapp_link']); ?>" target="_blank" class="btn btn-whatsapp">
                            <i class="fab fa-whatsapp"></i> Hubungi via WhatsApp
                        </a>
                    <?php endif; ?>
                    
                    <?php if($product['shopee_link']): ?>
                        <a href="<?php echo htmlspecialchars($product['shopee_link']); ?>" target="_blank" class="btn btn-shopee">
                            <i class="fas fa-shopping-cart"></i> Beli di Shopee
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Tanah Hijau</h3>
                    <p>Tempat belanja online yang bisa diandalkan.</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>