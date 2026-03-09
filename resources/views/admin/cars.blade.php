<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin — Cars Management | SuperCar</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root{
      --bg:#0b0b0c; --panel:#141214; --panel2:#171518; --stroke:#2b2629; --text:#f5f5f5;
      --good:#79e18e; --info:#6fb6ff; --warn:#f0c24f;
    }
    html,body{background:var(--bg);color:var(--text);font-family:Inter,system-ui,Segoe UI,Roboto,Arial}
    .admin-shell{display:grid;grid-template-columns:270px 1fr;gap:18px}
    .sidebar{background:linear-gradient(180deg,#151317,#100f11);border:1px solid var(--stroke);border-radius:16px;padding:16px}
    .sidebar .nav-link{color:#e8e8e8;border-radius:10px;padding:10px 12px}
    .sidebar .nav-link.active{background:#1f1d21;border:1px solid var(--stroke)}
    .panel{background:linear-gradient(180deg,var(--panel),var(--panel2));border:1px solid var(--stroke);border-radius:18px}
    .control{height:44px;background:#131114;color:#f0f0f0;border:1px solid var(--stroke);border-radius:12px;padding:8px 12px}
    .table{--bs-table-bg:transparent;--bs-table-striped-bg:#19171a}
    .table td,.table th{border-color:var(--stroke)}
    .car-thumb{width:96px;height:60px;object-fit:cover;border-radius:10px;border:1px solid var(--stroke);background:#0e0d10}
    .status-badge{display:inline-flex;gap:6px;align-items:center;padding:4px 10px;border:1px solid var(--stroke);border-radius:999px;font-weight:600;font-size:.8rem}
    .st-available{background:#102314}.st-available .dot{background:var(--good)}
    .st-reserved{background:#172133}.st-reserved .dot{background:var(--info)}
    .st-maint{background:#2a2015}.st-maint .dot{background:var(--warn)}
    .dot{width:8px;height:8px;border-radius:999px;display:inline-block}
    .modal-content{background:#171518;border:1px solid var(--stroke);border-radius:18px}
    .modal .form-control,.modal .form-select,.modal .input-group-text{background:#121013;border-color:#2b2629;color:#eee;border-radius:12px}
  </style>
</head>
<body>

  @include('layouts.navbar')

  <div class="container-xxl py-3 admin-shell">
    @include('layouts.sidebar')
    

    <main class="content">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
          <div class="small text-uppercase text-secondary">INVENTORY</div>
          <h1 class="h4 m-0">All Cars</h1>
        </div>
        <div class="d-flex gap-2">
          <form method="GET" action="{{ route('admin.cars') }}" class="d-flex gap-2">
            <input name="q" value="{{ $q ?? '' }}" class="control" placeholder="Brand/Model/Slug" style="width:260px">
            <select name="status" class="form-select control" style="width:160px">
              @php $stSel = $st ?? ''; @endphp
              <option value="">All</option>
              <option value="Available"   {{ $stSel==='Available'?'selected':'' }}>Available</option>
              <option value="Reserved"    {{ $stSel==='Reserved'?'selected':'' }}>Reserved</option>
              <option value="Maintenance" {{ $stSel==='Maintenance'?'selected':'' }}>Maintenance</option>
            </select>
            <button class="btn btn-outline-light"><i class="bi bi-search"></i></button>
          </form>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#carModal"><i class="bi bi-plus-circle me-1"></i> New Car</button>
        </div>
      </div>

      @if(session('ok'))
        <div class="alert alert-success mt-3 mb-0 py-2 px-3">{{ session('ok') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger mt-2 mb-0 py-2 px-3">{{ session('error') }}</div>
      @endif

      <div class="panel p-3 mt-3">
        <div class="table-responsive">
          <table class="table table-dark table-striped align-middle">
            <thead>
              <tr>
                <th>ID</th>
                <th>Cover</th>
                <th>Brand / Name</th>
                <th>฿/day</th>
                <th>hp</th>
                <th>Top</th>
                <th>0–100</th>
                <th>Fuel</th>
                <th>Gear</th>
                <th>Deposit</th>
                <th>Status</th>
                <th class="text-end" style="width:160px">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse(($cars ?? []) as $c)
                @php
                  $img = $c->image_cover ? '/'.ltrim($c->image_cover,'/') : '/img/no-image.png';
                  $stClass = $c->availability_status==='Available' ? 'st-available' : ($c->availability_status==='Reserved' ? 'st-reserved' : 'st-maint');
                @endphp
                <tr>
                  <td>{{ $c->id }}</td>
                  <td><img src="{{ $img }}" class="car-thumb" alt="{{ $c->brand }} {{ $c->name }}" onerror="this.src='/img/no-image.png'"></td>
                  <td>
                    <div class="fw-semibold">{{ $c->brand }}</div>
                    <div class="small text-secondary">{{ $c->name }}</div>
                    @if($c->tags)<div class="small text-secondary">{{ $c->tags }}</div>@endif
                  </td>
                  <td>฿{{ number_format($c->price_per_day ?? 0) }}</td>
                  <td>{{ $c->horsepower ?? '-' }}</td>
                  <td>{{ $c->top_speed ?? '-' }}</td>
                  <td>{{ $c->acceleration ?? '-' }}</td>
                  <td>{{ $c->fuel_type ?? '-' }}</td>
                  <td>{{ $c->transmission ?? '-' }}</td>
                  <td>{{ $c->deposit ? '฿'.number_format($c->deposit) : '-' }}</td>
                  <td><span class="status-badge {{ $stClass }}"><span class="dot"></span>{{ $c->availability_status }}</span></td>
                  <td class="text-end">
                    <div class="btn-group">
                      <button class="btn btn-sm btn-outline-light"
                              type="button"
                              data-bs-toggle="modal"
                              data-bs-target="#carModal"
                              data-car='@json($c)'>
                        <i class="bi bi-pencil"></i>
                      </button>
                     
                      <form method="POST" action="{{ route('admin.cars.delete', $c->id) }}" onsubmit="return confirm('Delete this car?')" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="12" class="text-center text-secondary py-4">No cars</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <div class="modal fade" id="carModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <form method="POST" action="{{ route('admin.cars.save') }}" class="modal-content" id="carForm">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="carModalTitle">New Car</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id" id="id">

          <div class="row g-2">
            <div class="col-md-3">
              <label class="form-label small">Slug</label>
              <input name="slug" id="slug" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label small">Brand</label>
              <input name="brand" id="brand" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small">Name</label>
              <input name="name" id="name" class="form-control" required>
            </div>

            <div class="col-md-4">
              <label class="form-label small">Price / Day (฿)</label>
              <input name="price_per_day" id="price_per_day" type="number" min="0" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small">Deposit (฿)</label>
              <input name="deposit" id="deposit" type="number" min="0" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label small">Horsepower (hp)</label>
              <input name="horsepower" id="horsepower" type="number" class="form-control">
            </div>

            <div class="col-md-4">
              <label class="form-label small">Top Speed (km/h)</label>
              <input name="top_speed" id="top_speed" type="number" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label small">Acceleration</label>
              <input name="acceleration" id="acceleration" class="form-control" placeholder="2.9s 0–100 km/h">
            </div>
            <div class="col-md-4">
              <label class="form-label small">Fuel Type</label>
              <input name="fuel_type" id="fuel_type" class="form-control" placeholder="Petrol / Hybrid">
            </div>

            <div class="col-md-4">
              <label class="form-label small">Transmission</label>
              <input name="transmission" id="transmission" class="form-control" placeholder="Auto / DCT">
            </div>
            <div class="col-md-8">
              <label class="form-label small">Image Cover</label>
              <input name="image_cover" id="image_cover" class="form-control" placeholder="img/car.jpg">
            </div>

            <div class="col-12">
              <label class="form-label small">Tags</label>
              <input name="tags" id="tags" class="form-control" placeholder="2 seats · Auto · Hybrid">
            </div>

            <div class="col-md-6">
              <label class="form-label small">Status</label>
              <select name="availability_status" id="availability_status" class="form-select">
                <option value="Available">Available</option>
                <option value="Reserved">Reserved</option>
                <option value="Maintenance">Maintenance</option>
              </select>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-warning">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // helper อ้าง element แบบปลอดภัย
    const $ = (id) => document.getElementById(id);

    const carModal = document.getElementById('carModal');
    carModal.addEventListener('show.bs.modal', (evt) => {
      const btn   = evt.relatedTarget;
      const json  = btn?.getAttribute('data-car');
      const title = document.getElementById('carModalTitle');
      const form  = document.getElementById('carForm');

      // เคลียร์ฟอร์มก่อนทุกครั้ง
      form.reset();
      $('id').value = '';

      if (json) {
        const c = JSON.parse(json);
        title.textContent = 'Edit Car';

        $('id').value              = c.id ?? '';
        $('slug').value            = c.slug ?? '';
        $('brand').value           = c.brand ?? '';
        $('name').value            = c.name ?? '';   
        $('price_per_day').value   = c.price_per_day ?? '';
        $('deposit').value         = c.deposit ?? '';
        $('horsepower').value      = c.horsepower ?? '';
        $('top_speed').value       = c.top_speed ?? '';
        $('acceleration').value    = c.acceleration ?? '';
        $('fuel_type').value       = c.fuel_type ?? '';
        $('transmission').value    = c.transmission ?? '';
        $('image_cover').value     = c.image_cover ?? '';
        $('tags').value            = c.tags ?? '';
        $('availability_status').value = c.availability_status ?? 'Available';
      } else {
        title.textContent = 'New Car';
        $('availability_status').value = 'Available';
      }
    });
  </script>
</body>
</html>
