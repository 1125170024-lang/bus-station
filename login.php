<?php
require_once 'config/session.php';
require_once 'config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark'])) {
    $_SESSION['dark_mode'] = $_POST['dark'] ?? '0';
    exit();
}
 $darkMode = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == '1' ? '1' : '0';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

 $error = '';
 $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    $user = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($user) === 1) {
        $data = mysqli_fetch_assoc($user);
        if (password_verify($password, $data['password'])) {
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['user_name'] = $data['name'];
            $_SESSION['user_email'] = $data['email'];
            $_SESSION['user_role'] = $data['role'];

            if (!empty($redirect)) {
                header('Location: ' . $redirect);
            } else {
                header('Location: index.php');
            }
            exit();
        } else {
            $error = 'Password salah!';
        }
    } else {
        $error = 'Email tidak ditemukan!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - BusStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body data-dark="<?= $darkMode ?>" class="<?= $darkMode == '1' ? 'dark-mode' : '' ?>">

<section class="section-padding min-vh-100 d-flex align-items-center" style="padding-top:80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="text-center mb-4">
                    <a href="index.php" class="text-decoration-none">
                        <span class="fw-bold fs-3" style="color:var(--primary)">Bus</span><span class="fw-bold fs-3 text-dark">Station</span>
                    </a>
                    <p class="text-body-secondary mt-2">Masuk ke akun Anda untuk memesan tiket</p>
                </div>

                <?php if ($error): ?>
                <div class="alert alert-danger border-0 rounded-3 d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i><?= $error ?>
                </div>
                <?php endif; ?>

                <div class="card card-custom">
                    <div class="card-body p-4">
                        <form method="POST" action="login.php<?= $redirect ? '?redirect=' . urlencode($redirect) : '' ?>">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:var(--primary);color:#fff;border-color:var(--primary);">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:var(--primary);color:#fff;border-color:var(--primary);">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                </div>
                            </div>
                            <button type="submit" name="login" class="btn btn-primary-custom w-100 py-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                            </button>
                        </form>
                    </div>
                </div>

                <p class="text-center mt-3 mb-0">
                    Belum punya akun? <a href="register.php" class="fw-bold" style="color:var(--primary);text-decoration:none;">Daftar Sekarang</a>
                </p>
                <p class="text-center mt-2">
                    <a href="index.php" class="text-body-secondary text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
                </p>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>