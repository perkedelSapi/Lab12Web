<!DOCTYPE html>
<html>
<head>
    <title>Framework OOP Modular</title>
    <!-- Tambahkan Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
<div class="container">
    <h2 class="mt-3">Lab 11 PHP OOP</h2>
    <hr>
    
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="/lab11_php_oop/home/index">Home</a>
                    </li>
                    <?php if (isset($_SESSION['is_login'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/lab11_php_oop/artikel/index">Data Artikel</a>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['is_login'])): ?>
                        <!-- MENU PROFIL BARU -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" 
                               data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> 
                                <?= $_SESSION['nama'] ?? 'User' ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/lab11_php_oop/user/profile">
                                        <i class="bi bi-person"></i> Profil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
<!-- Di header.php -->
<a class="nav-link" href="/lab11_php_oop/user/logout">
    Logout (<?= $_SESSION['nama'] ?>)
</a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/lab11_php_oop/user/login">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
