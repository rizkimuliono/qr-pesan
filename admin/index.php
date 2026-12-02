<?php
/**
 * DASHBOARD ADMIN (contoh halaman yang dilindungi login)
 */
require_once __DIR__ . '/auth.php';   // <- wajib di PALING ATAS, sebelum ada output HTML
require_once __DIR__ . '/config/koneksi.php';

$pageTitle  = 'Dashboard';
$activeMenu = 'dashboard';

require_once __DIR__ . '/menu/_fungsi.php';

// Statistik ringkas dari tabel menu
$st = $conn->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(status_menu = 1), 0)          AS tersedia,
            COALESCE(SUM(status_menu = 0), 0)          AS habis,
            COALESCE(SUM(jenis_menu = 'makanan'), 0)   AS makanan,
            COALESCE(SUM(jenis_menu = 'minuman'), 0)   AS minuman
     FROM menu"
)->fetch_assoc();

// 5 menu terbaru
$terbaru = $conn->query("SELECT * FROM menu ORDER BY id_menu DESC LIMIT 5");

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';

$namaLevel = NAMA_LEVEL[$_SESSION['admin_level']] ?? 'Tidak diketahui';
?>
<h4 class="page-title">Dashboard</h4>
<p class="text-muted small mb-4">Selamat datang kembali, Administrator 👋</p>

<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['label' => 'Total Menu',    'value' => $st['total'],    'icon' => 'bi-journal-text'],
        ['label' => 'Makanan',       'value' => $st['makanan'],  'icon' => 'bi-egg-fried'],
        ['label' => 'Minuman',       'value' => $st['minuman'],  'icon' => 'bi-cup-hot'],
        ['label' => 'Menu Tersedia', 'value' => $st['tersedia'], 'icon' => 'bi-check2-circle'],
        ['label' => 'Menu Habis',    'value' => $st['habis'],    'icon' => 'bi-x-circle'],
    ];
    foreach ($stats as $s): ?>
        <div class="col-6 col-md-4 col-xl">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi <?= $s['icon'] ?>"></i></div>
                    <div>
                        <div class="small text-muted"><?= $s['label'] ?></div>
                        <div class="fs-4 fw-semibold"><?= (int) $s['value'] ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-1"></i> Menu Terbaru</span>
        <a href="<?= BASE_URL ?>admin/menu/index.php" class="btn btn-sm btn-outline-primary">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Nama Menu</th><th>Jenis</th><th class="text-end">Harga</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php if ($terbaru->num_rows === 0): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data.</td></tr>
                <?php endif; ?>
                <?php while ($row = $terbaru->fetch_assoc()): ?>
                    <tr>
                        <td><a href="<?= BASE_URL ?>admin/menu/detail.php?id=<?= $row['id_menu'] ?>"><?= e($row['nama_menu']) ?></a></td>
                        <td><?= e(JENIS_MENU[$row['jenis_menu']] ?? $row['jenis_menu']) ?></td>
                        <td class="text-end"><?= rupiah($row['harga_menu']) ?></td>
                        <td><?= status_badge($row['status_menu']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
