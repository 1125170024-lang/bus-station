<?php
require_once 'config/session.php';
require_once 'config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';

 $asal = isset($_GET['asal']) ? mysqli_real_escape_string($koneksi, $_GET['asal']) : '';
 $tujuan = isset($_GET['tujuan']) ? mysqli_real_escape_string($koneksi, $_GET['tujuan']) : '';
 $tanggal = isset($_GET['tanggal']) ? mysqli_real_escape_string($koneksi, $_GET['tanggal']) : date('Y-m-d');

 $query = "SELECT j.id, r.asal, r.tujuan, r.jarak, a.nama_armada, a.tipe, 
          j.jam_berangkat, j.jam_tiba, j.harga,
          (SELECT COUNT(*) FROM kursi k WHERE k.jadwal_id = j.id AND k.status = 'tersedia') as sisa_kursi
          FROM jadwal j 
          JOIN rute r ON j.rute_id = r.id 
          JOIN armada a ON j.armada_id = a.id 
          WHERE 1=1";

if ($asal) $query .= " AND r.asal = '$asal'";
if ($tujuan) $query .= " AND r.tujuan = '$tujuan'";
 $query .= " ORDER BY j.jam_berangkat";

 $jadwal = mysqli_query($koneksi, $query);

// Get unique cities for filter
 $cities = mysqli_query($koneksi, "SELECT DISTINCT asal FROM rute UNION SELECT DISTINCT tujuan FROM rute");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Tiket - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">

<?php require_once 'partials/navbar.php'; ?>

<section class="section-padding" style="padding-top:120px;">
    <div class="container">
        <!-- Filter Bar -->
        <div class="card card-custom mb-4 animate-on-scroll">
            <div class="card-body p-4">
                <form method="GET" action="tiket.php">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Kota Asal</label>
                            <select name="asal" class="form-select">
                                <option value="">Semua Kota</option>
                                <?php while($c = mysqli_fetch_assoc($cities)): ?>
                                <option value="<?= $c['asal'] ?>" <?= $asal == $c['asal'] ? 'selected' : '' ?>><?= $c['asal'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Kota Tujuan</label>
                            <?php mysqli_data_seek($cities, 0); ?>
                            <select name="tujuan" class="form-select">
                                <option value="">Semua Kota</option>
                                <?php while($c = mysqli_fetch_assoc($cities)): ?>
                                <option value="<?= $c['asal'] ?>" <?= $tujuan == $c['asal'] ? 'selected' : '' ?>><?= $c['asal'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>" min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary-custom w-100">
                                <i class="bi bi-funnel me-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 animate-on-scroll">
            <div>
                <h4 class="fw-bold mb-1">
                    <?= $asal && $tujuan ? "$asal → $tujuan" : 'Semua Rute' ?>
                </h4>
                <small class="text-body-secondary"><?= mysqli_num_rows($jadwal) ?> jadwal ditemukan &bull; <?= date('d M Y', strtotime($tanggal)) ?></small>
            </div>
        </div>

        <?php if (mysqli_num_rows($jadwal) > 0): ?>
        <div class="row g-3">
            <?php while($j = mysqli_fetch_assoc($jadwal)): 
                // Calculate duration
                $berangkat = strtotime($j['jam_berangkat']);
                $tiba = strtotime($j['jam_tiba']);
                $durasi = $tiba - $berangkat;
                $jam = floor($durasi / 3600);
                $menit = floor(($durasi % 3600) / 60);
            ?>
            <div class="col-12 animate-on-scroll">
                <div class="ticket-card">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-3 col-md-4">
                            <div class="fw-bold" style="font-size:1.3rem;"><?= $j['jam_berangkat'] ?></div>
                            <div class="text-body-secondary small"><?= $j['asal'] ?></div>
                        </div>
                        <div class="col-lg-2 col-md-4 text-center">
                            <small class="text-body-secondary"><?= $jam ?>j <?= $menit ?>m</small>
                            <div class="my-1" style="height:2px;background:var(--primary);opacity:0.3;"></div>
                            <small class="text-body-secondary" style="font-size:0.75rem;"><?= $j['nama_armada'] ?></small>
                        </div>
                        <div class="col-lg-3 col-md-4">
                            <div class="fw-bold" style="font-size:1.3rem;"><?= $j['jam_tiba'] ?></div>
                            <div class="text-body-secondary small"><?= $j['tujuan'] ?></div>
                        </div>
                        <div class="col-lg-2 col-6 text-center">
                            <span class="badge rounded-pill" style="background:rgba(186,0,0,0.1);color:var(--primary);"><?= $j['tipe'] ?></span>
                            <div class="small text-body-secondary mt-1">
                                <i class="bi bi-person"></i> <?= $j['sisa_kursi'] ?> kursi
                            </div>
                        </div>
                        <div class="col-lg-2 col-6 text-end">
                            <div class="fw-bold" style="color:var(--primary);font-size:1.2rem;">Rp <?= number_format($j['harga'],0) ?></div>
                            <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="pemesanan/pemesanan.php?jadwal_id=<?= $j['id'] ?>" class="btn btn-primary-custom btn-sm mt-2">Pesan Tiket</a>
                            <?php else: ?>
                            <a href="login.php?redirect=pemesanan/pemesanan.php?jadwal_id=<?= $j['id'] ?>" class="btn btn-primary-custom btn-sm mt-2">Pesan Tiket</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5 animate-on-scroll">
            <i class="bi bi-search display-1 text-body-secondary"></i>
            <h5 class="mt-3 fw-bold">Tidak Ada Jadwal Ditemukan</h5>
            <p class="text-body-secondary">Coba ubah filter pencarian Anda</p>
            <a href="tiket.php" class="btn btn-primary-custom">Lihat Semua Jadwal</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>