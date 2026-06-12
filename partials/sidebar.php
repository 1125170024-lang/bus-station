<?php
require_once __DIR__ . '/../config/session.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
 $current = basename($_SERVER['PHP_SELF']);
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">

<aside class="admin-sidebar" id="adminSidebar">
    <div class="text-center py-3 border-bottom border-secondary">
        <a href="dashboard.php" class="text-decoration-none">
            <span class="fw-bold fs-5" style="color:var(--primary)">Bus</span><span class="fw-bold fs-5 text-white">Station</span>
        </a>
        <div class="text-muted mt-1" style="font-size:0.75rem;">Admin Panel</div>
    </div>
    <nav class="nav flex-column mt-3">
        <a class="nav-link <?= $current == 'dashboard.php' ? 'sidebar-active' : '' ?>" href="dashboard.php">
            <i class="bi bi-grid-1x2 me-2"></i>Dashboard
        </a>
        <a class="nav-link <?= $current == 'armada.php' ? 'sidebar-active' : '' ?>" href="armada.php">
            <i class="bi bi-bus-front me-2"></i>Armada
        </a>
        <a class="nav-link <?= $current == 'rute.php' ? 'sidebar-active' : '' ?>" href="rute.php">
            <i class="bi bi-signpost-split me-2"></i>Rute
        </a>
        <a class="nav-link <?= $current == 'jadwal.php' ? 'sidebar-active' : '' ?>" href="jadwal.php">
            <i class="bi bi-calendar3 me-2"></i>Jadwal
        </a>
        <a class="nav-link <?= $current == 'tiket.php' ? 'sidebar-active' : '' ?>" href="tiket.php">
            <i class="bi bi-ticket-perforated me-2"></i>Tiket
        </a>
        <a class="nav-link <?= $current == 'pemesanan.php' ? 'sidebar-active' : '' ?>" href="pemesanan.php">
            <i class="bi bi-cart-check me-2"></i>Pemesanan
        </a>
        <a class="nav-link <?= $current == 'user.php' ? 'sidebar-active' : '' ?>" href="user.php">
            <i class="bi bi-people me-2"></i>User
        </a>
        <a class="nav-link <?= $current == 'pembayaran.php' ? 'sidebar-active' : '' ?>" href="pembayaran.php">
            <i class="bi bi-credit-card me-2"></i>Pembayaran
        </a>
        <div class="border-bottom border-secondary my-2 mx-3"></div>
        <a class="nav-link" href="<?= BASE_URL ?>index.php" target="_blank">
            <i class="bi bi-globe me-2"></i>Lihat Website
        </a>
        <a class="nav-link text-danger" href="<?= BASE_URL ?>logout.php">
            <i class="bi bi-box-arrow-left me-2"></i>Keluar
        </a>
        <div class="px-3 mt-4">
            <button class="dark-toggle w-100" onclick="toggleDarkMode()" style="border-radius:8px;width:100%;">
                <i class="bi <?= $darkMode == '1' ? 'bi-sun' : 'bi-moon' ?> me-2"></i>
                <?= $darkMode == '1' ? 'Light Mode' : 'Dark Mode' ?>
            </button>
        </div>
    </nav>
</aside>

<!-- Mobile toggle -->
<button class="btn btn-dark d-lg-none position-fixed top-0 start-0 m-2 z-3" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
    <i class="bi bi-list fs-4"></i>
</button>