<?php
/**
 * PENJAGA HALAMAN ADMIN
 * Taruh baris ini di PALING ATAS setiap halaman admin:
 *
 *     require_once __DIR__ . '/auth.php';
 *
 * Jika belum login -> otomatis diarahkan ke login.php
 * Untuk membatasi level tertentu:
 *
 *     cek_level([1]);      // hanya admin
 *     cek_level([1, 3]);   // admin & owner
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/koneksi.php';

// Nama level sesuai kolom `level`
const NAMA_LEVEL = [1 => 'Admin', 2 => 'Kasir', 3 => 'Owner'];

// Belum login -> lempar ke halaman login
if (empty($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . 'admin/login.php');
    exit;
}

// Batas waktu tidak aktif: 30 menit
$batasDetik = 30 * 60;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $batasDetik) {
    session_unset();
    session_destroy();
    header('Location: ' . BASE_URL . 'admin/login.php?pesan=timeout');
    exit;
}
$_SESSION['last_activity'] = time();

// Pastikan akun masih ada & masih aktif (jika dinonaktifkan saat sedang login)
$stmt = $conn->prepare("SELECT status FROM admin WHERE id_admin = ?");
$stmt->bind_param('i', $_SESSION['admin_id']);
$stmt->execute();
$akun = $stmt->get_result()->fetch_assoc();
if (!$akun || (int) $akun['status'] !== 1) {
    session_unset();
    session_destroy();
    header('Location: ' . BASE_URL . 'admin/login.php?pesan=nonaktif');
    exit;
}

/**
 * Batasi halaman hanya untuk level tertentu.
 * @param int[] $levelDiizinkan contoh: [1, 3]
 */
function cek_level(array $levelDiizinkan)
{
    if (!in_array((int) $_SESSION['admin_level'], $levelDiizinkan, true)) {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
           . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>'
           . '<body class="d-flex align-items-center justify-content-center vh-100 bg-light">'
           . '<div class="text-center"><h1 class="display-4 fw-bold">403</h1>'
           . '<p class="text-muted">Anda tidak memiliki akses ke halaman ini.</p>'
           . '<a href="' . BASE_URL . 'admin/index.php" class="btn btn-warning">Kembali ke Dashboard</a></div></body></html>';
        exit;
    }
}