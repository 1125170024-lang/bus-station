<?php
require_once __DIR__ . '/../config/session.php';
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';
 $current = basename($_SERVER['PHP_SELF']);
 $isPemesanan = strpos($_SERVER['PHP_SELF'], '/pemesanan/') !== false;

// Jika berada di folder pemesanan/, gunakan ../ sebagai base
 $navBase = $isPemesanan ? '../' : '';
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="<?= $navBase ?>index.php">Bus<span>Station</span></a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= ($current == 'index.php' && !$isPemesanan) ? 'active' : '' ?>" href="<?= $navBase ?>index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current == 'armada.php' && !$isPemesanan) ? 'active' : '' ?>" href="<?= $navBase ?>armada.php">Armada</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current == 'layanan.php' && !$isPemesanan) ? 'active' : '' ?>" href="<?= $navBase ?>layanan.php">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current == 'kontak.php' && !$isPemesanan) ? 'active' : '' ?>" href="<?= $navBase ?>kontak.php">Kontak</a>
                </li>
                <li class="nav-item ms-2">
                    <button class="dark-toggle" onclick="toggleDarkMode()" title="Toggle Dark Mode">
                        <i class="bi <?= $darkMode == '1' ? 'bi-sun' : 'bi-moon' ?>"></i>
                    </button>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= $navBase ?>pemesanan/tiket_saya.php"><i class="bi bi-ticket-perforated me-2"></i>Tiket Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= $navBase ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item ms-2">
                    <a class="btn btn-primary-custom btn-sm px-3" href="<?= $navBase ?>login.php">Masuk</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Mobile Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileNav" style="background:#111;color:#fff;">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title text-white">Bus<span style="color:var(--primary)">Station</span></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link text-white" href="<?= $navBase ?>index.php">Beranda</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="<?= $navBase ?>armada.php">Armada</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="<?= $navBase ?>layanan.php">Layanan</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="<?= $navBase ?>kontak.php">Kontak</a></li>
            <li class="nav-item my-2">
                <button class="dark-toggle" onclick="toggleDarkMode()">
                    <i class="bi bi-moon"></i>
                </button>
            </li>
            <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link text-white" href="<?= $navBase ?>pemesanan/tiket_saya.php">Tiket Saya</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="<?= $navBase ?>logout.php">Keluar</a></li>
            <?php else: ?>
            <li class="nav-item mt-2"><a class="btn btn-primary-custom w-100" href="<?= $navBase ?>login.php">Masuk</a></li>
            <?php endif; ?>
        </ul>
    </div>
</div>