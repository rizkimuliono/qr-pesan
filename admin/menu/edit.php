<?php
require_once __DIR__ . '/../auth.php';
/**
 * UPDATE: form ubah data menu
 */
require_once __DIR__ . '/_fungsi.php';

$pageTitle  = 'Edit Menu';
$activeMenu = 'menu';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM menu WHERE id_menu = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$lama = $stmt->get_result()->fetch_assoc();

if (!$lama) {
    set_flash('danger', 'Data menu tidak ditemukan.');
    redirect('index.php');
}

$data = [
    'nama_menu'   => $lama['nama_menu'],
    'harga_menu'  => (string) $lama['harga_menu'],
    'jenis_menu'  => $lama['jenis_menu'],
    'status_menu' => (string) $lama['status_menu'],
    'foto_menu'   => $lama['foto_menu'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validasi_menu($data);

    $fotoBaru = null;
    if (!$errors) {
        try {
            $fotoBaru = upload_foto();
        } catch (RuntimeException $ex) {
            $errors['foto_menu'] = $ex->getMessage();
        }
    }

    if (!$errors) {
        try {
            $foto   = $fotoBaru ?? $lama['foto_menu'];
            $harga  = (int) $data['harga_menu'];
            $status = (int) $data['status_menu'];
            $stmt = $conn->prepare(
                "UPDATE menu SET nama_menu = ?, harga_menu = ?, foto_menu = ?, jenis_menu = ?, status_menu = ?
                 WHERE id_menu = ?"
            );
            $stmt->bind_param('sissii', $data['nama_menu'], $harga, $foto, $data['jenis_menu'], $status, $id);
            $stmt->execute();

            if ($fotoBaru) hapus_foto($lama['foto_menu']);   // foto lama dibuang setelah berhasil

            set_flash('success', 'Menu "' . $data['nama_menu'] . '" berhasil diperbarui.');
            redirect('index.php');
        } catch (mysqli_sql_exception $ex) {
            hapus_foto($fotoBaru);
            $errors['umum'] = 'Gagal memperbarui: ' . $ex->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<h4 class="page-title">Edit Menu</h4>
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.php">Data Menu</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>
</nav>

<?php if (!empty($errors['umum'])): ?>
    <div class="alert alert-danger"><?= e($errors['umum']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><i class="bi bi-pencil-square me-1"></i> Form Edit Menu: <?= e($lama['nama_menu']) ?></div>
    <div class="card-body">
        <?php $tombol = 'Simpan Perubahan'; include __DIR__ . '/_form.php'; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
