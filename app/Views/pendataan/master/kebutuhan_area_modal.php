<?php
$bulkErrors = session()->getFlashdata('bulk_errors') ?? [];
$bulkDraft = session()->getFlashdata('bulk_draft') ?? [];
$autoOpen = !empty($bulkErrors) || (string) service('request')->getGet('modal') === '1';
?>
<style>
 /* Bootstrap mengatur scroll pada .modal-content > .modal-body.
    Form adalah pembungkus tambahan: jadikan form flex agar footer tidak terpotong. */
 .needs-dialog .modal-dialog-scrollable .modal-content{
  border:0;border-radius:12px;overflow:hidden;
  display:flex;flex-direction:column;height:100%;min-height:0;
 }
 .needs-dialog #needsBulkForm{
  display:flex;flex-direction:column;flex:1 1 auto;
  min-height:0;min-width:0;overflow:hidden;
 }
 .needs-dialog #needsBulkForm > .modal-header,
 .needs-dialog #needsBulkForm > .modal-footer{
  flex:0 0 auto;background:var(--bs-body-bg);
  padding:.9rem 1.2rem;
 }
 .needs-dialog #needsBulkForm > .modal-footer{
  box-shadow:0 -2px 9px rgba(0,0,0,.045);
 }
 .needs-dialog #needsBulkForm > .modal-body{
  flex:1 1 auto;min-height:0;min-width:0;
  overflow-y:auto;overflow-x:hidden;
  overscroll-behavior-y:contain;
  background:var(--bs-body-bg);padding:1rem 1.2rem;
 }
 .needs-dialog .modal-title{font-size:1.05rem;font-weight:750;color:var(--bs-body-color)}
 .needs-dialog .form-label{font-size:.79rem;font-weight:700;color:var(--bs-secondary-color);margin-bottom:.32rem}
 .needs-dialog .form-control:focus,.needs-dialog .form-select:focus{border-color:var(--bs-success);box-shadow:0 0 0 .17rem rgba(25,135,84,.12)}
 .needs-box{border:1px solid var(--bs-border-color);border-radius:9px;overflow:hidden;background:var(--bs-body-bg)}
 .needs-box-head{padding:.72rem .9rem;border-bottom:1px solid var(--bs-border-color);display:flex;justify-content:space-between;align-items-center;gap:.6rem;flex-wrap:wrap}
 .needs-box-head h3{font-size:.93rem;font-weight:750;margin:0}
 .needs-sub{font-size:.76rem;color:var(--bs-secondary-color)}
 .needs-box-body{padding:.85rem}
 .needs-table{margin:0}
 .needs-table th{background:var(--bs-tertiary-bg);color:var(--bs-secondary-color);font-size:.73rem;font-weight:700;white-space:nowrap;padding:.65rem .75rem}
 .needs-table td{padding:.62rem .75rem;vertical-align:middle;font-size:.83rem}
 .needs-name{font-size:.84rem;font-weight:700;line-height:1.25}
 .needs-code{font-size:.73rem;color:var(--bs-secondary-color);margin-top:.12rem}
 .needs-qty{width:125px;max-width:100%;margin-left:auto;text-align:right}
 .needs-products{border:1px solid var(--bs-border-color);border-radius:8px;max-height:235px;overflow-y:auto}
 .needs-product{display:flex;gap:.65rem;align-items:flex-start;padding:.6rem .72rem;border-bottom:1px solid var(--bs-border-color-translucent);cursor:pointer}
 .needs-product:hover{background:var(--bs-success-bg-subtle)}
 .needs-product:last-child{border-bottom:0}
 .needs-product input{margin-top:.25rem;cursor:pointer;flex-shrink:0}
 .needs-product strong{display:block;font-size:.82rem}
 .needs-product small{display:block;font-size:.73rem;color:var(--bs-secondary-color)}
 .needs-empty{padding:1.5rem .8rem;text-align:center;color:var(--bs-secondary-color);font-size:.83rem}
 .needs-copy{border:1px solid var(--bs-border-color);border-radius:8px;background:var(--bs-tertiary-bg);padding:.7rem .9rem}
 .needs-copy summary{font-size:.82rem;font-weight:700;cursor:pointer}
 @media(max-width:575.98px){
  .needs-dialog #needsBulkForm > .modal-header,
  .needs-dialog #needsBulkForm > .modal-body,
  .needs-dialog #needsBulkForm > .modal-footer{padding:.8rem}
  .needs-dialog .modal-footer .btn{font-size:.82rem}
  .needs-table td,.needs-table th{padding:.55rem .6rem}
  .needs-qty{width:100px}
 }
 @media(max-height:700px){
  .needs-dialog #needsBulkForm > .modal-body{padding-top:.7rem;padding-bottom:.7rem}
  .needs-products{max-height:160px}
 }
</style>
<div class="modal fade needs-dialog" id="needsBulkModal" tabindex="-1" aria-labelledby="needsBulkTitle"
     aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
 <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
  <div class="modal-content">
   <form id="needsBulkForm" method="post" action="<?= base_url('pendataan/master/kebutuhan-area/simpan-banyak') ?>">
    <?= csrf_field() ?>
    <div class="modal-header">
     <div>
      <h2 class="modal-title" id="needsBulkTitle">Atur Kebutuhan Area</h2>
      <div class="needs-sub mt-1">Pilih area, centang barang yang dibutuhkan, lalu isi jumlahnya sekaligus.</div>
     </div>
     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
    </div>
    <div class="modal-body">
     <?php if (!empty($bulkErrors)): ?>
      <div class="alert alert-danger small" role="alert">
       <strong>Perubahan belum tersimpan:</strong>
       <ul class="mb-0 mt-1"><?php foreach ($bulkErrors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul>
      </div>
     <?php endif; ?>
     <div id="needsError" class="alert alert-warning small d-none" role="alert"></div>
     <div class="row g-2 mb-3">
      <div class="col-12 col-md-7">
       <label for="needsArea" class="form-label">Area <span class="text-danger">*</span></label>
       <select id="needsArea" name="id_area" class="form-select" required>
        <option value="">Pilih area...</option>
        <?php foreach ($areas as $area): ?>
         <option value="<?= (int) $area['id_area'] ?>" <?= $filter['area'] === (string) $area['id_area'] ? 'selected' : '' ?>>
          <?= esc($area['kode_area'] . ' - ' . $area['nama_area']) ?>
         </option>
        <?php endforeach; ?>
       </select>
      </div>
      <div class="col-12 col-md-5">
       <label for="needsDate" class="form-label">Berlaku mulai</label>
       <input id="needsDate" type="date" name="berlaku_mulai" class="form-control"
              min="<?= esc(date('Y-m-d')) ?>" value="<?= esc(date('Y-m-d')) ?>" required>
      </div>
     </div>
     <div id="needsPrompt" class="needs-empty">Pilih area untuk melihat kebutuhan dan memilih barang tambahan.</div>
     <div id="needsBusy" class="needs-empty d-none"><i class="fa-solid fa-spinner fa-spin me-1" aria-hidden="true"></i> Memuat kebutuhan area...</div>
     <div id="needsEditor" class="d-none">
      <section class="needs-box mb-3">
       <div class="needs-box-head">
        <div><h3>Kebutuhan yang sudah ada</h3><div class="needs-sub">Jumlah bisa diedit langsung; barang yang tidak diubah tetap sama.</div></div>
        <span class="badge text-bg-secondary" id="needsExistingCount">0 barang</span>
       </div>
       <div class="table-responsive">
        <table class="table table-hover needs-table">
         <thead><tr><th>Nama barang</th><th>Satuan</th><th>Berlaku sejak</th><th class="text-end">Jumlah standar</th></tr></thead>
         <tbody id="needsExistingRows"></tbody>
        </table>
       </div>
      </section>
      <div class="row g-3 mb-3">
       <div class="col-12 col-lg-6">
        <section class="needs-box h-100">
         <div class="needs-box-head"><div><h3>Pilih barang</h3><div class="needs-sub">Cari dan centang beberapa sekaligus.</div></div></div>
         <div class="needs-box-body">
          <label for="needsSearch" class="form-label">Cari nama, kode, atau merek</label>
          <input id="needsSearch" type="search" class="form-control form-control-sm mb-2" placeholder="Ketik nama atau kode..." autocomplete="off">
          <label for="needsCategory" class="form-label">Kategori</label>
          <select id="needsCategory" class="form-select form-select-sm"><option value="">Semua kategori</option></select>
          <div class="d-flex justify-content-between align-items-center gap-2 my-2">
           <label class="needs-sub d-flex align-items-center gap-2 mb-0"><input id="needsSelectAll" type="checkbox" class="form-check-input mt-0">Pilih semua yang tampil</label>
           <span class="needs-sub" id="needsResultCount"></span>
          </div>
          <div class="needs-products" id="needsProducts" role="group" aria-label="Pilih barang"></div>
          <div class="d-flex align-items-center justify-content-between gap-2 mt-2">
           <span class="needs-sub" id="needsCheckedCount">0 dipilih</span>
           <button type="button" id="needsAdd" class="btn btn-outline-success btn-sm" disabled><i class="fa-solid fa-plus me-1"></i>Tambahkan</button>
          </div>
         </div>
        </section>
       </div>
       <div class="col-12 col-lg-6">
        <section class="needs-box h-100">
         <div class="needs-box-head">
          <div><h3>Barang yang akan ditambahkan</h3><div class="needs-sub">Isi standar pada setiap baris sebelum menyimpan.</div></div>
          <span class="badge text-bg-success" id="needsNewCount">0 barang</span>
         </div>
         <div class="table-responsive">
          <table class="table table-hover needs-table">
           <thead><tr><th>Barang</th><th class="text-end">Jumlah</th><th class="text-end">Hapus</th></tr></thead>
           <tbody id="needsNewRows"></tbody>
          </table>
         </div>
        </section>
       </div>
      </div>
      <details class="needs-copy">
       <summary>Salin daftar dari area lain (opsional)</summary>
       <div class="row g-2 align-items-end mt-2">
        <div class="col-12 col-md-8">
         <label for="needsCopyArea" class="form-label">Area sumber</label>
         <select id="needsCopyArea" class="form-select form-select-sm">
          <option value="">Pilih area sumber...</option>
          <?php foreach ($areas as $area): ?>
           <option value="<?= (int) $area['id_area'] ?>"><?= esc($area['kode_area'] . ' - ' . $area['nama_area']) ?></option>
          <?php endforeach; ?>
         </select>
        </div>
        <div class="col-12 col-md-4"><button type="button" id="needsCopy" class="btn btn-outline-success btn-sm w-100">Ambil daftar</button></div>
        <div class="col-12"><div class="needs-sub" id="needsCopyInfo">Barang yang disalin hanya usulan, bukan langsung tersimpan.</div></div>
       </div>
      </details>
      <div class="needs-sub mt-3"><i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i>Standar yang sudah berjalan akan dibuatkan periode baru jika jumlahnya diubah. Stok fisik tidak berubah. Nonaktifkan kebutuhan yang tidak diperlukan dari daftar utama.</div>
     </div>
    </div>
    <div class="modal-footer d-flex justify-content-between flex-wrap gap-2">
     <span id="needsSummary" class="needs-sub" aria-live="polite">Belum ada perubahan.</span>
     <div class="d-flex gap-2">
      <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
      <button type="submit" id="needsSave" class="btn btn-success fw-semibold" disabled><i class="fa-solid fa-floppy-disk me-1"></i>Simpan kebutuhan</button>
     </div>
    </div>
   </form>
  </div>
 </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
 const catalogue=<?= json_encode($barang, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?: '[]' ?>;
 const draft=<?= json_encode($bulkDraft, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?: '{}' ?>;
 const autoOpen=<?= $autoOpen ? 'true' : 'false' ?>;
 const today=<?= json_encode(date('Y-m-d')) ?>;
 const apiUrl=<?= json_encode(base_url('pendataan/master/kebutuhan-area/data')) ?>;
 const el=id=>document.getElementById(id),make=(tag,cls,value)=>{
  const n=document.createElement(tag);if(cls)n.className=cls;
  n.textContent=value===undefined||value===null?'':String(value);return n;
 };
 const modalEl=el('needsBulkModal'),modal=bootstrap.Modal.getOrCreateInstance(modalEl);
 const form=el('needsBulkForm'),area=el('needsArea'),date=el('needsDate'),editor=el('needsEditor');
 const prompt=el('needsPrompt'),busyView=el('needsBusy'),err=el('needsError');
 const existingRows=el('needsExistingRows'),newRows=el('needsNewRows');
 const search=el('needsSearch'),category=el('needsCategory'),products=el('needsProducts');
 const checkAll=el('needsSelectAll'),addButton=el('needsAdd'),copyArea=el('needsCopyArea'),copyButton=el('needsCopy');
 const save=el('needsSave'),goodsById=new Map(catalogue.map(g=>[String(g.id_barang),g]));
 const categories=new Map();
 catalogue.forEach(g=>{if(g.id_kategori!=null&&g.nama_kategori)categories.set(String(g.id_kategori),g.nama_kategori)});
 for(const [id,name] of [...categories].sort((a,b)=>a[1].localeCompare(b[1],'id'))){
  const option=make('option','',name);option.value=id;category.appendChild(option);
 }
 const norm=v=>{
  if(v===''||v===undefined||v===null)return '';
  const n=Number(v);return Number.isFinite(n)&&n>0?n.toFixed(2):String(v);
 };
 const arr=v=>Array.isArray(v)?v:Object.values(v||{});
 let currentArea='',currentDate='',existingGoods=new Set(),editInputs=[],added=new Map(),picked=new Set(),visible=[];
 let seq=0,requestToken=0,isBusy=false,isSaving=false,restored=false,focusId='';
 const alertError=msg=>{err.textContent=msg;err.classList.remove('d-none')};
 const clearError=()=>{err.textContent='';err.classList.add('d-none')};
 const changed=()=>({edited:editInputs.filter(i=>norm(i.value)!==norm(i.dataset.original)).length,added:added.size});
 function refresh(){
  const status=changed();
  el('needsSummary').textContent=status.edited+status.added?status.edited+' jumlah diubah, '+status.added+' barang baru':'Belum ada perubahan.';
  el('needsNewCount').textContent=status.added+' barang';
  save.disabled=!currentArea||isBusy||status.edited+status.added===0;
 }
 function blankNew(){
  if(added.size)return;
  newRows.replaceChildren();
  const row=make('tr'),td=make('td','needs-empty','Belum ada barang baru yang dipilih.');
  td.colSpan=3;row.appendChild(td);newRows.appendChild(row);
 }
 function drawExisting(items){
  existingRows.replaceChildren();editInputs=[];
  existingGoods=new Set(items.map(g=>String(g.id_barang)));
  el('needsExistingCount').textContent=items.length+' barang';
  if(!items.length){
   const row=make('tr'),td=make('td','needs-empty','Belum ada kebutuhan aktif pada tanggal ini.');
   td.colSpan=4;row.appendChild(td);existingRows.appendChild(row);return;
  }
  for(const item of items){
   const row=make('tr'),name=make('td'),unit=make('td','',item.kode_satuan||'-');
   const since=make('td','text-nowrap',String(item.berlaku_mulai).split('-').reverse().join('/')),qtyCell=make('td');
   name.append(make('div','needs-name',item.nama_barang),make('div','needs-code',item.kode_barang));
   const orig=make('input');orig.type='hidden';orig.name='existing['+item.id_standar+'][asal]';orig.value=item.jumlah_standar;name.appendChild(orig);
   const qty=make('input','form-control form-control-sm needs-qty');qty.type='number';qty.min='0.01';qty.step='0.01';
   qty.max='999999999999.99';qty.required=true;qty.name='existing['+item.id_standar+'][jumlah]';
   qty.value=item.jumlah_standar;qty.dataset.original=String(item.jumlah_standar);
   qty.setAttribute('aria-label','Jumlah standar '+item.nama_barang);qty.addEventListener('input',refresh);
   qtyCell.appendChild(qty);row.append(name,unit,since,qtyCell);existingRows.appendChild(row);editInputs.push(qty);
   if(focusId===String(item.id_standar)){row.classList.add('table-success');setTimeout(()=>qty.focus({preventScroll:true}),0)}
  }
 }
 function addGood(good,value=''){
  const id=String(good.id_barang);
  if(existingGoods.has(id)||added.has(id))return null;
  if(added.size>=200){alertError('Maksimal 200 barang baru dalam satu penyimpanan.');return null;}
  if(!added.size)newRows.replaceChildren();
  const row=make('tr'),name=make('td'),qtyCell=make('td'),action=make('td','text-end');
  name.append(make('div','needs-name',good.nama_barang),
    make('div','needs-code',good.kode_barang+' · '+(good.kode_satuan||'-')));
  const hidden=make('input');hidden.type='hidden';hidden.name='baru['+seq+'][id_barang]';hidden.value=id;name.appendChild(hidden);
  const qty=make('input','form-control form-control-sm needs-qty');qty.type='number';qty.min='0.01';qty.step='0.01';
  qty.max='999999999999.99';qty.required=true;qty.name='baru['+seq+'][jumlah_standar]';qty.placeholder='Jumlah';
  qty.value=String(value??'');qty.setAttribute('aria-label','Jumlah standar '+good.nama_barang);qtyCell.appendChild(qty);
  const remove=make('button','btn btn-sm btn-outline-danger','×');remove.type='button';remove.title='Hapus dari daftar';
  remove.setAttribute('aria-label','Hapus '+good.nama_barang);
  remove.addEventListener('click',()=>{added.delete(id);row.remove();blankNew();refresh();drawPicker()});
  action.appendChild(remove);row.append(name,qtyCell,action);newRows.appendChild(row);
  added.set(id,{row,qty});seq++;refresh();return qty;
 }
 function pickedState(){
  const ids=visible.map(g=>String(g.id_barang));
  checkAll.checked=ids.length>0&&ids.every(id=>picked.has(id));
  checkAll.indeterminate=!checkAll.checked&&ids.some(id=>picked.has(id));
  el('needsCheckedCount').textContent=picked.size+' dipilih';
  addButton.disabled=!picked.size||isBusy;
 }
 function drawPicker(){
  products.replaceChildren();
  const term=search.value.trim().toLocaleLowerCase('id'),cat=category.value;
  const matches=catalogue.filter(g=>!existingGoods.has(String(g.id_barang))&&!added.has(String(g.id_barang))&&
    (!cat||String(g.id_kategori)===cat)&&(!term||[g.nama_barang,g.kode_barang,g.merek,g.model_tipe,g.nama_kategori].some(x=>String(x||'').toLocaleLowerCase('id').includes(term))));
  visible=matches.slice(0,45);
  el('needsResultCount').textContent=matches.length>45?'45 dari '+matches.length+' hasil':matches.length+' hasil';
  for(const good of visible){
   const id=String(good.id_barang),label=make('label','needs-product'),check=make('input','form-check-input');
   check.type='checkbox';check.checked=picked.has(id);check.setAttribute('aria-label','Pilih '+good.nama_barang);
   check.addEventListener('change',()=>{check.checked?picked.add(id):picked.delete(id);pickedState()});
   const body=make('span');body.append(make('strong','',good.nama_barang),
    make('small','',good.kode_barang+' · '+(good.nama_kategori||'Tanpa kategori')+' · '+(good.kode_satuan||'-')));
   label.append(check,body);products.appendChild(label);
  }
  if(!matches.length)products.appendChild(make('div','needs-empty',term?'Tidak ada barang yang cocok.':'Tidak ada barang lain yang tersedia.'));
  pickedState();
 }
 async function fetchArea(id,date){
  const url=apiUrl+'?area='+encodeURIComponent(id)+'&mulai='+encodeURIComponent(date);
  const response=await fetch(url,{credentials:'same-origin',headers:{Accept:'application/json'}});
  const data=await response.json();
  if(!response.ok||!data.ok||!Array.isArray(data.existing))throw Error(data.message||'Tidak bisa membaca kebutuhan area.');
  return data;
 }
 async function loadArea(){
  const id=area.value,when=date.value,token=++requestToken;
  clearError();currentArea='';currentDate='';existingGoods=new Set();editInputs=[];added=new Map();picked=new Set();seq=0;
  newRows.replaceChildren();blankNew();editor.classList.add('d-none');
  if(!id){prompt.classList.remove('d-none');busyView.classList.add('d-none');refresh();return;}
  if(!when||when<today){alertError('Tanggal berlaku harus hari ini atau setelahnya.');refresh();return;}
  isBusy=true;prompt.classList.add('d-none');busyView.classList.remove('d-none');refresh();
  try{
   const data=await fetchArea(id,when);if(token!==requestToken)return;
   drawExisting(data.existing);currentArea=id;currentDate=when;
   for(const option of copyArea.options)option.disabled=option.value===id&&option.value!=='';
   if(copyArea.value===id)copyArea.value='';
   editor.classList.remove('d-none');
   if(!restored&&draft.id_area&&String(draft.id_area)===id&&draft.berlaku_mulai===when){
    restored=true;
    for(const field of editInputs){
     const match=field.name.match(/^existing\[(\d+)\]/);
     if(match&&draft.existing&&draft.existing[match[1]])field.value=String(draft.existing[match[1]].jumlah??field.value);
    }
    for(const row of arr(draft.baru)){
     const good=goodsById.get(String(row.id_barang));if(good)addGood(good,row.jumlah_standar);
    }
   }
   drawPicker();
  }catch(e){if(token!==requestToken)return;alertError('Gagal memuat kebutuhan: '+e.message);prompt.classList.remove('d-none')}
  finally{if(token===requestToken){isBusy=false;busyView.classList.add('d-none');refresh()}}
 }
 function changeArea(){
  const state=changed();
  if(state.edited+state.added&&
    !confirm('Perubahan belum disimpan. Beralih area atau tanggal tanpa menyimpan?')){
   area.value=currentArea;date.value=currentDate;return;
  }
  loadArea();
 }
 area.addEventListener('change',changeArea);date.addEventListener('change',changeArea);
 search.addEventListener('input',drawPicker);category.addEventListener('change',drawPicker);
 checkAll.addEventListener('change',()=>{
  for(const good of visible){const id=String(good.id_barang);checkAll.checked?picked.add(id):picked.delete(id)}
  drawPicker();
 });
 addButton.addEventListener('click',()=>{
  let first=null;
  for(const id of picked){const good=goodsById.get(id);if(good){const field=addGood(good);if(!first&&field)first=field}}
  picked.clear();drawPicker();if(first)first.focus();
 });
 search.addEventListener('keydown',event=>{
  if(event.key!=='Enter')return;
  event.preventDefault();
  if(picked.size){addButton.click();return;}
  if(visible.length){const field=addGood(visible[0]);if(field){search.value='';drawPicker();field.focus()}}
 });
 copyButton.addEventListener('click',async()=>{
  if(!currentArea||!copyArea.value)return;
  if(copyArea.value===currentArea){alertError('Area sumber harus berbeda.');return;}
  const targetArea=currentArea,targetDate=currentDate,sourceArea=copyArea.value;
  copyButton.disabled=true;el('needsCopyInfo').textContent='Memuat daftar area sumber...';clearError();
  try{
   const source=await fetchArea(sourceArea,targetDate);
   // Jangan memasukkan hasil lama ke area lain saat pilihan berubah.
   if(currentArea!==targetArea||currentDate!==targetDate)return;
   let n=0;
   for(const row of source.existing){const good=goodsById.get(String(row.id_barang));if(good&&addGood(good,row.jumlah_standar))n++;}
   el('needsCopyInfo').textContent=n+' barang ditambahkan sebagai usulan. Hapus yang tidak dibutuhkan.';
   drawPicker();
  }catch(e){if(currentArea===targetArea&&currentDate===targetDate)alertError('Gagal menyalin kebutuhan: '+e.message)}
  finally{copyButton.disabled=false}
 });
 form.addEventListener('submit',event=>{
  const count=changed();
  if(!currentArea||currentArea!==area.value||currentDate!==date.value||isBusy||(!count.edited&&!count.added)){
   event.preventDefault();alertError('Pilih area dan pastikan ada perubahan yang akan disimpan.');return;
  }
  isSaving=true;save.disabled=true;
 });
 modalEl.addEventListener('hide.bs.modal',event=>{
  const count=changed();
  if(!isSaving&&count.edited+count.added>0&&!confirm('Perubahan belum disimpan. Tutup tanpa menyimpan?'))event.preventDefault();
 });
 modalEl.addEventListener('shown.bs.modal',()=>{if(area.value)loadArea();else area.focus()});
 document.querySelectorAll('.btn-open-needs').forEach(button=>button.addEventListener('click',()=>{
  area.value=button.dataset.area;
  date.value=button.dataset.start&&button.dataset.start>=today?button.dataset.start:today;
  focusId=button.dataset.itemId||'';
 }));
 document.getElementById('btnManageNeeds')?.addEventListener('click',()=>{focusId=''});
 if(draft.id_area&&draft.berlaku_mulai){
  area.value=String(draft.id_area);
  if(draft.berlaku_mulai>=today)date.value=draft.berlaku_mulai;
 }else if(autoOpen&&area.value){
  const candidate=new URLSearchParams(location.search).get('mulai');
  if(candidate&&candidate>=today)date.value=candidate;
 }
 if(autoOpen)modal.show();
});
</script>