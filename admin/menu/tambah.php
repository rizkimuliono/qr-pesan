<?php
require_once __DIR__ . '/../auth.php';
/**
 * CREATE: form tambah menu baru
 */
require_once __DIR__ . '/_fungsi.php';

$pageTitle  = 'Tambah Menu';
$activeMenu = 'menu';

$data   = ['nama_menu' => '', 'harga_menu' => '', 'jenis_menu' => '', 'status_menu' => '1', 'foto_menu' => null];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validasi_menu($data);

    if (!$errors) {
        try {
            $foto = upload_foto();
        } catch (RuntimeException $ex) {
            $errors['foto_menu'] = $ex->getMessage();
        }
    }

    if (!$errors) {
        try {
            $stmt = $conn->prepare(
                "INSERT INTO menu (nama_menu, harga_menu, foto_menu, jenis_menu, status_menu) VALUES (?, ?, ?, ?, ?)"
            );
            $harga  = (int) $data['harga_menu'];
            $status = (int) $data['status_menu'];
            $stmt->bind_param('sissi', $data['nama_menu'], $harga, $foto, $data['jenis_menu'], $status);
            $stmt->execute();

            set_flash('success', 'Menu "' . $data['nama_menu'] . '" berhasil ditambahkan.');
            redirect('index.php');
        } catch (mysqli_sql_exception $ex) {
            hapus_foto($foto);
            $errors['umum'] = 'Gagal menyimpan: ' . $ex->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<h4 class="page-title">Tambah Menu</h4>
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.php">Data Menu</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>
</nav>

<?php if (!empty($errors['umum'])): ?>
    <div class="alert alert-danger"><?= e($errors['umum']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Form Tambah Menu</div>
    <div class="card-body">
        <?php $tombol = 'Simpan'; include __DIR__ . '/_form.php'; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
