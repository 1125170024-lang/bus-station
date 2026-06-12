<?php
require_once 'config/session.php';
require_once 'config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';

 $ruteData = mysqli_query($koneksi, "
    SELECT r.id as rute_id, r.asal, r.tujuan, r.jarak, 
           a.nama_armada, a.tipe,
           MIN(j.jam_berangkat) as jam_berangkat, 
           MAX(j.jam_tiba) as jam_tiba,
           MIN(j.harga) as harga_min,
           (SELECT COUNT(*) FROM kursi k JOIN jadwal j2 ON k.jadwal_id = j2.id 
            WHERE j2.rute_id = r.id AND k.status = 'tersedia' LIMIT 1) as sisa_kursi
    FROM rute r 
    JOIN jadwal j ON r.id = j.rute_id 
    JOIN armada a ON j.armada_id = a.id 
    GROUP BY r.id
    ORDER BY r.id
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan & Rute - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">

<?php require_once 'partials/navbar.php'; ?>

<section class="section-padding" style="padding-top:120px;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(186,0,0,0.1);color:var(--primary);font-weight:600;">Layanan Kami</span>
            <h2 class="section-title animate-on-scroll">Rute & Jadwal Bus</h2>
            <p class="section-subtitle animate-on-scroll">Temukan rute perjalanan yang sesuai dengan kebutuhan Anda</p>
        </div>

        <div class="row g-4">
            <?php while($r = mysqli_fetch_assoc($ruteData)): ?>
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="route-card h-100 d-flex flex-column">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="step-number flex-shrink-0" style="width:48px;height:48px;font-size:1rem;">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div>
                            <div class="route-name"><?= $r['asal'] ?> → <?= $r['tujuan'] ?></div>
                            <small class="text-body-secondary"><?= number_format($r['jarak'],0) ?> km</small>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="p-2 rounded-3" style="background:rgba(186,0,0,0.05);">
                                <small class="text-body-secondary d-block">Bus</small>
                                <strong class="small"><?= $r['nama_armada'] ?></strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-3" style="background:rgba(186,0,0,0.05);">
                                <small class="text-body-secondary d-block">Tipe</small>
                                <strong class="small"><?= $r['tipe'] ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <small class="text-body-secondary">Berangkat</small><br>
                            <strong><?= $r['jam_berangkat'] ?></strong>
                        </div>
                        <div class="text-center">
                            <i class="bi bi-arrow-right" style="color:var(--primary);"></i>
                        </div>
                        <div class="text-end">
                            <small class="text-body-secondary">Tiba</small><br>
                            <strong><?= $r['jam_tiba'] ?></strong>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                        <div>
                            <div class="route-price">Rp <?= number_format($r['harga_min'],0) ?></div>
                            <small class="text-body-secondary"><?= $r['sisa_kursi'] ?> kursi tersisa</small>
                        </div>
                        <a href="tiket.php?asal=<?= $r['asal'] ?>&tujuan=<?= $r['tujuan'] ?>" class="btn btn-primary-custom btn-sm">
                            Lihat Jadwal
                        </a>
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