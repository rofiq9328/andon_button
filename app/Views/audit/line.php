<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<?= $this->include('audit/_styles') ?>
<style>

    /* Audit unit: fokus progres, tampilan ringan, kontrol cukup besar. */
    .audit-card { border:1px solid var(--bs-border-color); border-radius:12px; overflow:hidden; box-shadow:0 1px 4px rgba(15,23,42,.05); background:var(--bs-body-bg); }
    .audit-panel-head { padding:.9rem 1rem; border-bottom:1px solid var(--bs-border-color); background:var(--bs-body-bg); }
    .audit-panel-top { display:flex; flex-wrap:wrap; align-items:center; gap:.9rem; }
    .audit-progress-label { color:var(--bs-secondary-color); font-size:.72rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase; }
    .audit-progress-count { font-size:1.45rem; font-weight:750; line-height:1.4; font-variant-numeric:tabular-nums; white-space:nowrap; }
    .audit-progress-meter { min-width:130px; height:8px; border-radius:999px; background:var(--bs-tertiary-bg); overflow:hidden; }
    .audit-progress-meter .progress-bar { height:100%; background:var(--bs-success); transition:width .15s linear; }
    .audit-save-indicator { margin-left:auto; padding:.33rem .65rem; border-radius:7px; font-size:.78rem; font-weight:600; white-space:nowrap; }
    .audit-save-indicator.is-idle { color:var(--bs-secondary-color); background:var(--bs-tertiary-bg); }
    .audit-save-indicator.is-saving { color:var(--bs-info-text-emphasis); background:var(--bs-info-bg-subtle); }
    .audit-save-indicator.is-saved { color:var(--bs-success-text-emphasis); background:var(--bs-success-bg-subtle); }
    .audit-save-indicator.is-error { color:var(--bs-danger-text-emphasis); background:var(--bs-danger-bg-subtle); }
    .audit-retry[hidden] { display:none !important; }
    .audit-panel-filters { display:flex; flex-wrap:wrap; align-items:center; gap:.5rem; margin-top:.8rem; }
    .audit-panel-filters .form-control, .audit-panel-filters .form-select { font-size:.82rem; border-color:var(--bs-border-color); }
    .audit-panel-filters .form-control:focus, .audit-panel-filters .form-select:focus { border-color:var(--bs-success); box-shadow:0 0 0 .15rem rgba(25,135,84,.12); }
    .audit-unit-search { width:190px; max-width:100%; }
    .audit-status-filter { width:157px; }
    .audit-group-filter { width:178px; }
    .audit-filter-count { margin-left:auto; color:var(--bs-secondary-color); font-size:.74rem; font-variant-numeric:tabular-nums; white-space:nowrap; }
    .audit-wrap { max-height:68vh; overflow:auto; overscroll-behavior:contain; }
    .audit-table { width:max-content; min-width:100%; margin:0; border-collapse:separate; border-spacing:0; table-layout:auto; font-size:.75rem; }
    .audit-table thead th { text-align:center; vertical-align:middle; font-weight:700; border-right:1px solid var(--bs-border-color); border-bottom:1px solid var(--bs-border-color); color:var(--bs-body-color); white-space:nowrap; }
    .audit-table thead tr:first-child th { position:sticky; top:0; z-index:5; height:36px; padding:.42rem .5rem; background:var(--bs-tertiary-bg); font-size:.72rem; text-transform:uppercase; letter-spacing:.02em; }
    .audit-table thead tr:nth-child(2) th { position:sticky; top:36px; z-index:5; padding:.4rem .3rem; background:var(--bs-body-bg); font-size:.72rem; }
    .audit-table thead tr:first-child .grp-head i { margin-right:.32rem; color:var(--bs-secondary-color); }
    .audit-table thead .grp-head.grp-material { box-shadow:inset 0 3px 0 #caa5a5; }
    .audit-table thead .grp-head.grp-mekanik { box-shadow:inset 0 3px 0 #dbc17c; }
    .audit-table thead .grp-head.grp-qc { box-shadow:inset 0 3px 0 #93bda5; }
    .audit-table thead .grp-head.grp-spv { box-shadow:inset 0 3px 0 #9ab6d7; }
    .audit-table .audit-column-header, .audit-table td[data-field] { min-width:114px; }
    .audit-column-title { font-size:.72rem; font-weight:700; line-height:1.2; margin-bottom:.3rem; }
    .audit-column-actions { display:flex; justify-content:center; gap:.2rem; }
    .audit-column-actions .btn { flex:1 1 auto; min-width:0; min-height:25px; font-size:.64rem; font-weight:700; padding:.18rem .27rem; border-radius:5px !important; white-space:nowrap; box-shadow:none; }
    .audit-table th.grp-start, .audit-table td.grp-start { border-left:2px solid var(--bs-border-color) !important; }
    .audit-table tbody td { padding:.28rem .34rem; border-bottom:1px solid var(--bs-border-color); border-right:1px solid var(--bs-border-color); white-space:nowrap; vertical-align:middle; background-image:none !important; }
    .audit-table .sticky-col { position:sticky; left:0; z-index:3; width:78px; min-width:78px; text-align:center; border-right:2px solid var(--bs-border-color); background:var(--bs-body-bg) !important; }
    .audit-table thead th.sticky-col { z-index:7; }
    .audit-table tbody tr[data-audit-complete="1"] .sticky-col { border-left:3px solid var(--bs-success); }
    .unit-no { font-size:.84rem; font-weight:750; font-variant-numeric:tabular-nums; }
    .audit-table td[data-field] { text-align:center; padding:.28rem .32rem; background-image:none !important; box-shadow:none !important; }
    .audit-table td[data-field].cell-empty { background:var(--bs-body-bg); }
    .audit-table td[data-field].cell-ok { background:rgba(25,135,84,.055); }
    .audit-table td[data-field].cell-bad { background:rgba(220,53,69,.055); }
    .audit-toggle { display:inline-flex; align-items:center; justify-content:center; width:100%; min-height:32px; padding:.25rem .35rem; border-radius:6px; background:var(--bs-tertiary-bg); color:var(--bs-secondary-color); border:1px solid var(--bs-border-color); font-size:.73rem; font-weight:700; line-height:1.15; white-space:nowrap; cursor:pointer; touch-action:manipulation; box-shadow:none !important; transition:none !important; }
    .audit-toggle.audit-toggle-ok { color:var(--bs-success-text-emphasis); background:var(--bs-success-bg-subtle); border-color:rgba(25,135,84,.28); }
    .audit-toggle.audit-toggle-bad { color:var(--bs-danger-text-emphasis); background:var(--bs-danger-bg-subtle); border-color:rgba(220,53,69,.28); }
    .audit-toggle:focus-visible { outline:2px solid var(--bs-success); outline-offset:1px; }
    .audit-toggle:disabled { cursor:default; opacity:.8; }
    .audit-table [hidden], .audit-table tr[hidden] { display:none !important; }
    .audit-table.audit-group-focus { width:100%; min-width:100%; table-layout:fixed; }
    .audit-table.audit-group-focus td[data-field], .audit-table.audit-group-focus .audit-column-header { min-width:0; }
    .audit-table.audit-group-focus .audit-toggle { max-width:250px; }
    .audit-filter-empty { padding:1rem; color:var(--bs-secondary-color); text-align:center; font-size:.82rem; }
    .audit-card > .card-footer { padding:.55rem 1rem; font-size:.73rem; color:var(--bs-secondary-color); border-top:1px solid var(--bs-border-color); background:var(--bs-body-bg); }
    /* Tampilan kartu khusus layar HP; tabel desktop tetap dipakai autosave. */
    .audit-mobile { display:none; }
    @media (max-width:767.98px) {
        .app-content-header .container-fluid, .app-content .container-fluid { min-width:0; }
        .audit-panel-top .audit-progress-meter { order:3; flex:0 0 100%; min-width:0; }
        .audit-save-indicator { margin-left:auto; max-width:100%; white-space:normal; overflow-wrap:anywhere; }
        .audit-panel-filters .audit-unit-search { flex:0 0 100%; min-width:0; }
        .audit-panel-filters .audit-status-filter, .audit-panel-filters .audit-group-filter { flex:1 1 calc(50% - .35rem); min-width:0; }
        .audit-panel-filters .audit-filter-count { width:100%; }
        .audit-wrap, .audit-filter-empty { display:none !important; }
        .audit-mobile { display:block; padding:.75rem; min-width:0; }
        .audit-mobile-nav { display:flex; justify-content:space-between; gap:.75rem; align-items:center; flex-wrap:wrap; margin-bottom:.85rem; }
        .audit-mobile-unit-title { font-size:1.15rem; font-weight:750; line-height:1.3; }
        .audit-mobile-sub { font-size:.74rem; color:var(--bs-secondary-color); }
        .audit-mobile-pager { display:flex; align-items:center; gap:.4rem; }
        .audit-mobile-pager .btn { min-height:44px; font-size:.8rem; font-weight:650; }
        .audit-mobile-group-head { display:flex; justify-content:space-between; align-items:center; gap:.5rem; padding:.7rem .8rem; background:var(--bs-tertiary-bg); border:1px solid var(--bs-border-color); border-radius:8px 8px 0 0; font-size:.84rem; font-weight:700; }
        .audit-mobile-field-list { border:1px solid var(--bs-border-color); border-top:0; border-radius:0 0 8px 8px; overflow:hidden; }
        .audit-mobile-field { padding:.8rem; background:var(--bs-body-bg); }
        .audit-mobile-field + .audit-mobile-field { border-top:1px solid var(--bs-border-color); }
        .audit-mobile-field-title { font-size:.86rem; font-weight:700; color:var(--bs-body-color); margin-bottom:.55rem; }
        .audit-mobile-options { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.4rem; }
        .audit-mobile-options.is-optional { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .audit-mobile-option { width:100%; min-width:0; min-height:44px; padding:.5rem .3rem; border:1px solid var(--bs-border-color); border-radius:7px; background:var(--bs-body-bg); color:var(--bs-secondary-color); font-size:.79rem; line-height:1.15; font-weight:700; overflow-wrap:anywhere; touch-action:manipulation; }
        .audit-mobile-option:focus-visible { outline:2px solid var(--bs-success); outline-offset:2px; }
        .audit-mobile-option.is-selected[data-tone="ok"] { background:var(--bs-success-bg-subtle); border-color:var(--bs-success); color:var(--bs-success-text-emphasis); }
        .audit-mobile-option.is-selected[data-tone="bad"] { background:var(--bs-danger-bg-subtle); border-color:var(--bs-danger); color:var(--bs-danger-text-emphasis); }
        .audit-mobile-option.is-selected[data-tone="clear"] { background:var(--bs-tertiary-bg); border-color:var(--bs-secondary-color); color:var(--bs-body-color); }
        .audit-mobile-option:disabled { cursor:default; opacity:.85; }
        .audit-mobile-help { color:var(--bs-secondary-color); font-size:.73rem; line-height:1.4; padding:.75rem .15rem 0; }
        .audit-mobile-empty { text-align:center; padding:1.5rem .5rem; color:var(--bs-secondary-color); font-size:.84rem; }
    }
    @media (max-width:380px) {
        .audit-mobile-nav { align-items:stretch; }
        .audit-mobile-pager { width:100%; }
        .audit-mobile-pager .btn { flex:1 1 0; }
        .audit-mobile-option { font-size:.74rem; }
    }
    @media (min-width:1200px) { .audit-wrap { max-height:calc(100vh - 302px); min-height:280px; } .app-content-header { padding-top:.45rem; padding-bottom:.25rem; } }
    @media (max-width:767.98px) {
        .audit-panel-head { padding:.75rem; }
        .audit-panel-top { gap:.55rem; }
        .audit-progress-count { font-size:1.22rem; }
        .audit-save-indicator { margin-left:0; }
        .audit-unit-search { width:100%; }
        .audit-status-filter, .audit-group-filter { flex:1 1 140px; width:auto; }
        .audit-filter-count { margin-left:0; width:100%; }
        .audit-wrap { max-height:65vh; }
        .audit-table .sticky-col { width:63px; min-width:63px; }
        .audit-table .audit-column-header, .audit-table td[data-field] { min-width:106px; }
        .audit-toggle { min-height:35px; font-size:.7rem; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
// Setiap pilihan: true = normal (hijau), false = perlu perhatian (merah)
$groups = [
    'Remote' => [
        'tersedia'       => ['label' => 'Tersedia', 'opts' => [['ADA', true], ['TIDAK ADA', false]]],
        'kondisi_remote' => ['label' => 'Kondisi',  'opts' => [['ON', true], ['OFF', false]]],
        'visual_nomor'   => ['label' => 'Visual',   'opts' => [['ADA', true], ['TIDAK ADA', false]]],
    ],
    'Material' => [
        'material_lampu' => ['label' => 'Lampu', 'opts' => [['ON', true], ['OFF', false]]],
        'material_layar' => ['label' => 'Layar', 'opts' => [['MUNCUL', true], ['TIDAK', false]]],
    ],
    'Mekanik' => [
        'mekanik_lampu' => ['label' => 'Lampu', 'opts' => [['ON', true], ['OFF', false]]],
        'mekanik_layar' => ['label' => 'Layar', 'opts' => [['MUNCUL', true], ['TIDAK', false]]],
    ],
    'QC/QA' => [
        'qc_lampu' => ['label' => 'Lampu', 'opts' => [['ON', true], ['OFF', false]]],
        'qc_layar' => ['label' => 'Layar', 'opts' => [['MUNCUL', true], ['TIDAK', false]]],
    ],
    'SPV' => [
        'spv_lampu' => ['label' => 'Lampu', 'opts' => [['ON', true], ['OFF', false]]],
        'spv_layar' => ['label' => 'Layar', 'opts' => [['MUNCUL', true], ['TIDAK', false]]],
    ],
    'Perbaikan' => [
        'perbaikan_rusak' => ['label' => 'Rusak',   'opts' => [['YES', false]]],
        'ganti_baterai'   => ['label' => 'Baterai', 'opts' => [['YES', false]]],
    ],
];

$groupIcons = [
    'Remote'    => 'fa-satellite-dish',
    'Material'  => 'fa-boxes-stacked',
    'Mekanik'   => 'fa-gears',
    'QC/QA'     => 'fa-magnifying-glass-chart',
    'SPV'       => 'fa-user-tie',
    'Perbaikan' => 'fa-screwdriver-wrench',
];

$groupHeaderClasses = [
    'Material'  => 'grp-material',
    'Mekanik'   => 'grp-mekanik',
    'QC/QA'     => 'grp-qc',
    'SPV'       => 'grp-spv',
];

$flat = [];
$gi = 0;
foreach ($groups as $gName => $fields) {
    $first = true;
    foreach ($fields as $key => $def) {
        $flat[$key] = $def + ['grp' => $gi, 'start' => $first, 'group' => $gName];
        $first = false;
    }
    $gi++;
}
$fieldCount = count($flat);
$requiredFieldCount = $fieldCount - 2; // RUSAK dan GANTI BATERAI bukan kolom wajib.
$lineTotal  = count($units);

// Progres dan warna awal disiapkan di PHP supaya browser tidak
// perlu menginisialisasi ribuan sel lewat JavaScript.
$completedUnits = 0;
foreach ($units as &$auditUnit) {
    $filled = 0;
    $bad = 0;
    foreach ($flat as $fieldKey => $fieldDef) {
        $value = (string) ($auditUnit[$fieldKey] ?? '');
        if (in_array($fieldKey, ['perbaikan_rusak', 'ganti_baterai'], true)) {
            if ($value === 'YES') $bad++;
            continue;
        }
        if ($value === '') continue;
        $filled++;
        if ($value === (string) ($fieldDef['opts'][1][0] ?? '')) $bad++;
    }
    $auditUnit['_audit_filled'] = $filled;
    $auditUnit['_audit_bad'] = $bad;
    $auditUnit['_audit_complete'] = $filled === $requiredFieldCount;
    if ($auditUnit['_audit_complete']) $completedUnits++;
}
unset($auditUnit);
?>

<!--begin::App Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-7">
                <div class="text-secondary small text-uppercase fw-semibold">Audit Andon <?= esc($session['periode']) ?></div>
                <h1 class="mb-0 fs-3">LINE <?= (int) $line ?></h1>
                <div class="text-secondary small">
                    PIC: <?= esc($owner['full_name'] ?? $owner['username'] ?? '-') ?>
                </div>
            </div>
            <div class="col-sm-5 text-sm-end mt-2 mt-sm-0 d-flex gap-2 justify-content-sm-end flex-wrap">
                <a href="<?= base_url($base) ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-table-cells me-1"></i> SEMUA LINE
                </a>
            </div>
        </div>
    </div>
</div>
<!--end::App Content Header-->

<!--begin::App Content-->
<div class="app-content">
    <div class="container-fluid">

        <?php if (session()->getFlashdata('success')): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Berhasil disimpan',
                            showConfirmButton: false,
                            timer: 1800,
                            timerProgressBar: true
                        });
                    }
                });
            </script>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger shadow-sm"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if ($editable): ?>
            <form id="column-fill-form" method="post" action="<?= base_url('audit-andon/isi-cepat') ?>" class="d-none">
                <?= csrf_field() ?>
                <input type="hidden" name="session_id" value="<?= (int) $session['id'] ?>">
                <input type="hidden" name="line" value="<?= (int) $line ?>">
                <input type="hidden" name="field" id="column-fill-field">
                <input type="hidden" name="value" id="column-fill-value">
            </form>
        <?php endif; ?>

        <!-- Progres audit dan kontrol tampilan -->
        <div class="card audit-card">
            <div class="audit-panel-head">
                <div class="audit-panel-top">
                    <div>
                        <div class="audit-progress-label">Progres audit</div>
                        <div class="audit-progress-count">
                            <span id="audit-completed-count"><?= (int) $completedUnits ?></span>
                            <span class="text-secondary fw-normal">/ <?= (int) $lineTotal ?></span>
                            <span class="text-secondary fw-normal fs-6">(<span id="audit-progress-percent"><?= $lineTotal > 0 ? (int) round($completedUnits / $lineTotal * 100) : 0 ?></span>%)</span>
                        </div>
                    </div>
                    <div class="audit-progress-meter flex-grow-1" role="progressbar" aria-label="Progres audit"
                         aria-valuemin="0" aria-valuemax="<?= (int) $lineTotal ?>" aria-valuenow="<?= (int) $completedUnits ?>">
                        <div id="audit-progress-bar" class="progress-bar"
                             style="width: <?= $lineTotal > 0 ? (int) round($completedUnits / $lineTotal * 100) : 0 ?>%"></div>
                    </div>
                    <div id="save-status" class="audit-save-indicator is-idle" role="status" aria-live="polite">
                        <i class="fa-solid <?= $editable ? 'fa-cloud-arrow-up' : 'fa-lock' ?> me-1" aria-hidden="true"></i>
                        <span><?= $editable ? 'Autosave aktif' : 'Mode lihat' ?></span>
                    </div>
                    <?php if ($editable): ?>
                        <button type="button" id="audit-retry-save" class="btn btn-outline-danger btn-sm audit-retry" hidden>Coba simpan lagi</button>
                    <?php endif; ?>
                </div>
                <div class="audit-panel-filters">
                    <div class="input-group input-group-sm audit-unit-search">
                        <span class="input-group-text bg-body"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input id="audit-unit-search" type="search" class="form-control"
                               placeholder="Cari nomor unit" autocomplete="off" aria-label="Cari nomor unit">
                    </div>
                    <select id="audit-progress-filter" class="form-select form-select-sm audit-status-filter"
                            aria-label="Filter progres unit">
                        <option value="all">Semua unit</option>
                        <option value="todo">Belum selesai</option>
                        <option value="done">Sudah diaudit</option>
                    </select>
                    <select id="audit-group-filter" class="form-select form-select-sm audit-group-filter"
                            aria-label="Kelompok pemeriksaan">
                        <option value="">Semua kolom</option>
                        <?php foreach (array_keys($groups) as $groupName): ?>
                            <option value="<?= esc($groupName) ?>"><?= esc($groupName) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span id="audit-filter-count" class="audit-filter-count"><?= (int) $lineTotal ?> unit ditampilkan</span>
                </div>
            </div>
            <div class="card-body p-0">
                <!-- Form HP satu unit dan satu kelompok; data dan autosave tetap memakai tabel utama. -->
                <div class="audit-mobile" id="audit-mobile-view">
                    <div id="audit-mobile-empty" class="audit-mobile-empty d-none">Tidak ada unit yang cocok dengan filter.</div>
                    <div id="audit-mobile-card" class="d-none">
                        <div class="audit-mobile-nav">
                            <div>
                                <div class="audit-mobile-sub">UNIT PEMERIKSAAN</div>
                                <div class="audit-mobile-unit-title">Unit <span id="audit-mobile-number">-</span></div>
                                <div class="audit-mobile-sub" id="audit-mobile-position">-</div>
                            </div>
                            <div class="audit-mobile-pager" aria-label="Navigasi unit audit">
                                <button id="audit-mobile-prev" type="button" class="btn btn-outline-secondary btn-sm">
                                    <i class="fa-solid fa-chevron-left me-1" aria-hidden="true"></i>Sebelumnya
                                </button>
                                <button id="audit-mobile-next" type="button" class="btn btn-outline-success btn-sm">
                                    Berikutnya<i class="fa-solid fa-chevron-right ms-1" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <div class="audit-mobile-group-head">
                            <span id="audit-mobile-group-title">Pemeriksaan</span>
                            <span id="audit-mobile-group-count" class="audit-mobile-sub"></span>
                        </div>
                        <div id="audit-mobile-fields" class="audit-mobile-field-list"></div>
                        <div class="audit-mobile-help">
                            Pilih hasil pemeriksaan. Nilai yang berwarna adalah pilihan saat ini.
                            Perubahan akan disimpan otomatis.
                        </div>
                    </div>
                </div>
                <div class="table-responsive audit-wrap">
                    <table class="table table-sm align-middle mb-0 audit-table">
                        <thead>
                            <tr>
                                <th rowspan="2" class="sticky-col col-label text-start">Unit</th>
                                <?php $gIdx = 0; foreach ($groups as $gName => $fields): ?>
                                    <th colspan="<?= count($fields) ?>"
                                        class="text-center grp-head<?= $gIdx % 2 ? ' grp-alt' : '' ?><?= $gIdx > 0 ? ' grp-start' : '' ?> <?= esc($groupHeaderClasses[$gName] ?? '') ?>" data-audit-group="<?= esc($gName) ?>">
                                        <i class="fa-solid <?= $groupIcons[$gName] ?? 'fa-circle' ?>"></i><?= esc($gName) ?>
                                    </th>
                                    <?php $gIdx++; ?>
                                <?php endforeach; ?>
                            </tr>
                            <tr>
                                <?php foreach ($flat as $key => $def): ?>
                                    <th class="text-center col-label audit-column-header<?= $def['start'] ? ' grp-start' : '' ?><?= $def['grp'] % 2 ? ' grp-alt' : '' ?>" data-audit-group="<?= esc($def['group']) ?>" data-field="<?= esc($key) ?>">
                                        <div class="audit-column-title"><?= esc($def['label']) ?></div>
                                        <?php if ($editable && !in_array($key, ['perbaikan_rusak', 'ganti_baterai'], true)): ?>
                                            <div class="audit-column-actions">
                                                <?php foreach ($def['opts'] as [$optionValue, $optionGood]): ?>
                                                    <button type="button"
                                                            class="btn btn-outline-<?= $optionGood ? 'success' : 'danger' ?> audit-column-fill"
                                                            data-field="<?= esc($key) ?>"
                                                            data-value="<?= esc($optionValue) ?>"
                                                            data-label="<?= esc($def['group'] . ' · ' . $def['label']) ?>"
                                                            title="Terapkan <?= esc($optionValue) ?> ke semua unit">
                                                        <?= esc($optionValue) ?>
                                                    </button>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($units as $u): ?>
                                <tr id="unit-<?= (int) $u['id'] ?>"
                                    data-unit="<?= (int) $u['id'] ?>"
                                    data-unit-number="<?= (int) $u['line_no'] ?>"
                                    data-audit-filled="<?= (int) $u['_audit_filled'] ?>"
                                    data-audit-bad="<?= (int) $u['_audit_bad'] ?>"
                                    data-audit-complete="<?= $u['_audit_complete'] ? '1' : '0' ?>"
                                    data-state="<?= $u['_audit_complete'] ? 'complete' : ($u['_audit_filled'] > 0 ? 'partial' : 'empty') ?>">
                                    <td class="sticky-col bg-body text-center">
                                        <span class="unit-no fw-bold"><?= (int) $u['line_no'] ?></span>
                                    </td>

                                    <?php foreach ($flat as $key => $def): ?>
                                        <?php
                                            $optionalAction = in_array($key, ['perbaikan_rusak', 'ganti_baterai'], true);
                                            $goodValue = $def['opts'][0][0] ?? '';
                                            $badValue = $def['opts'][1][0] ?? '';
                                            $currentValue = isset($u[$key]) ? (string) $u[$key] : '';

                                            // Nilai NO dari data lama diperlakukan sebagai kondisi netral.
                                            if ($optionalAction && $currentValue !== 'YES') {
                                                $currentValue = '';
                                            }

                                            $isBadValue = $optionalAction
                                                ? $currentValue === 'YES'
                                                : ($badValue !== '' && $currentValue === $badValue);
                                            $toggleState = $currentValue === '' ? 'empty' : ($isBadValue ? 'bad' : 'ok');
                                        ?>
                                        <td class="text-center cell-<?= $toggleState ?><?= $def['start'] ? ' grp-start' : '' ?><?= $def['grp'] % 2 ? ' grp-alt' : '' ?>"
                                            data-field="<?= esc($key) ?>"
                                            data-audit-group="<?= esc($def['group']) ?>"
                                            data-audit-filled="<?= $currentValue !== '' ? '1' : '0' ?>"
                                            data-audit-bad="<?= $currentValue !== '' && $isBadValue ? '1' : '0' ?>">
                                            <button type="button"
                                                    class="audit-toggle audit-toggle-<?= $toggleState ?>"
                                                    data-unit="<?= (int) $u['id'] ?>"
                                                    data-field="<?= esc($key) ?>"
                                                    data-value="<?= esc($currentValue) ?>"
                                                    data-good-value="<?= esc($goodValue) ?>"
                                                    data-bad-value="<?= esc($badValue) ?>"
                                                    data-optional="<?= $optionalAction ? '1' : '0' ?>"
                                                    aria-label="<?= esc($def['label'] . ' unit ' . $u['line_no']) ?>"
                                                    <?= $editable ? '' : 'disabled' ?>>
                                                <?= $currentValue !== '' ? esc($currentValue) : '-' ?>
                                            </button>
                                        </td>
                                    <?php endforeach; ?>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div id="audit-filter-empty" class="audit-filter-empty d-none">Tidak ada unit yang cocok dengan pencarian atau filter.</div>
            </div>
            <?php if ($editable): ?>
                <div class="card-footer small text-secondary d-flex justify-content-between flex-wrap gap-2">
                    <span><i class="fa-solid fa-cloud-arrow-up me-1"></i> Perubahan tersimpan otomatis.</span>
                    <span>Pilih kelompok kolom untuk memudahkan pengisian.</span>
                    <span>Rusak dan Ganti Baterai bersifat opsional.</span>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>
<!--end::App Content-->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const CFG = {
        url:        <?= json_encode(base_url('audit-andon/autosave-batch')) ?>,
        sessionId:  <?= (int) $session['id'] ?>,
        fieldCount: <?= (int) $requiredFieldCount ?>,
        optionalFields: ['perbaikan_rusak', 'ganti_baterai'],
        editable:   <?= $editable ? 'true' : 'false' ?>,
        csrfName:   <?= json_encode(csrf_token()) ?>,
        csrfHash:   <?= json_encode(csrf_hash()) ?>,
    };

    const tableBody = document.querySelector('.audit-table tbody');
    const rows = tableBody ? Array.from(tableBody.querySelectorAll('tr[data-unit]')) : [];
    const statusEl = document.getElementById('save-status');
    const retryBtn = document.getElementById('audit-retry-save');
    const progressBar = document.getElementById('audit-progress-bar');
    const progressMeter = document.querySelector('.audit-progress-meter');
    const completedEl = document.getElementById('audit-completed-count');
    const percentEl = document.getElementById('audit-progress-percent');
    const unitSearch = document.getElementById('audit-unit-search');
    const progressFilter = document.getElementById('audit-progress-filter');
    const groupFilter = document.getElementById('audit-group-filter');
    const visibleCountEl = document.getElementById('audit-filter-count');
    const emptyFilterEl = document.getElementById('audit-filter-empty');
    const auditTable = document.querySelector('.audit-table');
    const mobileRoot = document.getElementById('audit-mobile-view');
    const mobileCard = document.getElementById('audit-mobile-card');
    const mobileEmpty = document.getElementById('audit-mobile-empty');
    const mobileFields = document.getElementById('audit-mobile-fields');
    const mobilePrev = document.getElementById('audit-mobile-prev');
    const mobileNext = document.getElementById('audit-mobile-next');
    const mobileNumber = document.getElementById('audit-mobile-number');
    const mobilePosition = document.getElementById('audit-mobile-position');
    const mobileGroupTitle = document.getElementById('audit-mobile-group-title');
    const mobileGroupCount = document.getElementById('audit-mobile-group-count');
    const mobileMedia = window.matchMedia('(max-width: 767.98px)');
    const mobileMeta = auditTable ? Array.from(auditTable.querySelectorAll('th.audit-column-header[data-field]')).map(function (th) {
        return {
            key: th.dataset.field,
            group: th.dataset.auditGroup,
            label: (th.querySelector('.audit-column-title')?.textContent || th.dataset.field).trim()
        };
    }) : [];
    const hashUnit = window.location.hash.match(/^#unit-(\d+)$/);
    let mobileUnitId = hashUnit ? hashUnit[1] : null;
    let completedCount = <?= (int) $completedUnits ?>;
    const PILL = { idle: 'is-idle', saving: 'is-saving', saved: 'is-saved', error: 'is-error' };
    const ICON = {
        idle:   'fa-solid fa-circle-check',
        saving: 'fa-solid fa-circle-notch',
        saved:  'fa-solid fa-circle-check',
        error:  'fa-solid fa-triangle-exclamation',
    };

    // Perubahan yang terjadi berdekatan digabung menjadi satu request.
    const pendingChanges = new Map();
    let saving = false;
    let saveTimer = null;
    let retryBlocked = false;

    function setStatus(kind, text) {
        if (!statusEl) return;
        statusEl.className = 'audit-save-indicator ' + PILL[kind];
        const icon = statusEl.querySelector('i');
        const label = statusEl.querySelector('span');
        if (icon) icon.className = ICON[kind] + ' me-1';
        if (label) label.textContent = text;
        if (retryBtn) retryBtn.hidden = kind !== 'error';
    }

    function hasPendingSave() {
        return saving || pendingChanges.size > 0;
    }

    function setCellState(td, value, bad) {
        const filled = value !== '';

        td.classList.toggle('cell-ok', filled && !bad);
        td.classList.toggle('cell-bad', filled && bad);
        td.classList.toggle('cell-empty', !filled);
        td.dataset.auditFilled = filled ? '1' : '0';
        td.dataset.auditBad = bad ? '1' : '0';

        return { filled: filled, bad: filled && bad };
    }

    function setToggleValue(button, value, bad) {
        const td = button.closest('td[data-field]');
        button.dataset.value = value;
        button.className = 'audit-toggle audit-toggle-' + (value === '' ? 'empty' : (bad ? 'bad' : 'ok'));
        button.textContent = value === '' ? '-' : value;

        return setCellState(td, value, bad);
    }

    function updateProgress() {
        const pct = rows.length > 0 ? Math.round(completedCount / rows.length * 100) : 0;
        if (completedEl) completedEl.textContent = completedCount;
        if (percentEl) percentEl.textContent = pct;
        if (progressBar) progressBar.style.width = pct + '%';
        if (progressMeter) progressMeter.setAttribute('aria-valuenow', String(completedCount));
    }

    // Sumber data tetap tombol di tabel desktop; klik melalui tombol sumber
    // agar perhitungan progres dan penyimpanan sama di HP dan komputer.
    function mobileRows() {
        return rows.filter(function (tr) { return !tr.hidden; });
    }

    function moveMobile(step) {
        const visible = mobileRows();
        const index = visible.findIndex(function (tr) { return tr.dataset.unit === mobileUnitId; });
        const next = visible[index + step];
        if (!next) return;
        mobileUnitId = next.dataset.unit;
        renderMobile();
    }

    function renderMobile() {
        if (!mobileRoot || !mobileMedia.matches) return;
        const visible = mobileRows();
        mobileEmpty.classList.toggle('d-none', visible.length > 0);
        mobileCard.classList.toggle('d-none', visible.length === 0);
        if (!visible.length) return;

        let index = visible.findIndex(function (tr) { return tr.dataset.unit === mobileUnitId; });
        if (index < 0) index = 0;
        const tr = visible[index];
        mobileUnitId = tr.dataset.unit;
        mobileNumber.textContent = tr.dataset.unitNumber || '-';
        mobilePosition.textContent = (index + 1) + ' dari ' + visible.length + ' unit ditampilkan';
        mobilePrev.disabled = index === 0;
        mobileNext.disabled = index === visible.length - 1;

        const group = groupFilter ? groupFilter.value : '';
        mobileGroupTitle.textContent = group || 'Semua pemeriksaan';
        const fields = mobileMeta.filter(function (field) { return !group || field.group === group; });
        mobileGroupCount.textContent = fields.length + ' pemeriksaan';
        mobileFields.replaceChildren();

        // Setiap kartu hanya membuat tombol untuk satu unit saat ini.
        fields.forEach(function (field) {
            const source = Array.from(tr.querySelectorAll('button.audit-toggle')).find(function (btn) {
                return btn.dataset.field === field.key;
            });
            if (!source) return;

            const optional = source.dataset.optional === '1';
            const current = source.dataset.value || '';
            const goodValue = source.dataset.goodValue || '';
            const badValue = source.dataset.badValue || '';
            const card = document.createElement('div');
            card.className = 'audit-mobile-field';
            const label = document.createElement('div');
            label.className = 'audit-mobile-field-title';
            label.textContent = group ? field.label : field.group + ' · ' + field.label;
            card.appendChild(label);

            const choices = optional
                ? [{value: goodValue, label: goodValue || 'YES', tone: 'bad'},
                   {value: '', label: 'Kosong', tone: 'clear'}]
                : [{value: goodValue, label: goodValue, tone: 'ok'},
                   {value: badValue, label: badValue, tone: 'bad'},
                   {value: '', label: 'Kosong', tone: 'clear'}];
            const optionRow = document.createElement('div');
            optionRow.className = 'audit-mobile-options' + (optional ? ' is-optional' : '');

            choices.forEach(function (choice) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'audit-mobile-option' + (current === choice.value ? ' is-selected' : '');
                button.dataset.tone = choice.tone;
                button.textContent = choice.label;
                button.disabled = !CFG.editable;
                button.setAttribute('aria-pressed', current === choice.value ? 'true' : 'false');
                button.setAttribute('aria-label', field.label + ': ' + choice.label);
                button.addEventListener('click', function () {
                    // Nilai diatur lewat tombol asli. Maksimal 3 perpindahan
                    // pada siklus kosong -> baik -> buruk -> kosong.
                    for (let attempt = 0; attempt < 3 && (source.dataset.value || '') !== choice.value; attempt++) {
                        source.click();
                    }
                    renderMobile();
                });
                optionRow.appendChild(button);
            });
            card.appendChild(optionRow);
            mobileFields.appendChild(card);
        });
    }

    if (mobilePrev) mobilePrev.addEventListener('click', function () { moveMobile(-1); });
    if (mobileNext) mobileNext.addEventListener('click', function () { moveMobile(1); });

    function applyRowFilter() {
        const needle = unitSearch ? unitSearch.value.trim().toLowerCase() : '';
        const mode = progressFilter ? progressFilter.value : 'all';
        let visible = 0;
        rows.forEach(function (tr) {
            const matchesNumber = !needle || (tr.dataset.unitNumber || '').toLowerCase().includes(needle);
            const done = tr.dataset.auditComplete === '1';
            const matchesProgress = mode === 'all' || (mode === 'done' && done) || (mode === 'todo' && !done);
            tr.hidden = !(matchesNumber && matchesProgress);
            if (!tr.hidden) visible++;
        });
        if (visibleCountEl) visibleCountEl.textContent = visible + ' dari ' + rows.length + ' unit ditampilkan';
        if (emptyFilterEl) emptyFilterEl.classList.toggle('d-none', visible !== 0);
        renderMobile();
    }

    function applyGroupFilter() {
        if (!auditTable) return;
        const group = groupFilter ? groupFilter.value : '';
        auditTable.classList.toggle('audit-group-focus', group !== '');
        auditTable.querySelectorAll('[data-audit-group]').forEach(function (cell) {
            cell.hidden = group !== '' && cell.dataset.auditGroup !== group;
        });
        renderMobile();
    }

    function setRowState(tr, filled, badCount) {
        const wasComplete = tr.dataset.auditComplete === '1';
        const isComplete = filled === CFG.fieldCount;
        tr.dataset.auditFilled = String(filled);
        tr.dataset.auditBad = String(badCount);
        tr.dataset.auditComplete = isComplete ? '1' : '0';
        tr.dataset.state = isComplete ? 'complete' : (filled > 0 ? 'partial' : 'empty');
        if (wasComplete !== isComplete) {
            completedCount += isComplete ? 1 : -1;
            updateProgress();
            if (progressFilter && progressFilter.value !== 'all') applyRowFilter();
        }
        renderMobile();
    }

    // Progres awal dan kelas sel sudah dihitung server; tak perlu
    // memindai seluruh tombol dan mewarnai ulang saat halaman dimuat.
    if (unitSearch) unitSearch.addEventListener('input', applyRowFilter);
    if (progressFilter) progressFilter.addEventListener('change', applyRowFilter);
    if (groupFilter) groupFilter.addEventListener('change', applyGroupFilter);
    // Pada HP tampilkan satu kelompok lebih dulu agar tidak terlalu panjang.
    if (mobileMedia.matches && groupFilter && !groupFilter.value) {
        groupFilter.value = 'Remote';
        applyGroupFilter();
    }
    mobileMedia.addEventListener('change', function () {
        if (mobileMedia.matches && groupFilter && !groupFilter.value) {
            groupFilter.value = 'Remote';
            applyGroupFilter();
        }
        renderMobile();
    });
    renderMobile();

    function scheduleFlush(delay) {
        if (saving || pendingChanges.size === 0 || retryBlocked) return;

        // Reset timer on each click so a short burst of input is sent as one batch.
        if (saveTimer !== null) window.clearTimeout(saveTimer);
        saveTimer = window.setTimeout(function () {
            saveTimer = null;
            flushAutosave();
        }, delay);
    }

    function queueAutosave(payload) {
        const key = payload.unit_id + ':' + payload.field;
        pendingChanges.set(key, payload);
        retryBlocked = false;
        setStatus('saving', 'Menunggu simpan…');
        scheduleFlush(260);
    }

    async function flushAutosave() {
        if (saving || pendingChanges.size === 0) return;

        if (saveTimer !== null) {
            window.clearTimeout(saveTimer);
            saveTimer = null;
        }

        // Server membatasi 500 perubahan per request.
        const batch = Array.from(pendingChanges.values()).slice(0, 400);
        batch.forEach(function (item) {
            pendingChanges.delete(item.unit_id + ':' + item.field);
        });
        saving = true;
        setStatus('saving', 'Menyimpan…');

        const body = new URLSearchParams();
        body.set('session_id', CFG.sessionId);
        body.set('changes', JSON.stringify(batch));
        body.append(CFG.csrfName, CFG.csrfHash);

        try {
            const res = await fetch(CFG.url, {
                method: 'POST',
                body: body,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            });
            const data = await res.json().catch(function () { return {}; });

            if (data.csrf) CFG.csrfHash = data.csrf;
            if (!res.ok || !data.ok) {
                throw new Error(data.message || 'Gagal menyimpan');
            }

            retryBlocked = false;

            if (pendingChanges.size === 0) {
                setStatus('saved', 'Tersimpan');
            } else {
                setStatus('saving', 'Menunggu simpan…');
            }

            // Status permanen di toolbar menggantikan toast autosave berulang.
        } catch (e) {
            // Jangan hilangkan isian yang gagal dikirim. Perubahan berikutnya
            // akan mencoba mengirim ulang bersama perubahan terbaru.
            batch.forEach(function (item) {
                const key = item.unit_id + ':' + item.field;
                if (!pendingChanges.has(key)) pendingChanges.set(key, item);
            });
            retryBlocked = true;
            setStatus('error', 'Gagal menyimpan: ' + e.message);
        } finally {
            saving = false;
            if (pendingChanges.size > 0 && !retryBlocked) {
                scheduleFlush(60);
            }
        }
    }

    if (tableBody) {
        tableBody.addEventListener('click', function (event) {
            const button = event.target.closest('button.audit-toggle');
            if (!button || !CFG.editable) return;

            const tr = button.closest('tr[data-unit]');
            const td = button.closest('td[data-field]');
            if (!tr || !td) return;

            const current = button.dataset.value || '';
            const goodValue = button.dataset.goodValue || '';
            const badValue = button.dataset.badValue || '';
            const optional = button.dataset.optional === '1';

            let nextValue;
            let isBad;

            if (optional) {
                // Kolom tindakan: netral (-) <-> YES.
                nextValue = current === 'YES' ? '' : 'YES';
                isBad = nextValue === 'YES';
            } else if (current === '') {
                // Pemeriksaan utama: netral -> normal -> bermasalah -> netral.
                nextValue = goodValue;
                isBad = false;
            } else if (current === goodValue) {
                nextValue = badValue;
                isBad = true;
            } else {
                nextValue = '';
                isBad = false;
            }

            const wasFilled = td.dataset.auditFilled === '1';
            const wasBad = td.dataset.auditBad === '1';
            const isRequired = !optional;

            let filled = Number(tr.dataset.auditFilled || 0);
            let badCount = Number(tr.dataset.auditBad || 0);

            if (isRequired) {
                if (!wasFilled && nextValue !== '') filled++;
                if (wasFilled && nextValue === '') filled--;
            }
            if (wasBad) badCount--;
            if (isBad && nextValue !== '') badCount++;

            setToggleValue(button, nextValue, isBad);
            setRowState(tr, filled, badCount);

            queueAutosave({
                unit_id: button.dataset.unit,
                field: button.dataset.field,
                value: nextValue
            });
        });
    }

    if (retryBtn) {
        retryBtn.addEventListener('click', function () {
            retryBlocked = false;
            scheduleFlush(0);
        });
    }

    const columnFillForm = document.getElementById('column-fill-form');

    if (auditTable && columnFillForm) {
        auditTable.addEventListener('click', function (event) {
            const button = event.target.closest('button.audit-column-fill');
            if (!button || !CFG.editable) return;

            if (hasPendingSave()) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Penyimpanan berlangsung',
                        text: 'Tunggu sampai penyimpanan selesai, lalu coba lagi.',
                        icon: 'info',
                        confirmButtonColor: '#0d6efd',
                        confirmButtonText: 'OK'
                    });
                }
                return;
            }

            const field = button.dataset.field;
            const value = button.dataset.value;
            const label = button.dataset.label || field;
            const unitCount = rows.length;

            if (typeof Swal === 'undefined') {
                console.error('SweetAlert2 belum tersedia pada halaman ini.');
                return;
            }

            Swal.fire({
                title: 'Terapkan ke Semua Unit?',
                text: 'Nilai "' + value + '" pada kolom ' + label + ' akan diterapkan ke ' + unitCount +
                      ' unit. Isian lama pada kolom ini akan diganti.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Terapkan',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (!result.isConfirmed) return;

                columnFillForm.elements['field'].value = field;
                columnFillForm.elements['value'].value = value;
                columnFillForm.submit();
            });
        });
    }

    window.addEventListener('beforeunload', function (e) {
        if (hasPendingSave()) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
})();
</script>
<?= $this->endSection() ?>
