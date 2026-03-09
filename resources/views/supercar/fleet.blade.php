<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SuperCar — Fleet</title>


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/fleet.css') }}">
</head>
<body>

@includeIf('layouts.navbar')

@php
  // ---------- Prepare selected ----------
  $sel = (array)($selected ?? []);
  $imgHero = $sel['image_cover'] ?? 'img/placeholder.jpg';

  // ---------- Specs (map field -> label) ----------
  $specs = [
    ['icon'=>'speedometer2','label'=>'Horsepower','val'=>$sel['horsepower'] ?? null,'unit'=>' hp'],
    ['icon'=>'rocket','label'=>'Top speed','val'=>$sel['top_speed'] ?? null,'unit'=>' km/h'],
    ['icon'=>'stopwatch','label'=>'0–100','val'=>$sel['acceleration'] ?? null,'unit'=>''],
    ['icon'=>'ev-front','label'=>'Fuel','val'=>$sel['fuel_type'] ?? null,'unit'=>''],
    ['icon'=>'gear','label'=>'Transmission','val'=>$sel['transmission'] ?? null,'unit'=>''],
  ];
  foreach ($specs as &$sp) { $sp['val'] = $sp['val'] ? ($sp['val'].($sp['unit'] ?? '')) : '—'; } unset($sp);

  // ---------- Brand peers (fallback ถ้า controller ไม่ส่งมา) ----------
  if (!isset($brandPeers)) {
    $brandPeers = collect($cars ?? [])->where('brand', $sel['brand'] ?? '')
      ->where('id', '!=', $sel['id'] ?? 0)->take(6)
      ->map(fn($c)=>[
        'id'=>$c->id,'slug'=>$c->slug,'name'=>$c->name,'brand'=>$c->brand,
        'image_cover'=>$c->image_cover,'price_per_day'=>$c->price_per_day
      ])->values();
  }

  // ---------- Gallery ----------
  $gallery = $sel['gallery'] ?? [];
  if (empty($gallery)) $gallery = [$imgHero];
@endphp


<section class="hero">
  <div class="container-xxl">
    <div class="crumb small mb-1">
      <a href="{{ route('home') }}">Home</a><span class="sep">/</span>
      <a href="{{ route('fleet') }}">Fleet</a><span class="sep">/</span>
      <span class="text-muted">{{ $sel['brand'] ?? '' }}</span>
    </div>

    <div class="d-flex align-items-center gap-3 flex-wrap">
      <h1 class="title h2 m-0">{{ $sel['name'] ?? '' }}</h1>
      @php
        $st = strtolower($sel['availability_status'] ?? 'available');
        $stText = $sel['availability_status'] ?? 'Available';
      @endphp
      <span class="status {{ $st==='available'?'available':($st==='reserved'?'reserved':'maint') }}">
        {{ $stText }}
      </span>

      <button class="btn btn-ghost btn-sm ms-auto" id="addCurrentToCompare">
        <i class="bi bi-columns-gap me-1"></i> Add to Compare
      </button>
    </div>

    <div class="mt-2 d-flex align-items-center gap-2 flex-wrap">
      <span class="badge-price">฿{{ number_format((int)($sel['price_per_day'] ?? 0), 0) }}/day</span>
      @if(!is_null($sel['deposit'] ?? null))
        <span class="chip">Deposit ฿{{ number_format((int)$sel['deposit'], 0) }}</span>
      @endif
      <span class="chip"><i class="bi bi-shield-check me-1"></i>Full insurance</span>
      <span class="chip"><i class="bi bi-x-circle me-1"></i>Free cancellation*</span>
    </div>

    <div class="small text-muted mt-1">{{ $sel['tags'] ?? '' }}</div>
  </div>
</section>

<section class="py-4">
  <div class="container-xxl">
    <div class="row g-4">

      <div class="col-lg-8">

   
        <div class="gallery">
          <div id="carCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
              @foreach($gallery as $i => $img)
                <div class="carousel-item {{ $i===0?'active':'' }}">
                  <img src="{{ asset($img) }}" class="d-block" alt="photo {{ $i+1 }}">
                </div>
              @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Prev</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>

          <div class="thumbs">
            @foreach($gallery as $i => $img)
              <div class="thumb {{ $i===0?'active':'' }}" data-index="{{ $i }}">
                <img src="{{ asset($img) }}" alt="thumb {{ $i+1 }}">
              </div>
            @endforeach
          </div>
        </div>

    
        <div class="specs mt-3">
          <div class="row g-2 row-cols-1 row-cols-sm-2">
            @foreach($specs as $s)
              <div class="col">
                <div class="spec">
                  <i class="bi bi-{{ $s['icon'] }}"></i>
                  <span class="label">{{ $s['label'] }}</span>
                  <span class="val">{{ $s['val'] }}</span>
                </div>
              </div>
            @endforeach
          </div>
        </div>


        @if(($brandPeers instanceof \Illuminate\Support\Collection ? $brandPeers->count() : count($brandPeers ?? [])) > 0)
          <div class="mt-4">
            <h5 class="mb-2">More from {{ $sel['brand'] ?? '' }}</h5>
            <div class="row g-3">
              @foreach($brandPeers as $p)
                @php $p = (array)$p; @endphp
                <div class="col-12 col-md-6">
                  <div class="peer-card d-flex align-items-center gap-3">
                    <img src="{{ asset($p['image_cover'] ?? 'img/placeholder.jpg') }}"
                         class="rounded" style="width:92px;height:68px;object-fit:cover" alt="{{ $p['name'] }}">
                    <div class="flex-grow-1">
                      <div class="fw-semibold">
                        <a class="text-white" href="{{ route('fleet') }}?car={{ $p['slug'] }}">{{ $p['name'] }}</a>
                      </div>
                      <div class="small text-muted">฿{{ number_format((int)($p['price_per_day'] ?? 0),0) }}/day</div>
                      <div class="d-flex gap-2 mt-1">
                        <a href="{{ route('fleet') }}?car={{ $p['slug'] }}" class="cmp-badge">View</a>
                        <button class="cmp-add-btn" data-slug="{{ $p['slug'] }}"><i class="bi bi-plus-lg me-1"></i>Add</button>
                      </div>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif

      </div>


      <div class="col-lg-4">
        <div class="booking">
          <h5 class="mb-2">Reserve this car</h5>

          <div class="row g-2">
            <div class="col-12">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                <input id="cityInput" class="control w-100" value="{{ request('city','Bangkok') }}" placeholder="City">
              </div>
            </div>
            <div class="col-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                <input id="pickupInput" class="control w-100" type="date" value="{{ request('pickup', now()->toDateString()) }}">
              </div>
            </div>
            <div class="col-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-calendar2-check"></i></span>
                <input id="returnInput" class="control w-100" type="date" value="{{ request('return', now()->addDays(2)->toDateString()) }}">
              </div>
            </div>
            <div class="col-12">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-ticket-perforated"></i></span>
                <input id="promo" class="control w-100" value="{{ request('promo') }}" placeholder="Promo code">
              </div>
            </div>
          </div>

          {{-- Pricing summary --}}
          <div class="mt-3">
            <div class="price-line">
              <span class="k">Daily rate</span>
              <span id="dayPrice">฿{{ number_format((int)($sel['price_per_day'] ?? 0), 0) }}</span>
            </div>
            <div class="price-line"><span class="k">Days</span><span id="daysCount">—</span></div>
            @if(!is_null($sel['deposit'] ?? null))
              <div class="price-line">
                <span class="k">Deposit</span>
                <span>฿{{ number_format((int)($sel['deposit'] ?? 0), 0) }}</span>
              </div>
            @endif
            <div class="total d-flex justify-content-between">
              <span>Total (estimate)</span>
              <span id="grandTotal">฿0</span>
            </div>
            <small class="text-muted d-block mt-1">* ราคาโดยประมาณ ไม่รวมค่าส่งรถ/ทางด่วน และส่วนลดจากโค้ด</small>
          </div>

          <button id="reserveBtn" class="btn btn-primary w-100 mt-3">
            <i class="bi bi-calendar-check me-1"></i> Reserve Now
          </button>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- COMPARE FLOATING BAR --}}
<div class="compare-bar d-none" id="compareBar">
  <div class="d-flex align-items-center gap-2 flex-wrap">
    <span class="cmp-pill"><i class="bi bi-columns-gap me-1"></i> Compare</span>
    <div class="d-flex align-items-center gap-2" id="cmpSlots"></div>
    <button class="btn btn-ghost btn-sm ms-1" id="cmpClear"><i class="bi bi-x-circle me-1"></i>Clear</button>
    <button class="btn btn-compare btn-sm ms-auto" id="cmpOpen" disabled data-bs-toggle="modal" data-bs-target="#compareModal">
      Open Comparison
    </button>
  </div>
</div>

{{-- COMPARE MODAL --}}
<div class="modal fade" id="compareModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-columns-gap me-2"></i>Compare Cars</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
 
        <div class="row g-2 align-items-center mb-3">
          <div class="col-md-7">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
              <input id="cmpSearch" class="form-control" placeholder="Search car name / brand / fuel / transmission">
              <button class="btn btn-ghost" id="cmpAddFromSearch"><i class="bi bi-plus-lg me-1"></i>Add first result</button>
            </div>
          </div>
          <div class="col-md-5 text-end small text-muted">
            Select up to 3 cars to compare
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-compare table-striped align-middle">
            <thead>
              <tr>
                <th style="min-width:220px">Spec / Car</th>
                <th id="cmpCol0"></th>
                <th id="cmpCol1"></th>
                <th id="cmpCol2"></th>
              </tr>
            </thead>
            <tbody id="cmpTableBody"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-ghost" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // ===== Carousel <-> Thumbs =====
  const carouselEl = document.getElementById('carCarousel');
  const carousel = carouselEl ? new bootstrap.Carousel(carouselEl, { interval:false }) : null;

  document.querySelectorAll('.thumb').forEach((t)=>{
    t.addEventListener('click', ()=>{
      document.querySelectorAll('.thumb').forEach(x=>x.classList.remove('active'));
      t.classList.add('active');
      const idx = +t.getAttribute('data-index');
      if(!Number.isNaN(idx) && carousel) carousel.to(idx);
    });
  });
  carouselEl?.addEventListener('slid.bs.carousel', (e)=>{
    const idx = e.to;
    document.querySelectorAll('.thumb').forEach(x=>x.classList.remove('active'));
    document.querySelector(`.thumb[data-index="${idx}"]`)?.classList.add('active');
  });

  // ===== Pricing estimate =====
  const dayPrice = {{ (int)($sel['price_per_day'] ?? 0) }};
  const deposit  = {{ (int)($sel['deposit'] ?? 0) }};
  const pickup   = document.getElementById('pickupInput');
  const ret      = document.getElementById('returnInput');
  const daysCountEl = document.getElementById('daysCount');
  const grandEl  = document.getElementById('grandTotal');

  function parseDateUTC(yyyy_mm_dd){
    if(!yyyy_mm_dd) return null;
    const [y,m,d] = yyyy_mm_dd.split('-').map(Number);
    return new Date(Date.UTC(y,(m-1),d,0,0,0));
  }
  function fmt(n){ return '฿' + (n||0).toLocaleString('en-US'); }

  function setReturnMin(){
    if (pickup.value){
      const p = parseDateUTC(pickup.value);
      if (p){
        const next = new Date(p.getTime() + 24*60*60*1000);
        const y = next.getUTCFullYear();
        const m = String(next.getUTCMonth()+1).padStart(2,'0');
        const d = String(next.getUTCDate()).padStart(2,'0');
        ret.min = `${y}-${m}-${d}`;
      }
    }
  }

  function recompute(){
    const P = parseDateUTC(pickup.value);
    const R = parseDateUTC(ret.value);
    let days = 1;
    if (P && R){
      const ms = R.getTime() - P.getTime();
      days = Math.ceil(ms / (1000*60*60*24));
      if (days <= 0) days = 1;
    }
    daysCountEl.textContent = days + ' day' + (days>1?'s':'');
    grandEl.textContent = fmt((dayPrice * days) + (deposit || 0));
  }

  ['change','input'].forEach(ev=>{
    pickup?.addEventListener(ev, ()=>{ setReturnMin(); recompute(); });
    ret?.addEventListener(ev, recompute);
  });
  setReturnMin(); recompute();

  document.getElementById('reserveBtn')?.addEventListener('click', ()=>{
    const url = new URL("{{ route('reserve') }}", window.location.origin);
    url.searchParams.set('car_id', "{{ $sel['id'] ?? '' }}");
    const p = pickup.value, r = ret.value, c = document.getElementById('cityInput').value;
    const promo = document.getElementById('promo').value;
    if (p) url.searchParams.set('pickup', p);
    if (r) url.searchParams.set('return', r);
    if (c) url.searchParams.set('city', c);
    if (promo) url.searchParams.set('promo', promo);
    window.location.href = url.toString();
  });
</script>

@php
  // ======== Build CARS for Compare (รองรับทั้ง array/object) ========
  $carsForJs = collect($cars ?? [])->map(function ($c) {
      $get = fn($k) => is_array($c) ? ($c[$k] ?? null) : ($c->$k ?? null);
      $priceDay = (int)($get('price_day') ?? $get('price_per_day') ?? 0);
      $deposit  = $get('deposit');

      return [
          'id'        => $get('id'),
          'slug'      => (string)($get('slug') ?? ''),
          'brand'     => (string)($get('brand') ?? ''),
          'name'      => (string)($get('name') ?? ''),
          'img_cover' => $get('img_cover') ?? $get('image_cover') ?? 'img/placeholder.jpg',
          'gallery'   => $get('gallery') ?? [],
          'price_day' => $priceDay,
          'price_day_fmt' => '฿' . number_format($priceDay, 0),
          'deposit'   => $deposit,
          'deposit_fmt' => ($deposit !== null) ? '฿' . number_format((int)$deposit, 0) : '—',
          'status'    => $get('status') ?? $get('availability_status') ?? 'Available',
          'transmission' => $get('transmission'),
          'fuel'      => $get('fuel') ?? $get('fuel_type'),
          'hp'        => $get('hp') ?? $get('horsepower'),
          'accel'     => $get('accel') ?? $get('acceleration'),
          'topspeed'  => $get('topspeed') ?? $get('top_speed'),
          'tags'      => $get('tags'),
      ];
  })->values()->all();
@endphp

<script>
  // ======== Compare Feature (JS) ========
  const CARS = @json($carsForJs);             
  const bySlug = {}; CARS.forEach(c => { if (c?.slug) bySlug[c.slug] = c; });

  const compareKey = 'supercar:compare';
  const bar = document.getElementById('compareBar');
  const slotsEl = document.getElementById('cmpSlots');
  const btnOpen = document.getElementById('cmpOpen');
  const btnClear = document.getElementById('cmpClear');
  const cmpCol0 = document.getElementById('cmpCol0');
  const cmpCol1 = document.getElementById('cmpCol1');
  const cmpCol2 = document.getElementById('cmpCol2');
  const cmpTbody = document.getElementById('cmpTableBody');

  function loadCompare(){
    try{ const arr = JSON.parse(localStorage.getItem(compareKey) || '[]'); return Array.isArray(arr) ? arr.slice(0,3) : []; }
    catch(e){ return []; }
  }
  function saveCompare(arr){ localStorage.setItem(compareKey, JSON.stringify(arr.slice(0,3))); renderBar(); }
  function addToCompare(slug){
    let list = loadCompare();
    if (list.includes(slug)) return;
    if (list.length >= 3) { alert('เลือกได้สูงสุด 3 คัน'); return; }
    if (!bySlug[slug]) { alert('ไม่พบรถที่เลือก'); return; }
    list.push(slug); saveCompare(list);
  }
  function removeFromCompare(slug){ saveCompare(loadCompare().filter(s => s !== slug)); }
  function clearCompare(){ saveCompare([]); }

  function pill(car){
    return `
      <div class="cmp-slot">
        <img src="${car.img_cover}" class="cmp-thumb" alt="${car.name}">
        <div>
          <div class="small fw-semibold">${car.name}</div>
          <div class="small text-muted">${car.price_day_fmt}/day</div>
        </div>
        <i class="bi bi-x-circle text-danger ms-1 cmp-remove" title="Remove" data-slug="${car.slug}"></i>
      </div>
    `;
  }

  function renderBar(){
    const list = loadCompare();
    bar.classList.toggle('d-none', list.length === 0);
    const items = list.map(slug => bySlug[slug]).filter(Boolean);
    while(items.length < 3) items.push(null);
    slotsEl.innerHTML = items.map(c => c ? pill(c) : `<div class="cmp-slot text-muted"><i class="bi bi-plus-lg me-1"></i>Empty</div>`).join('');
    slotsEl.querySelectorAll('.cmp-remove').forEach(el=>{
      el.addEventListener('click', ()=> removeFromCompare(el.getAttribute('data-slug')));
    });
    btnOpen.disabled = loadCompare().length < 2;
  }

  document.querySelectorAll('.cmp-add-btn').forEach(btn=>{
    btn.addEventListener('click', ()=> addToCompare(btn.getAttribute('data-slug')));
  });
  document.getElementById('addCurrentToCompare')?.addEventListener('click', ()=> addToCompare("{{ $sel['slug'] ?? '' }}"));
  btnClear?.addEventListener('click', clearCompare);
  renderBar();

  function setHeaderCell(th, car){
    th.innerHTML = car ? `
      <div class="d-flex align-items-center gap-2">
        <img src="${car.img_cover}" style="width:78px;height:56px;object-fit:cover;border-radius:.5rem;border:1px solid #2e2728">
        <div>
          <div class="fw-semibold">${car.name}</div>
          <div class="small text-muted">${car.price_day_fmt}/day</div>
        </div>
        <button class="btn btn-ghost btn-sm ms-auto" data-remove="${car.slug}">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>
    ` : `<span class="text-muted">—</span>`;
  }

  function row(label, vals){
    return `
      <tr>
        <th style="min-width:220px">${label}</th>
        <td>${vals[0] ?? '—'}</td>
        <td>${vals[1] ?? '—'}</td>
        <td>${vals[2] ?? '—'}</td>
      </tr>
    `;
  }

  function buildCompareTable(){
    const list = loadCompare().map(slug => bySlug[slug]).filter(Boolean);
    while(list.length < 3) list.push(null);

    setHeaderCell(cmpCol0, list[0]); setHeaderCell(cmpCol1, list[1]); setHeaderCell(cmpCol2, list[2]);

    const vals = (getter) => list.map(c => c ? getter(c) : '—');

    cmpTbody.innerHTML = [
      row('Brand',        vals(c => c.brand || '—')),
      row('Status',       vals(c => `<span class="cmp-badge">${c.status||'—'}</span>`)),
      row('Daily Price',  vals(c => c.price_day_fmt)),
      row('Deposit',      vals(c => c.deposit_fmt)),
      row('Transmission', vals(c => c.transmission ?? '—')),
      row('Fuel',         vals(c => c.fuel ?? '—')),
      row('Horsepower',   vals(c => c.hp ?? '—')),
      row('0–100',        vals(c => c.accel ?? '—')),
      row('Top speed',    vals(c => c.topspeed ?? '—')),
      row('Tags',         vals(c => c.tags || '—')),
      row('Actions',      vals(c => c.id ? `<a href="{{ route('reserve') }}?car_id=${c.id}" class="btn btn-ghost btn-sm"><i class="bi bi-calendar-check me-1"></i>Reserve</a>` : '—')),
    ].join('');

    document.querySelectorAll('[data-remove]').forEach(btn=>{
      btn.addEventListener('click', ()=> removeFromCompare(btn.getAttribute('data-remove')));
    });
  }

  document.getElementById('cmpAddFromSearch')?.addEventListener('click', ()=>{
    const s = (document.getElementById('cmpSearch').value || '').toLowerCase().trim();
    const res = (!s ? CARS : CARS.filter(c =>
      (c.name||'').toLowerCase().includes(s) ||
      (c.brand||'').toLowerCase().includes(s) ||
      (c.fuel||'').toLowerCase().includes(s) ||
      (c.transmission||'').toLowerCase().includes(s)
    ));
    if (res.length === 0){ alert('ไม่พบรถที่ตรงกับคำค้น'); return; }
    addToCompare(res[0].slug);
  });

  document.getElementById('compareModal')?.addEventListener('show.bs.modal', buildCompareTable);
  const barObserver = new MutationObserver(()=> {
    const isOpen = document.getElementById('compareModal')?.classList.contains('show');
    if (isOpen) buildCompareTable();
  });
  barObserver.observe(document.getElementById('cmpSlots'), { childList:true, subtree:true });
</script>

</body>
</html>
