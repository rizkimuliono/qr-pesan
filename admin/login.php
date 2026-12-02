<?php
/**
 * HALAMAN LOGIN ADMIN
 */
session_start();
require_once __DIR__ . '/config/koneksi.php';

// Sudah login -> langsung ke dashboard
if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Token CSRF sederhana
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error    = '';
$username = '';

// Pesan dari redirect (logout, timeout, dll.)
$pesanInfo = [
    'logout'   => ['success', 'Anda berhasil keluar.'],
    'timeout'  => ['warning', 'Sesi berakhir karena tidak ada aktivitas. Silakan login kembali.'],
    'nonaktif' => ['danger',  'Akun Anda telah dinonaktifkan.'],
];
$info = $pesanInfo[$_GET['pesan'] ?? ''] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $token    = $_POST['csrf_token'] ?? '';

    // Batasi percobaan login: maksimal 5 kali gagal, kunci 5 menit
    $gagal     = $_SESSION['login_gagal'] ?? 0;
    $kunciSampai = $_SESSION['login_kunci'] ?? 0;

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($kunciSampai > time()) {
        $sisa  = ceil(($kunciSampai - time()) / 60);
        $error = "Terlalu banyak percobaan gagal. Coba lagi dalam $sisa menit.";
    } elseif ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $conn->prepare(
            "SELECT id_admin, username, password, level, status FROM admin WHERE username = ? LIMIT 1"
        );
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            if ((int) $admin['status'] !== 1) {
                $error = 'Akun Anda non-aktif. Hubungi administrator.';
            } else {
                // Login berhasil
                session_regenerate_id(true);   // cegah session fixation
                unset($_SESSION['login_gagal'], $_SESSION['login_kunci']);

                $_SESSION['admin_id']       = (int) $admin['id_admin'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_level']    = (int) $admin['level'];
                $_SESSION['last_activity']  = time();

                // Perbarui hash jika algoritma default PHP berubah
                if (password_needs_rehash($admin['password'], PASSWORD_DEFAULT)) {
                    $baru = password_hash($password, PASSWORD_DEFAULT);
                    $up = $conn->prepare("UPDATE admin SET password = ? WHERE id_admin = ?");
                    $up->bind_param('si', $baru, $admin['id_admin']);
                    $up->execute();
                }

                header('Location: index.php');
                exit;
            }
        } else {
            // Pesan dibuat umum agar tidak membocorkan username mana yang terdaftar
            $error = 'Username atau password salah.';
            $_SESSION['login_gagal'] = ++$gagal;
            if ($gagal >= 5) {
                $_SESSION['login_kunci'] = time() + 5 * 60;
                $_SESSION['login_gagal'] = 0;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | QR Pesan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --cafe-primary: #B8860B;
            --cafe-primary-rgb: 184, 134, 11;
            --cafe-primary-dark: #8B6508;
            --cafe-primary-light: #F5E6C4;
            --cafe-brown: #3E2A14;
            --bs-body-font-family: 'Poppins', sans-serif;
            --bs-body-color: var(--cafe-brown);
        }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--cafe-primary-light) 0%, #FFF9EC 50%, var(--cafe-primary-light) 100%);
        }
        .login-card {
            max-width: 400px;
            border: none;
            border-radius: 1rem;
            box-shadow: 0 1rem 2.5rem rgba(62, 42, 20, .12);
        }
        .login-logo {
            width: 72px; height: 72px;
            background: var(--cafe-primary);
            color: #fff;
            font-size: 2rem;
        }
        .form-control:focus {
            border-color: var(--cafe-primary);
            box-shadow: 0 0 0 .25rem rgba(var(--cafe-primary-rgb), .25);
        }
        .input-group-text { background: #fff; color: var(--cafe-primary-dark); }
        .btn-primary {
            --bs-btn-bg: var(--cafe-primary);
            --bs-btn-border-color: var(--cafe-primary);
            --bs-btn-hover-bg: var(--cafe-primary-dark);
            --bs-btn-hover-border-color: var(--cafe-primary-dark);
            --bs-btn-active-bg: var(--cafe-primary-dark);
            --bs-btn-active-border-color: var(--cafe-primary-dark);
        }
        .toggle-pass { cursor: pointer; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

<div class="card login-card w-100">
    <div class="card-body p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="login-logo rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                <i class="bi bi-qr-code-scan"></i>
            </div>
            <h4 class="fw-semibold mb-1">QR Pesan</h4>
            <p class="text-muted small mb-0">Silakan masuk ke panel admin</p>
        </div>

        <?php if ($info): ?>
            <div class="alert alert-<?= $info[0] ?> small py-2"><?= e($info[1]) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger small py-2"><i class="bi bi-exclamation-circle me-1"></i><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

            <div class="mb-3">
                <label for="username" class="form-label small fw-medium">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="username" name="username"
                           value="<?= e($username) ?>" placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label small fw-medium">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Masukkan password" required>
                    <span class="input-group-text toggle-pass" id="togglePass" title="Tampilkan password">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-medium">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <p class="text-center text-muted small mt-4 mb-0">&copy; <?= date('Y') ?> QR Pesan</p>
    </div>
</div>

<script>
    // Tampilkan / sembunyikan password
    document.getElementById('togglePass').addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon  = this.querySelector('i');
        const show  = input.type === 'password';
        input.type  = show ? 'text' : 'password';
        icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
</script>
</body>
</html>