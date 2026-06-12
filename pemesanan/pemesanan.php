<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';

 $jadwal_id = isset($_GET['jadwal_id']) ? (int)$_GET['jadwal_id'] : 0;
if (!$jadwal_id) { header('Location: ' . BASE_URL . 'tiket.php'); exit(); }

 $jadwal = mysqli_query($koneksi, "SELECT j.*, r.asal, r.tujuan, r.jarak, a.nama_armada, a.tipe, a.kapasitas FROM jadwal j JOIN rute r ON j.rute_id = r.id JOIN armada a ON j.armada_id = a.id WHERE j.id = $jadwal_id");
if (mysqli_num_rows($jadwal) !== 1) { header('Location: ' . BASE_URL . 'tiket.php'); exit(); }
 $j = mysqli_fetch_assoc($jadwal);
 $kursi = mysqli_query($koneksi, "SELECT * FROM kursi WHERE jadwal_id = $jadwal_id ORDER BY nomor_kursi");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_bayar'])) {
    $nama_penumpang = mysqli_real_escape_string($koneksi, $_POST['nama_penumpang'] ?? '');
    $metode = mysqli_real_escape_string($koneksi, $_POST['metode'] ?? '');
    $nama_rekening = mysqli_real_escape_string($koneksi, $_POST['nama_rekening'] ?? '');
    $bukti_file = mysqli_real_escape_string($koneksi, $_POST['bukti_file'] ?? '');
    $catatan = mysqli_real_escape_string($koneksi, $_POST['catatan'] ?? '');
    $kursi_ids_str = $_POST['kursi_ids'] ?? '';
    $kursi_ids = array_filter(explode(',', $kursi_ids_str));
    
    if (empty($kursi_ids)) { $error = 'Pilih minimal satu kursi!'; }
    elseif (empty($metode)) { $error = 'Pilih metode pembayaran!'; }
    elseif (empty($bukti_file)) { $error = 'Upload bukti pembayaran!'; }
    else {
        $kursi_ids_valid = [];
        foreach ($kursi_ids as $kid) {
            $kid = (int)trim($kid);
            if ($kid > 0) {
                $check = mysqli_query($koneksi, "SELECT id FROM kursi WHERE id = $kid AND jadwal_id = $jadwal_id AND status = 'tersedia'");
                if (mysqli_num_rows($check) === 1) { $kursi_ids_valid[] = $kid; }
            }
        }
        if (empty($kursi_ids_valid)) { $error = 'Kursi yang dipilih tidak tersedia!'; }
        else {
            $kode = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
            $total_harga = $j['harga'] * count($kursi_ids_valid);
            mysqli_query($koneksi, "INSERT INTO pemesanan (user_id, kode_booking, total_harga, status) VALUES ({$_SESSION['user_id']}, '$kode', $total_harga, 'bayar')");
            $pemesanan_id = mysqli_insert_id($koneksi);
            foreach ($kursi_ids_valid as $kursi_id) {
                mysqli_query($koneksi, "INSERT INTO detail_pemesanan (pemesanan_id, jadwal_id, kursi_id, nama_penumpang) VALUES ($pemesanan_id, $jadwal_id, $kursi_id, '$nama_penumpang')");
                mysqli_query($koneksi, "UPDATE kursi SET status = 'terisi' WHERE id = $kursi_id");
            }
            mysqli_query($koneksi, "INSERT INTO pembayaran (pemesanan_id, metode, status_pembayaran) VALUES ($pemesanan_id, '$metode', 'Menunggu Verifikasi')");
            $pembayaran_id = mysqli_insert_id($koneksi);
            if ($bukti_file) {
                mysqli_query($koneksi, "UPDATE pembayaran SET bukti_pembayaran = '$bukti_file', nama_rekening = '$nama_rekening', catatan = '$catatan' WHERE id = $pembayaran_id");
            }
            header('Location: pembayaran_berhasil.php?kode=' . $kode);
            exit();
        }
    }
}

 $base = '../';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Tiket - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">
<?php require_once $base . 'partials/navbar.php'; ?>
<section class="section-padding" style="padding-top:120px;">
    <div class="container">
        <div class="d-flex justify-content-center mb-5 animate-on-scroll"><div class="d-flex align-items-center gap-2"><div class="step-number" style="width:36px;height:36px;font-size:0.8rem;">1</div><span class="fw-semibold small d-none d-md-inline">Jadwal</span><div style="width:40px;height:2px;background:var(--primary);"></div><div class="step-number" style="width:36px;height:36px;font-size:0.8rem;">2</div><span class="fw-semibold small d-none d-md-inline">Data</span><div style="width:40px;height:2px;background:var(--primary);"></div><div class="step-number" style="width:36px;height:36px;font-size:0.8rem;">3</div><span class="fw-semibold small d-none d-md-inline">Kursi</span><div style="width:40px;height:2px;background:var(--primary);"></div><div class="step-number" style="width:36px;height:36px;font-size:0.8rem;">4</div><span class="fw-semibold small d-none d-md-inline">Bukti Bayar</span><div style="width:40px;height:2px;background:var(--primary);"></div><div class="step-number" style="width:36px;height:36px;font-size:0.8rem;">5</div><span class="fw-semibold small d-none d-md-inline">Selesai</span></div></div>
        <?php if (isset($error)): ?><div class="alert alert-danger border-0 rounded-3 mb-4"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card card-custom mb-4 animate-on-scroll"><div class="card-body p-4"><h5 class="fw-bold mb-3"><i class="bi bi-ticket-perforated me-2" style="color:var(--primary)"></i>Ringkasan Tiket</h5><div class="row g-3"><div class="col-md-4"><small class="text-body-secondary">Rute</small><div class="fw-bold"><?= $j['asal'] ?> → <?= $j['tujuan'] ?></div></div><div class="col-md-4"><small class="text-body-secondary">Waktu</small><div class="fw-bold"><?= $j['jam_berangkat'] ?> - <?= $j['jam_tiba'] ?></div></div><div class="col-md-4"><small class="text-body-secondary">Armada</small><div class="fw-bold"><?= $j['nama_armada'] ?></div></div></div></div></div>
                <form method="POST" id="bookingForm">
                    <div class="card card-custom mb-4 animate-on-scroll"><div class="card-body p-4"><h5 class="fw-bold mb-3"><i class="bi bi-person me-2" style="color:var(--primary)"></i>Data Penumpang</h5><div class="row g-3"><div class="col-md-6"><label class="form-label fw-semibold small">Nama Lengkap</label><input type="text" name="nama_penumpang" class="form-control" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" required></div><div class="col-md-6"><label class="form-label fw-semibold small">No. Telepon</label><input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user_email']) ?>" disabled></div></div></div></div>
                    <div class="card card-custom mb-4 animate-on-scroll"><div class="card-body p-4"><h5 class="fw-bold mb-3"><i class="bi bi-grid-3x3 me-2" style="color:var(--primary)"></i>Pilih Kursi</h5><p class="text-body-secondary small mb-3" id="seat_display" style="color:var(--primary);font-weight:600;">Belum memilih kursi</p><div class="seat-legend"><span><div class="dot tersedia"></div> Tersedia</span><span><div class="dot terisi"></div> Terisi</span><span><div class="dot selected"></div> Dipilih</span></div><div class="seat-map" id="seatMap"><?php $seatData = []; while($k = mysqli_fetch_assoc($kursi)) { $seatData[$k['nomor_kursi']] = $k; } $totalSeats = $j['kapasitas']; $row = 0; $label = 'A'; $cols = ($j['tipe'] === 'Double Decker') ? 6 : 3; $aisleAfter = ($j['tipe'] === 'Double Decker') ? 4 : 2; for ($i = 1; $i <= $totalSeats; $i++) { if ($i % $cols === 0) { echo '<div class="seat seat-aisle"></div>'; $row++; if ($row % 2 === 0 && $cols === 3) $label = chr(ord($label) + 1); } $nomor = 'A' . $i; $isTerisi = isset($seatData[$nomor]) && $seatData[$nomor]['status'] === 'terisi'; $seatId = isset($seatData[$nomor]) ? $seatData[$nomor]['id'] : 0; $class = 'seat ' . ($isTerisi ? 'terisi' : 'tersedia'); echo "<div class=\"$class\" data-seat-id=\"$seatId\" data-seat-label=\"$nomor\">$nomor</div>"; } ?></div><input type="hidden" name="kursi_ids" id="selected_seat_ids" value=""></div></div></div>
                    <div class="card card-custom mb-4 animate-on-scroll"><div class="card-body p-4"><h5 class="fw-bold mb-3"><i class="bi bi-receipt me-2" style="color:var(--primary)"></i>Upload Bukti Pembayaran</h5><div class="row g-3"><div class="col-md-6"><label class="form-label fw-semibold small">Metode Pembayaran</label><select name="metode" class="form-select" required><option value="">Pilih Metode</option><option value="QRIS">QRIS</option><option value="Bank Transfer">Bank Transfer</option><option value="E-Wallet">E-Wallet</option><option value="Virtual Account">Virtual Account</option></select></div><div class="col-md-6"><label class="form-label fw-semibold small">Nama Pemilik Rekening</label><input type="text" name="nama_rekening" class="form-control" required></div><div class="col-12"><label class="form-label fw-semibold small">Upload Bukti Transfer</label><input type="file" name="bukti_pembayaran" class="form-control" accept="image/jpeg,image/jpg,image/png" required id="buktiFile"><input type="hidden" name="bukti_file" id="buktiFileName" value=""><div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB.</div><div id="uploadPreview" class="mt-2"></div></div><div class="col-12"><label class="form-label fw-semibold small">Catatan (Opsional)</label><textarea name="catatan" class="form-control" rows="2" placeholder="Tambahkan catatan pembayaran..."></textarea></div></div></div></div>
                    <button type="submit" name="proses_bayar" class="btn btn-primary-custom w-100 py-3 animate-on-scroll"><i class="bi bi-upload me-2"></i>Kirim Bukti Pembayaran</button>
                </form>
            </div>
            <div class="col-lg-4"><div class="card card-custom position-sticky animate-on-scroll" style="top:100px;"><div class="card-body p-4"><h5 class="fw-bold mb-4">Ringkasan Pesanan</h5><div class="d-flex justify-content-between mb-2"><span class="text-body-secondary">Rute</span><span class="fw-semibold small"><?= $j['asal'] ?> → <?= $j['tujuan'] ?></span></div><div class="d-flex justify-content-between mb-2"><span class="text-body-secondary">Tanggal</span><span class="fw-semibold small"><?= date('d M Y') ?></span></div><div class="d-flex justify-content-between mb-2"><span class="text-body-secondary">Jam</span><span class="fw-semibold small"><?= $j['jam_berangkat'] ?></span></div><div class="d-flex justify-content-between mb-2"><span class="text-body-secondary">Armada</span><span class="fw-semibold small"><?= $j['nama_armada'] ?></span></div><div class="d-flex justify-content-between mb-2"><span class="text-body-secondary">Kelas</span><span class="fw-semibold small"><?= $j['tipe'] ?></span></div><div class="d-flex justify-content-between mb-2"><span class="text-body-secondary">Kursi</span><span class="fw-semibold small" id="summary_seats">-</span></div><div class="d-flex justify-content-between mb-2"><span class="text-body-secondary">Jumlah Penumpang</span><span class="fw-semibold small" id="summary_passengers">0</span></div><hr><div class="d-flex justify-content-between align-items-center"><span class="fw-bold">Total</span><span class="fw-bold fs-5" style="color:var(--primary);" id="summary_total">Rp 0</span></div><div class="mt-2 text-body-secondary small" id="summary_breakdown">0 kursi × Rp <?= number_format($j['harga'], 0) ?></div></div></div></div></div>
        </div>
    </div>
</section>
<script>const selectedSeats = new Map(); const hargaPerKursi = <?= $j['harga'] ?>; document.querySelectorAll('.seat.tersedia').forEach(seat => { seat.addEventListener('click', function() { const seatId = this.dataset.seatId; const seatLabel = this.dataset.seatLabel; if (this.classList.contains('selected')) { this.classList.remove('selected'); selectedSeats.delete(seatId); } else { this.classList.add('selected'); selectedSeats.set(seatId, seatLabel); } updateSummary(); }); }); function updateSummary() { const seats = Array.from(selectedSeats.values()); const seatIds = Array.from(selectedSeats.keys()); document.getElementById('selected_seat_ids').value = seatIds.join(','); if (seats.length === 0) { document.getElementById('seat_display').textContent = 'Belum memilih kursi'; document.getElementById('summary_seats').textContent = '-'; document.getElementById('summary_passengers').textContent = '0'; document.getElementById('summary_total').textContent = 'Rp 0'; document.getElementById('summary_breakdown').textContent = '0 kursi × Rp ' + hargaPerKursi.toLocaleString('id-ID'); } else { document.getElementById('seat_display').textContent = seats.join(', '); document.getElementById('summary_seats').textContent = seats.join(', '); document.getElementById('summary_passengers').textContent = seats.length; const total = seats.length * hargaPerKursi; document.getElementById('summary_total').textContent = 'Rp ' + total.toLocaleString('id-ID'); document.getElementById('summary_breakdown').textContent = seats.length + ' kursi × Rp ' + hargaPerKursi.toLocaleString('id-ID'); } } document.getElementById('buktiFile').addEventListener('change', function(e) { const file = e.target.files[0]; if (file) { const formData = new FormData(); formData.append('bukti_pembayaran', file); fetch('../config/upload_handler.php', { method: 'POST', body: formData }).then(response => response.json()).then(data => { if (data.success) { document.getElementById('buktiFileName').value = data.fileName; document.getElementById('uploadPreview').innerHTML = '<img src="../uploads/bukti_pembayaran/' + data.fileName + '" style="max-height:200px;" class="rounded">'; } else { alert('Upload gagal: ' + data.message); } }).catch(err => { alert('Upload gagal: ' + err.message); }); } });</script>
<?php require_once $base . 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>assets/js/script.js"></script>
</body>
</html>