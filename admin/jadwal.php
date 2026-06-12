<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../partials/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Hapus kursi terkait dulu
    mysqli_query($koneksi, "DELETE FROM kursi WHERE jadwal_id = $id");
    mysqli_query($koneksi, "DELETE FROM jadwal WHERE id = $id");
    header('Location: jadwal.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_jadwal'])) {
    $rute_id = (int)$_POST['rute_id'];
    $armada_id = (int)$_POST['armada_id'];
    $jam_berangkat = mysqli_real_escape_string($koneksi, $_POST['jam_berangkat']);
    $jam_tiba = mysqli_real_escape_string($koneksi, $_POST['jam_tiba']);
    $harga = (float)$_POST['harga'];
    $kapasitas = (int)$_POST['kapasitas'];

    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $id = (int)$_POST['id'];
        mysqli_query($koneksi, "UPDATE jadwal SET rute_id=$rute_id, armada_id=$armada_id, jam_berangkat='$jam_berangkat', jam_tiba='$jam_tiba', harga=$harga WHERE id=$id");
    } else {
        mysqli_query($koneksi, "INSERT INTO jadwal (rute_id, armada_id, jam_berangkat, jam_tiba, harga) VALUES ($rute_id, $armada_id, '$jam_berangkat', '$jam_tiba', $harga)");
        $new_id = mysqli_insert_id($koneksi);
        // Generate kursi otomatis
        for ($i = 1; $i <= $kapasitas; $i++) {
            mysqli_query($koneksi, "INSERT INTO kursi (jadwal_id, nomor_kursi) VALUES ($new_id, 'A$i')");
        }
    }
    header('Location: jadwal.php');
    exit();
}

 $ruteList = mysqli_query($koneksi, "SELECT * FROM rute ORDER BY asal, tujuan");
 $armadaList = mysqli_query($koneksi, "SELECT * FROM armada ORDER BY nama_armada");

 $data = mysqli_query($koneksi, "
    SELECT j.*, r.asal, r.tujuan, a.nama_armada, a.tipe, a.kapasitas,
           (SELECT COUNT(*) FROM kursi k WHERE k.jadwal_id = j.id AND k.status = 'tersedia') as kursi_tersedia
    FROM jadwal j
    JOIN rute r ON j.rute_id = r.id
    JOIN armada a ON j.armada_id = a.id
    ORDER BY j.id
");
?>

<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Kelola Jadwal</h3>
        <button class="btn btn-primary-custom btn-sm" data-bs-toggle="modal" data-bs-target="#jadwalModal" onclick="clearJadwalForm()">
            <i class="bi bi-plus me-1"></i>Tambah Jadwal
        </button>
    </div>

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Rute</th>
                            <th>Armada</th>
                            <th>Berangkat</th>
                            <th>Tiba</th>
                            <th>Harga</th>
                            <th>Kursi Tersedia</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($d = mysqli_fetch_assoc($data)): 
                            $berangkat = strtotime($d['jam_berangkat']);
                            $tiba = strtotime($d['jam_tiba']);
                            $durasi = $tiba - $berangkat;
                            $jam = floor($durasi / 3600);
                            $menit = floor(($durasi % 3600) / 60);
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-semibold"><?= $d['asal'] ?> → <?= $d['tujuan'] ?></td>
                            <td>
                                <span class="badge rounded-pill" style="background:var(--primary);"><?= $d['tipe'] ?></span>
                                <small class="d-block text-body-secondary"><?= $d['nama_armada'] ?></small>
                            </td>
                            <td><?= $d['jam_berangkat'] ?></td>
                            <td><?= $d['jam_tiba'] ?></td>
                            <td class="fw-semibold">Rp <?= number_format($d['harga'],0) ?></td>
                            <td>
                                <span class="badge bg-<?= $d['kursi_tersedia'] > 5 ? 'success' : ($d['kursi_tersedia'] > 0 ? 'warning' : 'danger') ?>">
                                    <?= $d['kursi_tersedia'] ?> / <?= $d['kapasitas'] ?>
                                </span>
                                <small class="d-block text-body-secondary"><?= $jam ?>j <?= $menit ?>m</small>
                            </td>
                            <td>
                                <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary me-1" onclick='editJadwal(<?= htmlspecialchars(json_encode($d)) ?>)' data-bs-toggle="modal" data-bs-target="#jadwalModal">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="javascript:confirmDelete('jadwal.php?delete=<?= $d['id'] ?>')" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($data) == 0): ?>
                        <tr><td colspan="8" class="text-center text-body-secondary py-4">Belum ada data jadwal</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="jadwalModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="jadwalModalTitle">Tambah Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="jadwalId" value="0">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Rute</label>
                            <select name="rute_id" id="jadwalRute" class="form-select" required>
                                <option value="">Pilih Rute</option>
                                <?php while($r = mysqli_fetch_assoc($ruteList)): ?>
                                <option value="<?= $r['id'] ?>"><?= $r['asal'] ?> → <?= $r['tujuan'] ?> (<?= number_format($r['jarak'],0) ?> km)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Armada</label>
                            <select name="armada_id" id="jadwalArmada" class="form-select" required onchange="updateKapasitas()">
                                <option value="">Pilih Armada</option>
                                <?php 
                                mysqli_data_seek($armadaList, 0);
                                while($a = mysqli_fetch_assoc($armadaList)): ?>
                                <option value="<?= $a['id'] ?>" data-kapasitas="<?= $a['kapasitas'] ?>"><?= $a['nama_armada'] ?> (<?= $a['tipe'] ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Jam Berangkat</label>
                            <input type="time" name="jam_berangkat" id="jadwalBerangkat" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Jam Tiba</label>
                            <input type="time" name="jam_tiba" id="jadwalTiba" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Harga (Rp)</label>
                            <input type="number" name="harga" id="jadwalHarga" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Jumlah Kursi</label>
                            <input type="number" name="kapasitas" id="jadwalKapasitas" class="form-control" min="1" value="36" required>
                        </div>
                    </div>
                    <div class="form-text mt-2">
                        <i class="bi bi-info-circle me-1"></i>Kursi akan digenerate otomatis saat menambah jadwal baru.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="save_jadwal" class="btn btn-primary-custom">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateKapasitas() {
    var sel = document.getElementById('jadwalArmada');
    var opt = sel.options[sel.selectedIndex];
    if (opt.dataset.kapasitas) {
        document.getElementById('jadwalKapasitas').value = opt.dataset.kapasitas;
    }
}
function clearJadwalForm() {
    document.getElementById('jadwalId').value = '0';
    document.getElementById('jadwalRute').value = '';
    document.getElementById('jadwalArmada').value = '';
    document.getElementById('jadwalBerangkat').value = '';
    document.getElementById('jadwalTiba').value = '';
    document.getElementById('jadwalHarga').value = '';
    document.getElementById('jadwalKapasitas').value = '36';
    document.getElementById('jadwalKapasitas').removeAttribute('readonly');
    document.getElementById('jadwalModalTitle').textContent = 'Tambah Jadwal';
}
function editJadwal(d) {
    document.getElementById('jadwalId').value = d.id;
    document.getElementById('jadwalRute').value = d.rute_id;
    document.getElementById('jadwalArmada').value = d.armada_id;
    document.getElementById('jadwalBerangkat').value = d.jam_berangkat;
    document.getElementById('jadwalTiba').value = d.jam_tiba;
    document.getElementById('jadwalHarga').value = d.harga;
    document.getElementById('jadwalKapasitas').value = d.kapasitas;
    document.getElementById('jadwalKapasitas').setAttribute('readonly', 'readonly');
    document.getElementById('jadwalModalTitle').textContent = 'Edit Jadwal';
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>