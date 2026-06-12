<?php
require_once 'config/session.php';
require_once 'config/koneksi.php';

// Handle dark mode toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}

 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';

// Fetch armada for preview
 $armada = mysqli_query($koneksi, "SELECT * FROM armada LIMIT 3");
// Fetch routes for preview
 $rute = mysqli_query($koneksi, "SELECT r.*, a.nama_armada, a.tipe, MIN(j.harga) as harga_min 
    FROM rute r 
    JOIN jadwal j ON r.id = j.rute_id 
    JOIN armada a ON j.armada_id = a.id 
    GROUP BY r.id ORDER BY r.id LIMIT 5");

 $kotaList = ['Jakarta', 'Bekasi', 'Tangerang', 'Bogor', 'Depok', 'Cikarang'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BusStation - Tiket Bus Jabodetabek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">

<?php require_once 'partials/navbar.php'; ?>

<!-- HERO -->
<section class="hero-section" style="padding-top:80px;">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="hero-title fade-in-up">Perjalanan<br><span>Mudah & Nyaman</span></h1>
                <p class="hero-subtitle fade-in-up delay-1">Pesan tiket bus Jabodetabek dengan cepat. Armada modern, harga terjangkau, jadwal tersedia setiap hari.</p>
                <div class="d-flex gap-3 fade-in-up delay-2">
                    <a href="layanan.php" class="btn btn-primary-custom">Lihat Rute</a>
                    <a href="tentang.php" class="btn btn-outline-custom" style="border-color:rgba(255,255,255,0.3);color:#fff;">Tentang Kami</a>
                </div>
            </div>
            <div class="col-lg-6 fade-in-up delay-3">
                <div class="search-box">
                    <h5 class="text-white fw-bold mb-3"><i class="bi bi-search me-2"></i>Cari Tiket Bus</h5>
                    <form method="GET" action="tiket.php">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Kota Asal</label>
                                <div class="position-relative">
                                    <select name="asal" id="kota_asal" class="form-select" required>
                                        <option value="">Pilih kota asal</option>
                                        <?php foreach($kotaList as $k): ?>
                                        <option value="<?= $k ?>" <?= (isset($_GET['asal']) && $_GET['asal']==$k) ? 'selected' : '' ?>><?= $k ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button type="button" class="btn btn-sm rounded-circle" onclick="swapCities()" 
                                    style="background:rgba(255,255,255,0.1);color:#fff;border:1px solid rgba(255,255,255,0.2);width:38px;height:38px;">
                                    <i class="bi bi-arrow-down-up"></i>
                                </button>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Kota Tujuan</label>
                                <select name="tujuan" id="kota_tujuan" class="form-select" required>
                                    <option value="">Pilih kota tujuan</option>
                                    <?php foreach($kotaList as $k): ?>
                                    <option value="<?= $k ?>" <?= (isset($_GET['tujuan']) && $_GET['tujuan']==$k) ? 'selected' : '' ?>><?= $k ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Tanggal Keberangkatan</label>
                                <input type="date" name="tanggal" class="form-control" 
                                    value="<?= isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d') ?>" 
                                    min="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary-custom w-100 py-3">
                                    <i class="bi bi-search me-2"></i>Cari Tiket
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 animate-on-scroll">
                <img src="https://s1.rdbuz.com/bo-images/IDN/WM/19547/1429/GW/ML/webp/Wwa1c6.webp" alt="About" class="img-fluid rounded-4 shadow-lg">
            </div>
            <div class="col-lg-6 animate-on-scroll">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(186,0,0,0.1);color:var(--primary);font-weight:600;">Tentang Kami</span>
                <h2 class="section-title">BusStation, Partner Perjalanan Anda</h2>
                <p class="text-body-secondary mb-4" style="line-height:1.8;">
                    BusStation adalah layanan reservasi tiket bus modern yang melayani seluruh wilayah Jabodetabek. 
                    Dengan armada terbaru dan jadwal yang fleksibel, kami memastikan setiap perjalanan Anda 
                    berjalan lancar, aman, dan nyaman.
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="step-number" style="width:44px;height:44px;font-size:1rem;">5+</div>
                            <div><strong>Rute Aktif</strong><br><small class="text-body-secondary">Jabodetabek</small></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="step-number" style="width:44px;height:44px;font-size:1rem;">3</div>
                            <div><strong>Tipe Armada</strong><br><small class="text-body-secondary">Kelas Terbaik</small></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="step-number" style="width:44px;height:44px;font-size:1rem;">12+</div>
                            <div><strong>Jadwal/Hari</strong><br><small class="text-body-secondary">Fleksibel</small></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="step-number" style="width:44px;height:44px;font-size:1rem;">24/7</div>
                            <div><strong>Layanan</strong><br><small class="text-body-secondary">Selalu Siap</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CARA PEMESANAN -->
<section class="section-padding bg-white">
    <div class="container text-center">
        <h2 class="section-title animate-on-scroll">Cara Pemesanan</h2>
        <p class="section-subtitle animate-on-scroll">Pesan tiket bus dalam 4 langkah mudah</p>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 animate-on-scroll">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h6 class="fw-bold mt-2">Cari Tiket</h6>
                    <p class="text-body-secondary small mb-0">Pilih kota asal, tujuan, dan tanggal keberangkatan</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 animate-on-scroll">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h6 class="fw-bold mt-2">Pilih Jadwal</h6>
                    <p class="text-body-secondary small mb-0">Temukan jadwal yang sesuai dengan kebutuhan Anda</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 animate-on-scroll">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h6 class="fw-bold mt-2">Isi Data & Bayar</h6>
                    <p class="text-body-secondary small mb-0">Lengkapi data penumpang dan pilih metode pembayaran</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 animate-on-scroll">
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h6 class="fw-bold mt-2">Dapatkan Tiket</h6>
                    <p class="text-body-secondary small mb-0">Tiket langsung tersedia dengan QR code untuk boarding</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PREVIEW ARMADA -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title animate-on-scroll">Armada Kami</h2>
            <p class="section-subtitle animate-on-scroll">Pilihan armada terbaik untuk kenyamanan perjalanan Anda</p>
        </div>
        <div class="row g-4">
            <?php while($a = mysqli_fetch_assoc($armada)): ?>
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="card card-custom h-100">
                    <img src="<?= $a['gambar'] ?>" class="card-img-top" alt="<?= $a['nama_armada'] ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= $a['nama_armada'] ?></h5>
                        <p class="text-body-secondary small mb-3"><?= $a['tipe'] ?> &bull; <?= $a['kapasitas'] ?> kursi</p>
                        <div class="mb-3">
                            <?php 
                            $fas = explode(',', $a['fasilitas']);
                            foreach(array_slice($fas, 0, 4) as $f): ?>
                            <span class="badge-facility"><?= trim($f) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <a href="armada.php" class="btn btn-outline-custom btn-sm w-100">Selengkapnya</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-4">
            <a href="armada.php" class="btn btn-primary-custom">Lihat Semua Armada</a>
        </div>
    </div>
</section>

<!-- PREVIEW LAYANAN -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title animate-on-scroll">Rute Populer</h2>
            <p class="section-subtitle animate-on-scroll">Rute tersering dipilih penumpang BusStation</p>
        </div>
        <div class="row g-4">
            <?php while($r = mysqli_fetch_assoc($rute)): ?>
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="route-card h-100 d-flex flex-column">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="step-number" style="width:40px;height:40px;font-size:0.85rem;flex-shrink:0;">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                        <div>
                            <div class="route-name"><?= $r['asal'] ?> → <?= $r['tujuan'] ?></div>
                            <small class="text-body-secondary"><?= $r['nama_armada'] ?> &bull; <?= number_format($r['jarak'],0) ?> km</small>
                        </div>
                    </div>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <div class="route-price">Rp <?= number_format($r['harga_min'],0) ?></div>
                        <a href="tiket.php?asal=<?= $r['asal'] ?>&tujuan=<?= $r['tujuan'] ?>" class="btn btn-primary-custom btn-sm px-3">Lihat</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- TESTIMONIAL -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title animate-on-scroll">Apa Kata Mereka</h2>
            <p class="section-subtitle animate-on-scroll">Pengalaman penumpang BusStation</p>
        </div>
        <div class="row g-4">
            <?php 
            $testimonials = [
                ['name'=>'Andi Pratama','role'=>'Commuter Jakarta-Bekasi','text'=>'Bus bersih, on time, dan AC dingin. Sudah 6 bulan rutin pakai BusStation untuk ke kantor.'],
                ['name'=>'Dewi Lestari','role'=>'Mahasiswi Jakarta-Depok','text'=>'Harganya murah banget dibanding yang lain, tapi fasilitas tetap oke. Recommended!'],
                ['name'=>'Rizky Fauzan','role'=>'Karyawan Jakarta-Tangerang','text'=>'Proses pemesanan cepat, gak perlu antri di terminal. Tinggal tunjukin QR code langsung naik.']
            ];
            foreach($testimonials as $t): ?>
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="testimonial-card h-100">
                    <div class="quote-icon">"</div>
                    <p class="mb-4" style="line-height:1.8;font-size:0.95rem;"><?= $t['text'] ?></p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" 
                            style="width:44px;height:44px;background:var(--primary);"><?= strtoupper($t['name'][0]) ?></div>
                        <div>
                            <strong style="font-size:0.95rem;"><?= $t['name'] ?></strong>
                            <br><small class="text-body-secondary"><?= $t['role'] ?></small>
                        </div>
                    </div>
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