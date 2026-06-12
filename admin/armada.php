<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../partials/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}

// Handle CRUD
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM armada WHERE id = $id");
    header('Location: armada.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_armada'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_armada']);
    $tipe = mysqli_real_escape_string($koneksi, $_POST['tipe']);
    $fasilitas = mysqli_real_escape_string($koneksi, $_POST['fasilitas']);
    $kapasitas = (int)$_POST['kapasitas'];
    $gambar = mysqli_real_escape_string($koneksi, $_POST['gambar']);
    
    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $id = (int)$_POST['id'];
        mysqli_query($koneksi, "UPDATE armada SET nama_armada='$nama', tipe='$tipe', fasilitas='$fasilitas', kapasitas=$kapasitas, gambar='$gambar' WHERE id=$id");
    } else {
        mysqli_query($koneksi, "INSERT INTO armada (nama_armada, tipe, fasilitas, kapasitas, gambar) VALUES ('$nama','$tipe','$fasilitas',$kapasitas,'$gambar')");
    }
    header('Location: armada.php');
    exit();
}

 $data = mysqli_query($koneksi, "SELECT * FROM armada ORDER BY id");
 $edit = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
 $editData = $edit ? mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM armada WHERE id = $edit")) : null;
?>

<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Kelola Armada</h3>
        <button class="btn btn-primary-custom btn-sm" data-bs-toggle="modal" data-bs-target="#armadaModal" onclick="clearForm()">
            <i class="bi bi-plus me-1"></i>Tambah Armada
        </button>
    </div>

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Gambar</th>
                            <th>Nama Armada</th>
                            <th>Tipe</th>
                            <th>Kapasitas</th>
                            <th>Fasilitas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($d = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><img src="<?= $d['gambar'] ?>" alt="" style="width:80px;height:50px;object-fit:cover;border-radius:8px;"></td>
                            <td class="fw-semibold"><?= $d['nama_armada'] ?></td>
                            <td><span class="badge rounded-pill" style="background:var(--primary);"><?= $d['tipe'] ?></span></td>
                            <td><?= $d['kapasitas'] ?> kursi</td>
                            <td><small><?= $d['fasilitas'] ?></small></td>
                            <td>
                                <a href="?edit=<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#armadaModal" onclick="editArmada(<?= htmlspecialchars(json_encode($d)) ?>)">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="javascript:confirmDelete('armada.php?delete=<?= $d['id'] ?>')" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="armadaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Armada</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="armadaId" value="0">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Armada</label>
                        <input type="text" name="nama_armada" id="armadaNama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Tipe</label>
                        <select name="tipe" id="armadaTipe" class="form-select" required>
                            <option value="Executive">Executive</option>
                            <option value="Economy">Economy</option>
                            <option value="Double Decker">Double Decker</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Fasilitas</label>
                        <input type="text" name="fasilitas" id="armadaFasilitas" class="form-control" placeholder="AC, WiFi, USB Charging" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Kapasitas</label>
                        <input type="number" name="kapasitas" id="armadaKapasitas" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">URL Gambar</label>
                        <input type="url" name="gambar" id="armadaGambar" class="form-control" placeholder="https://...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="save_armada" class="btn btn-primary-custom">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function clearForm() {
    document.getElementById('armadaId').value = '0';
    document.getElementById('armadaNama').value = '';
    document.getElementById('armadaTipe').value = 'Executive';
    document.getElementById('armadaFasilitas').value = '';
    document.getElementById('armadaKapasitas').value = '';
    document.getElementById('armadaGambar').value = '';
    document.getElementById('modalTitle').textContent = 'Tambah Armada';
}
function editArmada(d) {
    document.getElementById('armadaId').value = d.id;
    document.getElementById('armadaNama').value = d.nama_armada;
    document.getElementById('armadaTipe').value = d.tipe;
    document.getElementById('armadaFasilitas').value = d.fasilitas;
    document.getElementById('armadaKapasitas').value = d.kapasitas;
    document.getElementById('armadaGambar').value = d.gambar;
    document.getElementById('modalTitle').textContent = 'Edit Armada';
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>