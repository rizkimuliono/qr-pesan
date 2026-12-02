# Admin Kopi Senja (PHP Native)

Halaman admin sederhana dengan CRUD data menu cafe, Bootstrap 5, tema kuning tua.

## Struktur Folder
```
cafe-admin/
├── config/koneksi.php      # koneksi database + fungsi bantu (e, rupiah, flash, redirect)
├── includes/
│   ├── header.php          # <head> + top navbar
│   ├── sidebar.php         # menu kiri (offcanvas di HP)
│   └── footer.php          # footer + script Bootstrap
├── assets/css/admin.css    # kustomisasi tema warna
├── menu/
│   ├── index.php           # Read   : daftar menu, cari, pagination
│   ├── tambah.php          # Create : form insert
│   ├── edit.php            # Update : form update
│   ├── detail.php          # Read   : detail satu data
│   └── hapus.php           # Delete : proses hapus (POST)
├── index.php               # Dashboard
└── database.sql            # struktur tabel + data contoh
```

## Cara Menjalankan (XAMPP/Laragon)
1. Ekstrak folder `cafe-admin` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Import `database.sql` lewat phpMyAdmin.
3. Sesuaikan user/password MySQL di `config/koneksi.php` bila perlu.
4. Jika nama folder diubah, sesuaikan juga `BASE_URL` di `config/koneksi.php`.
5. Buka `http://localhost/cafe-admin/`.

## Pola include di setiap halaman
```php
require_once __DIR__ . '/../config/koneksi.php';
$pageTitle  = 'Judul';
$activeMenu = 'menu';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
// ... konten halaman ...
include __DIR__ . '/../includes/footer.php';
```

Semua query memakai prepared statement (aman dari SQL injection) dan output di-escape dengan `e()` (aman dari XSS).
