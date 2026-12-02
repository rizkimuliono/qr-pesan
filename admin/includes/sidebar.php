<?php
/**
 * SIDEBAR: menu navigasi sebelah kiri.
 * Di layar besar (>= lg) tampil tetap, di HP menjadi offcanvas.
 */
$menuItems = [
    ['key' => 'dashboard', 'label' => 'Dashboard',   'icon' => 'bi-speedometer2',  'url' => 'admin/index.php'],
    ['key' => 'menu',      'label' => 'Data Menu',   'icon' => 'bi-cup-straw',     'url' => 'admin/menu/index.php'],
    ['key' => 'kategori',  'label' => 'Kategori',    'icon' => 'bi-tags',          'url' => '#'],
    ['key' => 'pesanan',   'label' => 'Pesanan',     'icon' => 'bi-receipt',       'url' => '#'],
    ['key' => 'pelanggan', 'label' => 'Pelanggan',   'icon' => 'bi-people',        'url' => '#'],
    ['key' => 'laporan',   'label' => 'Laporan',     'icon' => 'bi-bar-chart',     'url' => '#'],
];
?>
<aside class="offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="sidebar">
    <div class="offcanvas-header d-lg-none">
        <h5 class="offcanvas-title text-white"><i class="bi bi-cup-hot-fill"></i> Kopi Senja</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column p-0">
        <div class="sidebar-label">MENU UTAMA</div>
        <ul class="nav flex-column">
            <?php foreach ($menuItems as $item):
                $href = $item['url'] === '#' ? '#' : BASE_URL . $item['url'];
                $isActive = ($activeMenu === $item['key']) ? 'active' : '';
            ?>
                <li class="nav-item">
                    <a class="nav-link <?= $isActive ?>" href="<?= $href ?>">
                        <i class="bi <?= $item['icon'] ?>"></i> <?= e($item['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="mt-auto p-3 small text-white-50 d-none d-lg-block">
            <i class="bi bi-info-circle"></i> Versi 1.0
        </div>
    </div>
</aside>

<!-- Area konten utama (ditutup di footer.php) -->
<main class="content flex-grow-1 d-flex flex-column">
    <div class="p-3 p-md-4 flex-grow-1">
