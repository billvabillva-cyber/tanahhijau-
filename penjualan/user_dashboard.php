<?php
require_once 'config.php';

// Cek apakah user sudah login
if(!isLoggedIn()) {
    redirect('login.php');
}

// Buat koneksi baru
$conn = getConnection();

// Ambil semua produk atau berdasarkan kategori
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
if($category && in_array($category, ['buku', 'pakaian'])) {
    $query = "SELECT * FROM products WHERE category = '$category' ORDER BY created_at DESC";
} else {
    $query = "SELECT * FROM products ORDER BY created_at DESC";
}
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Tanah Hijau</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">Tanah <span>Hijau</span></a>
            <ul class="nav-links">
                <li><a href="user_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="user_dashboard.php?category=buku"><i class="fas fa-book"></i> Buku</a></li>
                <li><a href="user_dashboard.php?category=pakaian"><i class="fas fa-tshirt"></i> Pakaian</a></li>
                <div class="user-profile">
                    <div class="profile-toggle" id="profileToggle">
                        <i class="fas fa-user-circle"></i>
                        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="profile-menu" id="profileMenu">
                        <a href="user_dashboard.php"><i class="fas fa-user"></i> Profil Saya</a>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <section class="store-details">
            <h2><i class="fas fa-user"></i> Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>Ini adalah dashboard user Anda. Di sini Anda dapat melihat semua produk yang tersedia di toko kami.</p>
            
            <?php if($category): ?>
                <p>Menampilkan produk kategori: <strong><?php echo ucfirst($category); ?></strong></p>
                <a href="user_dashboard.php" class="btn btn-detail">Tampilkan Semua Produk</a>
            <?php else: ?>
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <a href="user_dashboard.php?category=buku" class="btn btn-login"><i class="fas fa-book"></i> Lihat Buku</a>
                    <a href="user_dashboard.php?category=pakaian" class="btn btn-register"><i class="fas fa-tshirt"></i> Lihat Pakaian</a>
                </div>
            <?php endif; ?>
        </section>

        <!-- Products Section -->
        <section class="products-section">
            <h2>Produk <?php echo $category ? ucfirst($category) : 'Tersedia'; ?></h2>
            <div class="products-grid">
                <?php if($result->num_rows > 0): ?>
                    <?php while($product = $result->fetch_assoc()): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo $product['image'] ? 'uploads/' . $product['image'] : 'https://via.placeholder.com/300x200?text=' . urlencode($product['name']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <div class="product-price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                                <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-detail">Lihat Detail</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                        <p>Tidak ada produk yang tersedia saat ini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Tanah Hijau</h3>
                    <p>Layanan belanja online terpercaya.</p>
                </div>
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <p><i class="fas fa-phone"></i> 085211684250</p>
                    <p><i class="fas fa-envelope"></i> fansbolakaos@gmail.com</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Profile dropdown toggle
        const profileToggle = document.getElementById('profileToggle');
        const profileMenu = document.getElementById('profileMenu');
        
        profileToggle.addEventListener('click', function() {
            profileMenu.classList.toggle('active');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!profileToggle.contains(event.target) && !profileMenu.contains(event.target)) {
                profileMenu.classList.remove('active');
            }
        });
    </script>
</body>
</html>
<?php
// Tutup koneksi setelah selesai
$conn->close();
?>