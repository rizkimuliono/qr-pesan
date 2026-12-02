<?php
/**
 * HEADER: <head>, top navbar, dan pembuka layout.
 * Variabel yang bisa diset sebelum include:
 *   $pageTitle  -> judul halaman
 *   $activeMenu -> menu sidebar yang aktif (dashboard / menu)
 */
$pageTitle  = $pageTitle  ?? 'Dashboard';
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Admin Kopi Senja</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>admin/assets/css/admin.css?v=<?= filemtime(__DIR__ . "/../assets/css/admin.css") ?>" rel="stylesheet">
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar topbar sticky-top px-3">
    <div class="d-flex align-items-center gap-2">
        <!-- Tombol buka sidebar (hanya tampil di layar kecil) -->
        <button class="btn btn-sm btn-light d-lg-none" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>
        <a class="navbar-brand fw-semibold text-white mb-0" href="<?= BASE_URL ?>admin/index.php">
            <i class="bi bi-cup-hot-fill"></i> Kopi Senja <small class="fw-light opacity-75">Admin</small>
        </a>
    </div>

    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
           data-bs-toggle="dropdown">
            <i class="bi bi-person-circle fs-4 me-1"></i>
            <span class="d-none d-sm-inline">Administrator</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow">
            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Pengaturan</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
        </ul>
    </div>
</nav>

<!-- Pembungkus layout: sidebar + konten -->
<div class="admin-wrapper d-flex">
