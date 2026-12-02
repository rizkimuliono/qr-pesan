<?php
require_once __DIR__ . '/../auth.php';
/**
 * READ: daftar data menu + pencarian + filter jenis + pagination
 */
require_once __DIR__ . '/_fungsi.php';

$pageTitle  = 'Data Menu';
$activeMenu = 'menu';

$cari    = trim($_GET['cari'] ?? '');
$jenis   = isset(JENIS_MENU[$_GET['jenis'] ?? '']) ? $_GET['jenis'] : '';
$perPage = 10;
$page    = max(1, (int) ($_GET['page'] ?? 1));
$like    = '%' . $cari . '%';

// Hitung total data
$stmt = $conn->prepare("SELECT COUNT(*) AS n FROM menu WHERE nama_menu LIKE ? AND (? = '' OR jenis_menu = ?)");
$stmt->bind_param('sss', $like, $jenis, $jenis);
$stmt->execute();
$totalData = (int) $stmt->get_result()->fetch_assoc()['n'];
$totalPage = max(1, (int) ceil($totalData / $perPage));
$page      = min($page, $totalPage);
$offset    = ($page - 1) * $perPage;

// Ambil data halaman ini
$stmt = $conn->prepare(
    "SELECT * FROM menu
     WHERE nama_menu LIKE ? AND (? = '' OR jenis_menu = ?)
     ORDER BY id_menu DESC
     LIMIT ? OFFSET ?"
);
$stmt->bind_param('sssii', $like, $jenis, $jenis, $perPage, $offset);
$stmt->execute();
$result = $stmt->get_result();

$qs = fn($p) => '?' . http_build_query(['cari' => $cari, 'jenis' => $jenis, 'page' => $p]);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="page-title">Data Menu</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>admin/index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Data Menu</li>
            </ol>
        </nav>
    </div>
    <a href="tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Menu</a>
</div>

<?php show_flash(); ?>

<div class="card">
    <div class="card-header">
        <form method="get" class="row g-2 align-items-center">
            <div class="col-sm-6 col-lg-4">
                <div class="input-group">
                    <input type="text" name="cari" class="form-control" placeholder="Cari nama menu..." value="<?= e($cari) ?>">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </div>
            <div class="col-sm-4 col-lg-3">
                <select name="jenis" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Jenis</option>
                    <?php foreach (JENIS_MENU as $val => $label): ?>
                        <option value="<?= $val ?>" <?= $jenis === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($cari !== '' || $jenis !== ''): ?>
                <div class="col-auto"><a href="index.php" class="btn btn-link btn-sm">Reset</a></div>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Foto</th>
                    <th>Nama Menu</th>
                    <th>Jenis</th>
                    <th class="text-end">Harga</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows === 0): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr>
                <?php endif; ?>

                <?php $no = $offset + 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?php if ($src = foto_src($row['foto_menu'])): ?>
                                <img src="<?= e($src) ?>" alt="" class="rounded border" style="width:48px;height:48px;object-fit:cover">
                            <?php else: ?>
                                <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted" style="width:48px;height:48px"><i class="bi bi-image"></i></div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-medium"><?= e($row['nama_menu']) ?></td>
                        <td><?= e(JENIS_MENU[$row['jenis_menu']] ?? $row['jenis_menu']) ?></td>
                        <td class="text-end"><?= rupiah($row['harga_menu']) ?></td>
                        <td><?= status_badge($row['status_menu']) ?></td>
                        <td class="text-center text-nowrap">
                            <a href="detail.php?id=<?= $row['id_menu'] ?>" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="edit.php?id=<?= $row['id_menu'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="hapus.php" method="post" class="d-inline"
                                  data-msg="Hapus menu &quot;<?= e($row['nama_menu']) ?>&quot;?"
                                  onsubmit="return confirm(this.dataset.msg);">
                                <input type="hidden" name="id" value="<?= $row['id_menu'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <small class="text-muted">Total <?= $totalData ?> data</small>
        <?php if ($totalPage > 1): ?>
            <ul class="pagination pagination-sm mb-0">
                <?php for ($i = 1; $i <= $totalPage; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= e($qs($i)) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
