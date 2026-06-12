<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

 $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username'");
    if (mysqli_num_rows($admin) === 1) {
        $data = mysqli_fetch_assoc($admin);
        if (password_verify($password, $data['password'])) {
            $_SESSION['admin_id'] = $data['id'];
            $_SESSION['admin_user'] = $data['username'];
            header('Location: dashboard.php');
            exit();
        }
    }
    $error = 'Username atau password salah!';
}

define('BASE_URL', '../');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="min-vh-100 d-flex align-items-center" style="background:var(--secondary);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="text-center mb-4">
                    <span class="fw-bold fs-3" style="color:var(--primary)">Bus</span><span class="fw-bold fs-3 text-white">Station</span>
                    <p class="text-white-50 mt-1 small">Admin Panel</p>
                </div>
                <?php if ($error): ?>
                <div class="alert alert-danger border-0 rounded-3"><i class="bi bi-exclamation-circle me-2"></i><?= $error ?></div>
                <?php endif; ?>
                <div class="card border-0" style="background:#1A1A1A;">
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label text-white-50 small fw-semibold">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="admin" required 
                                    style="background:#222;border-color:#333;color:#fff;">
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-white-50 small fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••" required 
                                    style="background:#222;border-color:#333;color:#fff;">
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100 py-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                            </button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="../index.php" class="text-white-50 text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Kembali ke Website</a>
                        </div>
                    </div>
                </div>
                <p class="text-center mt-3 text-white-50 small">Default: admin / password</p>
            </div>
        </div>
    </div>
</body>
</html>