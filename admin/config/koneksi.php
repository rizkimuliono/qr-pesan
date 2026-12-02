<?php
/**
 * Konfigurasi koneksi database & fungsi bantu
 * Sesuaikan BASE_URL dengan nama folder di htdocs / www
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', '/qr-pesan/');

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'qrpesan_db';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}

/* ---------- Fungsi bantu ---------- */

// Escape output HTML (cegah XSS)
function e($str)
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

// Format angka ke Rupiah
function rupiah($angka)
{
    return 'Rp' . number_format((float) $angka, 0, ',', '.');
}

// Redirect lalu hentikan script
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

// Simpan pesan notifikasi sekali tampil
function set_flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Tampilkan pesan notifikasi (jika ada)
function show_flash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show" role="alert">'
            . e($f['message'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
