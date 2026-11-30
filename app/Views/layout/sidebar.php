<?php
/**
 * Navigasi utama dikelompokkan berdasarkan 4 modul:
 * Andon, Audit Andon, Inventori Barang, dan Manajemen User.
 * Semua URL dan pembatasan role mengikuti Routes.php.
 */
use App\Libraries\Roles;

// Ambil path request asli, termasuk ketika server masih memakai index.php.
$requestUrl = (string) ($_SERVER['REQUEST_URI'] ?? current_url());
$uriPath = trim((string) (parse_url($requestUrl, PHP_URL_PATH) ?? ''), '/');
$basePath = trim((string) (parse_url(base_url(), PHP_URL_PATH) ?? ''), '/');
$uriPath = trim((string) preg_replace('#/+#', '/', rawurldecode($uriPath)), '/');
$basePath = trim((string) preg_replace('#/+#', '/', $basePath), '/');
if ($basePath !== '' && ($uriPath === $basePath || strpos($uriPath, $basePath . '/') === 0)) {
    $uriPath = trim(substr($uriPath, strlen($basePath)), '/');
}
$currentPath = trim((string) preg_replace('#^index\\.php(?:/|$)#i', '', $uriPath), '/');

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

$auditIndex = $isPath('audit-andon') || ($isAdmin && $isPath('audit-andon/sesi', true));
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
                        <a href="<?= base_url('andon') ?>" class="nav-link <?= $andonDashboard ? 'active is-current-page' : '' ?>" <?= $andonDashboard ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Dashboard Andon</p>
                        </a>
                    </li>
                    <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a href="<?= base_url('andon/update-button') ?>" class="nav-link <?= $andonMaster ? 'active is-current-page' : '' ?>" <?= $andonMaster ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Master Button ID</p>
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
                        <a href="<?= base_url('audit-andon') ?>" class="nav-link <?= $auditIndex ? 'active is-current-page' : '' ?>" <?= $auditIndex ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Daftar Audit</p>
                        </a>
                    </li>
                    <?php if (!$isAdmin): ?>
                    <li class="nav-item">
                        <a href="<?= base_url('audit-andon/isi') ?>" class="nav-link <?= $auditForm ? 'active is-current-page' : '' ?>" <?= $auditForm ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Form Input Audit</p>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a href="<?= base_url('audit-andon/penugasan') ?>" class="nav-link <?= $auditAssignment ? 'active is-current-page' : '' ?>" <?= $auditAssignment ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Penugasan PIC</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('audit-andon/master-button') ?>" class="nav-link <?= $auditMaster ? 'active is-current-page' : '' ?>" <?= $auditMaster ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Master Unit Audit</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('audit-andon/export') ?>" class="nav-link <?= $auditExport ? 'active is-current-page' : '' ?>" <?= $auditExport ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Export Hasil Audit</p>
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
                        <a href="<?= base_url('pendataan') ?>" class="nav-link <?= $inventoryDashboard ? 'active is-current-page' : '' ?>" <?= $inventoryDashboard ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Dashboard Inventori</p>
                        </a>
                    </li>
                    <li class="nav-item <?= $inventoryMaster ? 'menu-open' : '' ?>" data-menu-id="master-inventori">
                        <a href="#" class="nav-link <?= $inventoryMaster ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i>
                            <p>Master Data <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <?php foreach ($masterMenus as $menu): ?>
                            <li class="nav-item">
                                <a href="<?= base_url($menu['path']) ?>" class="nav-link <?= $isPath($menu['path'], true) ? 'active is-current-page' : '' ?>" <?= $isPath($menu['path'], true) ? 'aria-current="page"' : '' ?>>
                                    <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p><?= esc($menu['label']) ?></p>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('pendataan/transaksi') ?>" class="nav-link <?= $inventoryTransaction ? 'active is-current-page' : '' ?>" <?= $inventoryTransaction ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Transaksi Barang</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('pendataan/saldo') ?>" class="nav-link <?= $inventoryStock ? 'active is-current-page' : '' ?>" <?= $inventoryStock ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Stok Barang</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('pendataan/laporan') ?>" class="nav-link <?= $inventoryReport ? 'active is-current-page' : '' ?>" <?= $inventoryReport ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Laporan Inventori</p>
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
                        <a href="<?= base_url('users') ?>" class="nav-link <?= $userOpen ? 'active is-current-page' : '' ?>" <?= $userOpen ? 'aria-current="page"' : '' ?>>
                            <i class="nav-icon bi bi-circle-fill sidebar-subicon"></i><p>Kelola User</p>
                        </a>
                    </li>
                </ul>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>
<style>
/* Navigasi minimalis: bedakan modul dengan tipografi, bukan kotak besar. */
#navigation .nav-link {
    position: relative;
    box-sizing: border-box;
    width: auto;
    border-radius: 8px;
    transition: background-color .16s ease, color .16s ease;
}

/* Level 1: nama modul lebih tegas dan tetap punya ikon utama. */
#navigation > .nav-item {
    margin-bottom: .2rem;
}
#navigation > .nav-item > .nav-link {
    margin: 2px 8px;
    padding: .58rem .7rem;
    border: 0;
    background: transparent;
    color: #e7eee9;
    font-size: .90rem;
    font-weight: 650;
}
#navigation > .nav-item > .nav-link > .nav-icon {
    font-size: 1.05rem;
    color: #c6d5cb;
}
#navigation > .nav-item.menu-open > .nav-link {
    background: rgba(37, 211, 102, .075) !important;
    color: #ecfff2 !important;
}
#navigation > .nav-item.menu-open > .nav-link > .nav-icon,
#navigation > .nav-item.menu-open > .nav-link .nav-arrow {
    color: #78dca0;
}

/* Level 2: submenu sederhana, lebih kecil dan sedikit menjorok. */
#navigation > .nav-item > .nav-treeview {
    margin: 0 8px .3rem 27px;
    padding: 0 0 0 6px;
    border-left: 1px solid rgba(197, 219, 204, .19);
}
#navigation .nav-treeview .nav-link {
    margin: 2px 3px;
    padding: .47rem .58rem;
    font-size: .82rem;
    font-weight: 400;
    line-height: 1.35;
    color: #c8d6cc;
}
#navigation .nav-treeview .sidebar-subicon {
    display: none; /* Tidak perlu ikon berulang pada setiap submenu. */
}
#navigation .nav-treeview .nav-item.menu-open > .nav-link[href="#"] {
    color: #bdeacb;
    font-weight: 600;
    background: transparent !important;
}

/* Level 3: opsi Master Data lebih masuk, tetapi tidak terlalu jauh. */
#navigation .nav-treeview .nav-treeview {
    margin: 1px 0 5px 8px;
    padding: 0 0 0 5px;
    border-left: 1px solid rgba(197, 219, 204, .12);
}
#navigation .nav-treeview .nav-treeview .nav-link {
    font-size: .80rem;
    padding-top: .40rem;
    padding-bottom: .40rem;
}

/* Sidebar tetap berukuran mini. Klik ikon modul membuka submenu DI BAWAH ikon
   tanpa mengubah kelas sidebar-collapse pada body. */
@media (min-width: 992px) {
    body.sidebar-mini.sidebar-collapse #navigation > .nav-item > .nav-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        min-height: 44px;
        margin: 4px auto;
        padding: .55rem;
        border-radius: 10px;
    }
    body.sidebar-mini.sidebar-collapse #navigation > .nav-item > .nav-link > .nav-icon {
        margin: 0 !important;
    }
    body.sidebar-mini.sidebar-collapse #navigation .nav-link > p {
        display: none !important;
    }

    /* AdminLTE memakai menu-open. Hanya cabang yang dibuka yang tampak. */
    body.sidebar-mini.sidebar-collapse #navigation .nav-treeview {
        display: none !important;
        margin: 0 !important;
        padding: 1px 0 3px !important;
        border: 0 !important;
    }
    body.sidebar-mini.sidebar-collapse #navigation .nav-item.menu-open > .nav-treeview {
        display: block !important;
    }

    /* Semua submenu menggunakan ikon bulat yang seragam, tetap rata tengah. */
    body.sidebar-mini.sidebar-collapse #navigation .nav-treeview a.nav-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px !important;
        height: 34px;
        min-height: 34px;
        margin: 3px auto !important;
        padding: 0 !important;
        border-radius: 50%;
    }
    body.sidebar-mini.sidebar-collapse #navigation .nav-treeview .sidebar-subicon {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        font-size: .6rem !important;
        width: 20px;
        min-width: 20px;
        margin: 0 !important;
        opacity: 1;
    }
    body.sidebar-mini.sidebar-collapse #navigation .nav-treeview .nav-treeview a.nav-link {
        width: 30px !important;
        height: 30px;
        min-height: 30px;
        margin-top: 2px !important;
        margin-bottom: 2px !important;
        border-radius: 50%;
    }
    body.sidebar-mini.sidebar-collapse #navigation .nav-treeview .nav-treeview .sidebar-subicon {
        font-size: .52rem !important;
    }
    body.sidebar-mini.sidebar-collapse #navigation > .nav-item:has(.is-current-page) > .nav-link {
        background: rgba(37, 211, 102, .19) !important;
        color: #eafff0 !important;
        box-shadow: inset 0 0 0 1px rgba(37, 211, 102, .23);
    }
    body.sidebar-mini.sidebar-collapse #navigation > .nav-item:has(.is-current-page) > .nav-link > .nav-icon {
        color: #69eaa0 !important;
    }
    body.sidebar-mini.sidebar-collapse #navigation .nav-treeview a.nav-link.is-current-page > .nav-icon {
        color: #8bffb5 !important;
    }
    /* Dalam sidebar mini, indikator aktif mengikuti bulatan, bukan garis kiri. */
    body.sidebar-mini.sidebar-collapse #navigation .nav-treeview a.nav-link.is-current-page::before,
    body.sidebar-mini.sidebar-collapse #navigation .nav-treeview a.nav-link.active:not([href="#"])::before {
        display: none;
    }
}

/* Hanya halaman tujuan yang memiliki highlight hijau dan indikator kiri. */
#navigation .nav-treeview a.nav-link.active:not([href="#"]),
#navigation .nav-treeview a.nav-link.is-current-page {
    background: rgba(37, 211, 102, .19) !important;
    color: #f0fff4 !important;
    font-weight: 650;
}
#navigation .nav-treeview a.nav-link.active:not([href="#"])::before,
#navigation .nav-treeview a.nav-link.is-current-page::before {
    content: "";
    position: absolute;
    width: 3px;
    left: 0;
    top: 6px;
    bottom: 6px;
    border-radius: 0 4px 4px 0;
    background: #25d366;
}
#navigation .nav-link:hover,
#navigation .nav-link:focus-visible {
    background: rgba(37, 211, 102, .11) !important;
    color: #f2fff6 !important;
}
#navigation .nav-treeview a.nav-link.is-current-page:hover,
#navigation .nav-treeview a.nav-link.active:not([href="#"]):hover {
    background: rgba(37, 211, 102, .23) !important;
}
#navigation .nav-link:focus-visible {
    outline: 2px solid rgba(37, 211, 102, .45);
    outline-offset: -2px;
}
.sidebar-menu-tooltip .tooltip-inner {
    background: #172b25;
    border: 1px solid rgba(37, 211, 102, .32);
    color: #eefcf4;
    border-radius: 8px;
    padding: 7px 11px;
    font-size: 12px;
    font-weight: 600;
    box-shadow: 0 6px 18px rgba(0,0,0,.2);
}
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
    // Mark only real destination links as current pages (not their parent toggles).
    nav.querySelectorAll('a.nav-link.active').forEach(link => {
        if (link.getAttribute('href') !== '#') {
            link.classList.add('is-current-page');
            link.setAttribute('aria-current', 'page');
        }
    });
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

    // Jangan mengubah sidebar-collapse saat ikon menu ditekan.
    // AdminLTE Treeview otomatis toggle menu-open, sedangkan CSS mini di atas
    // menampilkan isi submenu sebagai ikon-ikon tepat di bawah modulnya.
    // Tooltip menyediakan nama menu ketika teks tersembunyi.

    // Tooltip uses Bootstrap's existing bundle; attach to body so it remains
    // visible even when the sidebar is collapsed or scrollable.
    document.addEventListener('DOMContentLoaded', () => {
        if (!window.bootstrap || !bootstrap.Tooltip) return;
        nav.querySelectorAll('a.nav-link').forEach(link => {
            const label = link.querySelector(':scope > p');
            if (!label) return;
            const text = Array.from(label.childNodes)
                .filter(node => node.nodeType === Node.TEXT_NODE)
                .map(node => node.textContent.trim())
                .join(' ').trim();
            if (!text) return;
            link.setAttribute('title', text);
            bootstrap.Tooltip.getOrCreateInstance(link, {
                title: text,
                placement: 'right',
                trigger: 'hover focus',
                container: 'body',
                customClass: 'sidebar-menu-tooltip',
                delay: { show: 350, hide: 100 },
                boundary: 'viewport'
            });
        });
    });
})();
</script>
