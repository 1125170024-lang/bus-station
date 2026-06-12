<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';

 $tiket = mysqli_query($koneksi, "
    SELECT p.kode_booking, p.total_harga, p.status as status_pesan, p.created_at, GROUP_CONCAT(CONCAT(u.name, ' - ', k.nomor_kursi) SEPARATOR ', ') as penumpang_kursi, GROUP_CONCAT(k.nomor_kursi SEPARATOR ', ') as nomor_kursi_all, j.jam_berangkat, j.jam_tiba, j.harga, r.asal, r.tujuan, a.nama_armada, a.tipe, COUNT(dp.id) as jumlah_kursi, t.id as tiket_id, t.qr_code, t.status_tiket, pb.metode, pb.status_pembayaran FROM pemesanan p JOIN detail_pemesanan dp ON p.id = dp.pemesanan_id JOIN jadwal j ON dp.jadwal_id = j.id JOIN rute r ON j.rute_id = r.id JOIN armada a ON j.armada_id = a.id JOIN kursi k ON dp.kursi_id = k.id JOIN tiket t ON p.id = t.pemesanan_id JOIN users u ON p.user_id = u.id LEFT JOIN pembayaran pb ON p.id = pb.pemesanan_id WHERE p.user_id = {$_SESSION['user_id']} GROUP BY p.id ORDER BY p.created_at DESC
");

function generateQRPattern($code) { $cells = []; for ($i = 0; $i < 81; $i++) { $char = substr($code, $i % strlen($code), 1); $val = ord($char); $cells[] = ($val % 3 !== 0) ? 'dark' : 'light'; } for ($r = 0; $r < 3; $r++) { for ($c = 0; $c < 3; $c++) { $cells[$r * 9 + $c] = ($r === 0 || $r === 2 || $c === 0 || $c === 2) ? 'dark' : 'light'; $cells[$r * 9 + 6 + $c] = ($r === 0 || $r === 2 || $c === 0 || $c === 2) ? 'dark' : 'light'; $cells[54 + $r * 9 + $c] = ($r === 0 || $r === 2 || $c === 0 || $c === 2) ? 'dark' : 'light'; } } return $cells; }
 $base = '../';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">
<?php require_once $base . 'partials/navbar.php'; ?>
<section class="section-padding" style="padding-top:120px;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 animate-on-scroll"><div><h3 class="fw-bold mb-1">Tiket Saya</h3><small class="text-body-secondary"><?= mysqli_num_rows($tiket) ?> total pemesanan</small></div><a href="<?= $base ?>tiket.php" class="btn btn-primary-custom btn-sm"><i class="bi bi-plus me-1"></i>Pesan Tiket Baru</a></div>
        <?php if (mysqli_num_rows($tiket) > 0): ?>
        <div class="row g-4">
            <?php while($t = mysqli_fetch_assoc($tiket)):
                $qrCells = generateQRPattern($t['kode_booking']);
                $isActive = $t['status_pembayaran'] === 'Disetujui';
            ?>
            <div class="col-lg-6 animate-on-scroll">
                <div class="card card-custom h-100" id="ticket<?= $t['tiket_id'] ?>">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3"><span class="badge rounded-pill" style="background:var(--primary);"><?= $t['tipe'] ?></span><div class="text-end"><small class="text-body-secondary">Booking</small><div class="fw-bold" style="color:var(--primary);"><?= $t['kode_booking'] ?></div></div></div>
                        <div class="d-flex align-items-center gap-3 mb-3"><div><div class="fw-bold fs-5"><?= $t['asal'] ?></div><small class="text-body-secondary"><?= $t['jam_berangkat'] ?></small></div><div class="flex-grow-1 text-center"><i class="bi bi-arrow-right" style="color:var(--primary);"></i><div class="small text-body-secondary"><?= $t['nama_armada'] ?></div></div><div class="text-end"><div class="fw-bold fs-5"><?= $t['tujuan'] ?></div><small class="text-body-secondary"><?= $t['jam_tiba'] ?></small></div></div>
                        <div class="row g-2 mb-3"><div class="col-4"><small class="text-body-secondary">Penumpang</small><div class="small fw-semibold"><?= $t['penumpang_kursi'] ?></div></div><div class="col-4"><small class="text-body-secondary">Kursi</small><div class="small fw-semibold"><?= $t['nomor_kursi_all'] ?></div></div><div class="col-4 text-end"><small class="text-body-secondary">Total</small><div class="small fw-bold" style="color:var(--primary);">Rp <?= number_format($t['total_harga'], 0) ?></div></div></div>
                        <div class="d-flex align-items-center justify-content-between"><div><?= $isActive ? '<span class="badge rounded-pill bg-success">Disetujui</span>' : ($t['status_pembayaran'] === 'Menunggu Verifikasi' ? '<span class="badge rounded-pill bg-warning text-dark">Menunggu Verifikasi</span>' : '<span class="badge rounded-pill bg-danger">'.$t['status_pembayaran'].'</span>') ?><div class="small text-body-secondary mt-1"><?= date('d M Y', strtotime($t['created_at'])) ?></div></div><div class="d-flex gap-2"><?= $isActive ? '<div class="d-flex align-items-center gap-2"><div class="qr-placeholder" style="width:60px;height:60px;gap:1px;padding:4px;"><?php for($i=0;$i<81;$i++): ?><div class="qr-cell <?= $qrCells[$i] ?>"></div><?php endfor; ?></div><button onclick="printTicket()" class="btn btn-sm btn-outline-custom px-2"><i class="bi bi-printer"></i></button></div>' : ($t['status_pembayaran'] === 'Ditolak' ? '<a href="../tiket.php" class="btn btn-sm btn-outline-custom px-3">Upload Ulang</a>' : '<a href="../tiket.php" class="btn btn-sm btn-primary-custom px-3">Cek Status</a>') ?></div></div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5 animate-on-scroll"><i class="bi bi-ticket-perforated display-1 text-body-secondary"></i><h5 class="mt-3 fw-bold">Belum Ada Tiket</h5><p class="text-body-secondary">Anda belum memiliki tiket</p><a href="<?= $base ?>tiket.php" class="btn btn-primary-custom">Pesan Tiket Sekarang</a></div>
        <?php endif; ?>
    </div>
</section>
<?php require_once $base . 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>assets/js/script.js"></script>
</body>
</html>