<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    /* Ringkasan operasional: fokus pada data, bukan elemen dekoratif. */
    .pb-page-subtitle { font-size: .88rem; color: var(--bs-secondary-color); }
    .pb-overview {
        background: var(--bs-body-bg);
        border-top: 2px solid var(--bs-success);
        border-bottom: 1px solid var(--bs-border-color);
    }
    .pb-overview-item {
        padding: 1.1rem 1.4rem 1.15rem;
        border-right: 1px solid var(--bs-border-color);
        height: 100%;
    }
    .pb-overview .row > div:last-child .pb-overview-item { border-right: 0; }
    .pb-overview-label { color: var(--bs-secondary-color); font-size: .79rem; font-weight: 650; }
    .pb-overview-number {
        color: var(--bs-body-color);
        font-size: 2rem;
        line-height: 1.12;
        font-weight: 750;
        font-variant-numeric: tabular-nums;
        margin-top: .35rem;
    }
    .pb-overview-note { color: var(--bs-secondary-color); font-size: .75rem; margin-top: .35rem; }
    .pb-section { margin-top: 1.65rem; }
    .pb-section-heading {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        flex-wrap: wrap;
        column-gap: 1rem;
        row-gap: .3rem;
        margin-bottom: .7rem;
    }
    .pb-section-heading h2 { font-size: 1rem; font-weight: 750; margin: 0; }
    .pb-section-note { font-size: .78rem; color: var(--bs-secondary-color); margin: .24rem 0 0; }
    .pb-link { color: var(--bs-success-text-emphasis); text-decoration: none; font-size: .8rem; font-weight: 650; }
    .pb-link:hover { text-decoration: underline; }
    .pb-table-wrap {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 8px;
        overflow-x: auto;
    }
    .pb-table { margin: 0; }
    .pb-table thead th {
        background: var(--bs-tertiary-bg);
        color: var(--bs-secondary-color);
        font-size: .72rem;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid var(--bs-border-color);
        padding: .65rem .9rem;
    }
    .pb-table tbody td {
        font-size: .85rem;
        color: var(--bs-body-color);
        padding: .7rem .9rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--bs-border-color-translucent);
    }
    .pb-table tbody tr:last-child td { border-bottom: 0; }
    .pb-table .pb-item-name { font-weight: 650; }
    .pb-table .pb-item-meta { font-size: .74rem; color: var(--bs-secondary-color); margin-top: .12rem; }
    .pb-table .pb-number { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .pb-table .pb-attention { font-weight: 750; color: var(--bs-danger-text-emphasis); }
    .pb-table .pb-area-link,
    .pb-table .pb-document-link { color: var(--bs-body-color); text-decoration: none; font-weight: 650; }
    .pb-table .pb-area-link:hover,
    .pb-table .pb-document-link:hover { color: var(--bs-success-text-emphasis); text-decoration: underline; }
    .pb-table .pb-document-link { color: var(--bs-success-text-emphasis); }
    .pb-empty { padding: 1.75rem 1rem; text-align: center; color: var(--bs-secondary-color); font-size: .85rem; }
    @media (max-width: 767.98px) {
        .pb-overview-item { padding: .9rem 1rem; }
        .pb-overview .row > div:nth-child(2) .pb-overview-item { border-right: 0; }
        .pb-overview .row > div:last-child .pb-overview-item { border-top: 1px solid var(--bs-border-color); }
        .pb-overview-number { font-size: 1.65rem; }
        .pb-section { margin-top: 1.3rem; }
        .pb-table thead th, .pb-table tbody td { padding: .6rem .7rem; }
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
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row align-items-center g-2">
            <div class="col">
                <div class="small text-secondary">Pendataan Barang</div>
                <h1 class="fs-3 mb-1">Ringkasan Barang</h1>
                <p class="pb-page-subtitle mb-0">
                    Kondisi persediaan per <?= esc(date('d/m/Y', strtotime($asOf))) ?>
                    <span aria-hidden="true">·</span>
                    <?= number_format((int) $summary['area'], 0, ',', '.') ?> area aktif
                </p>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <section class="pb-overview" aria-label="Ringkasan kondisi barang">
            <div class="row g-0">
                <div class="col-6 col-md-4">
                    <div class="pb-overview-item">
                        <div class="pb-overview-label">Area perlu dilengkapi</div>
                        <div class="pb-overview-number"><?= number_format((int) $summary['area_kurang'], 0, ',', '.') ?></div>
                        <div class="pb-overview-note">Stok baik di bawah standar</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="pb-overview-item">
                        <div class="pb-overview-label">Jenis barang kurang</div>
                        <div class="pb-overview-number"><?= number_format((int) $summary['barang_kurang'], 0, ',', '.') ?></div>
                        <div class="pb-overview-note">Dihitung per area dan barang</div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="pb-overview-item">
                        <div class="pb-overview-label">Area dengan barang rusak</div>
                        <div class="pb-overview-number"><?= number_format((int) $summary['area_rusak'], 0, ',', '.') ?></div>
                        <div class="pb-overview-note"><?= number_format((int) $summary['barang_rusak'], 0, ',', '.') ?> jenis barang-area berkondisi rusak</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="pb-section" aria-labelledby="pb-shortage-heading">
            <header class="pb-section-heading">
                <div>
                    <h2 id="pb-shortage-heading">Kebutuhan barang yang belum terpenuhi</h2>
                    <p class="pb-section-note"><?= number_format((int) $summary['barang_kurang'], 0, ',', '.') ?> barang-area di bawah standar kebutuhan</p>
                </div>
                <a class="pb-link" href="<?= esc(base_url('pendataan/saldo') . '?status=KURANG', 'attr') ?>">Lihat semua</a>
            </header>
            <div class="pb-table-wrap">
                <?php if (empty($shortageItems)): ?>
                    <div class="pb-empty">Tidak ada kekurangan berdasarkan standar kebutuhan aktif.</div>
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
                                    <td class="pb-number pb-attention">
                                        <?= $formatQty($item['kekurangan']) ?> <span class="fw-normal"><?= esc($item['kode_satuan'] ?? '') ?></span>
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
                <div>
                    <h2 id="pb-damaged-heading">Barang rusak</h2>
                    <p class="pb-section-note">Lokasi dan jumlah barang berkondisi RUSAK</p>
                </div>
                <a class="pb-link" href="<?= base_url('pendataan/saldo') ?>">Lihat saldo barang</a>
            </header>
            <div class="pb-table-wrap">
                <?php if (empty($damagedItems)): ?>
                    <div class="pb-empty">Tidak ada stok berkondisi RUSAK pada area aktif.</div>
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
                                    <td class="pb-number pb-attention">
                                        <?= $formatQty($item['jumlah']) ?> <span class="fw-normal"><?= esc($item['kode_satuan'] ?? '') ?></span>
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
                <div>
                    <h2 id="pb-transaction-heading">Transaksi terakhir</h2>
                    <p class="pb-section-note">Riwayat <?= count($recentTransactions) ?> transaksi yang sudah diposting</p>
                </div>
                <a class="pb-link" href="<?= base_url('pendataan/transaksi') ?>">Lihat semua</a>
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
                                    <td><?= esc($jenisTransaksi[$transaction['jenis_transaksi']] ?? $transaction['jenis_transaksi']) ?></td>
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
