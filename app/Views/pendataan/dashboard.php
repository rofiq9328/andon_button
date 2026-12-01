<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .pd-dashboard-intro { color: var(--bs-secondary-color); font-size: .88rem; }
    .pd-dashboard-date {
        display: inline-flex; align-items: center; gap: .5rem;
        padding: .48rem .75rem; border: 1px solid var(--bs-border-color);
        background: var(--bs-body-bg); border-radius: 9px;
        font-size: .78rem; color: var(--bs-secondary-color); font-weight: 600;
    }
    .pd-stat {
        height: 100%; border: 1px solid var(--bs-border-color);
        border-radius: 10px; padding: 1rem 1.1rem;
        background: var(--bs-body-bg); box-shadow: 0 1px 3px rgba(0,0,0,.035);
    }
    .pd-stat-head { display: flex; align-items: flex-start; justify-content: space-between; gap: .5rem; }
    .pd-stat-label { color: var(--bs-secondary-color); font-size: .73rem; font-weight: 700; text-transform: uppercase; letter-spacing: .035em; }
    .pd-stat-icon {
        flex: 0 0 38px; display: inline-flex; align-items: center; justify-content: center;
        width: 38px; height: 38px; border-radius: 9px;
        background: var(--bs-success-bg-subtle); color: var(--bs-success-text-emphasis);
        font-size: .95rem;
    }
    .pd-stat-icon.pd-icon-warning {
        background: var(--bs-warning-bg-subtle); color: var(--bs-warning-text-emphasis);
    }
    .pd-stat-icon.pd-icon-danger {
        background: var(--bs-danger-bg-subtle); color: var(--bs-danger-text-emphasis);
    }
    .pd-stat-value { margin-top: .15rem; color: var(--bs-body-color); font-size: 1.9rem; line-height: 1.1; font-weight: 800; font-variant-numeric: tabular-nums; }
    .pd-stat-note { margin-top: .45rem; color: var(--bs-secondary-color); font-size: .77rem; }
    .pd-data-card {
        border: 1px solid var(--bs-border-color); border-top: 3px solid var(--bs-success);
        border-radius: 10px; overflow: hidden; background: var(--bs-body-bg);
        box-shadow: 0 1px 3px rgba(0,0,0,.04); height: 100%;
    }
    .pd-data-card .card-header {
        display: flex; align-items: center; justify-content: space-between; gap: .6rem;
        background: var(--bs-body-bg); border-bottom: 1px solid var(--bs-border-color);
        padding: .85rem 1rem;
    }
    .pd-data-card .card-title { font-size: .94rem; font-weight: 750; color: var(--bs-body-color); }
    .pd-count-note { color: var(--bs-secondary-color); font-size: .73rem; font-weight: 650; white-space: nowrap; }
    .pd-table { margin: 0; }
    .pd-table thead th {
        padding: .7rem .8rem; background: var(--bs-tertiary-bg);
        color: var(--bs-secondary-color); font-size: .68rem; font-weight: 700;
        letter-spacing: .04em; text-transform: uppercase; white-space: nowrap;
        border-bottom: 1px solid var(--bs-border-color);
    }
    .pd-table tbody td {
        padding: .7rem .8rem; color: var(--bs-body-color);
        vertical-align: middle; font-size: .82rem;
        border-color: var(--bs-border-color-translucent);
    }
    .pd-table .pd-primary { font-weight: 700; font-size: .83rem; line-height: 1.25; }
    .pd-table .pd-secondary { color: var(--bs-secondary-color); font-size: .72rem; line-height: 1.35; margin-top: .15rem; }
    .pd-table .pd-numeric { text-align: right; font-weight: 650; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .pd-table .pd-shortage { font-weight: 750; color: var(--bs-danger-text-emphasis); }
    .pd-empty { padding: 2.2rem 1rem; text-align: center; color: var(--bs-secondary-color); font-size: .84rem; }
    .pd-empty-icon { font-size: 1.5rem; margin-bottom: .5rem; opacity: .55; }
    .pd-card-footer {
        background: var(--bs-body-bg); border-top: 1px solid var(--bs-border-color);
        padding: .65rem 1rem; font-size: .72rem; color: var(--bs-secondary-color);
    }
    .pd-data-card.pd-danger-card { border-top-color: var(--bs-danger); }
    .pd-table .pd-transaction-link {
        color: var(--bs-success-text-emphasis); font-weight: 750;
        text-decoration: none;
    }
    .pd-table .pd-transaction-link:hover { text-decoration: underline; }
    .pd-table .pd-transaction-type {
        display: inline-flex; align-items: center; gap: .3rem;
        font-size: .72rem; font-weight: 650; color: var(--bs-secondary-color);
    }
    .pd-table .pd-transaction-type::before {
        content: ''; display: inline-block; width: 6px; height: 6px;
        border-radius: 50%; background: var(--bs-success);
    }
    .pd-card-link { color: var(--bs-success-text-emphasis); font-weight: 650; text-decoration: none; }
    .pd-card-link:hover { text-decoration: underline; }
    .pd-table .pd-area-link { color: var(--bs-body-color); font-weight: 700; text-decoration: none; }
    .pd-table .pd-area-link:hover { color: var(--bs-success-text-emphasis); text-decoration: underline; }
    .pd-table .pd-damaged-count { font-weight: 750; color: var(--bs-danger-text-emphasis); }
    .pd-table .pd-count-chip {
        display: inline-block; padding: .25rem .5rem; border-radius: 6px;
        background: var(--bs-warning-bg-subtle); color: var(--bs-warning-text-emphasis);
        font-weight: 750; font-size: .77rem; font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    @media (max-width: 575.98px) {
        .pd-stat { padding: .85rem; }
        .pd-stat-value { font-size: 1.55rem; }
        .pd-stat-label { font-size: .67rem; }
        .pd-stat-icon { flex-basis: 32px; width: 32px; height: 32px; }
        .pd-table thead th, .pd-table tbody td { padding: .6rem .65rem; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$formatQty = static function ($value): string {
    $qty = (float) $value;
    return number_format($qty, abs($qty - round($qty)) < 0.001 ? 0 : 2, ',', '.');
};
$jenisTransaksi = [
    'SALDO_AWAL' => 'Saldo Awal',
    'PENERIMAAN' => 'Barang Masuk',
    'PENGELUARAN' => 'Barang Keluar',
    'TRANSFER' => 'Pindah Area',
    'PENEMPATAN' => 'Penempatan',
    'PENGEMBALIAN' => 'Pengembalian',
    'PERUBAHAN_KONDISI' => 'Perubahan Kondisi',
    'PENYESUAIAN' => 'Penyesuaian',
    'PENGHAPUSAN' => 'Penghapusan',
];
?>
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row align-items-center g-2">
            <div class="col-sm-8">
                <div class="text-secondary small text-uppercase fw-semibold">Pendataan Barang / Ringkasan</div>
                <h1 class="mb-1 fs-3">DASHBOARD PENDATAAN BARANG</h1>
                <p class="pd-dashboard-intro mb-0">Pantau area dengan kebutuhan belum lengkap dan lokasi barang berkondisi rusak.</p>
            </div>
            <div class="col-sm-4 text-sm-end">
                <span class="pd-dashboard-date"><i class="fa-regular fa-calendar" aria-hidden="true"></i>
                    Per <?= esc(date('d/m/Y', strtotime($asOf))) ?>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row g-3 mb-3">
            <div class="col-6 col-xl-3">
                <div class="pd-stat">
                    <div class="pd-stat-head">
                        <span class="pd-stat-label">Total Area</span>
                        <span class="pd-stat-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                    </div>
                    <div class="pd-stat-value"><?= number_format((int) $summary['area'], 0, ',', '.') ?></div>
                    <div class="pd-stat-note">Area berstatus aktif</div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="pd-stat">
                    <div class="pd-stat-head">
                        <span class="pd-stat-label">Area Tidak Lengkap</span>
                        <span class="pd-stat-icon pd-icon-warning"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i></span>
                    </div>
                    <div class="pd-stat-value"><?= number_format((int) $summary['area_kurang'], 0, ',', '.') ?></div>
                    <div class="pd-stat-note">Area dengan stok di bawah standar</div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="pd-stat">
                    <div class="pd-stat-head">
                        <span class="pd-stat-label">Barang Belum Lengkap</span>
                        <span class="pd-stat-icon pd-icon-warning"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span>
                    </div>
                    <div class="pd-stat-value"><?= number_format((int) $summary['barang_kurang'], 0, ',', '.') ?></div>
                    <div class="pd-stat-note">Pasangan area dan jenis barang kurang</div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="pd-stat">
                    <div class="pd-stat-head">
                        <span class="pd-stat-label">Area Ada Barang Rusak</span>
                        <span class="pd-stat-icon pd-icon-danger"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></span>
                    </div>
                    <div class="pd-stat-value"><?= number_format((int) $summary['area_rusak'], 0, ',', '.') ?></div>
                    <div class="pd-stat-note"><?= number_format((int) $summary['barang_rusak'], 0, ',', '.') ?> jenis barang-area berkondisi rusak</div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-xl-6">
                <section class="card pd-data-card mb-0" aria-labelledby="pd-shortage-title">
                    <div class="card-header">
                        <h2 id="pd-shortage-title" class="card-title mb-0">
                            <i class="fa-solid fa-triangle-exclamation text-warning me-1" aria-hidden="true"></i>
                            Area dengan Barang Belum Lengkap
                        </h2>
                        <span class="pd-count-note"><?= number_format((int) $summary['area_kurang'], 0, ',', '.') ?> area</span>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($shortageAreas)): ?>
                            <div class="pd-empty">
                                <div class="pd-empty-icon"><i class="fa-regular fa-circle-check" aria-hidden="true"></i></div>
                                Tidak ada kekurangan berdasarkan standar kebutuhan aktif.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover pd-table">
                                    <thead>
                                        <tr>
                                            <th>Area</th>
                                            <th>Contoh Barang Kurang</th>
                                            <th class="text-end">Jenis Kurang</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($shortageAreas as $area): ?>
                                            <tr>
                                                <td>
                                                    <a class="pd-area-link"
                                                       href="<?= esc(base_url('pendataan/saldo') . '?area=' . (int) $area['id_area'] . '&status=KURANG', 'attr') ?>">
                                                        <?= esc($area['nama_area']) ?>
                                                    </a>
                                                    <div class="pd-secondary"><?= esc($area['kode_area']) ?></div>
                                                </td>
                                                <td>
                                                    <div class="pd-primary"><?= esc($area['contoh_barang'] ?: '-') ?></div>
                                                    <div class="pd-secondary">Buka area untuk semua kebutuhan kurang</div>
                                                </td>
                                                <td class="pd-numeric">
                                                    <span class="pd-count-chip"><?= number_format((int) $area['jenis_kurang'], 0, ',', '.') ?> jenis</span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="pd-card-footer">Maksimal 10 area, diurutkan berdasarkan jenis barang yang kurang. Klik nama area untuk melihat seluruh kekurangannya. Standar hanya dibandingkan dengan stok BAIK.</div>
                </section>
            </div>

            <div class="col-12 col-xl-6">
                <section class="card pd-data-card pd-danger-card mb-0" aria-labelledby="pd-damaged-title">
                    <div class="card-header">
                        <h2 id="pd-damaged-title" class="card-title mb-0">
                            <i class="fa-solid fa-circle-exclamation text-danger me-1" aria-hidden="true"></i>
                            Barang Rusak berdasarkan Area
                        </h2>
                        <span class="pd-count-note"><?= number_format((int) $summary['area_rusak'], 0, ',', '.') ?> area</span>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($damagedItems)): ?>
                            <div class="pd-empty">
                                <div class="pd-empty-icon"><i class="fa-regular fa-circle-check" aria-hidden="true"></i></div>
                                Tidak ada stok berkondisi RUSAK pada area aktif.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover pd-table">
                                    <thead>
                                        <tr>
                                            <th>Area</th>
                                            <th>Barang Rusak</th>
                                            <th class="text-end">Jumlah Rusak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($damagedItems as $item): ?>
                                            <tr>
                                                <td>
                                                    <a class="pd-area-link"
                                                       href="<?= esc(base_url('pendataan/saldo') . '?area=' . (int) $item['id_area'] . '&q=' . rawurlencode((string) $item['nama_barang']), 'attr') ?>">
                                                        <?= esc($item['nama_area']) ?>
                                                    </a>
                                                    <div class="pd-secondary"><?= esc($item['kode_area']) ?></div>
                                                </td>
                                                <td>
                                                    <div class="pd-primary"><?= esc($item['nama_barang']) ?></div>
                                                    <div class="pd-secondary"><?= esc($item['kode_barang']) ?></div>
                                                </td>
                                                <td class="pd-numeric pd-damaged-count">
                                                    <?= $formatQty($item['jumlah']) ?> <?= esc($item['kode_satuan'] ?? '') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="pd-card-footer">Maksimal 10 data stok RUSAK yang paling baru diperbarui. Tidak termasuk kondisi DALAM PERBAIKAN atau TIDAK LAYAK. Klik area untuk melihat saldo barangnya.</div>
                </section>
            </div>

            <div class="col-12">
                <section class="card pd-data-card mb-0" aria-labelledby="pd-transaction-title">
                    <div class="card-header">
                        <h2 id="pd-transaction-title" class="card-title mb-0">
                            <i class="fa-solid fa-clock-rotate-left text-success me-1" aria-hidden="true"></i>
                            Transaksi Terbaru
                        </h2>
                        <div class="d-flex align-items-center gap-3">
                            <span class="pd-count-note"><?= count($recentTransactions) ?> terakhir</span>
                            <a class="pd-card-link small" href="<?= base_url('pendataan/transaksi') ?>">Lihat Semua</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($recentTransactions)): ?>
                            <div class="pd-empty">
                                <div class="pd-empty-icon"><i class="fa-solid fa-receipt" aria-hidden="true"></i></div>
                                Belum ada transaksi yang sudah diposting.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover pd-table">
                                    <thead>
                                        <tr>
                                            <th>Tanggal &amp; Waktu</th>
                                            <th>Nomor Transaksi</th>
                                            <th>Jenis</th>
                                            <th>Area Terkait</th>
                                            <th>Dicatat Oleh</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentTransactions as $transaction): ?>
                                            <tr>
                                                <td class="text-nowrap">
                                                    <div class="pd-primary"><?= esc(date('d/m/Y', strtotime($transaction['tanggal_transaksi']))) ?></div>
                                                    <div class="pd-secondary"><?= esc(date('H:i', strtotime($transaction['tanggal_transaksi']))) ?></div>
                                                </td>
                                                <td>
                                                    <a class="pd-transaction-link"
                                                       href="<?= esc(base_url('pendataan/transaksi/detail/' . (int) $transaction['id_transaksi']), 'attr') ?>">
                                                        <?= esc($transaction['nomor_transaksi']) ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <span class="pd-transaction-type"><?= esc($jenisTransaksi[$transaction['jenis_transaksi']] ?? $transaction['jenis_transaksi']) ?></span>
                                                </td>
                                                <td>
                                                    <div class="pd-primary"><?= esc($transaction['area_ringkas']) ?></div>
                                                </td>
                                                <td>
                                                    <?= esc($transaction['nama_pencatat'] ?: $transaction['username'] ?: '-') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="pd-card-footer">Menampilkan maksimal 8 transaksi terakhir dengan status DIPOSTING. Klik nomor transaksi untuk melihat rincian lengkap.</div>
                </section>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
