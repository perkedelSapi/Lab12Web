# Praktikum 12: Autentikasi dan Session

## Nama: Albhani Fadillah Haryady
## NIM: 312410130
## Kelas: TI 24 A1

### langkah-langkah 
### A. Persiapan Database
Kita membutuhkan tabel untuk menyimpan data pengguna (admin).
### 1. Buat Tabel users
Jalankan SQL berikut di phpMyAdmin pada database latihan_oop:
```
CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) NOT NULL,
password VARCHAR(255) NOT NULL,
nama VARCHAR(100)
);
```
![1](gambar/1.png)
### 2. Insert Data Dummy (User Admin)
Password harus di-hash (dienkripsi). Untuk contoh ini, kita buat user dengan password
"admin123".
Jalankan SQL ini:
``` 
-- Password hash dari "admin123"
INSERT INTO users (username, password, nama)
VALUES ('admin', '$2y$10$uWdZ2x.hQfGqGz/..q7wue.3/a/e/e/e/e/e/e/e/e/e/e',
'Administrator'); 
```
Catatan: Hash di atas dihasilkan menggunakan password_hash('admin123',
PASSWORD_DEFAULT).
![2](gambar/2.png)

### B. Update Routing (index.php)
Kita perlu memodifikasi index.php agar mengecek apakah user sudah login atau belum
sebelum membuka halaman tertentu.
Buka dan edit file index.php:
``` php
<?php
session_start(); // 1. Aktifkan session di baris paling atas
include "config.php";
include "class/Database.php";
include "class/Form.php";

// ... (Kode routing sebelumnya) ...
$path = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '/home/index';
$segments = explode('/', trim($path, '/'));
$mod = isset($segments[0]) ? $segments[0] : 'home';
$page = isset($segments[1]) ? $segments[1] : 'index';

// 2. Cek Session Login
// Halaman yang boleh diakses tanpa login: home, dan modul user (login)
$public_pages = ['home', 'user'];

if (!in_array($mod, $public_pages)) {
    // Jika tidak ada session is_login, lempar ke halaman login
    if (!isset($_SESSION['is_login'])) {
        header('Location: ' . 'user/login'); // Sesuaikan dengan base url jika perlu
        exit();
    }
}

// ... (Kode include template dan file modul) ...
$file = "module/{$mod}/{$page}.php";

if (file_exists($file)) {
    // Jangan load header/footer jika sedang di halaman login (opsional, agar tampilan bersih)
    if ($mod == 'user' && $page == 'login') {
        include $file;
    } else {
        include "template/header.php";
        include $file;
        include "template/footer.php";
    }
} else {
    echo "Halaman tidak ditemukan.";
}
?>
```
### C. Membuat Modul User (Login & Logout)
Buat folder baru: module/user/.
### 1. File: module/user/login.php
Halaman ini berisi Form Login dan logika pemrosesan saat tombol submit ditekan.
``` php
<?php
// Cek jika sudah login, langsung ke home
if (isset($_SESSION['is_login'])) {
    header('Location: ../home/index');
    exit;
}

$message = "";

// Logika Proses Login
if ($_POST) {
    $db = new Database();
    
    // Ambil input dan sanitasi (basic)
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Query cari user berdasarkan username
    // Perhatikan: query() di class Database praktikum 10 mengembalikan objek mysqli_result
    $sql = "SELECT * FROM users WHERE username = '{$username}' LIMIT 1";
    $result = $db->query($sql);
    $data = $result->fetch_assoc();
    
    // Verifikasi password
    if ($data && password_verify($password, $data['password'])) {
        // Login Sukses: Set Session
        $_SESSION['is_login'] = true;
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama'] = $data['nama'];
        
        // Redirect ke halaman admin/artikel
        header('Location: ../artikel/index');
        exit;
    } else {
        $message = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .login-container { 
            max-width: 400px; 
            margin: 100px auto; 
            padding: 20px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
            border-radius: 8px; 
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h3 class="text-center mb-4">Login User</h3>
        
        <?php if ($message): ?>
            <div class="alert alert-danger"><?= $message ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
        </form>
        
        <div class="mt-3 text-center">
            <a href="../home/index">Kembali ke Home</a>
        </div>
    </div>
</body>
</html>
```
### 2. File: module/user/logout.php
File untuk menghapus session.
``` php
<?php
session_destroy();
header('Location: ../user/login');
exit;
?>
```
### D. Penyesuaian Tampilan (Header)
Kita perlu mengubah template/header.php agar menu navigasi berubah dinamis:
- Jika Belum Login: Tampilkan menu Home dan Login.
- jika Sudah Login: Tampilkan menu Home, Artikel, dan Logout.
Update template/header.php:
``` php
<div class="collapse navbar-collapse">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
            <a class="nav-link" href="../home/index">Home</a>
        </li>
        <?php if (isset($_SESSION['is_login'])): ?>
            <li class="nav-item">
                <a class="nav-link" href="../artikel/index">Data Artikel</a>
            </li>
        <?php endif; ?>
    </ul>
    
    <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['is_login'])): ?>
            <li class="nav-item">
                <a class="nav-link" href="../user/logout">
                    Logout (<?= $_SESSION['nama'] ?>)
                </a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="../user/login">Login</a>
            </li>
        <?php endif; ?>
    </ul>
</div>
```
### E. Langkah Uji Coba
### 1. Akses Halaman Artikel (Tanpa Login):
Buka browser: http://localhost/lab11_php_oop/artikel/index.
Hasil: Kamu seharusnya otomatis terlempar (redirect) ke halaman user/login.
![3](gambar/3.png)
### 2. Lakukan Login:
Masukkan username: admin dan password: admin123.
![4](gambar/4.png)
Hasil: Jika sukses, kamu akan diarahkan ke halaman artikel, dan di pojok kanan atas
muncul menu "Logout (Administrator)".
![5](gambar/5.png)
### 3. Akses CRUD:
Coba tambah, edit, atau hapus data. Semua harus berjalan normal.
#### Tambah 
![6](gambar/6.png)
![7](gambar/7.png)
#### Edit
![8](gambar/8.png)
![9](gambar/9.png)
#### Hapus
![10](gambar/10.png)
![11](gambar/11.png)
### 4. Logout:
Klik menu Logout. Kamu akan kembali ke halaman login.
![3](gambar/3.png)

### F. Tugas Praktikum
### 1. Tambahkan fitur "Profil". Buat halaman di module/user/profile.php yang menampilkan data user yang sedang login (Nama, Username) dan form untuk mengubah Password.
### 2. Implementasikan logika enkripsi password (password_hash) saat mengubah password di fitur profil tersebut.

==================================================================
![12](gambar/12.png)
![13](gambar/13.png)
![14](gambar/14.png)
![15](gambar/15.png)
![16](gambar/16.png)