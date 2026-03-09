<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin — Promotions</title>
  <meta name="csrf-token" content="{{ csrf_token() }}" />


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet"
        href="{{ asset('css/admin-promotions.css') }}?v={{ @filemtime(public_path('css/admin-promotions.css')) }}">
</head>
<body>
  @include('layouts.navbar')

  <div class="container-xxl py-3 admin-shell">
    @include('layouts.sidebar')

    <main class="content">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
          <div class="small text-uppercase muted">Marketing</div>
          <h1 class="h4 m-0">Promotions</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <button class="btn btn-sm btn-outline-light" id="btnExport">
            <i class="bi bi-download me-1"></i> Export CSV
          </button>
          <button class="btn btn-sm btn-success" id="btnNew">
            <i class="bi bi-plus-circle me-1"></i> New Promotion
          </button>
        </div>
      </div>

      <div class="panel p-3 mt-3">
        <div class="row g-2 align-items-end">
          <div class="col-md-4">
            <label class="form-label small">Keyword</label>
            <input id="fQ" class="control w-100" placeholder="Search code/description">
          </div>
          <div class="col-md-3">
            <label class="form-label small">Status</label>
            <select id="fStatus" class="form-select control">
              <option value="">All</option>
              <option value="ACTIVE">ACTIVE</option>
              <option value="INACTIVE">INACTIVE</option>
              <option value="SCHEDULED">SCHEDULED</option>
              <option value="EXPIRED">EXPIRED</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label small">From</label>
            <input id="fFrom" type="date" class="control w-100">
          </div>
          <div class="col-md-2">
            <label class="form-label small">To</label>
            <input id="fTo" type="date" class="control w-100">
          </div>
          <div class="col-md-1 text-md-end">
            <button class="btn btn-sm btn-outline-secondary w-100" id="btnReset">Reset</button>
          </div>
        </div>
      </div>


      <div class="panel p-3 mt-3">
        <div class="table-responsive">
          <table class="table table-dark table-striped align-middle" id="tbl">
            <thead class="table-header">
              <tr>
                <th style="width:36px">
                  <input id="chkAll" type="checkbox" class="form-check-input">
                </th>
                <th>Code</th>
                <th>Description</th>
                <th>Discount</th>
                <th>Max</th>
                <th>Period</th>
                <th>Status</th>
                <th>Active?</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>

        <div class="d-flex justify-content-end mt-2 gap-2">
          <button id="bulkActivate" class="btn btn-sm btn-outline-success">
            <i class="bi bi-check2-circle me-1"></i> Activate
          </button>
          <button id="bulkDeactivate" class="btn btn-sm btn-outline-warning">
            <i class="bi bi-pause-circle me-1"></i> Deactivate
          </button>
          <button id="bulkDelete" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-trash me-1"></i> Delete
          </button>
        </div>
      </div>
    </main>
  </div>

  <div class="modal fade" id="promoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <form class="modal-content" id="promoForm">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Promotion</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="id">
          <div class="row g-2">
            <div class="col-md-4">
              <label class="form-label small">Code</label>
              <input id="code" class="control w-100" placeholder="e.g. THDEALS50">
            </div>

            <div class="col-md-4">
              <label class="form-label small">Discount Type</label>
         
              <select id="discount_type" class="form-select control">
                <option value="PERCENT">PERCENT</option>
                <option value="FIXED">FIXED (฿)</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small">Discount Value</label>
              <input id="discount_value" type="number" class="control w-100" placeholder="10 or 1000">
            </div>

            <div class="col-md-4">
              <label class="form-label small">Max Discount (optional)</label>
              <input id="max_discount" type="number" class="control w-100" placeholder="for percent type">
            </div>

            <div class="col-md-4">
              <label class="form-label small">Start</label>
              <input id="start_date" type="date" class="control w-100">
            </div>
            <div class="col-md-4">
              <label class="form-label small">End</label>
              <input id="end_date" type="date" class="control w-100">
            </div>

            <div class="col-md-4">
              <label class="form-label small">Status</label>
     
              <select id="status" class="form-select control">
                <option value="ACTIVE">ACTIVE</option>
                <option value="INACTIVE">INACTIVE</option>
                <option value="SCHEDULED">SCHEDULED</option>
              </select>
            </div>
            <div class="col-md-8 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_active" checked>
                <label class="form-check-label" for="is_active">Mark as active</label>
              </div>
            </div>

            <div class="col-12">
              <label class="form-label small">Description</label>
              {{-- ถ้าอยากได้ธีมเข้มให้เพิ่ม .control ทับ form-control --}}
              <textarea id="description" class="form-control control" rows="3"
                        placeholder="Internal notes or T&C"></textarea>
            </div>

            <div class="col-12">
              <div class="mt-2 small muted">
                Quick test: base price <span class="badge text-bg-secondary">฿100,000</span> ⇒
                <span id="preview" class="ms-1"></span>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-gold" id="btnSave">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>

    let promos = @json($promos ?? []);
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';


    const $tbody   = document.querySelector('#tbl tbody');
    const $fQ      = document.getElementById('fQ');
    const $fStatus = document.getElementById('fStatus');
    const $fFrom   = document.getElementById('fFrom');
    const $fTo     = document.getElementById('fTo');
    const $modal   = new bootstrap.Modal('#promoModal');

    const F = id => document.getElementById(id);
    const fields = ['id','code','discount_type','discount_value','max_discount','start_date','end_date','status','is_active','description'];


    const fmtMoney = n => '฿' + Number(n||0).toLocaleString('en-US');
    const within = (d, from, to) => {
      if(!d) return true;
      const x = new Date(d);
      if(from && x < new Date(from)) return false;
      if(to   && x > new Date(to+'T23:59:59')) return false;
      return true;
    };
    function statusBadge(st){
      const cls={ACTIVE:'success',INACTIVE:'secondary',SCHEDULED:'warning text-dark',EXPIRED:'dark'}[st]||'secondary';
      return `<span class="badge bg-${cls} badge-pill">${st}</span>`;
    }
    function discountText(p){
      return p.discount_type==='PERCENT'
        ? `${p.discount_value||0}%${p.max_discount?` (max ${fmtMoney(p.max_discount)})`:''}`
        : fmtMoney(p.discount_value||0);
    }
    function computeStatus(p){
      const today = new Date().toISOString().slice(0,10);
      if(p.status==='INACTIVE') return 'INACTIVE';
      if(p.end_date && today > p.end_date) return 'EXPIRED';
      if(p.start_date && today < p.start_date) return 'SCHEDULED';
      return 'ACTIVE';
    }

    
    function draw(){
      $tbody.innerHTML = '';
      document.getElementById('chkAll').checked = false;

      const kw = ($fQ.value||'').toLowerCase();
      const st = $fStatus.value, f=$fFrom.value, to=$fTo.value;

      (promos||[]).forEach(p=>{
        const effStatus = computeStatus(p);
        const okKw   = !kw || `${p.code||''} ${p.description||''}`.toLowerCase().includes(kw);
        const okSt   = !st || effStatus===st;
        const okRange= within(p.start_date,f,to) || within(p.end_date,f,to);
        if(!(okKw && okSt && okRange)) return;

        const tr=document.createElement('tr');
        tr.dataset.id=p.id;
        tr.innerHTML = `
          <td><input type="checkbox" class="rowChk form-check-input"></td>
          <td class="fw-semibold">${p.code||'-'}</td>
          <td class="small">${(p.description||'').replace(/</g,'&lt;')}</td>
          <td>${discountText(p)}</td>
          <td>${p.max_discount?fmtMoney(p.max_discount):'-'}</td>
          <td class="small">${p.start_date||'-'} → ${p.end_date||'-'}</td>
          <td>${statusBadge(effStatus)}</td>
          <td>${p.is_active ? '<span class="badge text-bg-success">YES</span>' : '<span class="badge text-bg-secondary">NO</span>'}</td>
          <td class="text-end">
            <div class="btn-group btn-group-sm">
              <button class="btn btn-outline-light btn-edit" title="Edit"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-outline-danger btn-del" title="Delete"><i class="bi bi-trash"></i></button>
            </div>
          </td>`;
        $tbody.appendChild(tr);
      });
    }

   
    function openNew(){
      document.getElementById('modalTitle').textContent='New Promotion';
      fields.forEach(k=>{ if(k==='is_active') F(k).checked=true; else F(k).value=''; });
      F('discount_type').value='PERCENT';
      F('status').value='ACTIVE';
      updatePreview();
      $modal.show();
    }
    function openEdit(id){
      const p=promos.find(x=>x.id===id); if(!p) return;
      document.getElementById('modalTitle').textContent='Edit Promotion';
      fields.forEach(k=>{
        if(k==='is_active') F(k).checked = !!p.is_active;
        else F(k).value = p[k] ?? '';
      });
      updatePreview();
      $modal.show();
    }


    function collect(){
      const obj = {};
      fields.forEach(k=>{
        if(k==='is_active'){ obj[k] = F(k).checked ? 1 : 0; return; }
        const v = F(k).value;
        obj[k] = ['discount_value','max_discount'].includes(k)
          ? (v===''?null:Number(v))
          : (v?.trim?.() ?? v);
      });
      obj.id = obj.id? Number(obj.id) : null;

      if(!obj.code){ alert('Please enter CODE.'); throw 'no'; }
      if(!obj.discount_type){ alert('Please select DISCOUNT TYPE.'); throw 'no'; }
      if(obj.discount_value===null){ alert('Please enter DISCOUNT VALUE.'); throw 'no'; }
      return obj;
    }

  
    async function save(){
      try{
        const obj=collect();
        const res=await fetch(`{{ route('admin.promotions.save') }}`,{
          method:'POST',
          headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
          body:JSON.stringify(obj)
        });
        const j=await res.json();
        if(!j.ok) throw new Error(j.message || 'Save failed');
        location.reload();
      }catch(e){ if(e!=='no') alert(e.message||e); }
    }
    async function remove(id){
      if(!confirm('Delete this promotion?')) return;
      const res = await fetch(`{{ url('/admin/promotions') }}/${id}`,{
        method:'DELETE', headers:{'X-CSRF-TOKEN':csrf}
      });
      const j=await res.json();
      if(j.ok) location.reload();
    }


    function updatePreview(){
      const base=100000,
            dt=F('discount_type').value,
            val=Number(F('discount_value').value||0),
            max=Number(F('max_discount').value||0)||null;
      let off = dt==='PERCENT' ? base*(val/100) : val;
      if(dt==='PERCENT' && max) off=Math.min(off,max);
      off=Math.max(0,Math.round(off));
      const final=Math.max(0,base-off);
      document.getElementById('preview').textContent=`Discount = ฿${off.toLocaleString()} → Pay ฿${final.toLocaleString()}`;
    }
    ['discount_type','discount_value','max_discount'].forEach(id=>{
      F(id).addEventListener('input',updatePreview);
      F(id).addEventListener('change',updatePreview);
    });


    document.getElementById('btnNew')?.addEventListener('click', openNew);
    document.getElementById('btnSave')?.addEventListener('click', e=>{ e.preventDefault(); save(); });

    document.querySelector('#tbl tbody').addEventListener('click', e=>{
      const tr=e.target.closest('tr'); if(!tr) return;
      const id=Number(tr.dataset.id);
      if(e.target.closest('.btn-edit')) openEdit(id);
      else if(e.target.closest('.btn-del')) remove(id);
    });

    document.getElementById('chkAll')?.addEventListener('change', (ev)=>{
      document.querySelectorAll('.rowChk').forEach(c=>c.checked = ev.target.checked);
    });

    
    const selectedIds = ()=> [...document.querySelectorAll('#tbl tbody tr')]
      .filter(tr=>tr.querySelector('.rowChk').checked)
      .map(tr=>Number(tr.dataset.id));

    document.getElementById('bulkActivate')?.addEventListener('click', ()=>{
      const ids=selectedIds(); if(!ids.length) return alert('Select rows.');
      promos = promos.map(p=> ids.includes(p.id)? {...p,status:'ACTIVE'} : p);
      draw();
    });
    document.getElementById('bulkDeactivate')?.addEventListener('click', ()=>{
      const ids=selectedIds(); if(!ids.length) return alert('Select rows.');
      promos = promos.map(p=> ids.includes(p.id)? {...p,status:'INACTIVE'} : p);
      draw();
    });
    document.getElementById('bulkDelete')?.addEventListener('click', ()=>{
      const ids=selectedIds(); if(!ids.length) return alert('Select rows.');
      if(!confirm(`Delete ${ids.length} item(s)?`)) return;
      (async()=>{ for(const id of ids){ await remove(id); } })();
    });

    // Filters
    function applyFilter(){ draw(); }
    [$fQ,$fStatus,$fFrom,$fTo].forEach(el=> el?.addEventListener(
      el.tagName==='INPUT'?'input':'change', applyFilter));

    document.getElementById('btnReset')?.addEventListener('click', ()=>{
      $fQ.value=''; $fStatus.value=''; $fFrom.value=''; $fTo.value=''; draw();
    });

    // Export CSV 
    document.getElementById('btnExport')?.addEventListener('click', ()=>{
      const visible=[...document.querySelectorAll('#tbl tbody tr')]
        .filter(tr=>tr.offsetParent!==null);
      const header=['ID','Code','Description','Discount','Max','Start','End','Status','Active'];
      const lines=[header.join(',')];
      visible.forEach(tr=>{
        const p=promos.find(x=>x.id===Number(tr.dataset.id)); if(!p) return;
        const dis=p.discount_type==='PERCENT' ? `${p.discount_value}%` : `${p.discount_value}`;
        const row=[p.id,p.code||'',(p.description||'').replace(/\n/g,' '),dis,(p.max_discount||0),
                   p.start_date||'',p.end_date||'',computeStatus(p),(p.is_active?1:0)];
        lines.push(row.map(v=>`"${String(v).replace(/"/g,'""')}"`).join(','));
      });
      const blob=new Blob([lines.join('\n')],{type:'text/csv;charset=utf-8;'});
      const url=URL.createObjectURL(blob);
      const a=document.createElement('a'); a.href=url; a.download='promotions.csv'; a.click();
      URL.revokeObjectURL(url);
    });

    
    draw();
  </script>
</body>
</html>
