<?php
require_once 'config.php';

// Buat koneksi baru
$conn = getConnection();

// Ambil produk rekomendasi
$recommended_query = "SELECT * FROM products WHERE is_recommended = TRUE LIMIT 6";
$recommended_result = $conn->query($recommended_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanah Hijau E-Commerce</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">Tanah <span>Hijau</span></a>
            <ul class="nav-links">
                <li><a href="index.php#dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="index.php#products"><i class="fas fa-box"></i> Jenis Produk</a></li>
                <li><a href="index.php#recommendations"><i class="fas fa-star"></i> Rekomendasi Produk</a></li>
                <div class="auth-buttons">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($_SESSION['user_type'] == 'admin'): ?>
                            <a href="admin_dashboard.php" class="btn btn-login"><i class="fas fa-user-shield"></i> Admin</a>
                        <?php else: ?>
                            <a href="user_dashboard.php" class="btn btn-login"><i class="fas fa-user"></i> Dashboard</a>
                        <?php endif; ?>
                        <a href="logout.php" class="btn btn-register"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-login"><i class="fas fa-sign-in-alt"></i> Login</a>
                        <a href="register.php" class="btn btn-register"><i class="fas fa-user-plus"></i> Register</a>
                    <?php endif; ?>
                </div>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Selamat Datang di Tanah Hijau</h1>
            <p>Platform belanja online yang menyediakan baju dan buku pilihan dengan pengalaman belanja yang praktis, nyaman, dan mudah diakses kapan saja.</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn btn-register">Daftar Sekarang</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <!-- Store Details -->
        <section id="dashboard" class="store-details">
            <h2>Detail Toko</h2>
            <p><strong>Tanah Hijau E-Commerce</strong> adalah platform jual beli online yang menyediakan berbagai pilihan baju dan buku dengan kualitas terjamin dan harga terjangkau.</p>
            <p>Kami berkomitmen memberikan pengalaman belanja yang praktis, nyaman, dan terpercaya bagi semua pelanggan.</p>
            <br>
            <p><i class="fas fa-map-marker-alt"></i> Alamat : Jalan Wuluh No. 18C, Papringan, Caturtunggal, Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta</p>
            <p><i class="fas fa-clock"></i> Jam Operasional: Senin - Minggu, 08:00 - 20:00 WIB</p>
        </section>

        <!-- Product Categories -->
        <section id="products" class="category-section">
            <h2>Jenis Produk</h2>
            <div class="categories">
                <div class="category-card">
                    <i class="fas fa-book"></i>
                    <h3>Buku</h3>
                    <p>Koleksi buku pilihan dengan beragam genre untuk kebutuhan belajar dan hiburan.</p>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="user_dashboard.php?category=buku" class="btn btn-detail">Lihat Produk</a>
                    <?php else: ?>
                        <p class="login-notice">Login untuk mengakses</p>
                        <a href="login.php" class="btn btn-login">Login</a>
                    <?php endif; ?>
                </div>
                <div class="category-card">
                    <i class="fas fa-tshirt"></i>
                    <h3>Pakaian</h3>
                    <p>Koleksi pakaian pilihan dengan desain menarik dan nyaman digunakan.</p>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="user_dashboard.php?category=pakaian" class="btn btn-detail">Lihat Produk</a>
                    <?php else: ?>
                        <p class="login-notice">Login untuk mengakses</p>
                        <a href="login.php" class="btn btn-login">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Recommended Products -->
        <section id="recommendations" class="products-section">
            <h2>Rekomendasi Produk</h2>
            <div class="products-grid">
                <?php if($recommended_result->num_rows > 0): ?>
                    <?php while($product = $recommended_result->fetch_assoc()): ?>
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
                    <p>Tidak ada produk rekomendasi saat ini.</p>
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
                    <p>Tanah Hijau adalah toko online yang menyediakan berbagai pilihan baju dan buku dengan kualitas terjamin dan harga terjangkau. Kami berkomitmen memberikan pengalaman belanja yang praktis, nyaman, dan terpercaya.</p>
                </div>
                <div class="footer-section">
                    <h3>Detail Toko</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Jalan Wuluh No. 18, Papringan, Caturtunggal, Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta.</p>
                    <p><i class="fas fa-phone"></i> 085211684250</p>
                    <p><i class="fas fa-envelope"></i> fansbolakaos@gmail.com</p>
                </div>
                <div class="footer-section">
                    <h3>Kontak Toko</h3>
                    <p><i class="fas fa-clock"></i> Senin - Minggu: 08:00 - 20:00 WIB</p>
                    <p><i class="fab fa-whatsapp"></i> +62 812-3456-7890</p>
                    <p><i class="fas fa-headset"></i> Customer Service: 08:00 - 17:00 WIB</p>
                </div>
                <div class="footer-section">
                    <h3>Media Sosial</h3>
                    <p>Ikuti kami di media sosial untuk update terbaru:</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Tanah Hijau E-Commerce. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scroll untuk link anchor
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
<?php
// Tutup koneksi setelah selesai
$conn->close();
?>