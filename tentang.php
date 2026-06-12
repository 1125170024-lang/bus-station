<?php
require_once 'config/session.php';
require_once 'config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">

<?php require_once 'partials/navbar.php'; ?>

<section class="section-padding" style="padding-top:120px;">
    <div class="container">
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6 animate-on-scroll">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(186,0,0,0.1);color:var(--primary);font-weight:600;">Tentang Kami</span>
                <h2 class="section-title">Mengenal BusStation Lebih Dekat</h2>
                <p class="text-body-secondary" style="line-height:1.8;">
                    Didirikan dengan visi menghadirkan transportasi bus yang modern dan terpercaya di kawasan Jabodetabek, 
                    BusStation hadir sebagai solusi perjalanan harian masyarakat metropolitan. Kami memahami bahwa 
                    mobilitas adalah kebutuhan utama, dan kami berkomitmen memberikan layanan terbaik.
                </p>
                <p class="text-body-secondary" style="line-height:1.8;">
                    Dengan dukungan armada terbaru, sopir berpengalaman, dan sistem pemesanan digital, 
                    kami memastikan setiap perjalanan Anda berjalan dengan aman, nyaman, dan tepat waktu.
                </p>
            </div>
            <div class="col-lg-6 animate-on-scroll">
                <img src="https://picsum.photos/seed/about-team/600/500.jpg" alt="Team" class="img-fluid rounded-4 shadow">
            </div>
        </div>

        <!-- Visi Misi -->
        <div class="row g-4 mb-5">
            <div class="col-md-6 animate-on-scroll">
                <div class="card card-custom h-100 border-0">
                    <div class="card-body p-4">
                        <div class="step-number mb-3"><i class="bi bi-eye"></i></div>
                        <h4 class="fw-bold mb-3">Visi</h4>
                        <p class="text-body-secondary mb-0" style="line-height:1.8;">
                            Menjadi penyedia layanan transportasi bus terdepan di Jabodetabek yang dikenal karena 
                            kenyamanan, ketepatan waktu, dan inovasi teknologi.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-on-scroll">
                <div class="card card-custom h-100 border-0">
                    <div class="card-body p-4">
                        <div class="step-number mb-3"><i class="bi bi-bullseye"></i></div>
                        <h4 class="fw-bold mb-3">Misi</h4>
                        <ul class="text-body-secondary" style="line-height:2.2;">
                            <li>Menyediakan armada modern dan terawat</li>
                            <li>Menghadirkan sistem pemesanan yang mudah dan cepat</li>
                            <li>Mengutamakan keselamatan dan kenyamanan penumpang</li>
                            <li>Memberikan harga yang kompetitif dan transparan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values -->
        <div class="text-center mb-4 animate-on-scroll">
            <h2 class="section-title">Nilai-Nilai Kami</h2>
        </div>
        <div class="row g-4">
            <?php 
            $values = [
                ['bi-shield-check','Keamanan','Keselamatan penumpang adalah prioritas utama kami'],
                ['bi-clock-history','Ketepatan Waktu','Jadwal yang konsisten dan dapat diandalkan'],
                ['bi-heart-fill','Kenyamanan','Armada bersih, AC dingin, kursi empuk'],
                ['bi-lightning-charge','Inovasi','Teknologi pemesanan digital yang mudah digunakan']
            ];
            foreach($values as $v): ?>
            <div class="col-lg-3 col-md-6 animate-on-scroll">
                <div class="text-center p-4">
                    <div class="step-number mb-3"><i class="bi <?= $v[0] ?>"></i></div>
                    <h6 class="fw-bold"><?= $v[1] ?></h6>
                    <p class="text-body-secondary small mb-0"><?= $v[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>