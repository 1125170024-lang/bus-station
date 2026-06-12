<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../partials/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}

if (isset($_POST['verifikasi_pembayaran'])) {
    $id = (int)$_POST['bayar_id'];
    $status_pembayaran = mysqli_real_escape_string($koneksi, $_POST['status_pembayaran'] ?? '');
    
    mysqli_query($koneksi, "UPDATE pembayaran SET status_pembayaran = '$status_pembayaran' WHERE id = $id");
    
    $bayar = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT pemesanan_id FROM pembayaran WHERE id = $id"));
    $pemesanan_id = $bayar['pemesanan_id'];
    
    if ($status_pembayaran === 'Disetujui') {
        mysqli_query($koneksi, "UPDATE pemesanan SET status = 'bayar' WHERE id = $pemesanan_id");
        mysqli_query($koneksi, "UPDATE tiket SET status_tiket = 'aktif' WHERE pemesanan_id = $pemesanan_id");
        mysqli_query($koneksi, "UPDATE pembayaran SET waktu_bayar = NOW() WHERE id = $id");
    } elseif ($status_pembayaran === 'Ditolak') {
        mysqli_query($koneksi, "UPDATE pemesanan SET status = 'pending' WHERE id = $pemesanan_id");
        mysqli_query($koneksi, "UPDATE tiket SET status_tiket = 'batal' WHERE pemesanan_id = $pemesanan_id");
        mysqli_query($koneksi, "
            UPDATE kursi k 
            JOIN detail_pemesanan dp ON k.id = dp.kursi_id 
            JOIN pemesanan p ON dp.pemesanan_id = p.id 
            SET k.status = 'tersedia' 
            WHERE p.id = $pemesanan_id
        ");
    }
    
    header('Location: pembayaran.php');
    exit();
}

 $data = mysqli_query($koneksi, "
    SELECT pb.id, pb.metode, pb.status_pembayaran, pb.bukti_pembayaran, pb.nama_rekening, pb.catatan, pb.waktu_bayar,
           p.kode_booking, p.total_harga, p.status as status_pesan, p.created_at as tanggal_pesan,
           GROUP_CONCAT(CONCAT(u.name, ' - ', k.nomor_kursi) SEPARATOR ', ') as penumpang_kursi,
           GROUP_CONCAT(k.nomor_kursi SEPARATOR ', ') as nomor_kursi_all,
           COUNT(dp.id) as jumlah_kursi,
           r.asal, r.tujuan, a.nama_armada
    FROM pembayaran pb
    JOIN pemesanan p ON pb.pemesanan_id = p.id
    JOIN detail_pemesanan dp ON p.id = dp.pemesanan_id
    JOIN jadwal j ON dp.jadwal_id = j.id
    JOIN rute r ON j.rute_id = r.id
    JOIN armada a ON j.armada_id = a.id
    JOIN kursi k ON dp.kursi_id = k.id
    JOIN users u ON p.user_id = u.id
    GROUP BY pb.id
    ORDER BY pb.id DESC
");
?>

<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Verifikasi Pembayaran</h3>
            <small class="text-body-secondary"><?= mysqli_num_rows($data) ?> total pembayaran</small>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <?php 
        $menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pembayaran WHERE status_pembayaran='Menunggu Verifikasi'"))['c'];
        $disetujui = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pembayaran WHERE status_pembayaran='Disetujui'"))['c'];
        $ditolak = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pembayaran WHERE status_pembayaran='Ditolak'"))['c'];
        $total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(p.total_harga),0) as c FROM pembayaran pb JOIN pemesanan p ON pb.pemesanan_id = p.id WHERE pb.status_pembayaran='Disetujui'"))['c'];
        ?>
        <div class="col-lg-3 col-md-6"><div class="card card-custom"><div class="card-body p-3 d-flex align-items-center gap-3"><div class="stat-icon bg-warning text-dark"><i class="bi bi-hourglass-split"></i></div><div><div class="small text-body-secondary">Menunggu</div><div class="fs-4 fw-bold"><?= $menunggu ?></div></div></div></div></div>
        <div class="col-lg-3 col-md-6"><div class="card card-custom"><div class="card-body p-3 d-flex align-items-center gap-3"><div class="stat-icon bg-success text-white"><i class="bi bi-check-circle"></i></div><div><div class="small text-body-secondary">Disetujui</div><div class="fs-4 fw-bold"><?= $disetujui ?></div></div></div></div></div>
        <div class="col-lg-3 col-md-6"><div class="card card-custom"><div class="card-body p-3 d-flex align-items-center gap-3"><div class="stat-icon bg-danger text-white"><i class="bi bi-x-circle"></i></div><div><div class="small text-body-secondary">Ditolak</div><div class="fs-4 fw-bold"><?= $ditolak ?></div></div></div></div></div>
        <div class="col-lg-3 col-md-6"><div class="card card-custom"><div class="card-body p-3 d-flex align-items-center gap-3"><div class="stat-icon text-white" style="background:var(--primary);"><i class="bi bi-cash-stack"></i></div><div><div class="small text-body-secondary">Total Berhasil</div><div class="fs-5 fw-bold">Rp <?= number_format($total,0) ?></div></div></div></div></div>
    </div>

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead><tr><th>#</th><th>Kode Booking</th><th>Penumpang & Kursi</th><th>Rute</th><th>Metode & Rekening</th><th>Bukti</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; while($d = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-semibold" style="color:var(--primary);"><?= $d['kode_booking'] ?></td>
                            <td><div class="small fw-semibold"><?= $d['penumpang_kursi'] ?></div><div class="small text-body-secondary"><?= $d['jumlah_kursi'] ?> kursi</div></td>
                            <td class="small"><div><?= $d['asal'] ?> → <?= $d['tujuan'] ?></div><small class="text-body-secondary"><?= $d['nama_armada'] ?></small></td>
                            <td class="small"><div><i class="bi bi-credit-card me-1"></i><?= $d['metode'] ?></div><?= $d['nama_rekening'] ? '<div class="text-body-secondary">'.$d['nama_rekening'].'</div>' : '' ?><?= $d['catatan'] ? '<div class="text-muted fst-italic">"'.$d['catatan'].'"</div>' : '' ?></td>
                            <td><?= $d['bukti_pembayaran'] ? '<a href="../uploads/bukti_pembayaran/'.$d['bukti_pembayaran'].'" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-image"></i> Lihat</a>' : '<span class="text-body-secondary small">Tidak ada</span>' ?></td>
                            <td class="fw-semibold">Rp <?= number_format($d['total_harga'],0) ?></td>
                            <td><?php $statusClass = match($d['status_pembayaran']) { 'Disetujui' => 'success', 'Menunggu Verifikasi' => 'warning text-dark', 'Ditolak' => 'danger', default => 'secondary' }; ?><span class="badge bg-<?= $statusClass ?>"><?= $d['status_pembayaran'] ?></span></td>
                            <td><?= $d['status_pembayaran'] === 'Menunggu Verifikasi' ? '<div class="btn-group"><button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#verifyModal" onclick="setVerify('.$d['id'].', \'Disetujui\', \''.$d['kode_booking'].'\')"><i class="bi bi-check-lg"></i></button><button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#verifyModal" onclick="setVerify('.$d['id'].', \'Ditolak\', \''.$d['kode_booking'].'\')"><i class="bi bi-x-lg"></i></button></div>' : ($d['status_pembayaran'] === 'Disetujui' ? '<span class="text-success small"><i class="bi bi-check-circle-fill me-1"></i>Approved</span>' : '<span class="text-danger small"><i class="bi bi-x-circle-fill me-1"></i>Rejected</span>') ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($data) == 0): ?><tr><td colspan="9" class="text-center text-body-secondary py-4">Belum ada pembayaran</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="verifyModal" tabindex="-1"><div class="modal-dialog modal-md"><div class="modal-content"><div class="modal-header"><h5 class="modal-title small">Verifikasi Pembayaran</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><form method="POST"><div class="modal-body"><input type="hidden" name="bayar_id" id="verifyId" value=""><p class="small text-body-secondary">Booking: <strong id="verifyKode"></strong></p><label class="form-label fw-semibold small">Status Pembayaran</label><select name="status_pembayaran" id="verifyStatus" class="form-select" required><option value="Menunggu Verifikasi">Menunggu Verifikasi</option><option value="Disetujui">Disetujui</option><option value="Ditolak">Ditolak</option></select></div><div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button><button type="submit" name="verifikasi_pembayaran" class="btn btn-primary-custom btn-sm">Simpan</button></div></form></div></div></div>

<script>function setVerify(id, status, kode) {document.getElementById('verifyId').value = id;document.getElementById('verifyKode').textContent = kode;document.getElementById('verifyStatus').value = status;}</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>