<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin — Bookings</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


  <link href="{{ asset('css/admin-bookings.css') }}" rel="stylesheet">

  <meta name="csrf-token" content="{{ csrf_token() }}" />

  <style>
    .admin-shell{display:grid;grid-template-columns:260px 1fr;gap:20px}
    .content{padding:4px}
    @media (max-width:991.98px){.admin-shell{grid-template-columns:1fr}}
    .text-gold{color:#d6b35f}
    .table-wrap{background:#121011;border:1px solid #2e2728}
    .table-header{background:#1a1516}
    .code{font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace}
  </style>
</head>
<body>


  @include('layouts.navbar')

  <div class="container-xxl py-3 admin-shell">

    @include('layouts.sidebar')

 
    <main class="content">


      @if(session('ok'))   <div class="alert alert-success shadow-sm">{{ session('ok') }}</div>@endif
      @if(session('error'))<div class="alert alert-danger shadow-sm">{{ session('error') }}</div>@endif

      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <div class="small text-uppercase text-secondary fw-semibold">Bookings</div>
          <h1 class="h4 m-0 fw-bold text-gold">All Bookings</h1>
        </div>
      </div>

  
      <div class="table-wrap rounded-3 shadow-sm border border-dark-subtle overflow-hidden">
        <table class="table table-dark table-hover align-middle bookings-table m-0">
          <thead class="table-header">
            <tr>
              <th style="width:36px">
                <input class="form-check-input" type="checkbox" id="chkAll"
                       onclick="document.querySelectorAll('.rowChk').forEach(c=>c.checked=this.checked)">
              </th>
              <th style="width:11rem;">Ref</th>
              <th style="width:15rem;">Customer</th>
              <th style="width:16rem;">Car</th>
              <th style="width:8rem;">City</th>
              <th style="width:15rem;">Pickup → Return</th>
              <th style="width:4.5rem;" class="text-center">Days</th>
              <th style="width:9rem;"  class="text-end">Total</th>
              <th style="width:8.5rem;" class="text-center">Status</th>
              <th style="width:11rem;">Created</th>
              <th style="width:7rem;"  class="text-end">Actions</th>
            </tr>
          </thead>

          <tbody>
          @forelse($rows as $row)
            @php
              $cls = [
                'PENDING'      =>'warning text-dark',
                'APPROVED'     =>'success',
                'REJECTED'     =>'danger',
                'DEPOSIT_PAID' =>'primary',
                'IN_PROGRESS'  =>'info text-dark',
                'COMPLETED'    =>'success',
                'CANCELLED'    =>'secondary',
                'CONFIRMED'    =>'success'
              ][$row->status] ?? 'secondary';
            @endphp
            <tr>
              <td><input class="rowChk form-check-input" type="checkbox" value="{{ $row->id }}"></td>

              <td class="fw-semibold code">{{ $row->ref_code }}</td>

            
              <td>
                <div class="fw-semibold text-white">{{ $row->customer_name }}</div>
                <div class="small text-secondary">{{ $row->email }}</div>
              </td>

              <td>{{ trim(($row->brand ?? '').' '.($row->car_name ?? '')) }}</td>
              <td class="text-muted">{{ $row->city }}</td>

              <td class="small text-light">
                {{ \Carbon\Carbon::parse($row->pickup_date)->format('d M Y') }} →
                {{ \Carbon\Carbon::parse($row->return_date)->format('d M Y') }}
              </td>

              <td class="text-center">{{ $row->days }}</td>
              <td class="text-end text-gold">฿{{ number_format($row->total_price,0) }}</td>

              <td class="text-center">
                <span class="badge bg-{{ $cls }} px-3 py-2 rounded-pill">{{ $row->status }}</span>
              </td>

              <td class="small text-secondary">{{ \Carbon\Carbon::parse($row->created_at)->format('d M Y H:i') }}</td>

              <td class="text-end">
                {{-- View details  --}}
                <button type="button"
                        class="btn btn-outline-light btn-sm me-1 btn-view-booking"
                        data-url="{{ route('admin.bookings.show', ['id' => $row->id]) }}"
                        title="View details">
                  <i class="bi bi-eye"></i>
                </button>

                {{-- Approve --}}
                <form action="{{ route('admin.bookings.status', $row->id) }}" method="POST" class="d-inline">
                  @csrf
                  <input type="hidden" name="status" value="APPROVED">
                  <button class="btn btn-outline-success btn-sm" title="Approve">
                    <i class="bi bi-check2"></i>
                  </button>
                </form>

                {{-- Reject --}}
                <form action="{{ route('admin.bookings.status', $row->id) }}" method="POST" class="d-inline">
                  @csrf
                  <input type="hidden" name="status" value="REJECTED">
                  <button class="btn btn-outline-danger btn-sm" title="Reject">
                    <i class="bi bi-x-lg"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="11" class="text-center text-secondary py-4">No bookings found</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>

    

     
      <form id="bulkForm" method="POST" action="{{ route('admin.bookings.bulk') }}"
            class="mt-3 d-flex gap-2 justify-content-end">
        @csrf
        <input type="hidden" name="status" id="bulkStatus">
        <div id="bulkIds"></div>
        <button type="button" class="btn btn-success btn-sm rounded-pill px-3" id="bulkApprove">
          <i class="bi bi-check2 me-1"></i>Approve Selected
        </button>
        <button type="button" class="btn btn-danger btn-sm rounded-pill px-3" id="bulkReject">
          <i class="bi bi-x-lg me-1"></i>Reject Selected
        </button>
      </form>

    </main>
  </div>

  {{-- === Modal: Booking Details === --}}
  <div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content bg-dark text-light">
        <div class="modal-header border-0">
          <h5 class="modal-title">Booking details</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div id="bm-alert" class="alert alert-danger d-none"></div>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="small text-secondary">Reference</div>
              <div id="bm-ref" class="fw-semibold code"></div>
            </div>
            <div class="col-md-6 text-md-end">
              <div class="small text-secondary">Status</div>
              <span id="bm-status" class="badge px-3 py-2 rounded-pill">-</span>
            </div>

            <div class="col-12"><hr class="border-secondary opacity-25"></div>

            <div class="col-md-6">
              <div class="small text-secondary">Customer</div>
              <div id="bm-cust" class="fw-semibold"></div>
              <div class="small text-secondary"><span id="bm-email"></span> • <span id="bm-phone"></span></div>
            </div>
            <div class="col-md-6">
              <div class="small text-secondary">Car</div>
              <div id="bm-car" class="fw-semibold"></div>
            </div>

            <div class="col-md-4">
              <div class="small text-secondary">City</div>
              <div id="bm-city">-</div>
            </div>
            <div class="col-md-4">
              <div class="small text-secondary">Pickup → Return</div>
              <div id="bm-dates">-</div>
            </div>
            <div class="col-md-2">
              <div class="small text-secondary">Days</div>
              <div id="bm-days">-</div>
            </div>
            <div class="col-md-2 text-md-end">
              <div class="small text-secondary">Total</div>
              <div id="bm-total" class="text-gold fw-bold">-</div>
            </div>

            <div class="col-12"><hr class="border-secondary opacity-25"></div>

            <div class="col-md-12">
              <div class="small text-secondary mb-2">Driver License</div>
              <div id="bm-dl-wrap">
                <div id="bm-dl-missing" class="text-secondary">No driver license uploaded.</div>
                <a id="bm-dl-link" href="#" target="_blank" class="d-none">
                  <img id="bm-dl-img" alt="driver license" class="img-fluid rounded border border-secondary">
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  {{-- JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  (function(){
    const statusClass = (st) => ({
      'PENDING':'warning text-dark',
      'APPROVED':'success',
      'REJECTED':'danger',
      'DEPOSIT_PAID':'primary',
      'IN_PROGRESS':'info text-dark',
      'COMPLETED':'success',
      'CANCELLED':'secondary',
      'CONFIRMED':'success',
    })[st] || 'secondary';

    const baht = (n) => new Intl.NumberFormat('th-TH').format(Number(n||0));
    const modalEl = document.getElementById('bookingModal');
    const bsModal  = new bootstrap.Modal(modalEl);

    async function openBooking(url){
      const alertBox = document.getElementById('bm-alert');
      alertBox.classList.add('d-none'); alertBox.textContent = '';

      // reset
      ['bm-ref','bm-cust','bm-email','bm-phone','bm-car','bm-city','bm-dates','bm-days','bm-total']
        .forEach(k => document.getElementById(k).textContent = '-');
      const badge = document.getElementById('bm-status');
      badge.className = 'badge px-3 py-2 rounded-pill'; badge.textContent='-';
      document.getElementById('bm-dl-missing').classList.remove('d-none');
      document.getElementById('bm-dl-link').classList.add('d-none');

      try{
        const res  = await fetch(url, { headers: { 'Accept': 'application/json' } });
        const text = await res.text();

        let data;
        try { data = JSON.parse(text); }
        catch { throw new Error("Response parse error: " + text.substring(0,120)); }

        if(!data.ok) throw new Error(data.message || 'Failed to load booking');

        const b = data.booking, c = data.customer, dl = data.driver_license;

        document.getElementById('bm-ref').textContent   = b.ref_code || '-';
        document.getElementById('bm-cust').textContent  = c.name || '-';
        document.getElementById('bm-email').textContent = c.email || '-';
        document.getElementById('bm-phone').textContent = c.phone || '-';
        document.getElementById('bm-car').textContent   = b.car || '-';
        document.getElementById('bm-city').textContent  = b.city || '-';
        document.getElementById('bm-dates').textContent = `${b.pickup_fmt} → ${b.return_fmt}`;
        document.getElementById('bm-days').textContent  = b.days ?? '-';
        document.getElementById('bm-total').textContent = '฿' + baht(b.total_price);

        const st = b.status || '-';
        badge.textContent = st;
        badge.className = `badge px-3 py-2 rounded-pill bg-${statusClass(st)}`;

        if(dl && dl.exists && dl.url){
          document.getElementById('bm-dl-missing').classList.add('d-none');
          document.getElementById('bm-dl-link').href = dl.url;
          document.getElementById('bm-dl-img').src   = dl.url;
          document.getElementById('bm-dl-link').classList.remove('d-none');
        }

        bsModal.show();
      }catch(err){
        alertBox.textContent = err.message || 'Failed to load booking.';
        alertBox.classList.remove('d-none');
        bsModal.show();
      }
    }

    document.querySelectorAll('.btn-view-booking').forEach(btn=>{
      const url = btn.dataset.url || '';
      btn.addEventListener('click', ()=> openBooking(url));
    });

    // Bulk actions
    const bulkForm = document.getElementById('bulkForm');
    const bulkIdsDiv = document.getElementById('bulkIds');
    function submitBulk(status){
      bulkIdsDiv.innerHTML='';
      document.querySelectorAll('.rowChk:checked').forEach(chk=>{
        const i=document.createElement('input');
        i.type='hidden'; i.name='ids[]'; i.value=chk.value;
        bulkIdsDiv.appendChild(i);
      });
      document.getElementById('bulkStatus').value=status;
      if(!bulkIdsDiv.children.length) return alert('Please select at least one booking.');
      bulkForm.submit();
    }
    document.getElementById('bulkApprove')?.addEventListener('click',()=>submitBulk('APPROVED'));
    document.getElementById('bulkReject') ?.addEventListener('click',()=>submitBulk('REJECTED'));
  })();
  </script>
</body>
</html>
