<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
.ka-card{background:var(--bs-body-bg);border:1px solid var(--bs-border-color);border-radius:10px;overflow:hidden;margin-bottom:1rem;box-shadow:0 1px 4px rgba(0,0,0,.035)}
.ka-head{padding:.85rem 1rem;border-bottom:1px solid var(--bs-border-color);display:flex;align-items:center;justify-content:space-between;gap:.75rem;flex-wrap:wrap}
.ka-head h2{font-size:.96rem;font-weight:750;margin:0}
.ka-sub{font-size:.77rem;color:var(--bs-secondary-color);margin-top:.2rem}
.ka-body{padding:1rem}
.ka-label{color:var(--bs-secondary-color);font-size:.78rem;font-weight:700;margin-bottom:.3rem}
.ka-current{border-left:3px solid var(--bs-success);background:var(--bs-success-bg-subtle);border-radius:8px;padding:.8rem 1rem;margin-bottom:1rem}
.ka-table{margin:0}
.ka-table th{background:var(--bs-tertiary-bg);color:var(--bs-secondary-color);font-size:.73rem;font-weight:700;padding:.7rem .85rem;white-space:nowrap}
.ka-table td{vertical-align:middle;font-size:.84rem;padding:.7rem .85rem}
.ka-name{font-weight:700;line-height:1.25}
.ka-muted{color:var(--bs-secondary-color);font-size:.73rem;margin-top:.12rem}
.ka-qty{max-width:158px;min-width:100px;margin-left:auto;text-align:right}
.ka-search-wrap{position:relative}
.ka-matches{position:absolute;top:calc(100% + 3px);left:0;right:0;background:var(--bs-body-bg);border:1px solid var(--bs-border-color);box-shadow:0 8px 24px rgba(0,0,0,.12);border-radius:8px;max-height:280px;overflow:auto;z-index:20}
.ka-matches[hidden]{display:none!important}
.ka-option{width:100%;border:0;background:transparent;color:var(--bs-body-color);padding:.65rem .8rem;text-align:left;display:flex;align-items:center;justify-content:space-between;gap:.75rem;font-size:.85rem}
.ka-option small{color:var(--bs-secondary-color);font-size:.72rem}
.ka-option:hover,.ka-option:focus{background:var(--bs-success-bg-subtle)}
.ka-empty{padding:1.5rem .8rem;text-align:center;color:var(--bs-secondary-color);font-size:.84rem}
.ka-info{border:1px solid var(--bs-border-color);background:var(--bs-tertiary-bg);border-radius:8px;padding:.75rem .9rem;color:var(--bs-secondary-color);font-size:.8rem}
.ka-actions{position:sticky;bottom:0;background:var(--bs-body-bg);border:1px solid var(--bs-border-color);border-radius:9px;padding:.8rem 1rem;box-shadow:0 -3px 14px rgba(0,0,0,.07);display:flex;align-items:center;justify-content:space-between;gap:.7rem;flex-wrap:wrap;z-index:4}
@media(max-width:575.98px){.ka-body{padding:.8rem}.ka-head{padding:.8rem}.ka-table th,.ka-table td{padding:.6rem .65rem}.ka-actions .btn{width:100%}}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$today = date('Y-m-d');
$oldExisting = is_array($draft['existing'] ?? null) ? $draft['existing'] : [];
$initialNew = is_array($draft['baru'] ?? null) ? array_values($draft['baru']) : $copyRows;
$selectedIds = array_map('intval', array_column($existing, 'id_barang'));
$json = static fn ($x) => json_encode($x, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
?>
<div class="app-content-header">
 <div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
   <div>
    <div class="small text-secondary">Pendataan Barang / Master Data</div>
    <h1 class="fs-3 mb-1">Atur Kebutuhan per Area</h1>
    <div class="text-secondary" style="font-size:.87rem">Pilih area sekali, tambahkan barang yang dibutuhkan, lalu simpan bersama.</div>
   </div>
   <a class="btn btn-outline-secondary btn-sm" href="<?= base_url('pendataan/master/kebutuhan-area') ?>"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i>Kembali ke daftar</a>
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
  <?php if (!empty($errors)): ?>
   <div class="alert alert-danger" role="alert">
    <strong>Periksa data sebelum menyimpan:</strong>
    <ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul>
   </div>
  <?php endif; ?>

  <section class="ka-card" aria-labelledby="kaChooseHeading">
   <div class="ka-head"><h2 id="kaChooseHeading">1. Pilih area dan tanggal berlaku</h2></div>
   <div class="ka-body">
    <form id="kaChooseForm" method="get" action="<?= base_url('pendataan/master/kebutuhan-area/atur') ?>" class="row g-2 align-items-end">
     <div class="col-12 col-md-6">
      <label for="kaArea" class="ka-label">Area</label>
      <select name="area" id="kaArea" class="form-select" required>
       <option value="">Pilih area</option>
       <?php foreach ($areas as $area): ?>
        <option value="<?= (int) $area['id_area'] ?>" <?= $selectedArea && (int) $selectedArea['id_area'] === (int) $area['id_area'] ? 'selected' : '' ?>><?= esc($area['kode_area'] . ' - ' . $area['nama_area']) ?></option>
       <?php endforeach; ?>
      </select>
     </div>
     <div class="col-7 col-md-3">
      <label for="kaDate" class="ka-label">Berlaku mulai</label>
      <input type="date" class="form-control" id="kaDate" name="mulai" min="<?= esc($today) ?>" value="<?= esc($effectiveDate) ?>" required>
     </div>
     <div class="col-5 col-md-3"><button type="submit" class="btn btn-success w-100">Tampilkan</button></div>
    </form>
    <div class="ka-sub mt-2">Tanggal berlaku menentukan kapan perubahan mulai diterapkan. Riwayat standar sebelumnya tidak dihapus.</div>
   </div>
  </section>

  <?php if (!$selectedArea): ?>
   <div class="ka-card"><div class="ka-empty py-5"><i class="fa-solid fa-clipboard-list fa-lg d-block mb-2" aria-hidden="true"></i>Pilih area untuk mulai mengatur daftar barang yang dibutuhkan.</div></div>
  <?php else: ?>
   <div class="ka-current">
    <strong><?= esc($selectedArea['nama_area']) ?></strong>
    <span class="text-secondary">· <?= esc($selectedArea['kode_area']) ?></span>
    <div class="small mt-1"><?= count($existing) ?> barang memiliki standar aktif pada <?= esc(date('d/m/Y', strtotime($effectiveDate))) ?>.</div>
   </div>

   <?php if (count($areas) > 1): ?>
    <section class="ka-card" aria-label="Salin dari area lain">
     <div class="ka-head">
      <div><h2>Opsional: salin kebutuhan area lain</h2><div class="ka-sub">Hanya sebagai usulan. Barang yang sudah ada tidak ditimpa, dan barang tambahan bisa dihapus.</div></div>
     </div>
     <div class="ka-body">
      <form id="kaCopyForm" method="get" action="<?= base_url('pendataan/master/kebutuhan-area/atur') ?>" class="row g-2 align-items-end">
       <input type="hidden" name="area" value="<?= (int) $selectedArea['id_area'] ?>">
       <input type="hidden" name="mulai" value="<?= esc($effectiveDate, 'attr') ?>">
       <div class="col-12 col-md-8">
        <label for="kaSource" class="ka-label">Area sumber</label>
        <select id="kaSource" name="salin_dari" class="form-select form-select-sm" required>
         <option value="">Pilih area sumber</option>
         <?php foreach ($areas as $area): ?>
          <?php if ((int) $area['id_area'] !== (int) $selectedArea['id_area']): ?>
           <option value="<?= (int) $area['id_area'] ?>" <?= $sourceArea && (int) $sourceArea['id_area'] === (int) $area['id_area'] ? 'selected' : '' ?>><?= esc($area['kode_area'] . ' - ' . $area['nama_area']) ?></option>
          <?php endif; ?>
         <?php endforeach; ?>
        </select>
       </div>
       <div class="col-12 col-md-4"><button type="submit" class="btn btn-outline-success btn-sm w-100">Ambil daftar barang</button></div>
      </form>
      <?php if ($sourceArea): ?>
       <div class="ka-sub mt-2"><?= count($copyRows) ?> barang dari <?= esc($sourceArea['nama_area']) ?> disiapkan sebagai usulan, belum tersimpan.</div>
      <?php endif; ?>
     </div>
    </section>
   <?php endif; ?>

   <form id="kaBulkForm" method="post" action="<?= base_url('pendataan/master/kebutuhan-area/simpan-banyak') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id_area" value="<?= (int) $selectedArea['id_area'] ?>">
    <input type="hidden" name="berlaku_mulai" value="<?= esc($effectiveDate, 'attr') ?>">

    <section class="ka-card" aria-labelledby="kaExistingHeading">
     <div class="ka-head">
      <div><h2 id="kaExistingHeading">2. Kebutuhan yang sudah ada</h2><div class="ka-sub">Ubah jumlah langsung di tabel. Barang yang tidak diubah tetap sama.</div></div>
      <span class="badge text-bg-secondary"><?= count($existing) ?> barang</span>
     </div>
     <div class="table-responsive">
      <table class="table table-hover ka-table">
       <thead><tr><th>Barang</th><th>Satuan</th><th>Berlaku sejak</th><th class="text-end">Jumlah standar</th></tr></thead>
       <tbody>
       <?php if (empty($existing)): ?>
        <tr><td colspan="4" class="ka-empty">Belum ada kebutuhan yang berlaku. Tambahkan barang di bagian berikutnya.</td></tr>
       <?php else: ?>
        <?php foreach ($existing as $item): ?>
         <?php
         $id = (int) $item['id_standar'];
         $posted = is_array($oldExisting[$id] ?? null) ? $oldExisting[$id] : [];
         $value = $posted['jumlah'] ?? $item['jumlah_standar'];
         ?>
         <tr>
          <td>
           <div class="ka-name"><?= esc($item['nama_barang']) ?></div>
           <div class="ka-muted"><?= esc($item['kode_barang']) ?></div>
           <input type="hidden" name="existing[<?= $id ?>][asal]" value="<?= esc((string) $item['jumlah_standar'], 'attr') ?>">
          </td>
          <td><?= esc($item['kode_satuan'] ?? '-') ?></td>
          <td class="text-nowrap"><?= esc(date('d/m/Y', strtotime($item['berlaku_mulai']))) ?></td>
          <td><input type="number" name="existing[<?= $id ?>][jumlah]"
               class="form-control form-control-sm ka-qty ka-existing"
               value="<?= esc((string) $value, 'attr') ?>"
               data-original="<?= esc((string) $item['jumlah_standar'], 'attr') ?>"
               min="0.01" max="999999999999.99" step="0.01" required
               aria-label="Jumlah standar <?= esc($item['nama_barang'], 'attr') ?>"></td>
         </tr>
        <?php endforeach; ?>
       <?php endif; ?>
       </tbody>
      </table>
     </div>
    </section>

    <section class="ka-card" aria-labelledby="kaNewHeading">
     <div class="ka-head">
      <div><h2 id="kaNewHeading">3. Tambahkan barang yang dibutuhkan</h2><div class="ka-sub">Cari dari Master Barang. Tidak semua area harus memiliki barang yang sama.</div></div>
      <span class="badge text-bg-success" id="kaNewCount">0 barang baru</span>
     </div>
     <div class="ka-body">
      <label class="ka-label" for="kaSearch">Cari nama atau kode barang</label>
      <div class="ka-search-wrap">
       <input type="search" id="kaSearch" class="form-control"
              placeholder="Contoh: kursi, kipas, KIP-001..." autocomplete="off"
              aria-controls="kaMatches" aria-expanded="false">
       <div id="kaMatches" class="ka-matches" hidden></div>
      </div>
      <div class="ka-sub mt-2">Klik barang dari hasil pencarian. Barang yang sudah ada di area ini tidak bisa ditambahkan lagi.</div>
     </div>
     <div class="table-responsive">
      <table class="table table-hover ka-table">
       <thead><tr><th>Barang baru</th><th>Satuan</th><th class="text-end">Jumlah standar</th><th class="text-end">Hapus</th></tr></thead>
       <tbody id="kaNewRows">
        <tr id="kaEmpty"><td colspan="4" class="ka-empty">Belum ada barang baru yang dipilih.</td></tr>
       </tbody>
      </table>
     </div>
    </section>

    <div class="ka-info mb-3">
     <i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i>
     Mengubah jumlah membuat periode standar baru jika standar lama sudah berjalan. Halaman ini tidak mengubah stok fisik.
     Untuk menghentikan suatu kebutuhan, gunakan Nonaktif pada daftar utama.
    </div>
    <div class="ka-actions mb-4">
     <div><div class="fw-semibold" id="kaChanges">Belum ada perubahan</div><div class="ka-sub">Perubahan hanya diterapkan pada area terpilih.</div></div>
     <button type="submit" class="btn btn-success fw-semibold" id="kaSave" disabled><i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i>Simpan semua</button>
    </div>
   </form>
  <?php endif; ?>
 </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($selectedArea): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
 const goods = <?= $json($goods) ?: '[]' ?>;
 const goodsById = new Map(goods.map(g => [String(g.id_barang),g]));
 const selected = new Set((<?= $json($selectedIds) ?: '[]' ?>).map(String));
 const initialNew = <?= $json($initialNew) ?: '[]' ?>;
 const tbody = document.getElementById('kaNewRows');
 const empty = document.getElementById('kaEmpty');
 const search = document.getElementById('kaSearch');
 const matches = document.getElementById('kaMatches');
 const save = document.getElementById('kaSave');
 const count = document.getElementById('kaNewCount');
 const changes = document.getElementById('kaChanges');
 const existing = [...document.querySelectorAll('.ka-existing')];
 let rowIndex = 0;
 const normalize = value => {
  const n = Number(value);
  return Number.isFinite(n) && n > 0 ? n.toFixed(2) : String(value);
 };
 function pending() {
  const newCount = tbody.querySelectorAll('tr[data-good]').length;
  const editCount = existing.filter(el => normalize(el.value) !== normalize(el.dataset.original)).length;
  empty.hidden = newCount > 0;
  count.textContent = newCount + ' barang baru';
  changes.textContent = editCount + newCount > 0
   ? editCount + ' perubahan jumlah, ' + newCount + ' barang baru'
   : 'Belum ada perubahan';
  save.disabled = editCount + newCount === 0;
 }
 function cell(cls) {
  const el = document.createElement('td');
  if(cls) el.className = cls;
  return el;
 }
 function addGood(good, qty) {
  const id = String(good.id_barang);
  if (selected.has(id)) return false;
  if (tbody.querySelectorAll('tr[data-good]').length >= 200) {
   alert('Maksimal 200 barang baru dalam satu penyimpanan.');
   return false;
  }
  const tr = document.createElement('tr');
  tr.dataset.good = id;
  const nameCell = cell();
  const name = document.createElement('div');
  name.className = 'ka-name';
  name.textContent = good.nama_barang;
  const code = document.createElement('div');
  code.className = 'ka-muted';
  code.textContent = good.kode_barang;
  const hidden = document.createElement('input');
  hidden.type = 'hidden';
  hidden.name = 'baru[' + rowIndex + '][id_barang]';
  hidden.value = id;
  nameCell.append(name,code,hidden);
  const unitCell = cell();
  unitCell.textContent = good.kode_satuan || '-';
  const qtyCell = cell();
  const input = document.createElement('input');
  input.type = 'number';
  input.className = 'form-control form-control-sm ka-qty';
  input.name = 'baru[' + rowIndex + '][jumlah_standar]';
  input.required = true;
  input.min = '0.01';
  input.max = '999999999999.99';
  input.step = '0.01';
  input.value = qty == null ? '' : String(qty);
  input.placeholder = 'Jumlah';
  input.setAttribute('aria-label','Jumlah standar ' + good.nama_barang);
  qtyCell.appendChild(input);
  const action = cell('text-end');
  const remove = document.createElement('button');
  remove.type = 'button';
  remove.className = 'btn btn-sm btn-outline-danger';
  remove.title = 'Hapus dari daftar';
  remove.setAttribute('aria-label','Hapus ' + good.nama_barang);
  const icon = document.createElement('i');
  icon.className = 'fa-solid fa-xmark';
  icon.setAttribute('aria-hidden','true');
  remove.appendChild(icon);
  remove.addEventListener('click',() => {
   tr.remove();
   selected.delete(id);
   pending();
   showMatches();
  });
  action.appendChild(remove);
  tr.append(nameCell,unitCell,qtyCell,action);
  tbody.appendChild(tr);
  selected.add(id);
  rowIndex++;
  pending();
  return input;
 }
 function showMatches() {
  const term = search.value.trim().toLowerCase();
  const filtered = goods.filter(g => !selected.has(String(g.id_barang)) &&
   (String(g.nama_barang).toLowerCase().includes(term) || String(g.kode_barang).toLowerCase().includes(term))).slice(0,12);
  matches.replaceChildren();
  if (!filtered.length) {
   const no = document.createElement('div');
   no.className = 'ka-muted p-3';
   no.textContent = 'Tidak ada barang lain yang cocok.';
   matches.appendChild(no);
  }
  for (const good of filtered) {
   const btn = document.createElement('button');
   btn.type = 'button';
   btn.className = 'ka-option';
   const name = document.createElement('span');
   name.textContent = good.nama_barang;
   const code = document.createElement('small');
   code.textContent = good.kode_barang + ' · ' + (good.kode_satuan || '-');
   btn.append(name,code);
   btn.addEventListener('click',() => {
    const input = addGood(good,null);
    if (input) {
     search.value = '';
     matches.hidden = true;
     search.setAttribute('aria-expanded','false');
     input.focus();
    }
   });
   matches.appendChild(btn);
  }
  matches.hidden = false;
  search.setAttribute('aria-expanded','true');
 }
 for (const item of initialNew) {
  const g = goodsById.get(String(item.id_barang));
  if (g) addGood(g,item.jumlah_standar);
 }
 existing.forEach(el => el.addEventListener('input',pending));
 search.addEventListener('input',showMatches);
 search.addEventListener('focus',showMatches);
 search.addEventListener('keydown',e => {
  if (e.key === 'Escape') { matches.hidden = true; search.setAttribute('aria-expanded','false'); }
  if (e.key === 'Enter' && !matches.hidden) { e.preventDefault(); matches.querySelector('button')?.click(); }
 });
 document.addEventListener('click',e => {
  if (!e.target.closest('.ka-search-wrap')) { matches.hidden = true; search.setAttribute('aria-expanded','false'); }
 });
 for (const id of ['kaChooseForm','kaCopyForm']) {
  document.getElementById(id)?.addEventListener('submit',e => {
   if (!save.disabled && !confirm('Perubahan belum disimpan dan akan hilang. Lanjutkan?')) e.preventDefault();
  });
 }
 pending();
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>
