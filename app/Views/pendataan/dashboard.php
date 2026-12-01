<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    /* Dashboard Pendataan: kartu sederhana, tabel tegas, warna hanya untuk prioritas. */
    .pb-header .pb-breadcrumb { font-size: .76rem; color: var(--bs-secondary-color); margin-bottom: .3rem; }
    .pb-header h1 { font-size: 1.55rem; line-height: 1.2; font-weight: 750; color: var(--bs-body-color); }
    .pb-page-subtitle { font-size: .87rem; color: var(--bs-secondary-color); }
    .pb-asof {
        padding: .48rem .75rem; border-radius: 8px;
        border: 1px solid var(--bs-border-color); background: var(--bs-body-bg);
        font-size: .78rem; color: var(--bs-secondary-color); font-variant-numeric: tabular-nums;
    }
    .pb-overview { margin-bottom: 1.15rem; }
    .pb-stat {
        height: 100%; padding: 1.05rem 1.2rem;
        border: 1px solid var(--bs-border-color);
        border-left: 4px solid var(--bs-success);
        background: var(--bs-body-bg); border-radius: 10px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .045);
    }
    .pb-stat--warning { border-left-color: var(--bs-warning); }
    .pb-stat--danger { border-left-color: var(--bs-danger); }
    .pb-stat-label { font-size: .82rem; font-weight: 700; color: var(--bs-secondary-color); }
    .pb-stat-number {
        font-size: 2rem; font-weight: 800; line-height: 1.2;
        margin-top: .38rem; font-variant-numeric: tabular-nums; color: var(--bs-body-color);
    }
    .pb-stat--danger .pb-stat-number { color: var(--bs-danger-text-emphasis); }
    .pb-stat-note { margin-top: .25rem; font-size: .76rem; color: var(--bs-secondary-color); }
    .pb-section {
        margin-top: 1.2rem;
        border: 1px solid var(--bs-border-color);
        border-radius: 10px;
        overflow: hidden;
        background: var(--bs-body-bg);
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }
    .pb-section-heading {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: .8rem;
        padding: .95rem 1.05rem;
        background: var(--bs-body-bg);
        border-bottom: 1px solid var(--bs-border-color);
    }
    .pb-section-heading-main { display: flex; align-items: center; gap: .7rem; min-width: 0; }
    .pb-section-icon {
        display: inline-flex; align-items: center; justify-content: center;
        width: 34px; height: 34px; flex: 0 0 34px; border-radius: 8px;
        background: var(--bs-success-bg-subtle); color: var(--bs-success-text-emphasis);
        font-size: .88rem;
    }
    .pb-section-icon--warning { background: var(--bs-warning-bg-subtle); color: var(--bs-warning-text-emphasis); }
    .pb-section-icon--danger { background: var(--bs-danger-bg-subtle); color: var(--bs-danger-text-emphasis); }
    .pb-section-heading h2 { font-size: .98rem; font-weight: 750; color: var(--bs-body-color); margin: 0; }
    .pb-section-note { font-size: .76rem; color: var(--bs-secondary-color); margin: .22rem 0 0; }
    .pb-link {
        color: var(--bs-success-text-emphasis); font-size: .79rem;
        font-weight: 700; text-decoration: none; white-space: nowrap;
    }
    .pb-link:hover { text-decoration: underline; }
    .pb-link i { font-size: .72rem; margin-left: .3rem; }
    .pb-table-wrap { overflow-x: auto; max-width: 100%; }
    .pb-table { margin: 0; width: 100%; }
    .pb-table thead th {
        padding: .78rem .95rem; font-size: .75rem; font-weight: 700;
        color: var(--bs-secondary-color); background-color: var(--bs-tertiary-bg);
        border-bottom: 1px solid var(--bs-border-color);
        vertical-align: middle; white-space: nowrap;
    }
    .pb-table tbody td {
        padding: .77rem .95rem; font-size: .87rem;
        color: var(--bs-body-color); vertical-align: middle;
        border-bottom: 1px solid var(--bs-border-color-translucent);
        line-height: 1.35;
    }
    .pb-table tbody tr:nth-child(even) > td { --bs-table-bg: var(--bs-tertiary-bg); }
    .pb-table tbody tr:hover > td { --bs-table-bg: var(--bs-success-bg-subtle); }
    .pb-table tbody tr:last-child td { border-bottom: 0; }
    .pb-table .pb-item-name { font-weight: 700; }
    .pb-table .pb-item-meta {
        margin-top: .15rem; font-size: .74rem;
        color: var(--bs-secondary-color); line-height: 1.2;
    }
    .pb-table .pb-number { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .pb-table .pb-area-link, .pb-table .pb-document-link {
        color: var(--bs-body-color); font-weight: 700; text-decoration: none;
    }
    .pb-table .pb-area-link:hover, .pb-table .pb-document-link:hover {
        color: var(--bs-success-text-emphasis); text-decoration: underline;
    }
    .pb-table .pb-document-link { color: var(--bs-success-text-emphasis); }
    .pb-qty-badge {
        display: inline-flex; align-items: baseline; gap: .25rem;
        padding: .34rem .58rem; border-radius: 6px;
        font-size: .81rem; font-weight: 800;
        white-space: nowrap; font-variant-numeric: tabular-nums;
    }
    .pb-qty-badge--warning { background: var(--bs-warning-bg-subtle); color: var(--bs-warning-text-emphasis); }
    .pb-qty-badge--danger { background: var(--bs-danger-bg-subtle); color: var(--bs-danger-text-emphasis); }
    .pb-qty-unit { font-size: .72rem; font-weight: 600; }
    .pb-type-tag {
        display: inline-block; border: 1px solid var(--bs-border-color);
        border-radius: 6px; padding: .23rem .45rem; font-size: .76rem;
        color: var(--bs-secondary-color); background: var(--bs-body-bg);
        font-weight: 650; white-space: nowrap;
    }
    .pb-empty {
        padding: 1.9rem 1rem; text-align: center;
        font-size: .85rem; color: var(--bs-secondary-color);
    }
    .pb-empty i { color: var(--bs-success); margin-right: .3rem; }
    .pb-section-foot {
        padding: .6rem 1.05rem; font-size: .73rem;
        color: var(--bs-secondary-color);
        background: var(--bs-body-bg);
        border-top: 1px solid var(--bs-border-color);
    }
    @media (max-width: 767.98px) {
        .pb-header h1 { font-size: 1.4rem; }
        .pb-stat { padding: .9rem 1rem; }
        .pb-stat-number { font-size: 1.7rem; }
        .pb-section-heading { padding: .8rem .85rem; }
        .pb-section-heading h2 { font-size: .94rem; }
        .pb-table thead th, .pb-table tbody td { padding: .67rem .72rem; }
        .pb-table { min-width: 580px; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$formatQty = static function ($value): string {
    $number = (float) $value;
    return number_format($number, abs($number - round($number)) < 0.001 ? 0 : 2, ',', '.');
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
<div class="app-content-header pb-header">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="pb-breadcrumb">Pendataan Barang / Dashboard</div>
                <h1 class="mb-1">Ringkasan Barang</h1>
                <p class="pb-page-subtitle mb-0">Kondisi persediaan dan hal yang perlu ditindaklanjuti.</p>
            </div>
            <div class="pb-asof">
                <i class="fa-regular fa-calendar me-1" aria-hidden="true"></i>
                <?= esc(date('d/m/Y', strtotime($asOf))) ?>
                <span class="mx-1">·</span>
                <?= number_format((int) $summary['area'], 0, ',', '.') ?> area aktif
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <section class="pb-overview" aria-label="Ringkasan kondisi barang">
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <div class="pb-stat pb-stat--warning">
                        <div class="pb-stat-label">Area perlu dilengkapi</div>
                        <div class="pb-stat-number"><?= number_format((int) $summary['area_kurang'], 0, ',', '.') ?></div>
                        <div class="pb-stat-note">Area dengan stok di bawah standar</div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="pb-stat pb-stat--warning">
                        <div class="pb-stat-label">Kebutuhan barang kurang</div>
                        <div class="pb-stat-number"><?= number_format((int) $summary['barang_kurang'], 0, ',', '.') ?></div>
                        <div class="pb-stat-note">Jumlah kombinasi area dan barang</div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="pb-stat pb-stat--danger">
                        <div class="pb-stat-label">Area dengan barang rusak</div>
                        <div class="pb-stat-number"><?= number_format((int) $summary['area_rusak'], 0, ',', '.') ?></div>
                        <div class="pb-stat-note"><?= number_format((int) $summary['barang_rusak'], 0, ',', '.') ?> jenis barang-area dalam kondisi rusak</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="pb-section" aria-labelledby="pb-shortage-heading">
            <header class="pb-section-heading">
                <div class="pb-section-heading-main">
                    <span class="pb-section-icon pb-section-icon--warning"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="pb-shortage-heading">Barang yang perlu dilengkapi</h2>
                        <p class="pb-section-note"><?= number_format((int) $summary['barang_kurang'], 0, ',', '.') ?> kebutuhan belum terpenuhi</p>
                    </div>
                </div>
                <a class="pb-link" href="<?= esc(base_url('pendataan/saldo') . '?status=KURANG', 'attr') ?>">Lihat semua <i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
            </header>
            <div class="pb-table-wrap">
                <?php if (empty($shortageItems)): ?>
                    <div class="pb-empty"><i class="fa-regular fa-circle-check" aria-hidden="true"></i> Tidak ada kekurangan berdasarkan standar kebutuhan aktif.</div>
                <?php else: ?>
                    <table class="table table-hover pb-table">
                        <thead>
                            <tr>
                                <th>Area</th>
                                <th>Barang</th>
                                <th class="text-end">Stok baik</th>
                                <th class="text-end">Kebutuhan</th>
                                <th class="text-end">Kurang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($shortageItems as $item): ?>
                                <tr>
                                    <td>
                                        <a class="pb-area-link" href="<?= esc(base_url('pendataan/saldo') . '?area=' . (int) $item['id_area'] . '&status=KURANG&q=' . rawurlencode((string) $item['kode_barang']), 'attr') ?>">
                                            <?= esc($item['nama_area']) ?>
                                        </a>
                                        <div class="pb-item-meta"><?= esc($item['kode_area']) ?></div>
                                    </td>
                                    <td>
                                        <div class="pb-item-name"><?= esc($item['nama_barang']) ?></div>
                                        <div class="pb-item-meta"><?= esc($item['kode_barang']) ?></div>
                                    </td>
                                    <td class="pb-number"><?= $formatQty($item['stok_baik']) ?></td>
                                    <td class="pb-number"><?= $formatQty($item['jumlah_standar']) ?></td>
                                    <td class="pb-number">
                                        <span class="pb-qty-badge pb-qty-badge--warning">
                                            −<?= $formatQty($item['kekurangan']) ?>
                                            <span class="pb-qty-unit"><?= esc($item['kode_satuan'] ?? '') ?></span>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </section>

        <section class="pb-section" aria-labelledby="pb-damaged-heading">
            <header class="pb-section-heading">
                <div class="pb-section-heading-main">
                    <span class="pb-section-icon pb-section-icon--danger"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="pb-damaged-heading">Barang rusak</h2>
                        <p class="pb-section-note">Lokasi dan jumlah barang yang perlu ditangani</p>
                    </div>
                </div>
                <a class="pb-link" href="<?= base_url('pendataan/saldo') ?>">Lihat saldo barang <i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
            </header>
            <div class="pb-table-wrap">
                <?php if (empty($damagedItems)): ?>
                    <div class="pb-empty"><i class="fa-regular fa-circle-check" aria-hidden="true"></i> Tidak ada stok berkondisi RUSAK pada area aktif.</div>
                <?php else: ?>
                    <table class="table table-hover pb-table">
                        <thead>
                            <tr>
                                <th>Area</th>
                                <th>Barang</th>
                                <th class="text-end">Jumlah rusak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($damagedItems as $item): ?>
                                <tr>
                                    <td>
                                        <a class="pb-area-link" href="<?= esc(base_url('pendataan/saldo') . '?area=' . (int) $item['id_area'] . '&q=' . rawurlencode((string) $item['kode_barang']), 'attr') ?>">
                                            <?= esc($item['nama_area']) ?>
                                        </a>
                                        <div class="pb-item-meta"><?= esc($item['kode_area']) ?></div>
                                    </td>
                                    <td>
                                        <div class="pb-item-name"><?= esc($item['nama_barang']) ?></div>
                                        <div class="pb-item-meta"><?= esc($item['kode_barang']) ?></div>
                                    </td>
                                    <td class="pb-number">
                                        <span class="pb-qty-badge pb-qty-badge--danger">
                                            <?= $formatQty($item['jumlah']) ?>
                                            <span class="pb-qty-unit"><?= esc($item['kode_satuan'] ?? '') ?></span>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </section>

        <section class="pb-section mb-4" aria-labelledby="pb-transaction-heading">
            <header class="pb-section-heading">
                <div class="pb-section-heading-main">
                    <span class="pb-section-icon"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="pb-transaction-heading">Transaksi terbaru</h2>
                        <p class="pb-section-note"><?= count($recentTransactions) ?> transaksi terakhir yang sudah diposting</p>
                    </div>
                </div>
                <a class="pb-link" href="<?= base_url('pendataan/transaksi') ?>">Lihat semua <i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
            </header>
            <div class="pb-table-wrap">
                <?php if (empty($recentTransactions)): ?>
                    <div class="pb-empty">Belum ada transaksi yang sudah diposting.</div>
                <?php else: ?>
                    <table class="table table-hover pb-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nomor transaksi</th>
                                <th>Jenis</th>
                                <th>Area terkait</th>
                                <th>Dicatat oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentTransactions as $transaction): ?>
                                <tr>
                                    <td class="text-nowrap">
                                        <div><?= esc(date('d/m/Y', strtotime($transaction['tanggal_transaksi']))) ?></div>
                                        <div class="pb-item-meta"><?= esc(date('H:i', strtotime($transaction['tanggal_transaksi']))) ?></div>
                                    </td>
                                    <td>
                                        <a class="pb-document-link" href="<?= esc(base_url('pendataan/transaksi/detail/' . (int) $transaction['id_transaksi']), 'attr') ?>">
                                            <?= esc($transaction['nomor_transaksi']) ?>
                                        </a>
                                    </td>
                                    <td><span class="pb-type-tag"><?= esc($jenisTransaksi[$transaction['jenis_transaksi']] ?? $transaction['jenis_transaksi']) ?></span></td>
                                    <td><?= esc($transaction['area_ringkas']) ?></td>
                                    <td><?= esc($transaction['nama_pencatat'] ?: $transaction['username'] ?: '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<?= $this->endSection() ?>
