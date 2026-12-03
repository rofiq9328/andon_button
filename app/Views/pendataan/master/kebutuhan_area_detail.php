<?php
// Partial include berjalan dalam scope sendiri, bukan scope lokal view induk.
$isAdmin = \App\Libraries\Roles::has('admin');
?>
<style>
  /* Detail informatif, bukan tabel utama yang penuh baris barang. */
  .area-detail-modal .modal-content{border:0;border-radius:11px;overflow:hidden}
  .area-detail-modal .modal-header,.area-detail-modal .modal-footer{
    background:var(--bs-body-bg);padding:.85rem 1.1rem
  }
  .area-detail-modal .modal-body{background:var(--bs-body-bg);padding:1rem 1.1rem}
  .area-detail-modal .modal-title{font-size:1.05rem;font-weight:750}
  .area-detail-modal .detail-meta{color:var(--bs-secondary-color);font-size:.79rem}
  .area-detail-modal .detail-table th{
    color:var(--bs-secondary-color);background:var(--bs-tertiary-bg);
    font-size:.74rem;font-weight:700;padding:.7rem .75rem;white-space:nowrap
  }
  .area-detail-modal .detail-table td{font-size:.83rem;vertical-align:middle;padding:.7rem .75rem}
  .area-detail-modal .detail-name{font-weight:700;color:var(--bs-body-color)}
  .area-detail-modal .detail-code{font-size:.74rem;color:var(--bs-secondary-color)}
  .area-detail-modal .detail-empty{padding:2rem .8rem;text-align:center;color:var(--bs-secondary-color);font-size:.84rem}
  @media(max-width:575.98px){
    .area-detail-modal .modal-header,.area-detail-modal .modal-body,.area-detail-modal .modal-footer{padding:.78rem}
    .area-detail-modal .detail-table th,.area-detail-modal .detail-table td{padding:.6rem}
  }
</style>
<div class="modal fade area-detail-modal" id="areaNeedsDetailModal" tabindex="-1"
     aria-labelledby="areaNeedsDetailTitle" aria-hidden="true">
 <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
  <div class="modal-content">
   <div class="modal-header">
    <div>
     <div class="detail-meta mb-1">Rincian Kebutuhan Area</div>
     <h2 class="modal-title" id="areaNeedsDetailTitle">Kebutuhan Area</h2>
     <div class="detail-meta mt-1" id="areaNeedsDetailSubtitle"></div>
    </div>
    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
   </div>
   <div class="modal-body">
    <div class="alert alert-danger small d-none" role="alert" id="areaNeedsDetailError"></div>
    <div id="areaNeedsDetailLoading" class="text-center text-secondary py-5 small">
     <i class="fa-solid fa-spinner fa-spin me-2" aria-hidden="true"></i>Memuat kebutuhan barang...
    </div>
    <div id="areaNeedsDetailContent" class="d-none">
     <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
      <div id="areaNeedsDetailSummary" class="detail-meta"></div>
      <div class="d-flex gap-2 flex-wrap">
       <input id="areaNeedsDetailSearch" type="search" class="form-control form-control-sm"
              style="max-width:220px" placeholder="Cari barang..." aria-label="Cari barang dalam detail area">
       <select id="areaNeedsDetailStatus" class="form-select form-select-sm" style="max-width:150px" aria-label="Filter status kebutuhan">
        <option value="">Semua status</option>
        <option value="Berlaku">Berlaku</option>
        <option value="Akan Datang">Akan datang</option>
        <option value="Berakhir">Berakhir</option>
        <option value="Nonaktif">Nonaktif</option>
       </select>
      </div>
     </div>
     <div class="table-responsive">
      <table class="table table-hover detail-table mb-0">
       <thead>
        <tr>
         <th>Barang</th>
         <th class="text-end">Jumlah standar</th>
         <th>Periode berlaku</th>
         <th>Status</th>
         <?php if ($isAdmin): ?><th class="text-end">Aksi</th><?php endif; ?>
        </tr>
       </thead>
       <tbody id="areaNeedsDetailRows"></tbody>
      </table>
     </div>
    </div>
   </div>
   <div class="modal-footer d-flex justify-content-between gap-2 flex-wrap">
    <span class="detail-meta">Riwayat standar tetap tersimpan.</span>
    <div class="d-flex gap-2">
     <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
     <?php if ($isAdmin): ?>
      <button type="button" id="areaNeedsDetailEdit" class="btn btn-success btn-sm">
       <i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i>Atur kebutuhan
      </button>
     <?php endif; ?>
    </div>
   </div>
  </div>
 </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
 const modalElement=document.getElementById('areaNeedsDetailModal');
 if(!modalElement)return;
 const modal=bootstrap.Modal.getOrCreateInstance(modalElement);
 const detailUrl=<?= json_encode(base_url('pendataan/master/kebutuhan-area/detail')) ?>;
 const statusUrl=<?= json_encode(base_url('pendataan/master/kebutuhan-area/status')) ?>;
 const isAdmin=<?= $isAdmin ? 'true' : 'false' ?>;
 const csrfName=<?= json_encode(csrf_token()) ?>;
 const csrfValue=<?= json_encode(csrf_hash()) ?>;
 const title=document.getElementById('areaNeedsDetailTitle');
 const subtitle=document.getElementById('areaNeedsDetailSubtitle');
 const error=document.getElementById('areaNeedsDetailError');
 const loader=document.getElementById('areaNeedsDetailLoading');
 const content=document.getElementById('areaNeedsDetailContent');
 const summary=document.getElementById('areaNeedsDetailSummary');
 const tableBody=document.getElementById('areaNeedsDetailRows');
 const search=document.getElementById('areaNeedsDetailSearch');
 const filter=document.getElementById('areaNeedsDetailStatus');
 const editButton=document.getElementById('areaNeedsDetailEdit');
 const create=(tag,cls,value)=>{
  const element=document.createElement(tag);
  if(cls)element.className=cls;
  if(value!==undefined)element.textContent=String(value??'');
  return element;
 };
 const formatDate=value=>{
  if(!value)return 'Tidak dibatasi';
  const parts=String(value).split('-');
  return parts.length===3?parts[2]+'/'+parts[1]+'/'+parts[0]:String(value);
 };
 const formatQty=value=>{
  const quantity=Number(value);
  return Number.isFinite(quantity)?quantity.toLocaleString('id-ID',{maximumFractionDigits:2}):String(value||'0');
 };
 const statusOf=(item,today)=>{
  if(Number(item.status)!==1)return 'Nonaktif';
  if(item.berlaku_mulai>today)return 'Akan Datang';
  if(item.berlaku_sampai&&item.berlaku_sampai<today)return 'Berakhir';
  return 'Berlaku';
 };
 const statusStyle={
  'Berlaku':'text-bg-success',
  'Akan Datang':'text-bg-warning',
  'Berakhir':'bg-body-secondary text-secondary border',
  'Nonaktif':'text-bg-secondary'
 };
 const statusOrder={'Berlaku':0,'Akan Datang':1,'Berakhir':2,'Nonaktif':3};
 let areaId='',rows=[],today='',requestSeq=0;

 function showError(message){
  error.textContent=message;
  error.classList.remove('d-none');
  loader.classList.add('d-none');
  content.classList.add('d-none');
 }
 function render(){
  const needle=search.value.trim().toLocaleLowerCase('id');
  const selectedStatus=filter.value;
  const filtered=rows.filter(item=>
   (!selectedStatus||item.displayStatus===selectedStatus)&&
   (!needle||(String(item.nama_barang)+' '+String(item.kode_barang)).toLocaleLowerCase('id').includes(needle))
  );
  tableBody.replaceChildren();
  if(!filtered.length){
   const tr=create('tr'),td=create('td','detail-empty',rows.length?'Tidak ada barang yang sesuai pencarian.':'Area ini belum mempunyai kebutuhan barang.');
   td.colSpan=isAdmin?5:4;tr.appendChild(td);tableBody.appendChild(tr);
   return;
  }
  for(const item of filtered){
   const tr=create('tr');
   const nameCell=create('td');
   nameCell.append(create('div','detail-name',item.nama_barang),create('div','detail-code',item.kode_barang));
   const quantityCell=create('td','text-end text-nowrap');
   quantityCell.append(create('span','fw-semibold',formatQty(item.jumlah_standar)),create('small','text-secondary ms-1',item.kode_satuan||''));
   const period=create('td','text-nowrap');
   period.append(create('div','',formatDate(item.berlaku_mulai)),create('div','detail-code',item.berlaku_sampai?'s/d '+formatDate(item.berlaku_sampai):'Tanpa batas akhir'));
   const statusCell=create('td');
   statusCell.appendChild(create('span','badge '+(statusStyle[item.displayStatus]||'text-bg-secondary'),item.displayStatus));
   tr.append(nameCell,quantityCell,period,statusCell);
   if(isAdmin){
    const action=create('td','text-end');
    const form=create('form','d-inline');
    form.method='post';form.action=statusUrl.replace(/\/$/,'')+'/'+encodeURIComponent(String(item.id_standar));
    const token=create('input');token.type='hidden';token.name=csrfName;token.value=csrfValue;
    const button=create('button','btn btn-sm '+(Number(item.status)===1?'btn-outline-secondary':'btn-outline-success'),
     Number(item.status)===1?'Nonaktifkan':'Aktifkan');
    button.type='submit';
    form.addEventListener('submit',event=>{
     if(!confirm((Number(item.status)===1?'Nonaktifkan':'Aktifkan')+' kebutuhan '+item.nama_barang+'?'))event.preventDefault();
    });
    form.append(token,button);action.appendChild(form);tr.appendChild(action);
   }
   tableBody.appendChild(tr);
  }
 }
 async function openDetails(id){
  if(!/^[1-9]\d*$/.test(String(id)))return;
  const seq=++requestSeq;
  areaId=String(id);rows=[];
  title.textContent='Kebutuhan Area';
  subtitle.textContent='';
  error.classList.add('d-none');loader.classList.remove('d-none');content.classList.add('d-none');
  search.value='';filter.value='';
  modal.show();
  try{
   const response=await fetch(detailUrl.replace(/\/$/,'')+'/'+encodeURIComponent(areaId),{
    credentials:'same-origin',headers:{Accept:'application/json'}
   });
   const data=await response.json();
   if(!response.ok||!data.ok||!Array.isArray(data.items))throw new Error(data.message||'Detail kebutuhan tidak tersedia.');
   if(seq!==requestSeq)return;
   today=data.today;
   title.textContent=data.area.nama_area;
   subtitle.textContent=data.area.kode_area;
   rows=data.items.map(item=>({...item,displayStatus:statusOf(item,today)}));
   rows.sort((a,b)=>statusOrder[a.displayStatus]-statusOrder[b.displayStatus]||
    String(a.nama_barang).localeCompare(String(b.nama_barang),'id')||
    String(b.berlaku_mulai).localeCompare(String(a.berlaku_mulai)));
   const active=rows.filter(item=>item.displayStatus==='Berlaku').length;
   summary.textContent=active+' kebutuhan berlaku · '+rows.length+' catatan standar';
   loader.classList.add('d-none');content.classList.remove('d-none');
   render();
  }catch(e){
   if(seq!==requestSeq)return;
   showError('Tidak bisa memuat detail: '+e.message);
  }
 }
 document.querySelectorAll('.btn-view-area-needs').forEach(button=>
  button.addEventListener('click',()=>openDetails(button.dataset.area))
 );
 search.addEventListener('input',render);
 filter.addEventListener('change',render);
 if(editButton){
  editButton.addEventListener('click',()=>{
   const targetArea=areaId;
   const bulkElement=document.getElementById('needsBulkModal');
   if(!targetArea||!bulkElement)return;
   modalElement.addEventListener('hidden.bs.modal',()=>{
    const select=document.getElementById('needsArea');
    if(select)select.value=targetArea;
    const dateInput=document.getElementById('needsDate');
    if(dateInput)dateInput.value=<?= json_encode(date('Y-m-d')) ?>;
    bootstrap.Modal.getOrCreateInstance(bulkElement).show();
   },{once:true});
   modal.hide();
  });
 }
 const reopen=<?= json_encode((string) service('request')->getGet('detail')) ?>;
 if(/^[1-9]\d*$/.test(reopen))openDetails(reopen);
});
</script>