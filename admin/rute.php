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
    mysqli_query($koneksi, "DELETE FROM rute WHERE id = $id");
    header('Location: rute.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_rute'])) {
    $asal = mysqli_real_escape_string($koneksi, $_POST['asal']);
    $tujuan = mysqli_real_escape_string($koneksi, $_POST['tujuan']);
    $jarak = (float)$_POST['jarak'];

    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $id = (int)$_POST['id'];
        mysqli_query($koneksi, "UPDATE rute SET asal='$asal', tujuan='$tujuan', jarak=$jarak WHERE id=$id");
    } else {
        mysqli_query($koneksi, "INSERT INTO rute (asal, tujuan, jarak) VALUES ('$asal', '$tujuan', $jarak)");
    }
    header('Location: rute.php');
    exit();
}

 $ruteList = mysqli_query($koneksi, "SELECT * FROM rute ORDER BY asal, tujuan");

 $data = mysqli_query($koneksi, "
    SELECT rt.id, rt.asal, rt.tujuan, rt.jarak,
           (SELECT COUNT(*) FROM jadwal WHERE rute_id = rt.id) AS jadwal_count
    FROM rute rt
    ORDER BY rt.id
");
?>

<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Kelola Rute</h3>
        <button class="btn btn-primary-custom btn-sm" data-bs-toggle="modal" data-bs-target="#ruteModal" onclick="clearRuteForm()">
            <i class="bi bi-plus me-1"></i>Tambah Rute
        </button>
    </div>

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Asal</th>
                            <th>Tujuan</th>
                            <th>Jarak (km)</th>
                            <th>Jadwal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($d = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-semibold"><?= $d['asal'] ?></td>
                            <td class="fw-semibold"><?= $d['tujuan'] ?></td>
                            <td><?= number_format($d['jarak'], 1) ?></td>
                            <td><span class="badge bg-info text-dark"><?= $d['jadwal_count'] ?> jadwal</span></td>
                            <td>
                                <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary me-1"
                                   onclick='editRute(<?= htmlspecialchars(json_encode($d)) ?>)'
                                   data-bs-toggle="modal" data-bs-target="#ruteModal">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="javascript:confirmDelete('rute.php?delete=<?= $d['id'] ?>')" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($data) == 0): ?>
                        <tr><td colspan="6" class="text-center text-body-secondary py-4">Belum ada data rute</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="ruteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ruteModalTitle">Tambah Rute</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="ruteId" value="0">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Kota Asal</label>
                        <input type="text" name="asal" id="ruteAsal" class="form-control" placeholder="Jakarta" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Kota Tujuan</label>
                        <input type="text" name="tujuan" id="ruteTujuan" class="form-control" placeholder="Bekasi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Jarak (km)</label>
                        <input type="number" name="jarak" id="ruteJarak" class="form-control" step="0.1" placeholder="35.0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="save_rute" class="btn btn-primary-custom">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function clearRuteForm() {
    document.getElementById('ruteId').value = '0';
    document.getElementById('ruteAsal').value = '';
    document.getElementById('ruteTujuan').value = '';
    document.getElementById('ruteJarak').value = '';
    document.getElementById('ruteModalTitle').textContent = 'Tambah Rute';
}
function editRute(d) {
    document.getElementById('ruteId').value = d.id;
    document.getElementById('ruteAsal').value = d.asal;
    document.getElementById('ruteTujuan').value = d.tujuan;
    document.getElementById('ruteJarak').value = d.jarak;
    document.getElementById('ruteModalTitle').textContent = 'Edit Rute';
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>