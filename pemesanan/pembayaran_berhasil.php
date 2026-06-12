<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';
 $kode = isset($_GET['kode']) ? mysqli_real_escape_string($koneksi, $_GET['kode']) : '';

 $pemesanan = mysqli_query($koneksi, "
    SELECT p.*, GROUP_CONCAT(CONCAT(u.name, ' - ', k.nomor_kursi) SEPARATOR ', ') as penumpang_kursi, GROUP_CONCAT(k.nomor_kursi SEPARATOR ', ') as nomor_kursi_all, j.jam_berangkat, j.jam_tiba, j.harga, r.asal, r.tujuan, a.nama_armada, a.tipe, COUNT(dp.id) as jumlah_kursi, pb.metode, pb.status_pembayaran, pb.bukti_pembayaran FROM pemesanan p JOIN detail_pemesanan dp ON p.id = dp.pemesanan_id JOIN jadwal j ON dp.jadwal_id = j.id JOIN rute r ON j.rute_id = r.id JOIN armada a ON j.armada_id = a.id JOIN kursi k ON dp.kursi_id = k.id JOIN users u ON p.user_id = u.id LEFT JOIN pembayaran pb ON p.id = pb.pemesanan_id WHERE p.kode_booking = '$kode' AND p.user_id = {$_SESSION['user_id']} GROUP BY p.id
");

if (mysqli_num_rows($pemesanan) !== 1) { header('Location: tiket_saya.php'); exit(); }
 $d = mysqli_fetch_assoc($pemesanan);

function generateQRPattern($code) { $cells = []; for ($i = 0; $i < 81; $i++) { $char = substr($code, $i % strlen($code), 1); $val = ord($char); $cells[] = ($val % 3 !== 0) ? 'dark' : 'light'; } for ($r = 0; $r < 3; $r++) { for ($c = 0; $c < 3; $c++) { $cells[$r * 9 + $c] = ($r === 0 || $r === 2 || $c === 0 || $c === 2) ? 'dark' : 'light'; $cells[$r * 9 + 6 + $c] = ($r === 0 || $r === 2 || $c === 0 || $c === 2) ? 'dark' : 'light'; $cells[54 + $r * 9 + $c] = ($r === 0 || $r === 2 || $c === 0 || $c === 2) ? 'dark' : 'light'; } } return $cells; }
 $qrCells = generateQRPattern($d['kode_booking']);
 $base = '../';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">
<?php require_once $base . 'partials/navbar.php'; ?>
<section class="section-padding" style="padding-top:120px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="text-center mb-4 animate-on-scroll">
                    <?php if ($d['status_pembayaran'] === 'Menunggu Verifikasi'): ?>
                    <div class="step-number mx-auto mb-3" style="width:72px;height:72px;font-size:2rem;background:#FFA500;"><i class="bi bi-clock-history"></i></div>
                    <h3 class="fw-bold">Menunggu Verifikasi</h3>
                    <p class="text-body-secondary">Bukti pembayaran Anda sedang diverifikasi oleh admin</p>
                    <?php elseif ($d['status_pembayaran'] === 'Disetujui'): ?>
                    <div class="step-number mx-auto mb-3" style="width:72px;height:72px;font-size:2rem;background:#198754;"><i class="bi bi-check-lg"></i></div>
                    <h3 class="fw-bold">Pembayaran Disetujui</h3>
                    <p class="text-body-secondary">Tiket Anda telah aktif</p>
                    <?php else: ?>
                    <div class="step-number mx-auto mb-3" style="width:72px;height:72px;font-size:2rem;background:#DC3545;"><i class="bi bi-x-lg"></i></div>
                    <h3 class="fw-bold">Pembayaran Ditolak</h3>
                    <p class="text-body-secondary">Silakan upload ulang bukti pembayaran</p>
                    <?php endif; ?>
                </div>
                <div class="card card-custom mb-4 animate-on-scroll" id="ticketPrint">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-4"><div><span class="fw-bold fs-5" style="color:var(--primary)">Bus</span><span class="fw-bold fs-5">Station</span></div><div class="text-end"><small class="text-body-secondary d-block">Kode Booking</small><span class="fw-bold fs-5" style="color:var(--primary);cursor:pointer;" onclick="copyBooking('<?= $d['kode_booking'] ?>')"><?= $d['kode_booking'] ?></span><i class="bi bi-clipboard ms-1 small" style="cursor:pointer;" onclick="copyBooking('<?= $d['kode_booking'] ?>')"></i></div></div>
                        <div class="row g-3 mb-4"><div class="col-5"><small class="text-body-secondary">Kota Asal</small><div class="fw-bold fs-5"><?= $d['asal'] ?></div><small class="text-body-secondary"><?= $d['jam_berangkat'] ?></small></div><div class="col-2 text-center d-flex flex-column align-items-center justify-content-center"><i class="bi bi-arrow-right" style="color:var(--primary);font-size:1.5rem;"></i><small class="text-body-secondary"><?= $d['nama_armada'] ?></small></div><div class="col-5 text-end"><small class="text-body-secondary">Kota Tujuan</small><div class="fw-bold fs-5"><?= $d['tujuan'] ?></div><small class="text-body-secondary"><?= $d['jam_tiba'] ?></small></div></div>
                        <div class="row g-3 mb-4"><div class="col-md-4"><small class="text-body-secondary">Penumpang & Kursi</small><div class="fw-semibold small"><?= $d['penumpang_kursi'] ?></div></div><div class="col-md-4"><small class="text-body-secondary">Tanggal</small><div class="fw-semibold small"><?= date('d M Y') ?></div></div><div class="col-md-4 text-end"><small class="text-body-secondary">Total Bayar</small><div class="fw-bold" style="color:var(--primary);">Rp <?= number_format($d['total_harga'], 0) ?></div></div></div>
                        <?php if ($d['status_pembayaran'] === 'Disetujui'): ?>
                        <div class="text-center mb-4"><div class="qr-placeholder"><?php foreach($qrCells as $cell): ?><div class="qr-cell <?= $cell ?>"></div><?php endforeach; ?></div><small class="text-body-secondary d-block mt-2">Tunjukkan QR ini saat boarding</small></div>
                        <?php endif; ?>
                        <hr><div class="row g-2"><div class="col-md-4"><small class="text-body-secondary">Metode Bayar</small><div class="fw-semibold small"><?= $d['metode'] ?></div></div><div class="col-md-4"><small class="text-body-secondary">Status</small><div class="fw-semibold small" style="color:var(--primary);"><?= $d['status_pembayaran'] ?></div></div><?= $d['bukti_pembayaran'] ? '<div class="col-md-4 text-end"><small class="text-body-secondary">Bukti Pembayaran</small><a href="../uploads/bukti_pembayaran/'.$d['bukti_pembayaran'].'" target="_blank" class="text-primary small">Lihat Bukti</a></div>' : '' ?></div>
                    </div>
                </div>
                <div class="d-flex gap-3 justify-content-center animate-on-scroll"><a href="tiket_saya.php" class="btn btn-primary-custom"><i class="bi bi-ticket-perforated me-2"></i>Lihat Tiket Saya</a><?= $d['status_pembayaran'] === 'Disetujui' ? '<button onclick="printTicket()" class="btn btn-outline-custom"><i class="bi bi-printer me-2"></i>Cetak Tiket</button>' : '' ?></div>
            </div>
        </div>
    </div>
</section>
<?php require_once $base . 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>assets/js/script.js"></script>
</body>
</html>