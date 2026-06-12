<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../partials/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}

if (isset($_POST['update_pesan_status'])) {
    $id = (int)$_POST['pesan_id'];
    $status = mysqli_real_escape_string($koneksi, $_POST['status_pesan']);

    mysqli_query($koneksi, "UPDATE pemesanan SET status = '$status' WHERE id = $id");

    if ($status === 'batal') {
        $detail = mysqli_query($koneksi, "SELECT kursi_id FROM detail_pemesanan WHERE pemesanan_id = $id");
        while($dp = mysqli_fetch_assoc($detail)) {
            mysqli_query($koneksi, "UPDATE kursi SET status = 'tersedia' WHERE id = {$dp['kursi_id']}");
        }
        mysqli_query($koneksi, "UPDATE tiket SET status_tiket = 'batal' WHERE pemesanan_id = $id");
    }

    header('Location: pemesanan.php');
    exit();
}

 $data = mysqli_query($koneksi, "
    SELECT p.id, p.kode_booking, p.total_harga, p.status, p.created_at,
           u.name, u.email, u.phone,
           dp.nama_penumpang, k.nomor_kursi,
           r.asal, r.tujuan, j.jam_berangkat, j.jam_tiba, a.nama_armada,
           pb.metode, pb.status_pembayaran
    FROM pemesanan p
    JOIN users u ON p.user_id = u.id
    JOIN detail_pemesanan dp ON p.id = dp.pemesanan_id
    JOIN jadwal j ON dp.jadwal_id = j.id
    JOIN rute r ON j.rute_id = r.id
    JOIN armada a ON j.armada_id = a.id
    JOIN kursi k ON dp.kursi_id = k.id
    LEFT JOIN pembayaran pb ON p.id = pb.pemesanan_id
    ORDER BY p.created_at DESC
");
?>

<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h3 class="fw-bold mb-0">Kelola Pemesanan</h3><small class="text-body-secondary"><?= mysqli_num_rows($data) ?> total pemesanan</small></div>
    </div>

    <div class="row g-3 mb-4">
        <?php $pending = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pemesanan WHERE status='pending'"))['c']; $bayar = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pemesanan WHERE status='bayar'"))['c']; $batal = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pemesanan WHERE status='batal'"))['c']; ?>
        <div class="col-md-4"><div class="card card-custom"><div class="card-body p-3 d-flex align-items-center gap-3"><div class="stat-icon bg-warning text-dark"><i class="bi bi-clock-history"></i></div><div><div class="small text-body-secondary">Pending</div><div class="fs-4 fw-bold"><?= $pending ?></div></div></div></div></div>
        <div class="col-md-4"><div class="card card-custom"><div class="card-body p-3 d-flex align-items-center gap-3"><div class="stat-icon bg-success text-white"><i class="bi bi-check-circle"></i></div><div><div class="small text-body-secondary">Dibayar</div><div class="fs-4 fw-bold"><?= $bayar ?></div></div></div></div></div>
        <div class="col-md-4"><div class="card card-custom"><div class="card-body p-3 d-flex align-items-center gap-3"><div class="stat-icon bg-danger text-white"><i class="bi bi-x-circle"></i></div><div><div class="small text-body-secondary">Dibatalkan</div><div class="fs-4 fw-bold"><?= $batal ?></div></div></div></div></div>
    </div>

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead><tr><th>#</th><th>Kode Booking</th><th>User</th><th>Penumpang</th><th>Rute</th><th>Kursi</th><th>Total</th><th>Metode Bayar</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; while($d = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-semibold" style="color:var(--primary);"><?= $d['kode_booking'] ?></td>
                            <td><div class="small fw-semibold"><?= $d['name'] ?></div><div class="small text-body-secondary"><?= $d['email'] ?></div></td>
                            <td><?= $d['nama_penumpang'] ?></td>
                            <td class="small"><?= $d['asal'] ?> → <?= $d['tujuan'] ?></td>
                            <td><span class="badge bg-secondary"><?= $d['nomor_kursi'] ?></span></td>
                            <td class="fw-semibold">Rp <?= number_format($d['total_harga'],0) ?></td>
                            <td class="small"><?= $d['metode'] ?: '-' ?></td>
                            <td><?php $statusClass = match($d['status']) { 'bayar' => 'success', 'pending' => 'warning text-dark', 'batal' => 'danger', default => 'secondary' }; ?><span class="badge bg-<?= $statusClass ?>"><?= ucfirst($d['status']) ?></span></td>
                            <td class="small"><?= date('d M Y H:i', strtotime($d['created_at'])) ?></td>
                            <td><button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#pesanModal" onclick="setPesanStatus(<?= $d['id'] ?>, '<?= $d['status'] ?>', '<?= $d['kode_booking'] ?>')"><i class="bi bi-pencil"></i></button></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($data) == 0): ?><tr><td colspan="11" class="text-center text-body-secondary py-4">Belum ada data pemesanan</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="pesanModal" tabindex="-1"><div class="modal-dialog modal-sm"><div class="modal-content"><div class="modal-header"><h5 class="modal-title small">Ubah Status Pemesanan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><form method="POST"><div class="modal-body"><input type="hidden" name="pesan_id" id="pesanIdStatus" value=""><p class="small text-body-secondary">Booking: <strong id="pesanKodeStatus"></strong></p><select name="status_pesan" id="pesanStatusSelect" class="form-select" required><option value="pending">Pending</option><option value="bayar">Bayar</option><option value="batal">Batal</option></select><div class="form-text mt-2"><i class="bi bi-exclamation-triangle text-warning me-1"></i>Membatalkan akan mengembalikan kursi & menonaktifkan tiket.</div></div><div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button><button type="submit" name="update_pesan_status" class="btn btn-primary-custom btn-sm">Simpan</button></div></form></div></div></div>

<script>function setPesanStatus(id, status, kode) {document.getElementById('pesanIdStatus').value = id;document.getElementById('pesanKodeStatus').textContent = kode;document.getElementById('pesanStatusSelect').value = status;}</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>