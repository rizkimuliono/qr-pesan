<?php
require_once __DIR__ . '/../auth.php';
/**
 * DELETE: hapus data menu (hanya menerima POST)
 */
require_once __DIR__ . '/_fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$id = (int) ($_POST['id'] ?? 0);

$stmt = $conn->prepare("SELECT foto_menu FROM menu WHERE id_menu = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    set_flash('warning', 'Data tidak ditemukan atau sudah dihapus.');
    redirect('index.php');
}

try {
    $stmt = $conn->prepare("DELETE FROM menu WHERE id_menu = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    hapus_foto($row['foto_menu']);
    set_flash('success', 'Data menu berhasil dihapus.');
} catch (mysqli_sql_exception $ex) {
    // mis. masih dipakai di detail_orders (foreign key)
    set_flash('danger', 'Menu tidak bisa dihapus karena sudah dipakai di pesanan. Ubah statusnya menjadi "Habis" saja.');
}

redirect('index.php');
