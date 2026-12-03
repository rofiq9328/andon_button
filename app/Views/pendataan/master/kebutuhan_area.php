<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .area-page-intro{font-size:.87rem;color:var(--bs-secondary-color)}
    .area-card{
        border:1px solid var(--bs-border-color);
        border-radius:10px;
        overflow:hidden;
        background:var(--bs-body-bg);
        box-shadow:0 2px 7px rgba(0,0,0,.035);
    }
    .area-card .card-header{
        background:var(--bs-body-bg);border-bottom:1px solid var(--bs-border-color);
        padding:.9rem 1.05rem;
    }
    .area-card .card-footer{
        background:var(--bs-body-bg);border-top:1px solid var(--bs-border-color);
        color:var(--bs-secondary-color);font-size:.77rem;padding:.7rem 1.05rem
    }
    .area-title{font-size:1rem;font-weight:750;margin-bottom:.2rem}
    .area-caption{color:var(--bs-secondary-color);font-size:.8rem}
    .area-table{margin:0}
    .area-table th{
        background:var(--bs-tertiary-bg);color:var(--bs-secondary-color);
        font-size:.75rem;font-weight:700;padding:.76rem 1rem;white-space:nowrap
    }
    .area-table td{font-size:.87rem;vertical-align:middle;padding:.8rem 1rem}
    .area-table .area-name{font-weight:700}
    .area-table .area-code{font-size:.75rem;color:var(--bs-secondary-color);margin-top:.13rem}
    .area-table .area-quantity{font-weight:750;font-variant-numeric:tabular-nums}
    .area-table .area-quantity--set{color:var(--bs-success-text-emphasis)}
    .area-table .btn{white-space:nowrap;font-size:.8rem;font-weight:650}
    .area-empty{color:var(--bs-secondary-color);padding:2.5rem 1rem!important;text-align:center;font-size:.85rem}
    .area-search{width:100%;max-width:290px}
    .area-search .form-control:focus{border-color:var(--bs-success);box-shadow:0 0 0 .15rem rgba(25,135,84,.12)}
    @media(max-width:575.98px){
        .area-search{max-width:none}
        .area-table th,.area-table td{padding:.7rem .7rem}
        .area-card .card-header{padding:.8rem}
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $isAdmin = \App\Libraries\Roles::has('admin'); ?>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col-md-8">
                <div class="small text-secondary">Pendataan Barang / Master Data</div>
                <h1 class="fs-3 mb-1">Kebutuhan Area</h1>
                <p class="area-page-intro mb-0">Daftar standar perlengkapan berdasarkan area.</p>
            </div>
            <div class="col-md-4 d-flex justify-content-md-end align-items-center gap-2 flex-wrap">
                <?php if ($isAdmin): ?>
                    <button type="button" id="btnManageNeeds" class="btn btn-success btn-sm fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#needsBulkModal"
                            <?= empty($areas) ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-plus me-1" aria-hidden="true"></i>Atur Kebutuhan
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if (empty($areas)): ?>
            <div class="alert alert-warning">
                Belum ada area aktif.
                <a class="alert-link" href="<?= base_url('pendataan/master/area') ?>">Buka Master Area</a> untuk menambahkan area.
            </div>
        <?php endif; ?>

        <div class="card area-card mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="area-title">Daftar Area</h2>
                    <div class="area-caption">
                        <?= number_format(count($areas), 0, ',', '.') ?> area aktif
                        <span class="mx-1">·</span>
                        <?= number_format($areasWithNeeds, 0, ',', '.') ?> area memiliki kebutuhan berlaku
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap area-search">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-body"><i class="fa-solid fa-magnifying-glass text-secondary" aria-hidden="true"></i></span>
                        <input id="searchStandard" type="search" class="form-control" placeholder="Cari nama atau kode area..."
                               aria-label="Cari area">
                    </div>
                </div>
            </div>
            <?php if ($filter['area'] !== '' || $filter['q'] !== ''): ?>
                <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center gap-2 flex-wrap">
                    <span class="area-caption">Daftar sedang difilter sesuai pencarian sebelumnya.</span>
                    <a class="small text-success fw-semibold text-decoration-none" href="<?= base_url('pendataan/master/kebutuhan-area') ?>">Tampilkan semua area</a>
                </div>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table table-hover area-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:65px">No.</th>
                            <th>Area</th>
                            <th class="text-center">Kebutuhan Aktif</th>
                            <th class="text-end">Detail</th>
                        </tr>
                    </thead>
                    <tbody id="standardTableBody">
                        <?php if (empty($areaRows)): ?>
                            <tr>
                                <td colspan="4" class="area-empty">Tidak ada area yang sesuai filter.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($areaRows as $i => $area): ?>
                                <tr data-search="<?= esc(strtolower($area['kode_area'] . ' ' . $area['nama_area']), 'attr') ?>">
                                    <td class="text-center text-secondary"><?= $i + 1 ?></td>
                                    <td>
                                        <div class="area-name"><?= esc($area['nama_area']) ?></div>
                                        <div class="area-code"><?= esc($area['kode_area']) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <?php if ((int) $area['jenis_berlaku'] > 0): ?>
                                            <span class="area-quantity area-quantity--set"><?= (int) $area['jenis_berlaku'] ?></span>
                                            <span class="area-caption">barang</span>
                                        <?php else: ?>
                                            <span class="area-caption">Belum diatur</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-outline-success btn-sm btn-view-area-needs"
                                                data-area="<?= (int) $area['id_area'] ?>"
                                                aria-label="Lihat detail kebutuhan <?= esc($area['nama_area'], 'attr') ?>">
                                            Lihat Detail
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <tr id="standardNoResult" class="d-none">
                            <td colspan="4" class="area-empty">Tidak ada area yang cocok dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                Klik <strong>Lihat Detail</strong> untuk melihat barang, jumlah standar, status, dan riwayat kebutuhan area.
            </div>
        </div>
    </div>
</div>

<?= $this->include('pendataan/master/kebutuhan_area_detail') ?>
<?php if ($isAdmin): ?>
    <?= $this->include('pendataan/master/kebutuhan_area_modal') ?>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const search=document.getElementById('searchStandard');
    const rows=[...document.querySelectorAll('#standardTableBody tr[data-search]')];
    const noResult=document.getElementById('standardNoResult');
    search?.addEventListener('input', () => {
        const term=search.value.toLocaleLowerCase('id').trim();
        let visible=0;
        for(const row of rows){
            const matches=row.dataset.search.includes(term);
            row.classList.toggle('d-none',!matches);
            if(matches)visible++;
        }
        noResult?.classList.toggle('d-none',!term || visible>0);
    });
});
</script>
<?= $this->endSection() ?>
