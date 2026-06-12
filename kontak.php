<?php
require_once 'config/session.php';
require_once 'config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';
 $sent = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $sent = 'Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">

<?php require_once 'partials/navbar.php'; ?>

<section class="section-padding" style="padding-top:120px;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(186,0,0,0.1);color:var(--primary);font-weight:600;">Kontak</span>
            <h2 class="section-title animate-on-scroll">Hubungi Kami</h2>
            <p class="section-subtitle animate-on-scroll">Kami siap membantu Anda kapan saja</p>
        </div>

        <!-- Contact Info Cards -->
        <div class="row g-4 mb-5">
            <?php 
            $contacts = [
                ['bi-telephone-fill','Customer Service','(021) 1234-5678','Senin - Minggu, 06:00 - 22:00'],
                ['bi-whatsapp','WhatsApp','0812-3456-7890','Chat cepat dengan tim kami'],
                ['bi-envelope-fill','Email','info@busstation.id','Respon dalam 1x24 jam'],
                ['bi-geo-alt-fill','Kantor','Jl. Terminal Utama No. 1, Jakarta Pusat','10110']
            ];
            foreach($contacts as $c): ?>
            <div class="col-lg-3 col-md-6 animate-on-scroll">
                <div class="card card-custom h-100 text-center">
                    <div class="card-body p-4">
                        <div class="step-number mx-auto mb-3"><i class="bi <?= $c[0] ?>"></i></div>
                        <h6 class="fw-bold"><?= $c[1] ?></h6>
                        <p class="mb-1 fw-semibold" style="color:var(--primary);"><?= $c[2] ?></p>
                        <small class="text-body-secondary"><?= $c[3] ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="row g-4 mb-5">
            <!-- Contact Form -->
            <div class="col-lg-6 animate-on-scroll">
                <div class="card card-custom h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Kirim Pesan</h5>
                        <?php if ($sent): ?>
                        <div class="alert alert-success border-0 rounded-3">
                            <i class="bi bi-check-circle me-2"></i><?= $sent ?>
                        </div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Nama</label>
                                    <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="email@anda.com" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Subjek</label>
                                    <input type="text" name="subjek" class="form-control" placeholder="Subjek pesan" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Pesan</label>
                                    <textarea name="pesan" class="form-control" rows="5" placeholder="Tulis pesan Anda..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="send_message" class="btn btn-primary-custom">
                                        <i class="bi bi-send me-2"></i>Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="col-lg-6 animate-on-scroll">
                <div class="map-container h-100">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.29279498812!2d106.7588945!3d-6.2297419!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta!5e0!3m2!1sid!2sid!4v1" 
                        width="100%" height="100%" style="border:0;min-height:400px;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="animate-on-scroll">
            <h4 class="fw-bold text-center mb-4">Pertanyaan Umum (FAQ)</h4>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <?php 
                        $faqs = [
                            ['Bagaimana cara memesan tiket?','Pilih rute dan tanggal di halaman Beranda, lalu klik "Cari Tiket". Pilih jadwal yang diinginkan, masuk ke akun, isi data penumpang, pilih kursi, dan lakukan pembayaran.'],
                            ['Apakah bisa membatalkan tiket?','Pembatalan dapat dilakukan maksimal 2 jam sebelum keberangkatan melalui halaman Tiket Saya. Dana akan dikembalikan dalam 3-5 hari kerja.'],
                            ['Metode pembayaran apa yang tersedia?','Kami menerima QRIS, Bank Transfer (BCA, BRI, Mandiri), E-wallet (GoPay, OVO, DANA), dan Virtual Account.'],
                            ['Bagaimana jika saya terlambat?','Jika terlambat lebih dari 15 menit dari jadwal, tiket akan hangus. Namun Anda bisa menukarkan tiket dengan jadwal berikutnya dengan biaya administrasi Rp 10.000.']
                        ];
                        foreach($faqs as $i => $faq): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                                    <?= $faq[0] ?>
                                </button>
                            </h2>
                            <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i == 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                                <div class="accordion-body"><?= $faq[1] ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media -->
        <div class="text-center mt-5 animate-on-scroll">
            <h6 class="fw-bold mb-3">Ikuti Kami di Media Sosial</h6>
            <div class="d-flex justify-content-center gap-3">
                <a href="#" class="btn btn-outline-custom rounded-circle" style="width:48px;height:48px;padding:0;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-instagram fs-5"></i>
                </a>
                <a href="#" class="btn btn-outline-custom rounded-circle" style="width:48px;height:48px;padding:0;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-facebook fs-5"></i>
                </a>
                <a href="#" class="btn btn-outline-custom rounded-circle" style="width:48px;height:48px;padding:0;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-twitter-x fs-5"></i>
                </a>
                <a href="#" class="btn btn-outline-custom rounded-circle" style="width:48px;height:48px;padding:0;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-youtube fs-5"></i>
                </a>
                <a href="#" class="btn btn-outline-custom rounded-circle" style="width:48px;height:48px;padding:0;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-tiktok fs-5"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>