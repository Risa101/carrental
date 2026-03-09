<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin — SuperCar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="{{ asset('css/admin-dashboard.css') }}" rel="stylesheet">
</head>
<body>


  @include('layouts.navbar')

<div class="container-xxl py-3 admin-shell">

  @include('layouts.sidebar')


  <main class="content">
    @if (session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <div>
        <div class="small text-uppercase text-secondary fw-semibold">Overview</div>
        <h1 class="h4 m-0 fw-bold text-gold">Dashboard</h1>
      </div>
      <div class="d-flex align-items-center gap-2">
        <select id="yearSelect" class="form-select form-select-sm control" style="height:36px; width:120px"></select>
        <button id="btnRefresh" class="btn btn-sm btn-outline-light">
          <i class="bi bi-arrow-clockwise me-1"></i> Refresh
        </button>
      </div>
    </div>

  
    <div class="row g-3 mt-2">
      <div class="col-12 col-md-4">
        <div class="kpi">
          <div class="label">Monthly Revenue</div>
          <div class="d-flex align-items-end justify-content-between">
            <div>
              <div class="value" id="kpiRevenue">฿0</div>
              <div class="small"><span id="kpiRevenueDelta" class="delta-up">+0%</span> vs last month</div>
            </div>
            <div class="text-end small muted" id="kpiRevenueMonth"></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="kpi">
          <div class="label">Ongoing Bookings</div>
          <div class="d-flex align-items-end justify-content-between">
            <div>
              <div class="value" id="kpiOngoing">0</div>
              <div class="small">Status: <span class="badge bg-warning text-dark">APPOVED</span></div>
            </div>
            <div class="text-end small muted" id="kpiOngoingMonth"></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="kpi">
          <div class="label">Utilization (This month)</div>
          <div class="d-flex align-items-end justify-content-between">
            <div>
              <div class="value" id="kpiUtil">0%</div>
              <div class="small">Booked days / Available days</div>
            </div>
            <div class="text-end small muted" id="kpiUtilMonth"></div>
          </div>
        </div>
      </div>
    </div>

  
    <div class="row g-3 mt-1">
      <div class="col-lg-6">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="m-0">Revenue by Month</h5>
            <span class="small muted" id="revSubtitle"></span>
          </div>
          <canvas id="chartRevenue" height="140"></canvas>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="m-0">Bookings by Status</h5>
            <span class="small muted" id="bookSubtitle"></span>
          </div>
          <canvas id="chartBookingStatus" height="140"></canvas>
        </div>
      </div>
    </div>

   
    <div class="panel p-3 mt-4">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="m-0">Review Management</h5>
        <span class="small text-secondary">Manage customer reviews</span>
      </div>

      <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
          <thead class="table-header">
            <tr>
              <th style="width:5%">#</th>
              <th style="width:15%">User</th>
              
              <th style="width:9rem;">Rating</th>
              <th style="width:20%">Title</th>
              <th>Comment</th>
              <th style="width:7rem;" class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse(DB::table('reviews')
                ->leftJoin('users','reviews.user_id','=','users.id')
                ->select('reviews.*','users.name as user_name')
                ->orderByDesc('reviews.created_at')->limit(10)->get() as $r)
            <tr>
              <td>{{ $r->id }}</td>
              <td>{{ $r->user_name ?? '—' }}</td>

             
              <td style="min-width:120px;">
                @for($i=1; $i<=5; $i++)
                  <i class="bi {{ $i <= $r->rating ? 'bi-star-fill text-warning' : 'bi-star text-secondary' }}"></i>
                @endfor
              </td>

              <td class="fw-semibold">{{ $r->title }}</td>
              <td>{{ \Illuminate\Support\Str::limit($r->comment, 80) }}</td>
              <td class="text-end">
                <form action="{{ route('admin.reviews.delete', $r->id) }}" method="POST"
                      onsubmit="return confirm('Delete this review?')" class="d-inline">
                  @csrf @method('DELETE')
                  <button class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
            @empty
              <tr><td colspan="6" class="text-center text-secondary py-3">No reviews found</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  const fmt = (n)=> '฿'+ Number(n||0).toLocaleString('en-US');
  const monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

  const $yearSelect = document.getElementById('yearSelect');
  const $btnRefresh = document.getElementById('btnRefresh');
  const $kpiRevenue = document.getElementById('kpiRevenue');
  const $kpiRevenueDelta = document.getElementById('kpiRevenueDelta');
  const $kpiRevenueMonth = document.getElementById('kpiRevenueMonth');
  const $kpiOngoing = document.getElementById('kpiOngoing');
  const $kpiOngoingMonth = document.getElementById('kpiOngoingMonth');
  const $kpiUtil = document.getElementById('kpiUtil');
  const $kpiUtilMonth = document.getElementById('kpiUtilMonth');

  let chRevenue, chStatus;

  (function initYear(){
    const y = new Date().getFullYear();
    [y, y-1, y-2].forEach(yy=>{
      const opt = document.createElement('option');
      opt.value = yy; opt.textContent = yy;
      $yearSelect.appendChild(opt);
    });
    $yearSelect.value = String(y);
  })();

  async function fetchDash(){
    const y = $yearSelect.value;
    const url = `{{ route('admin.dashboard.data') }}?year=${encodeURIComponent(y)}`;
    const rsp = await fetch(url, { headers: { 'X-Requested-With':'XMLHttpRequest' }});
    if(!rsp.ok){ console.error('dashboard data fetch failed', rsp.status); return null; }
    return await rsp.json();
  }

  function renderCards(data){
    const now = new Date();
    const m = now.getMonth();
    const revArr = data.cards.revenueMonthly || Array(12).fill(0);
    const onArr  = data.cards.ongoingMonthly || Array(12).fill(0);
    const utArr  = data.cards.utilPctMonthly || Array(12).fill(0);

    const thisRev = revArr[m] || 0;
    const prevRev = revArr[Math.max(0, m-1)] || 0;
    const delta = prevRev ? Math.round((thisRev - prevRev) * 100 / prevRev) : 0;

    $kpiRevenue.textContent = fmt(thisRev);
    $kpiRevenueDelta.textContent = (delta>=0? '+' : '') + delta + '%';
    $kpiRevenueDelta.classList.toggle('delta-up', delta>=0);
    $kpiRevenueDelta.classList.toggle('delta-down', delta<0);
    $kpiRevenueMonth.textContent = `Approved · ${monthNames[m]} ${data.year}`;

    $kpiOngoing.textContent = onArr[m] || 0;
    $kpiOngoingMonth.textContent = `${monthNames[m]} ${data.year}`;

    const utilNow = utArr[m] || 0;
    $kpiUtil.textContent = utilNow.toFixed(1) + '%';
    $kpiUtilMonth.textContent = `${monthNames[m]} ${data.year}`;
  }

  function renderCharts(data){
    const revArr = data.charts.revenueMonthly || Array(12).fill(0);
    const stsOrder = ['APPROVED','DEPOSIT_PAID','CANCELLED','REJECTED'];
    const stsCounts = stsOrder.map(s => data.charts.statusCounts?.[s] ?? 0);
    const stsColors = ['#22c55e','#3b82f6','#757575','#ef4444'];

    chRevenue?.destroy();
    chRevenue = new Chart(document.getElementById('chartRevenue'), {
      type: 'line',
      data: { labels: monthNames, datasets: [{ label:'Revenue (Approved)', data: revArr, tension:.35, fill:true }] },
      options: { plugins:{ legend:{ display:false }}, scales:{ y:{ ticks:{ callback:v=>'฿'+v.toLocaleString() }}}}
    });

    chStatus?.destroy();
    chStatus = new Chart(document.getElementById('chartBookingStatus'), {
      type: 'doughnut',
      data: { labels: stsOrder, datasets: [{ data: stsCounts, backgroundColor: stsColors }] },
      options: { plugins:{ legend:{ position:'bottom' }}, cutout: '60%' }
    });

    document.getElementById('revSubtitle').textContent  = `Approved · ${data.year}`;
    document.getElementById('bookSubtitle').textContent = `All statuses · ${data.year}`;
  }

  async function refresh(){
    const data = await fetchDash(); if(!data) return;
    renderCards(data);
    renderCharts(data);
  }

  $yearSelect.addEventListener('change', refresh);
  $btnRefresh.addEventListener('click', refresh);
  refresh();
</script>

</body>
</html>
