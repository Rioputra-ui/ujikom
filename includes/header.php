<?php
/**
 * Header layout bersama (Bootstrap 5 + Bootstrap Icons + Custom CSS)
 * Memenuhi NFR-I.3, NFR-I.4, NFR-I.7.
 */
$pageTitle = $pageTitle ?? 'SIMASET - Sistem Manajemen Multi-Tabel Sederhana';
$activeNav = $activeNav ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
            <i class="bi bi-layers-fill"></i>
            <span>SIMASET</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'dashboard' ? 'active fw-semibold' : '' ?>" href="index.php">
                        <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'pengguna' ? 'active fw-semibold' : '' ?>" href="create_pengguna.php">
                        <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'produk' ? 'active fw-semibold' : '' ?>" href="create_produk.php">
                        <i class="bi bi-box-seam-fill me-1"></i> Tambah Produk
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
