<?php
/**
 * Navigasi utama dikelompokkan berdasarkan 4 modul:
 * Andon, Audit Andon, Inventori Barang, dan Manajemen User.
 * Semua URL dan pembatasan role mengikuti Routes.php.
 */
use App\Libraries\Roles;

$uriPath = trim((string) (parse_url((string) current_url(), PHP_URL_PATH) ?? ''), '/');
$basePath = trim((string) (parse_url(base_url(), PHP_URL_PATH) ?? ''), '/');
if ($basePath !== '' && ($uriPath === $basePath || strpos($uriPath, $basePath . '/') === 0)) {
    $uriPath = trim(substr($uriPath, strlen($basePath)), '/');
}
$currentPath = $uriPath;

$isPath = static function (string $path, bool $includeChildren = false) use ($currentPath): bool {
    $path = trim($path, '/');
    return $currentPath === $path || ($includeChildren && $path !== '' && strpos($currentPath, $path . '/') === 0);
};

$isAdmin = Roles::has('admin');
$canAudit = Roles::hasAny(['admin', 'pic_audit']);
$canInventory = Roles::hasAny(['admin', 'petugas_area', 'viewer']);

$andonDashboard = $currentPath === '' || $isPath('andon');
$andonMaster = $isPath('andon/update-button', true);
$andonOpen = $andonDashboard || $andonMaster;

$auditIndex = $isPath('audit-andon');
$auditForm = $isPath('audit-andon/isi', true) || $isPath('audit-andon/sesi', true);
$auditAssignment = $isPath('audit-andon/penugasan', true);
$auditMaster = $isPath('audit-andon/master-button', true);
$auditExport = $isPath('audit-andon/export', true);
$auditOpen = $isPath('audit-andon', true);

$inventoryDashboard = $isPath('pendataan');
$inventoryMaster = $isPath('pendataan/master', true);
$inventoryTransaction = $isPath('pendataan/transaksi', true);
$inventoryStock = $isPath('pendataan/saldo', true);
$inventoryReport = $isPath('pendataan/laporan', true);
$inventoryOpen = $isPath('pendataan', true);
$userOpen = $isPath('users', true);

$masterMenus = [
    ['path' => 'pendataan/master/factory', 'label' => 'Factory'],
    ['path' => 'pendataan/master/area', 'label' => 'Area'],
    ['path' => 'pendataan/master/kategori', 'label' => 'Kategori Barang'],
    ['path' => 'pendataan/master/satuan', 'label' => 'Satuan'],
    ['path' => 'pendataan/master/barang', 'label' => 'Barang'],
    ['path' => 'pendataan/master/kebutuhan-area', 'label' => 'Kebutuhan Area'],
];
?>
<div class="sidebar-brand">
    <a href="<?= base_url('andon') ?>" class="brand-link">
        <img src="<?= base_url('assets/dist/assets/img/logoAndon.png') ?>" alt="Andon Logo" class="brand-image opacity-75 shadow">
        <span class="brand-text fw-light">ANDON</span>
    </a>
</div>

<div class="sidebar-wrapper">
    <nav class="mt-2" aria-label="Navigasi utama">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
            <!-- 1. ANDON -->
            <li class="nav-item <?= $andonOpen ? 'menu-open' : '' ?>" data-menu-id="andon">
                <a href="#" class="nav-link <?= $andonOpen ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-broadcast-pin"></i>
                    <p>Andon <i class="nav-arrow bi bi-chevron-right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="<?= base_url('andon') ?>" class="nav-link <?= $andonDashboard ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard Andon</p>
                        </a>
                    </li>
                    <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a href="<?= base_url('andon/update-button') ?>" class="nav-link <?= $andonMaster ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-upc-scan"></i><p>Master Button ID</p>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </li>

            <!-- 2. AUDIT ANDON -->
            <?php if ($canAudit): ?>
            <li class="nav-item <?= $auditOpen ? 'menu-open' : '' ?>" data-menu-id="audit">
                <a href="#" class="nav-link <?= $auditOpen ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-clipboard-check"></i>
                    <p>Audit Andon <i class="nav-arrow bi bi-chevron-right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="<?= base_url('audit-andon') ?>" class="nav-link <?= $auditIndex ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-list-check"></i><p>Daftar Audit</p>
                        </a>
                    </li>
                    <?php if (!$isAdmin): ?>
                    <li class="nav-item">
                        <a href="<?= base_url('audit-andon/isi') ?>" class="nav-link <?= $auditForm ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-pencil-square"></i><p>Form Input Audit</p>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a href="<?= base_url('audit-andon/penugasan') ?>" class="nav-link <?= $auditAssignment ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-person-check"></i><p>Penugasan PIC</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('audit-andon/master-button') ?>" class="nav-link <?= $auditMaster ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-sliders"></i><p>Master Unit Audit</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('audit-andon/export') ?>" class="nav-link <?= $auditExport ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-file-earmark-excel"></i><p>Export Hasil Audit</p>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </li>
            <?php endif; ?>

            <!-- 3. INVENTORI BARANG -->
            <?php if ($canInventory): ?>
            <li class="nav-item <?= $inventoryOpen ? 'menu-open' : '' ?>" data-menu-id="inventori">
                <a href="#" class="nav-link <?= $inventoryOpen ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-box-seam"></i>
                    <p>Inventori Barang <i class="nav-arrow bi bi-chevron-right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="<?= base_url('pendataan') ?>" class="nav-link <?= $inventoryDashboard ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-grid"></i><p>Dashboard Inventori</p>
                        </a>
                    </li>
                    <li class="nav-item <?= $inventoryMaster ? 'menu-open' : '' ?>" data-menu-id="master-inventori">
                        <a href="#" class="nav-link <?= $inventoryMaster ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-database"></i>
                            <p>Master Data <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <?php foreach ($masterMenus as $menu): ?>
                            <li class="nav-item">
                                <a href="<?= base_url($menu['path']) ?>" class="nav-link <?= $isPath($menu['path'], true) ? 'active' : '' ?>">
                                    <i class="nav-icon bi bi-circle"></i><p><?= esc($menu['label']) ?></p>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('pendataan/transaksi') ?>" class="nav-link <?= $inventoryTransaction ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-arrow-left-right"></i><p>Transaksi Barang</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('pendataan/saldo') ?>" class="nav-link <?= $inventoryStock ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-boxes"></i><p>Stok Barang</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('pendataan/laporan') ?>" class="nav-link <?= $inventoryReport ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-bar-chart"></i><p>Laporan Inventori</p>
                        </a>
                    </li>
                </ul>
            </li>
            <?php endif; ?>

            <!-- 4. MANAJEMEN USER -->
            <?php if ($isAdmin): ?>
            <li class="nav-item <?= $userOpen ? 'menu-open' : '' ?>" data-menu-id="user">
                <a href="#" class="nav-link <?= $userOpen ? 'active' : '' ?>">
                    <i class="nav-icon bi bi-people"></i>
                    <p>Manajemen User <i class="nav-arrow bi bi-chevron-right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="<?= base_url('users') ?>" class="nav-link <?= $userOpen ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-person-gear"></i><p>Kelola User</p>
                        </a>
                    </li>
                </ul>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>
<style>
.sidebar-menu .nav-link {
    position: relative;
    border-radius: 8px;
    margin: 2px 8px;
    transition: background-color .15s ease, color .15s ease;
}
.sidebar-menu .nav-link:hover {
    background-color: rgba(37, 211, 102, .08);
    color: #075e54;
}
/* Menu induk terpilih tetap terlihat, tetapi penanda terkuat hanya pada halaman aktif. */
.sidebar-menu .nav-item:has(> .nav-treeview) > .nav-link.active {
    background-color: rgba(37, 211, 102, .07);
    color: #a9e3c9;
    font-weight: 600;
}
.sidebar-menu .nav-link.active {
    background-color: rgba(37, 211, 102, .20);
    color: #e8fff1;
    font-weight: 700;
}
.sidebar-menu .nav-item:has(> .nav-treeview) > .nav-link.active::before { display: none; }
.sidebar-menu .nav-link.active::before {
    content: "";
    position: absolute;
    left: -8px;
    top: 6px;
    bottom: 6px;
    width: 4px;
    border-radius: 0 4px 4px 0;
    background-color: #25d366;
}
.sidebar-menu .nav-link.active .nav-icon,
.sidebar-menu .nav-link.active .nav-arrow { color: #57d992; }
.sidebar-menu .nav-treeview .nav-link.active::before { left: -4px; }
.sidebar-menu .nav-treeview .nav-treeview .nav-link.active::before { left: 0; }
/* Penanda pada submenu tidak menutupi penanda menu induk. */
.sidebar-menu .nav-treeview .nav-link.active { font-weight: 600; }
</style>

<script>
/*
 * Pertahankan submenu yang dibuka saat berpindah halaman atau refresh.
 * AdminLTE membaca "menu-open" pada DOMContentLoaded, jadi pemulihan
 * dilakukan saat skrip sidebar diparsing (sebelum AdminLTE melakukan init).
 * data-accordion="false" membolehkan beberapa modul tetap terbuka.
 */
(function () {
    const nav = document.getElementById('navigation');
    if (!nav) return;
    const storageKey = 'andon.sidebar.open.v1';
    const menuItems = Array.from(nav.querySelectorAll('li[data-menu-id]'));
    let stored = [];
    try {
        const json = JSON.parse(localStorage.getItem(storageKey) || '[]');
        stored = Array.isArray(json) ? json.filter(id => typeof id === 'string') : [];
    } catch (error) {
        stored = [];
    }
    menuItems.forEach(item => {
        const selectedPage = item.querySelector(':scope > .nav-treeview a.nav-link.active');
        if (stored.includes(item.dataset.menuId) || selectedPage) {
            item.classList.add('menu-open');
            const link = item.querySelector(':scope > a.nav-link');
            if (link) link.setAttribute('aria-expanded', 'true');
        }
    });
    function remember() {
        const openIds = menuItems
            .filter(item => item.classList.contains('menu-open'))
            .map(item => item.dataset.menuId);
        try { localStorage.setItem(storageKey, JSON.stringify(openIds)); } catch (error) {}
    }
    nav.addEventListener('expanded.lte.treeview', remember);
    nav.addEventListener('collapsed.lte.treeview', remember);
})();
</script>
