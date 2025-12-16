<?php
session_start();
include "config.php";
include "class/Database.php";
include "class/Form.php";

// Routing dari PATH_INFO
$path = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '/home/index';
$segments = explode('/', trim($path, '/'));
$mod = isset($segments[0]) ? $segments[0] : 'home';
$page = isset($segments[1]) ? $segments[1] : 'index';

// Cek Session Login
$public_pages = ['home', 'user']; // Halaman yang bisa diakses tanpa login

if (!in_array($mod, $public_pages)) {
    if (!isset($_SESSION['is_login'])) {
        header("Location: /lab11_php_oop/user/login");
        exit();
    }
}

// Load template dan file modul
$file = "module/{$mod}/{$page}.php";

if (file_exists($file)) {
    // Jangan load header/footer untuk halaman login
    if ($mod == 'user' && $page == 'login') {
        include $file;
    } else {
        include "template/header.php";
        include $file;
        include "template/footer.php";
    }
} else {
    echo "<h3>Halaman tidak ditemukan: {$mod}/{$page}</h3>";
}
?>