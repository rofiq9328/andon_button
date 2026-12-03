<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .master-intro{color:var(--bs-secondary-color);font-size:.88rem}
    .master-card{border:1px solid var(--bs-border-color);border-top:3px solid var(--bs-success);border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,.04);overflow:hidden}
    .master-card .card-header{background:var(--bs-body-bg);border-bottom:1px solid var(--bs-border-color);padding:.85rem 1rem}
    .master-table th{background:var(--bs-tertiary-bg);color:var(--bs-secondary-color);font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;white-space:nowrap}
    .master-table td{vertical-align:middle;font-size:.84rem}
    .standard-stat{height:100%;border:1px solid var(--bs-border-color);border-radius:9px;padding:1rem;background:var(--bs-body-bg)}
    .standard-stat-label{font-size:.72rem;color:var(--bs-secondary-color);font-weight:700;text-transform:uppercase;letter-spacing:.04em}
    .standard-stat-value{font-size:1.45rem;font-weight:800;line-height:1.2;margin-top:.3rem}
    .standard-code{display:inline-flex;padding:.3rem .5rem;border-radius:7px;background:var(--bs-success-bg-subtle);color:var(--bs-success-text-emphasis);font-size:.77rem;font-weight:700}
    .standard-note{padding:.75rem .9rem;border-radius:8px;background:var(--bs-info-bg-subtle);color:var(--bs-info-text-emphasis);font-size:.8rem}
    .standard-filter .form-label{font-size:.78rem;font-weight:650;color:var(--bs-secondary-color);margin-bottom:.3rem}
    @media(max-width:575.98px){.standard-search{max-width:none!important;width:100%}}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$isAdmin = \App\Libraries\Roles::has('admin');
$today = date('Y-m-d');
$periodLabel = function ($row) use ($today) {
    if ((int) $row['status'] !== 1) return ['Nonaktif', 'text-bg-secondary'];
    if ($row['berlaku_mulai'] > $today) return ['Akan Datang', 'text-bg-info'];
    if (!empty($row['berlaku_sampai']) && $row['berlaku_sampai'] < $today) return ['Berakhir', 'text-bg-warning'];
    return ['Berlaku', 'text-bg-success'];
};
?>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row align-items-center g-2">
            <div class="col-md-7">
                <div class="text-secondary small text-uppercase fw-semibold">Pendataan Barang / Master Data</div>
                <h1 class="mb-1 fs-3">KEBUTUHAN AREA</h1>
                <div class="master-intro">Atur barang dan jumlah standar untuk masing-masing Area. Setiap Area boleh memiliki daftar kebutuhan yang berbeda atau tanpa standar.</div>
            </div>
            <div class="col-md-5 d-flex justify-content-md-end gap-2 flex-wrap">
                <a href="<?= base_url('pendataan/master/area') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-map-location-dot me-1"></i> MASTER AREA
                </a>
                <?php if ($isAdmin): ?>
                    <button type="button" id="btnManageNeeds" class="btn btn-success btn-sm fw-bold"
                            data-bs-toggle="modal" data-bs-target="#needsBulkModal"
                            <?= empty($areas) || empty($barang) ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-layer-group me-1" aria-hidden="true"></i> ATUR KEBUTUHAN
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success shadow-sm"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger shadow-sm"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <div class="row g-3 mb-3">
            <div class="col-6 col-md-4">
                <div class="standard-stat">
                    <div class="standard-stat-label">Standar Aktif</div>
                    <div class="standard-stat-value"><?= number_format($activeCount) ?></div>
                    <div class="small text-secondary mt-1">Konfigurasi standar yang diaktifkan</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="standard-stat">
                    <div class="standard-stat-label">Sedang Berlaku</div>
                    <div class="standard-stat-value text-success"><?= number_format($currentCount) ?></div>
                    <div class="small text-secondary mt-1">Sesuai tanggal hari ini</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="standard-stat">
                    <div class="standard-stat-label">Pengaturan Fleksibel</div>
                    <div class="fw-bold mt-2">Standar per Area dan Barang</div>
                    <div class="small text-secondary mt-1">Area penyimpanan boleh tidak memiliki standar kebutuhan.</div>
                </div>
            </div>
        </div>

        <?php if (empty($areas) || empty($barang)): ?>
            <div class="alert alert-warning shadow-sm">
                Kebutuhan Area memerlukan minimal satu Area aktif dan satu Master Barang aktif.
                <?php if (empty($areas)): ?><a href="<?= base_url('pendataan/master/area') ?>" class="alert-link">Buka Master Area</a>.<?php endif; ?>
                <?php if (empty($barang)): ?><a href="<?= base_url('pendataan/master/barang') ?>" class="alert-link">Buka Master Barang</a>.<?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="standard-note mb-3">
            <i class="fa-solid fa-circle-info me-1"></i>
            Standar berlaku berdasarkan periode tanggal. Untuk mengganti standar pada periode berikutnya, tutup tanggal berlaku standar lama terlebih dahulu, lalu tambahkan periode baru. Periode standar aktif yang bertumpuk akan ditolak.
        </div>

        <div class="card master-card">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h6 fw-bold mb-0">Daftar Kebutuhan Barang per Area</h2>
                    <div class="small text-secondary mt-1"><?= count($items) ?> data ditampilkan</div>
                </div>
                <div class="input-group input-group-sm standard-search" style="max-width:300px">
                    <span class="input-group-text bg-white"><i class="fa-solid fa-search"></i></span>
                    <input type="search" id="searchStandard" class="form-control" placeholder="Cari area atau barang...">
                </div>
            </div>

            <div class="card-body border-bottom">
                <form method="get" action="<?= base_url('pendataan/master/kebutuhan-area') ?>" class="row g-2 align-items-end standard-filter">
                    <div class="col-12 col-md-5">
                        <label class="form-label">Area</label>
                        <select name="area" class="form-select form-select-sm">
                            <option value="">Semua Area</option>
                            <?php foreach ($areas as $area): ?>
                                <option value="<?= (int) $area['id_area'] ?>" <?= $filter['area'] === (string) $area['id_area'] ? 'selected' : '' ?>>
                                    <?= esc($area['kode_area'] . ' - ' . $area['nama_area']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label">Status Data</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="AKTIF" <?= $filter['status'] === 'AKTIF' ? 'selected' : '' ?>>Aktif</option>
                            <option value="NONAKTIF" <?= $filter['status'] === 'NONAKTIF' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label">Pencarian</label>
                        <input type="search" name="q" class="form-control form-control-sm" value="<?= esc($filter['q']) ?>" placeholder="Kode/nama barang...">
                    </div>
                    <div class="col-12 col-md-1 d-flex gap-2">
                        <button class="btn btn-success btn-sm flex-grow-1" title="Terapkan filter"><i class="fa-solid fa-search"></i></button>
                        <a href="<?= base_url('pendataan/master/kebutuhan-area') ?>" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="fa-solid fa-rotate-left"></i></a>
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover master-table mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:55px">No</th>
                                <th>Area</th>
                                <th>Barang</th>
                                <th class="text-end">Jumlah Standar</th>
                                <th>Periode Berlaku</th>
                                <th>Status Periode</th>
                                <?php if ($isAdmin): ?><th class="text-end">Aksi</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody id="standardTableBody">
                        <?php if (empty($items)): ?>
                            <tr><td colspan="<?= $isAdmin ? 7 : 6 ?>" class="text-center text-secondary py-5">
                                <i class="fa-solid fa-clipboard-list fa-2x mb-2 d-block opacity-50"></i>
                                Belum ada kebutuhan barang yang diatur untuk Area ini.
                            </td></tr>
                        <?php else: ?>
                            <?php foreach ($items as $i => $item): ?>
                                <?php
                                [$statusText, $statusBadge] = $periodLabel($item);
                                $areaText = $item['kode_area'] . ' ' . $item['nama_area'];
                                $barangText = $item['kode_barang'] . ' ' . $item['nama_barang'];
                                $searchText = strtolower($areaText . ' ' . $barangText . ' ' . ($item['keterangan'] ?? ''));
                                ?>
                                <tr data-search="<?= esc($searchText, 'attr') ?>">
                                    <td class="text-center text-secondary"><?= $i + 1 ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($item['nama_area']) ?></div>
                                        <span class="standard-code"><?= esc($item['kode_area']) ?></span>
                                        <?php if (($item['fungsi_stok'] ?? '') === 'PENYIMPANAN'): ?>
                                            <span class="badge text-bg-info">Penyimpanan</span>
                                        <?php elseif (($item['fungsi_stok'] ?? '') === 'KEDUANYA'): ?>
                                            <span class="badge text-bg-success">Keduanya</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($item['nama_barang']) ?></div>
                                        <span class="standard-code"><?= esc($item['kode_barang']) ?></span>
                                    </td>
                                    <td class="text-end fw-bold text-nowrap">
                                        <?= esc(number_format((float) $item['jumlah_standar'], 2, ',', '.')) ?>
                                        <small class="text-secondary fw-normal"><?= esc($item['kode_satuan']) ?></small>
                                    </td>
                                    <td class="text-nowrap">
                                        <?= esc(date('d-m-Y', strtotime($item['berlaku_mulai']))) ?>
                                        <span class="text-secondary">s/d</span>
                                        <?= !empty($item['berlaku_sampai']) ? esc(date('d-m-Y', strtotime($item['berlaku_sampai']))) : '<span class="text-secondary">Tidak dibatasi</span>' ?>
                                    </td>
                                    <td><span class="badge <?= esc($statusBadge) ?>"><?= esc($statusText) ?></span></td>
                                    <?php if ($isAdmin): ?>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-success btn-open-needs"
                                                        title="Atur kebutuhan area" data-bs-toggle="modal" data-bs-target="#needsBulkModal"
                                                        data-area="<?= (int) $item['id_area'] ?>"
                                                        data-item-id="<?= (int) $item['id_standar'] ?>"
                                                        data-start="<?= esc($item['berlaku_mulai'], 'attr') ?>">
                                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                </button>
                                                <form method="post" action="<?= base_url('pendataan/master/kebutuhan-area/status/' . (int) $item['id_standar']) ?>"
                                                      onsubmit="return confirm('<?= (int) $item['status'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?> standar ini?')">
                                                    <?= csrf_field() ?>
                                                    <button class="btn btn-sm <?= (int) $item['status'] === 1 ? 'btn-outline-warning' : 'btn-outline-primary' ?>"
                                                            title="<?= (int) $item['status'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                                        <i class="fa-solid <?= (int) $item['status'] === 1 ? 'fa-ban' : 'fa-check' ?>"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                            <tr id="standardNoResult" class="d-none"><td colspan="<?= $isAdmin ? 7 : 6 ?>" class="text-center text-secondary py-4">Tidak ada data yang cocok dengan pencarian.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-secondary">
                <i class="fa-solid fa-circle-info me-1"></i>
                Standar tidak dihapus permanen. Gunakan Nonaktif untuk menghentikan penggunaan suatu standar tanpa menghilangkan riwayatnya.
            </div>
        </div>
    </div>
</div>

<?php if ($isAdmin): ?>
    <?= $this->include('pendataan/master/kebutuhan_area_modal') ?>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('searchStandard');
    const rows = [...document.querySelectorAll('#standardTableBody tr[data-search]')];
    const noResult = document.getElementById('standardNoResult');
    search?.addEventListener('input', () => {
        const term = search.value.toLowerCase().trim();
        let count = 0;
        for (const row of rows) {
            const matches = row.dataset.search.includes(term);
            row.classList.toggle('d-none', !matches);
            if (matches) count++;
        }
        noResult?.classList.toggle('d-none', !term || count > 0);
    });
});
</script>
<?= $this->endSection() ?>
