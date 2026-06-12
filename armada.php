<?php
require_once 'config/session.php';
require_once 'config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';
 $armada = mysqli_query($koneksi, "SELECT * FROM armada");
 $ruteCount = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM rute"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Armada - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">

<?php require_once 'partials/navbar.php'; ?>

<section class="section-padding" style="padding-top:120px;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(186,0,0,0.1);color:var(--primary);font-weight:600;">Armada Kami</span>
            <h2 class="section-title animate-on-scroll">Pilihan Armada Terbaik</h2>
            <p class="section-subtitle animate-on-scroll">Seluruh armada BusStation terawat dengan standar keselamatan tinggi</p>
        </div>

        <div class="row g-4">
            <?php while($a = mysqli_fetch_assoc($armada)): ?>
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="card card-custom h-100">
                    <img src="<?= $a['gambar'] ?>" class="card-img-top" alt="<?= $a['nama_armada'] ?>">
                    <div class="card-body d-flex flex-column">
                        <h4 class="card-title"><?= $a['nama_armada'] ?></h4>
                        <div class="mb-3">
                            <span class="badge rounded-pill" style="background:var(--primary);font-size:0.8rem;"><?= $a['tipe'] ?></span>
                        </div>
                        <p class="text-body-secondary small mb-3"><?= $a['nama_armada'] ?> adalah tipe bus <?= strtolower($a['tipe']) ?> yang dirancang untuk kenyamanan perjalanan jarak menengah di wilayah Jabodetabek.</p>
                        <div class="mb-3">
                            <h6 class="fw-bold small text-uppercase" style="letter-spacing:0.5px;">Fasilitas</h6>
                            <div>
                                <?php 
                                $fas = explode(',', $a['fasilitas']);
                                foreach($fas as $f): ?>
                                <span class="badge-facility"><?= trim($f) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="p-2 rounded-3 text-center" style="background:rgba(186,0,0,0.05);">
                                    <div class="fw-bold" style="color:var(--primary);"><?= $a['kapasitas'] ?></div>
                                    <small class="text-body-secondary">Kapasitas Kursi</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 rounded-3 text-center" style="background:rgba(186,0,0,0.05);">
                                    <div class="fw-bold" style="color:var(--primary);"><?= $ruteCount ?></div>
                                    <small class="text-body-secondary">Rute Tersedia</small>
                                </div>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <h6 class="fw-bold small text-uppercase mb-2" style="letter-spacing:0.5px;">Tingkat Kenyamanan</h6>
                            <?php 
                            $levels = ['Economy'=>3, 'Executive'=>4, 'Double Decker'=>5];
                            $lvl = $levels[$a['tipe']] ?? 3;
                            for($i=1;$i<=5;$i++): ?>
                            <i class="bi bi-star-fill me-1" style="color:<?= $i <= $lvl ? 'var(--primary)' : '#DDD' ?>;font-size:1.1rem;"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php require_once 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>