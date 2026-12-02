<?php
/**
 * Fungsi & konstanta bersama untuk CRUD menu
 */
const JENIS_MENU   = ['makanan' => 'Makanan', 'minuman' => 'Minuman'];
const STATUS_MENU  = [1 => 'Tersedia', 0 => 'Habis'];
const FOTO_DIR     = __DIR__ . '/../../uploads/menu/';   // qr-pesan/uploads/menu/
const FOTO_URL     = BASE_URL . 'uploads/menu/';
const FOTO_MAX     = 2 * 1024 * 1024;                     // 2 MB

function foto_src($nama)
{
    return $nama ? FOTO_URL . rawurlencode($nama) : null;
}

function status_badge($status)
{
    $s = (int) $status;
    return '<span class="badge badge-' . ($s === 1 ? 'tersedia' : 'habis') . '">' . STATUS_MENU[$s === 1 ? 1 : 0] . '</span>';
}

/** Validasi input form menu. Mengisi $data, mengembalikan array error. */
function validasi_menu(array &$data)
{
    $data['nama_menu']   = trim($_POST['nama_menu'] ?? '');
    $data['harga_menu']  = trim($_POST['harga_menu'] ?? '');
    $data['jenis_menu']  = $_POST['jenis_menu'] ?? '';
    $data['status_menu'] = (string) ($_POST['status_menu'] ?? '');

    $err = [];
    if ($data['nama_menu'] === '')                          $err['nama_menu']   = 'Nama menu wajib diisi.';
    elseif (mb_strlen($data['nama_menu']) > 200)            $err['nama_menu']   = 'Nama menu maksimal 200 karakter.';
    if (!ctype_digit($data['harga_menu']))                  $err['harga_menu']  = 'Harga harus berupa angka.';
    if (!isset(JENIS_MENU[$data['jenis_menu']]))            $err['jenis_menu']  = 'Pilih jenis menu.';
    if (!in_array($data['status_menu'], ['0', '1'], true))  $err['status_menu'] = 'Status tidak valid.';
    return $err;
}

/**
 * Proses upload foto (opsional). Mengembalikan nama file baru, null jika tidak ada upload.
 * Melempar RuntimeException jika gagal.
 */
function upload_foto($field = 'foto_menu')
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK)  throw new RuntimeException('Upload foto gagal (kode ' . $f['error'] . ').');
    if ($f['size'] > FOTO_MAX)          throw new RuntimeException('Ukuran foto maksimal 2 MB.');

    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    $info = @getimagesize($f['tmp_name']);
    if (!$info || !isset($ext[$info[2]])) throw new RuntimeException('File harus berupa gambar JPG, PNG, WEBP, atau GIF.');

    if (!is_dir(FOTO_DIR)) mkdir(FOTO_DIR, 0775, true);
    $nama = 'menu_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext[$info[2]];
    if (!move_uploaded_file($f['tmp_name'], FOTO_DIR . $nama)) {
        throw new RuntimeException('Gagal menyimpan foto ke server.');
    }
    return $nama;
}

function hapus_foto($nama)
{
    if ($nama && is_file(FOTO_DIR . basename($nama))) {
        @unlink(FOTO_DIR . basename($nama));
    }
}
