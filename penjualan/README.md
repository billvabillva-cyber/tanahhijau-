# Tanah Hijau E-Commerce

Website e-commerce untuk toko Tanah Hijau yang menjual produk-produk ramah lingkungan dan organik.

## Fitur Utama

1. **Halaman Awal (Index)**
   - Navbar dengan logo toko dan menu
   - Dashboard awal dengan detail toko
   - Jenis produk (buku dan pakaian) - hanya bisa diakses setelah login
   - Produk rekomendasi dengan foto, nama, harga, dan tombol detail
   - Footer dengan informasi kontak dan media sosial

2. **Register & Login**
   - Form register dengan username, email, dan password
   - Form login dengan email dan password
   - Akun admin default: admin@tanahhijau.com / admin123
   - Akun user default: user@example.com / user123

3. **Dashboard User**
   - Navbar khusus user
   - Tampilan semua produk dari admin
   - Filter produk berdasarkan kategori
   - Tombol lihat detail produk
   - Dropdown profil user dengan menu logout

4. **Dashboard Admin**
   - Navbar khusus admin
   - Statistik: total produk, produk buku, produk pakaian
   - Tabel produk dengan fitur kelola (edit/hapus)
   - Tabel data user yang terdaftar
   - Tombol tambah produk

5. **Detail Produk**
   - Foto produk
   - Deskripsi lengkap
   - Harga produk
   - Tombol WhatsApp dan Shopee yang mengarah ke link masing-masing

6. **Tambah Produk (Admin)**
   - Form lengkap untuk menambah produk baru
   - Upload foto produk
   - Input link WhatsApp dan Shopee
   - Opsi untuk menjadikan produk sebagai rekomendasi

## Instalasi dan Konfigurasi

### 1. Persyaratan Sistem
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache web server
- Ekstensi PHP: mysqli, pdo_mysql, gd (untuk gambar)

### 2. Instalasi Database
1. Buat database baru di MySQL:
   ```sql
   CREATE DATABASE tanah_hijau_db;