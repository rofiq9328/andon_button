<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .audit-unit-summary {
        border: 1px solid var(--bs-border-color);
        border-radius: 12px;
        padding: 0.85rem 1rem;
        background: var(--bs-body-bg);
        height: 100%;
    }

    .audit-unit-summary .summary-label {
        color: var(--bs-secondary-color);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .audit-unit-summary .summary-value {
        color: var(--bs-body-color);
        font-size: 1.55rem;
        font-weight: 800;
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
    }

    .audit-unit-card {
        border: 1px solid var(--bs-border-color);
        border-top: 3px solid var(--bs-success);
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
        overflow: hidden;
    }

    .audit-unit-card .card-header {
        background: var(--bs-body-bg);
        border-bottom: 1px solid var(--bs-border-color);
        padding: .85rem 1rem;
    }

    .audit-unit-table thead th {
        background: var(--bs-tertiary-bg);
        color: var(--bs-secondary-color);
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .audit-unit-table td {
        vertical-align: middle;
    }

    .audit-unit-table tbody tr:nth-child(even) {
        background: rgba(108, 117, 125, 0.045);
    }

    .audit-unit-table td {
        font-size: .86rem;
    }

    .audit-unit-line-label {
        display: inline-block;
        padding: .32rem .6rem;
        border-radius: 7px;
        background: var(--bs-success-bg-subtle);
        color: var(--bs-success-text-emphasis);
        font-size: .78rem;
        font-weight: 700;
    }

    .audit-unit-line-form {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: .5rem;
        flex-wrap: wrap;
    }

    .audit-unit-line-form .form-control {
        width: 105px;
        flex: 0 0 105px;
    }

    .audit-unit-line-form .btn { white-space: nowrap; }
    .audit-unit-table tr.audit-unit-updated td {
        background: var(--bs-success-bg-subtle) !important;
    }
    .audit-unit-table .form-control:focus,
    #audit-unit-bulk-form .form-control:focus {
        border-color: var(--bs-success);
        box-shadow: 0 0 0 .2rem rgba(25, 135, 84, .12);
    }
    @media (max-width: 575.98px) {
        .audit-unit-search { width: 100% !important; }
        .audit-unit-line-form { justify-content: flex-start; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $updatedLine = (int) (session()->getFlashdata('updated_line') ?? 0); ?>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row align-items-center g-2">
            <div class="col-md-8">
                <div class="text-secondary small text-uppercase fw-semibold">Audit Andon / Master Data</div>
                <h1 class="mb-1 fs-3">MASTER UNIT AUDIT</h1>
                <div class="small text-secondary">Kelola jumlah button per line untuk sesi audit berikutnya.</div>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="<?= base_url('audit-andon') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> DAFTAR AUDIT
                </a>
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

        <div class="row g-2 mb-3">
            <div class="col-6 col-md-4">
                <div class="audit-unit-summary">
                    <div class="summary-label">Jumlah Line</div>
                    <div class="summary-value"><?= (int) $totalLines ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="audit-unit-summary">
                    <div class="summary-label">Total Button</div>
                    <div class="summary-value"><?= (int) $totalUnits ?></div>
                </div>
            </div>
        </div>

        <div class="card audit-unit-card shadow-sm mb-3">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0">Pengaturan Massal</h2>
                <div class="small text-secondary mt-1">
                    Atur beberapa line sekaligus, misalnya LINE 1–33 masing-masing 17 button.
                </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?= base_url('audit-andon/master-button/simpan') ?>" id="audit-unit-bulk-form" data-audit-unit-form="bulk">
                    <?= csrf_field() ?>
                    <div class="row g-3 align-items-end">
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold" for="line_from">Dari Line</label>
                            <input type="number" class="form-control" id="line_from" name="line_from"
                                   min="1" max="999" value="<?= esc(old('line_from', '1')) ?>" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold" for="line_to">Sampai Line</label>
                            <input type="number" class="form-control" id="line_to" name="line_to"
                                   min="1" max="999" value="<?= esc(old('line_to', '33')) ?>" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold" for="button_count">Jumlah Button per Line</label>
                            <input type="number" class="form-control" id="button_count" name="button_count"
                                   min="1" max="200" value="<?= esc(old('button_count', '17')) ?>" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <button type="submit" class="btn btn-success fw-bold w-100">
                                <i class="fa-solid fa-floppy-disk me-1"></i> SIMPAN PENGATURAN
                            </button>
                        </div>
                    </div>
                </form>

                <div class="small text-secondary mt-3">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Jika jumlah dikurangi, nomor button di atas jumlah baru akan dihapus dari master. Riwayat audit yang sudah tersimpan tetap aman.
                </div>
            </div>
        </div>

        <div class="card audit-unit-card shadow-sm">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h6 fw-bold mb-0">Daftar Button per Line</h2>
                    <div class="small text-secondary mt-1">Ubah jumlah button pada satu line lewat tombol Simpan di baris yang sama.</div>
                </div>
                <div class="input-group input-group-sm audit-unit-search" style="width: 260px">
                    <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="search" class="form-control" id="audit-unit-search" placeholder="Cari nomor line..." aria-label="Cari nomor line">
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 audit-unit-table">
                        <thead>
                            <tr>
                                <th class="ps-3" style="width: 140px;">LINE</th>
                                <th>JUMLAH BUTTON SAAT INI</th>
                                <th class="text-end pe-3" style="width: 320px;">PERBARUI JUMLAH</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($lines)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-secondary py-4">
                                        Belum ada master button. Gunakan pengaturan massal untuk menambahnya.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($lines as $row): ?>
                                    <tr class="audit-unit-row<?= $updatedLine === (int) $row['line'] ? ' audit-unit-updated' : '' ?>"
                                        data-line="<?= (int) $row['line'] ?>">
                                        <td class="ps-3">
                                            <span class="audit-unit-line-label">LINE <?= (int) $row['line'] ?></span>
                                        </td>
                                        <td>
                                            <span class="badge text-bg-success"><?= (int) $row['total'] ?> BUTTON</span>
                                        </td>
                                        <td class="pe-3">
                                            <!-- Input dan tombol berada dalam satu form; tidak bergantung atribut form lintas sel. -->
                                            <form method="post"
                                                  action="<?= base_url('audit-andon/master-button/simpan') ?>"
                                                  id="audit-unit-line-<?= (int) $row['line'] ?>"
                                                  class="audit-unit-line-form"
                                                  data-audit-unit-form="line">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="line_from" value="<?= (int) $row['line'] ?>">
                                                <input type="hidden" name="line_to" value="<?= (int) $row['line'] ?>">
                                                <input type="number" name="button_count" class="form-control form-control-sm"
                                                       min="1" max="200" step="1"
                                                       value="<?= (int) $row['total'] ?>"
                                                       aria-label="Jumlah button LINE <?= (int) $row['line'] ?>" required>
                                                <button type="submit" class="btn btn-outline-success btn-sm fw-bold">
                                                    <i class="fa-solid fa-floppy-disk me-1"></i> SIMPAN
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr id="audit-unit-search-empty" class="d-none">
                                    <td colspan="3" class="text-center text-secondary py-4">Nomor line tidak ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="small text-secondary mt-3">
            Perubahan master digunakan saat sesi audit baru dibuat. Data sesi audit lama tidak diubah atau dihapus.
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const forms = document.querySelectorAll('form[data-audit-unit-form]');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
                return;
            }
            const lineFrom = Number(form.querySelector('[name="line_from"]').value);
            const lineTo = Number(form.querySelector('[name="line_to"]').value);
            const count = Number(form.querySelector('[name="button_count"]').value);

            if (!Number.isInteger(lineFrom) || !Number.isInteger(lineTo) || !Number.isInteger(count) ||
                lineFrom < 1 || lineTo > 999 || lineTo < lineFrom ||
                lineTo - lineFrom + 1 > 100 || count < 1 || count > 200) {
                event.preventDefault();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Periksa Pengaturan',
                        text: 'Rentang maksimal 100 line dan jumlah button 1 sampai 200.',
                        confirmButtonColor: '#198754'
                    });
                }
                return;
            }

            event.preventDefault();
            const lineText = lineFrom === lineTo
                ? 'LINE ' + lineFrom
                : 'LINE ' + lineFrom + ' sampai ' + lineTo;
            const submitForm = function () {
                const button = form.querySelector('button[type="submit"]');
                if (button) {
                    button.disabled = true;
                    button.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> MENYIMPAN';
                }
                HTMLFormElement.prototype.submit.call(form);
            };
            const message = 'Atur ' + lineText + ' menjadi ' + count + ' button per line?';

            if (typeof Swal === 'undefined') {
                if (window.confirm(message)) submitForm();
                return;
            }

            Swal.fire({
                icon: 'question',
                title: 'Simpan Pengaturan Button?',
                text: message + ' Master button akan diperbarui, sedangkan riwayat audit lama tetap aman.',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (result.isConfirmed) submitForm();
            });
        });
    });

    // Filter client-side: hanya tampilan, tidak mengubah data atau form.
    const searchInput = document.getElementById('audit-unit-search');
    if (searchInput) {
        const rows = Array.from(document.querySelectorAll('.audit-unit-row'));
        const emptyRow = document.getElementById('audit-unit-search-empty');
        searchInput.addEventListener('input', function () {
            const q = searchInput.value.trim().toLowerCase().replace(/^line\\s*/, '');
            let visible = 0;
            rows.forEach(function (row) {
                const match = q === '' || String(row.dataset.line).includes(q);
                row.classList.toggle('d-none', !match);
                if (match) visible++;
            });
            if (emptyRow) emptyRow.classList.toggle('d-none', visible !== 0);
        });
    }
})();
</script>
<?= $this->endSection() ?>
