<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../partials/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}

// Update tiket status
if (isset($_POST['update_tiket_status'])) {
    $tiket_id = (int)$_POST['tiket_id'];
    $status = mysqli_real_escape_string($koneksi, $_POST['status_tiket']);
    mysqli_query($koneksi, "UPDATE tiket SET status_tiket = '$status' WHERE id = $tiket_id");
    header('Location: tiket.php');
    exit();
}

 $data = mysqli_query($koneksi, "
    SELECT t.id as tiket_id, t.qr_code, t.status_tiket,
           p.kode_booking, p.total_harga, p.status as status_pesan, p.created_at,
           u.name as user_name, u.email,
           dp.nama_penumpang, k.nomor_kursi,
           r.asal, r.tujuan, j.jam_berangkat, j.jam_tiba, a.nama_armada
    FROM tiket t
    JOIN pemesanan p ON t.pemesanan_id = p.id
    JOIN users u ON p.user_id = u.id
    JOIN detail_pemesanan dp ON p.id = dp.pemesanan_id
    JOIN jadwal j ON dp.jadwal_id = j.id
    JOIN rute r ON j.rute_id = r.id
    JOIN armada a ON j.armada_id = a.id
    JOIN kursi k ON dp.kursi_id = k.id
    ORDER BY p.created_at DESC
");
?>

<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Kelola Tiket</h3>
            <small class="text-body-secondary"><?= mysqli_num_rows($data) ?> total tiket</small>
        </div>
    </div>

    <!-- Filter -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="filter_status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" <?= (isset($_GET['filter_status']) && $_GET['filter_status']==='aktif') ? 'selected' : '' ?>>Aktif</option>
                        <option value="digunakan" <?= (isset($_GET['filter_status']) && $_GET['filter_status']==='digunakan') ? 'selected' : '' ?>>Digunakan</option>
                        <option value="batal" <?= (isset($_GET['filter_status']) && $_GET['filter_status']==='batal') ? 'selected' : '' ?>>Batal</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Cari Kode Booking</label>
                    <input type="text" name="search" class="form-control" placeholder="Masukkan kode..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary-custom w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="tiket.php" class="btn btn-outline-custom w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode Booking</th>
                            <th>Penumpang</th>
                            <th>Rute</th>
                            <th>Jam</th>
                            <th>Kursi</th>
                            <th>Total</th>
                            <th>Status Tiket</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($d = mysqli_fetch_assoc($data)): 
                            // Apply filters
                            if (isset($_GET['filter_status']) && $_GET['filter_status'] !== '' && $d['status_tiket'] !== $_GET['filter_status']) continue;
                            if (isset($_GET['search']) && $_GET['search'] !== '' && stripos($d['kode_booking'], $_GET['search']) === false) continue;
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-semibold" style="color:var(--primary);"><?= $d['kode_booking'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= $d['nama_penumpang'] ?></div>
                                <small class="text-body-secondary"><?= $d['user_name'] ?></small>
                            </td>
                            <td><?= $d['asal'] ?> → <?= $d['tujuan'] ?></td>
                            <td><?= $d['jam_berangkat'] ?> - <?= $d['jam_tiba'] ?></td>
                            <td><span class="badge bg-secondary"><?= $d['nomor_kursi'] ?></span></td>
                            <td class="fw-semibold">Rp <?= number_format($d['total_harga'],0) ?></td>
                            <td>
                                <?php 
                                $statusClass = match($d['status_tiket']) {
                                    'aktif' => 'success',
                                    'digunakan' => 'info',
                                    'batal' => 'danger',
                                    default => 'secondary'
                                };
                                ?>
                                <span class="badge bg-<?= $statusClass ?>"><?= ucfirst($d['status_tiket']) ?></span>
                            </td>
                            <td class="small"><?= date('d M Y', strtotime($d['created_at'])) ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#statusModal" 
                                    onclick='setStatus(<?= $d["tiket_id"] ?>, "<?= $d["status_tiket"] ?>", "<?= $d["kode_booking"] ?>")'>
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($no == 1): ?>
                        <tr><td colspan="10" class="text-center text-body-secondary py-4">Tidak ada data yang cocok</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ubah Status -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title small">Ubah Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="tiket_id" id="tiketIdStatus" value="">
                    <p class="small text-body-secondary">Tiket: <strong id="tiketKodeStatus"></strong></p>
                    <select name="status_tiket" id="tiketStatusSelect" class="form-select" required>
                        <option value="aktif">Aktif</option>
                        <option value="digunakan">Digunakan</option>
                        <option value="batal">Batal</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="update_tiket_status" class="btn btn-primary-custom btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setStatus(id, status, kode) {
    document.getElementById('tiketIdStatus').value = id;
    document.getElementById('tiketKodeStatus').textContent = kode;
    document.getElementById('tiketStatusSelect').value = status;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>