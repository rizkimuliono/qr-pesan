<?php
require_once __DIR__ . '/../auth.php';
/**
 * READ (detail): menampilkan detail satu menu
 */
require_once __DIR__ . '/_fungsi.php';

$pageTitle  = 'Detail Menu';
$activeMenu = 'menu';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM menu WHERE id_menu = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    set_flash('danger', 'Data menu tidak ditemukan.');
    redirect('index.php');
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<h4 class="page-title">Detail Menu</h4>
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.php">Data Menu</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>
</nav>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-info-circle me-1"></i> <?= e($row['nama_menu']) ?></span>
        <?= status_badge($row['status_menu']) ?>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-4">
                <?php if ($src = foto_src($row['foto_menu'])): ?>
                    <img src="<?= e($src) ?>" alt="<?= e($row['nama_menu']) ?>" class="img-fluid rounded border w-100" style="aspect-ratio:1;object-fit:cover">
                <?php else: ?>
                    <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted" style="aspect-ratio:1">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <table class="table detail-table mb-0">
                    <tr><th>ID</th><td><?= (int) $row['id_menu'] ?></td></tr>
                    <tr><th>Nama Menu</th><td class="fw-medium"><?= e($row['nama_menu']) ?></td></tr>
                    <tr><th>Jenis</th><td><?= e(JENIS_MENU[$row['jenis_menu']] ?? $row['jenis_menu']) ?></td></tr>
                    <tr><th>Harga</th><td><?= rupiah($row['harga_menu']) ?></td></tr>
                    <tr><th>Status</th><td><?= status_badge($row['status_menu']) ?></td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white d-flex flex-wrap gap-2 justify-content-end">
        <a href="index.php" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        <a href="edit.php?id=<?= $row['id_menu'] ?>" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit</a>
        <form action="hapus.php" method="post" onsubmit="return confirm('Hapus menu ini?');">
            <input type="hidden" name="id" value="<?= $row['id_menu'] ?>">
            <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i> Hapus</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
