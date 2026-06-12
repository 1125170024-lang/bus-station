<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../partials/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}

 $stats = [
    'armada' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM armada"))['c'],
    'rute' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM rute"))['c'],
    'jadwal' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM jadwal"))['c'],
    'pemesanan' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pemesanan"))['c'],
    'user' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM users"))['c'],
    'pendapatan' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(total_harga),0) as c FROM pemesanan WHERE status='bayar'"))['c'],
];

 $recent = mysqli_query($koneksi, "
    SELECT p.kode_booking, u.name, r.asal, r.tujuan, p.total_harga, p.status, p.created_at
    FROM pemesanan p
    JOIN users u ON p.user_id = u.id
    JOIN detail_pemesanan dp ON p.id = dp.pemesanan_id
    JOIN jadwal j ON dp.jadwal_id = j.id
    JOIN rute r ON j.rute_id = r.id
    ORDER BY p.created_at DESC LIMIT 5
");
?>

<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Dashboard</h3>
            <small class="text-body-secondary">Selamat datang, <?= htmlspecialchars($_SESSION['admin_user']) ?></small>
        </div>
        <div class="text-body-secondary small"><i class="bi bi-calendar3 me-1"></i><?= date('d F Y') ?></div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-lg-2 col-md-4 col-6">
            <div class="stat-card bg-primary text-white">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small opacity-75">Armada</div>
                        <div class="fs-3 fw-bold"><?= $stats['armada'] ?></div>
                    </div>
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);"><i class="bi bi-bus-front"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6">
            <div class="stat-card bg-success text-white">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small opacity-75">Rute</div>
                        <div class="fs-3 fw-bold"><?= $stats['rute'] ?></div>
                    </div>
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);"><i class="bi bi-signpost-split"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6">
            <div class="stat-card bg-info text-white">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small opacity-75">Jadwal</div>
                        <div class="fs-3 fw-bold"><?= $stats['jadwal'] ?></div>
                    </div>
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);"><i class="bi bi-calendar3"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6">
            <div class="stat-card bg-warning text-dark">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small opacity-75">Pemesanan</div>
                        <div class="fs-3 fw-bold"><?= $stats['pemesanan'] ?></div>
                    </div>
                    <div class="stat-icon" style="background:rgba(0,0,0,0.1);"><i class="bi bi-cart-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6">
            <div class="stat-card bg-secondary text-white">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small opacity-75">User</div>
                        <div class="fs-3 fw-bold"><?= $stats['user'] ?></div>
                    </div>
                    <div class="stat-icon" style="background:rgba(255,255,255,0.15);"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6">
            <div class="stat-card text-white" style="background:var(--primary);">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small opacity-75">Pendapatan</div>
                        <div class="fs-5 fw-bold">Rp <?= number_format($stats['pendapatan'],0) ?></div>
                    </div>
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);"><i class="bi bi-currency-dollar"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card card-custom">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Pemesanan Terbaru</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Penumpang</th>
                            <th>Rute</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($r = mysqli_fetch_assoc($recent)): ?>
                        <tr>
                            <td class="fw-semibold" style="color:var(--primary);"><?= $r['kode_booking'] ?></td>
                            <td><?= $r['name'] ?></td>
                            <td><?= $r['asal'] ?> → <?= $r['tujuan'] ?></td>
                            <td>Rp <?= number_format($r['total_harga'],0) ?></td>
                            <td><span class="badge bg-<?= $r['status']=='bayar'?'success':'warning' ?>"><?= ucfirst($r['status']) ?></span></td>
                            <td class="small"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($recent) == 0): ?>
                        <tr><td colspan="6" class="text-center text-body-secondary py-4">Belum ada data</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>