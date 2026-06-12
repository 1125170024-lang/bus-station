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
    mysqli_query($koneksi, "DELETE FROM users WHERE id = $id");
    header('Location: user.php');
    exit();
}

// Update role
if (isset($_POST['update_role'])) {
    $id = (int)$_POST['user_id'];
    $role = mysqli_real_escape_string($koneksi, $_POST['role']);
    mysqli_query($koneksi, "UPDATE users SET role = '$role' WHERE id = $id");
    header('Location: user.php');
    exit();
}

// Reset password
if (isset($_POST['reset_password'])) {
    $id = (int)$_POST['user_id'];
    $new_pass = password_hash('password', PASSWORD_DEFAULT);
    mysqli_query($koneksi, "UPDATE users SET password = '$new_pass' WHERE id = $id");
    header('Location: user.php?msg=reset');
    exit();
}

 $data = mysqli_query($koneksi, "
    SELECT u.*, 
           (SELECT COUNT(*) FROM pemesanan p WHERE p.user_id = u.id) as total_pesan,
           (SELECT COALESCE(SUM(p.total_harga),0) FROM pemesanan p WHERE p.user_id = u.id AND p.status='bayar') as total_belanja
    FROM users u ORDER BY u.created_at DESC
");
?>

<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Kelola User</h3>
            <small class="text-body-secondary"><?= mysqli_num_rows($data) ?> user terdaftar</small>
        </div>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'reset'): ?>
    <div class="alert alert-success border-0 rounded-3 mb-3">
        <i class="bi bi-check-circle me-2"></i>Password berhasil di-reset menjadi <strong>password</strong>
    </div>
    <?php endif; ?>

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Role</th>
                            <th>Pemesanan</th>
                            <th>Total Belanja</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($d = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" 
                                        style="width:36px;height:36px;background:var(--primary);font-size:0.85rem;flex-shrink:0;">
                                        <?= strtoupper(substr($d['name'], 0, 1)) ?>
                                    </div>
                                    <span class="fw-semibold"><?= $d['name'] ?></span>
                                </div>
                            </td>
                            <td class="small"><?= $d['email'] ?></td>
                            <td class="small"><?= $d['phone'] ?></td>
                            <td>
                                <span class="badge bg-<?= $d['role'] === 'admin' ? 'danger' : 'primary' ?>">
                                    <?= ucfirst($d['role']) ?>
                                </span>
                            </td>
                            <td><span class="badge bg-info text-dark"><?= $d['total_pesan'] ?>x</span></td>
                            <td class="fw-semibold small">Rp <?= number_format($d['total_belanja'],0) ?></td>
                            <td class="small"><?= date('d M Y', strtotime($d['created_at'])) ?></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <button class="dropdown-item small" data-bs-toggle="modal" data-bs-target="#roleModal" 
                                                onclick='setUserRole(<?= $d["id"] ?>, "<?= $d["role"] ?>", "<?= htmlspecialchars($d["name"]) ?>")'>
                                                <i class="bi bi-shield me-2"></i>Ubah Role
                                            </button>
                                        </li>
                                        <li>
                                            <form method="POST" onsubmit="return confirm('Reset password user ini?')">
                                                <input type="hidden" name="user_id" value="<?= $d['id'] ?>">
                                                <button type="submit" name="reset_password" class="dropdown-item small text-warning">
                                                    <i class="bi bi-key me-2"></i>Reset Password
                                                </button>
                                            </form>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a href="javascript:confirmDelete('user.php?delete=<?= $d['id'] ?>')" class="dropdown-item small text-danger">
                                                <i class="bi bi-trash me-2"></i>Hapus
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($data) == 0): ?>
                        <tr><td colspan="9" class="text-center text-body-secondary py-4">Belum ada user</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ubah Role -->
<div class="modal fade" id="roleModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title small">Ubah Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="userIdRole" value="">
                    <p class="small text-body-secondary">User: <strong id="userNameRole"></strong></p>
                    <select name="role" id="userRoleSelect" class="form-select" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="update_role" class="btn btn-primary-custom btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setUserRole(id, role, name) {
    document.getElementById('userIdRole').value = id;
    document.getElementById('userNameRole').textContent = name;
    document.getElementById('userRoleSelect').value = role;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>