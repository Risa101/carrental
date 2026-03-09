<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin — Reports & Analytics</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <link href="{{ asset('css/admin-reports.css') }}" rel="stylesheet">
</head>
<body>

  @include('layouts.navbar')

<div class="container-xxl py-3 admin-shell">

    @include('layouts.sidebar')

  <main class="content">
   
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <div>
        <div class="small text-uppercase muted">Analytics</div>
        <h1 class="h4 m-0">Reports & Statistics</h1>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <select id="year" class="form-select control" style="width:140px"></select>
        <select id="brand" class="form-select control" style="width:180px">
          <option value="">All brands</option>
          <option>Ferrari</option>
          <option>Lamborghini</option>
          <option>Porsche</option>
          <option>Rolls-Royce</option>
          <option>Mercedes</option>
          <option>Maserati</option>
        </select>
        <button id="btnExportAll" class="btn btn-sm btn-outline-light"><i class="bi bi-download me-1"></i> Export all CSV</button>
      </div>
    </div>

    
    <div class="row g-3 mt-1">
      <div class="col-md-4">
        <div class="panel p-3 kpi">
          <div class="small text-uppercase muted">Total revenue (YTD)</div>
          <div class="h3 fw-bold" id="kpiRevenue">฿0</div>
          <div class="small text-secondary" id="kpiRevenueNote">—</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="panel p-3 kpi">
          <div class="small text-uppercase muted">Active bookings</div>
          <div class="h3 fw-bold" id="kpiActive">0</div>
          <div class="small text-secondary"> APPROVED</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="panel p-3 kpi">
          <div class="small text-uppercase muted">Top car this year</div>
          <div class="h4 fw-semibold" id="kpiTopCar">—</div>
          <div class="small text-secondary" id="kpiTopCarNote">—</div>
        </div>
      </div>
    </div>

    
    <div class="row g-3 mt-1">
      <div class="col-lg-7">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div class="fw-semibold">Year Revenue</div>
            <button id="btnExportRevenue" class="btn btn-sm btn-outline-secondary">Export CSV</button>
          </div>
          <canvas id="chRevenue" height="160"></canvas>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div class="fw-semibold">Bookings Status</div>
            <button id="btnExportStatus" class="btn btn-sm btn-outline-secondary">Export CSV</button>
          </div>
          <canvas id="chStatus" height="160"></canvas>
        </div>
      </div>
    </div>

  
    <div class="row g-3 mt-1">
      <div class="col-lg-7">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div class="fw-semibold">Top Rented Cars</div>
            <button id="btnExportTopCars" class="btn btn-sm btn-outline-secondary">Export CSV</button>
          </div>
          <div class="table-responsive mt-2">
            <table class="table table-dark table-striped align-middle" id="tblTopCars">
              <thead><tr><th>#</th><th>Car</th><th>Brand</th><th>Days Rented</th><th>Bookings</th><th>Revenue</th></tr></thead>
              <tbody></tbody>
            </table>
          </div>
          <canvas id="chTopCars" height="120"></canvas>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div class="fw-semibold">Loyal Customers</div>
            <button id="btnExportLoyal" class="btn btn-sm btn-outline-secondary">Export CSV</button>
          </div>
          <div class="table-responsive mt-2">
            <table class="table table-dark table-striped align-middle" id="tblLoyal">
              <thead><tr><th>#</th><th>Customer</th><th>Bookings</th><th>Total Spend</th><th>Last Booking</th></tr></thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const fmt = n => '฿' + Number(n||0).toLocaleString('en-US');


  const $year  = document.getElementById('year');
  const $brand = document.getElementById('brand');

  function initYear(){
    const years = [new Date().getFullYear(), new Date().getFullYear()-1, new Date().getFullYear()-2];
    years.forEach(y=>{
      const o = document.createElement('option');
      o.value = y; o.textContent = y;
      $year.appendChild(o);
    });
    $year.value = years[0];
  }

  async function fetchData(){
    const y = Number($year.value);
    const b = $brand.value || '';
    const url = `{{ route('admin.reports.data') }}?year=${y}${b ? `&brand=${encodeURIComponent(b)}` : ''}`;

    const rsp = await fetch(url, {headers:{'X-Requested-With':'XMLHttpRequest'}});
    if(!rsp.ok){ console.error('Fetch fail', rsp.status); return null; }
    return await rsp.json();
  }

  let chRevenue, chStatus, chTopCars;

  function renderKPIs(k){
    document.getElementById('kpiRevenue').textContent = fmt(k.revenue || 0);
    document.getElementById('kpiRevenueNote').textContent = 'Approved only';
    document.getElementById('kpiActive').textContent = k.active || 0;

    if(k.topCar){
      document.getElementById('kpiTopCar').textContent = k.topCar.car;
      document.getElementById('kpiTopCarNote').textContent =
        `${k.topCar.bookings} bookings · ${k.topCar.days} days · ${fmt(k.topCar.revenue)}`;
    }else{
      document.getElementById('kpiTopCar').textContent = '—';
      document.getElementById('kpiTopCarNote').textContent = '—';
    }
  }

  function renderRevenue(monthly){
    chRevenue?.destroy();
    chRevenue = new Chart(document.getElementById('chRevenue'), {
      type:'line',
      data:{ labels:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
             datasets:[{label:'Revenue', data: monthly || [], tension:.35, fill:true}] },
      options:{ plugins:{legend:{display:false}},
                scales:{y:{ticks:{callback:v=>'฿'+v.toLocaleString()}}} }
    });
  }

 function renderStatus(statusCounts){
  const sts = ['APPROVED','DEPOSIT_PAID','REJECT','CANCELLED'];
  const counts = sts.map(s => statusCounts?.[s] ?? 0);

  const colors = {
    APPROVED:     '#22c55e', 
    DEPOSIT_PAID: '#3b82f6', 
    REJECT:    '#ef4444' ,
    CANCELLED:'#757575 '
  };

  chStatus?.destroy();
  chStatus = new Chart(document.getElementById('chStatus'), {
    type: 'doughnut',
    data: {
      labels: sts,
      datasets: [{
        data: counts,
        backgroundColor: sts.map(s => colors[s]),
        borderColor: '#141113',
        borderWidth: 2,
        hoverOffset: 6
      }]
    },
    options: {
      plugins: {
        legend: { position: 'bottom', labels: { color: '#ddd', boxWidth: 18 } },
        tooltip: { callbacks: { label: (ctx) => `${ctx.label}: ${ctx.formattedValue}` } }
      },
      cutout: '60%'
    }
  });
}



  function renderTopCars(list){
    const tb = document.querySelector('#tblTopCars tbody');
    tb.innerHTML = '';
    (list||[]).slice(0,10).forEach((x,i)=>{
      const tr = document.createElement('tr');
      tr.innerHTML = `<td>${i+1}</td><td>${x.car}</td><td>${x.brand}</td>
                      <td>${x.days}</td><td>${x.bookings}</td><td>${fmt(x.revenue)}</td>`;
      tb.appendChild(tr);
    });

    chTopCars?.destroy();
    const labels = (list||[]).slice(0,7).map(x=>x.car.split(' ').slice(0,2).join(' '));
    const data   = (list||[]).slice(0,7).map(x=>x.bookings);
    chTopCars = new Chart(document.getElementById('chTopCars'), {
      type:'bar', data:{labels, datasets:[{label:'Bookings', data}]},
      options:{plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}}}
    });
  }

  function renderLoyal(list){
    const tb = document.querySelector('#tblLoyal tbody');
    tb.innerHTML = '';
    (list||[]).slice(0,12).forEach((x,i)=>{
      const tr = document.createElement('tr');
      tr.innerHTML = `<td>${i+1}</td><td>${x.name}</td><td>${x.bookings}</td>
                      <td>${fmt(x.spend)}</td><td>${x.last_booking ?? '-'}</td>`;
      tb.appendChild(tr);
    });
  }

  
  function exportCSV(name, header, rows){
    const lines = [header.join(',')];
    rows.forEach(r=>lines.push(r.map(v=>`"${String(v??'').replace(/"/g,'""')}"`).join(',')));
    const blob = new Blob([lines.join('\n')], {type:'text/csv;charset=utf-8;'});
    const url = URL.createObjectURL(blob); const a=document.createElement('a');
    a.href=url; a.download=`${name}.csv`; a.click(); URL.revokeObjectURL(url);
  }

  async function bindExports(){
    const data = await fetchData(); if(!data) return;

    document.getElementById('btnExportRevenue')?.addEventListener('click', ()=>{
      const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
      const arr = (data.charts.monthly||[]).map((v,i)=>[months[i], v]);
      exportCSV('monthly-revenue', ['Month','Revenue'], arr);
    });

    document.getElementById('btnExportStatus')?.addEventListener('click', ()=>{
      const sts = ['APPROVED','DEPOSIT_PAID','CANCELLED'];
      const arr = sts.map(s=>[s, data.charts.status?.[s] ?? 0]);
      exportCSV('booking-status', ['Status','Count'], arr);
    });

    document.getElementById('btnExportTopCars')?.addEventListener('click', ()=>{
      const arr = (data.tables.topCars||[]).map((x,i)=>[i+1, x.car, x.brand, x.days, x.bookings, x.revenue]);
      exportCSV('top-cars', ['#','Car','Brand','Days','Bookings','Revenue'], arr);
    });

    document.getElementById('btnExportLoyal')?.addEventListener('click', ()=>{
      const arr = (data.tables.loyal||[]).map((x,i)=>[i+1, x.name, x.bookings, x.spend, x.last_booking ?? '']);
      exportCSV('loyal-customers', ['#','Customer','Bookings','TotalSpend','LastBooking'], arr);
    });

    document.getElementById('btnExportAll')?.addEventListener('click', ()=>{
      document.getElementById('btnExportRevenue').click();
      document.getElementById('btnExportStatus').click();
      document.getElementById('btnExportTopCars').click();
      document.getElementById('btnExportLoyal').click();
    });
  }

 
  async function refresh(){
    const res = await fetchData(); if(!res) return;
    renderKPIs(res.kpi);
    renderRevenue(res.charts.monthly);
    renderStatus(res.charts.status);
    renderTopCars(res.charts.topCars);
    renderLoyal(res.tables.loyal);
  }

  
  initYear();
  $year.addEventListener('change', refresh);
  $brand.addEventListener('change', refresh);
  refresh();
  bindExports();
</script>

</body>
</html>
