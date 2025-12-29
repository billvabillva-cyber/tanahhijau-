<?php
require_once 'config.php';

// Cek apakah user adalah admin
if(!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

// Buat koneksi database
$conn = getConnection();

// Hitung statistik
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_books = $conn->query("SELECT COUNT(*) as total FROM products WHERE category = 'buku'")->fetch_assoc()['total'];
$total_clothes = $conn->query("SELECT COUNT(*) as total FROM products WHERE category = 'pakaian'")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE user_type = 'user'")->fetch_assoc()['total'];

// Ambil data produk
$products_query = "SELECT * FROM products ORDER BY created_at DESC";
$products_result = $conn->query($products_query);

// Ambil data user
$users_query = "SELECT id, username, email, created_at FROM users WHERE user_type = 'user' ORDER BY created_at DESC";
$users_result = $conn->query($users_query);

// Handle bulk delete
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bulk_delete'])) {
    if(isset($_POST['selected_products']) && !empty($_POST['selected_products'])) {
        $selected_ids = $_POST['selected_products'];
        $placeholders = implode(',', array_fill(0, count($selected_ids), '?'));
        
        // Hapus gambar terlebih dahulu
        $stmt = $conn->prepare("SELECT image FROM products WHERE id IN ($placeholders)");
        $types = str_repeat('i', count($selected_ids));
        $stmt->bind_param($types, ...$selected_ids);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while($row = $result->fetch_assoc()) {
            if($row['image'] && file_exists('uploads/' . $row['image'])) {
                unlink('uploads/' . $row['image']);
            }
        }
        $stmt->close();
        
        // Hapus dari database
        $stmt = $conn->prepare("DELETE FROM products WHERE id IN ($placeholders)");
        $stmt->bind_param($types, ...$selected_ids);
        
        if($stmt->execute()) {
            $success_message = count($selected_ids) . " produk berhasil dihapus!";
        } else {
            $error_message = "Gagal menghapus produk!";
        }
        $stmt->close();
        
        // Refresh halaman setelah delete
        header("Location: admin_dashboard.php?success=" . urlencode($success_message ?? ''));
        exit();
    } else {
        $error_message = "Pilih setidaknya satu produk untuk dihapus!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Tanah Hijau</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Tambahan style untuk checkbox */
        .select-all-checkbox {
            margin-right: 8px;
        }
        .product-checkbox {
            margin: 0;
        }
        .bulk-actions-container {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
        }
    </style>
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

    <!-- Main Content -->
    <div class="container">
        <h1 style="margin: 30px 0; color: #2e7d32;">Dashboard Admin</h1>
        
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
        
        <?php if(isset($error_message)): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <!-- Statistics -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Produk</h3>
                <div class="number"><?php echo $total_products; ?></div>
            </div>
            <div class="stat-card">
                <h3>Produk Buku</h3>
                <div class="number"><?php echo $total_books; ?></div>
            </div>
            <div class="stat-card">
                <h3>Produk Pakaian</h3>
                <div class="number"><?php echo $total_clothes; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total User</h3>
                <div class="number"><?php echo $total_users; ?></div>
            </div>
        </div>
        
        <!-- Tambah Produk Button -->
        <div style="margin-bottom: 30px; display: flex; gap: 15px; align-items: center;">
            <a href="add_product.php" class="btn btn-submit"><i class="fas fa-plus"></i> Tambah Produk Baru</a>
            <a href="index.php" class="btn btn-login" class="btnloss" target="_blank"><i class="fas fa-eye"></i> Lihat Halaman User</a>
        </div>
        
        <!-- Products Table -->
        <div class="table-container">
            <div class="table-header-actions">
                <h2>Produk yang Dijual</h2>
                <div class="bulk-actions-container">
                    <form method="POST" action="" id="bulkDeleteForm" onsubmit="return confirm('Yakin ingin menghapus produk yang dipilih?')">
                        <div class="bulk-actions">
                            <div class="select-all-container">
                                <input type="checkbox" id="selectAll">
                                <label for="selectAll">Pilih Semua</label>
                            </div>
                            <button type="submit" name="bulk_delete" class="bulk-delete-btn" id="bulkDeleteBtn" disabled>
                                <i class="fas fa-trash"></i> Hapus yang Dipilih
                            </button>
                        </div>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">
                            <input type="checkbox" id="selectAllHeader" class="select-all-checkbox">
                        </th>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Rekomendasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($products_result->num_rows > 0): ?>
                        <?php while($product = $products_result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="selected_products[]" value="<?php echo $product['id']; ?>" class="product-checkbox">
                                </td>
                                <td><?php echo $product['id']; ?></td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo ucfirst($product['category']); ?></td>
                                <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if($product['is_recommended']): ?>
                                        <span style="color: green; font-weight: bold;">✓ Ya</span>
                                    <?php else: ?>
                                        <span style="color: red;">✗ Tidak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="table-actions">
                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn btn-delete" onclick="return confirm('Hapus produk ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Tidak ada produk</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </form> <!-- Tutup form di sini -->
        </div>
        
        <!-- Users Table -->
        <div class="table-container">
            <h2>Data User</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($users_result->num_rows > 0): ?>
                        <?php while($user = $users_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">Tidak ada user</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        // Select All functionality
        const selectAllHeader = document.getElementById('selectAllHeader');
        const selectAll = document.getElementById('selectAll');
        const productCheckboxes = document.querySelectorAll('.product-checkbox');
        const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
        
        // Fungsi untuk update tombol bulk delete
        function updateBulkDeleteButton() {
            const checkedCount = document.querySelectorAll('.product-checkbox:checked').length;
            bulkDeleteBtn.disabled = checkedCount === 0;
            bulkDeleteBtn.innerHTML = `<i class="fas fa-trash"></i> Hapus (${checkedCount})`;
        }
        
        // Event untuk checkbox header
        selectAllHeader.addEventListener('change', function() {
            const isChecked = this.checked;
            productCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            selectAll.checked = isChecked;
            updateBulkDeleteButton();
        });
        
        // Event untuk select all di luar tabel
        selectAll.addEventListener('change', function() {
            const isChecked = this.checked;
            productCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            selectAllHeader.checked = isChecked;
            updateBulkDeleteButton();
        });
        
        // Event untuk setiap checkbox produk
        productCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateBulkDeleteButton();
                
                // Update select all checkbox
                const allChecked = Array.from(productCheckboxes).every(cb => cb.checked);
                const anyChecked = Array.from(productCheckboxes).some(cb => cb.checked);
                
                selectAll.checked = allChecked;
                selectAllHeader.checked = allChecked;
                
                if(anyChecked && !allChecked) {
                    selectAllHeader.indeterminate = true;
                } else {
                    selectAllHeader.indeterminate = false;
                }
            });
        });
        
        // Confirm sebelum logout
        document.querySelectorAll('a[href="logout.php"]').forEach(link => {
            link.addEventListener('click', function(e) {
                if(!confirm('Yakin ingin logout?')) {
                    e.preventDefault();
                }
            });
        });
        
        // Confirm bulk delete
        document.getElementById('bulkDeleteForm').addEventListener('submit', function(e) {
            const checkedCount = document.querySelectorAll('.product-checkbox:checked').length;
            if (checkedCount === 0) {
                e.preventDefault();
                alert('Pilih setidaknya satu produk untuk dihapus!');
                return false;
            }
            return confirm(`Yakin ingin menghapus ${checkedCount} produk yang dipilih?`);
        });
        
        // Inisialisasi tombol bulk delete
        updateBulkDeleteButton();
    </script>
</body>
</html>
<?php
// Tutup koneksi
$conn->close();
?>