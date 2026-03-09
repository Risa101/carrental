<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>SuperCar — My Bookings</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --bg:#0a0a0a; --panel:#141113; --card:#191416; --stroke:#2e2728;
      --text:#f8f8f8; --muted:#cfcfcf; --muted2:#a19d9d;
      --gold:#d6b35f; --gold-2:#f0d98a; --red:#ff6b6b;
      --radius:1rem; --shadow:0 22px 60px rgba(0,0,0,.55);
    }
    html,body{
      background:var(--bg);
      color:var(--text);
      font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial
    }
    a{text-decoration:none}

    .navbar{
      background:rgba(15,13,13,.65);
      backdrop-filter:blur(10px);
      border-bottom:1px solid var(--stroke)
    }

    .btn-gold{
      background:var(--gold);
      color:#111;
      border:none;
      border-radius:.65rem;
      padding:.6rem 1.2rem;
      font-weight:600;
      transition:.25s;
    }
    .btn-gold:hover{
      background:var(--gold-2);
      transform:translateY(-1px);
    }

    .btn-outline-gold{
      border:1px solid var(--gold);
      color:var(--gold);
      border-radius:.65rem;
      padding:.55rem 1.2rem;
      transition:.25s;
    }
    .btn-outline-gold:hover{
      background:var(--gold);
      color:#111;
    }

    .btn-cancel{
      border:1px solid var(--red);
      color:var(--red);
      border-radius:.65rem;
      padding:.55rem 1.2rem;
      font-weight:500;
      transition:all .25s;
    }
    .btn-cancel:hover{
      background:var(--red);
      color:#111;
    }

    .section{padding-block:min(8vh,80px)}
    .title-kicker{letter-spacing:.12em;color:var(--muted2)}

    .booking-card{
      background:linear-gradient(180deg,#1a1516,#141113);
      border:1px solid var(--stroke);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      transition:opacity .4s ease-out,transform .3s;
    }
    .booking-card.removed{opacity:0;transform:scale(.97)}

    .car-img{
      width:100%;height:190px;
      object-fit:cover;
      border-radius:.8rem;
      border:1px solid var(--stroke)
    }
    @media (min-width:768px){.car-img{height:180px}}

    .status{
      background:#1f1a1b;
      border:1px solid var(--stroke);
      border-radius:999px;
      padding:.25rem .6rem;
      font-size:.85rem;
      text-transform:capitalize
    }
    .status.ok{background:#1d2a1f;border-color:#2b5a38;color:#a8e5b4}
    .status.pending{background:#2a241f;border-color:#6b5335;color:#ffd89b}
    .status.cancelled{background:#2a1f1f;border-color:#803c3c;color:#ffb3b3}

    .paid-badge{
      background:var(--gold);
      color:#111;
      border-radius:999px;
      padding:.35rem .75rem;
      font-weight:800;
    }

    .meta{color:#cfcfcf}
    .footer{
      border-top:1px solid var(--stroke);
      color:var(--muted);
      padding:22px 0
    }

    .alert{
      border-radius:.75rem;
      font-weight:500;
    }
  </style>
</head>
<body>

@include('layouts.navbar')

@php
  $fmtMoney = fn($n) => '฿'.number_format($n,0);
  $fmtDate  = fn($d) => \Carbon\Carbon::parse($d)->format('d M Y');
  $today    = now();
@endphp

<section class="section pt-4">
  <div class="container-xxl">

   
    @foreach (['ok'=>'success','warn'=>'warning','error'=>'danger'] as $key => $type)
      @if(session($key))
        <div class="alert alert-{{ $type }} text-center mb-4">
          {{ session($key) }}
        </div>
      @endif
    @endforeach

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <div>
        <div class="title-kicker small text-uppercase">Account</div>
        <h1 class="h3 m-0">My Bookings</h1>
      </div>
      <a href="{{ route('home') }}" class="btn btn-outline-gold">
        <i class="bi bi-house-door me-1"></i> Home
      </a>
    </div>

    @if($bookings->isEmpty())
      <div class="booking-card p-4 text-center">
        <div class="mb-2">ยังไม่มีการจอง</div>
        <a href="{{ route('fleet') }}" class="btn btn-gold">
          <i class="bi bi-car-front me-1"></i> เลือกรถ
        </a>
      </div>
    @else
      <div class="vstack gap-3">
        @foreach($bookings as $b)
        @php
          $canCancel = in_array($b->status, ['PENDING','DEPOSIT_PAID','CONFIRMED'])
                        && \Carbon\Carbon::parse($b->pickup_date)->isAfter($today);
        @endphp

        <article class="booking-card p-3 p-md-4" id="booking-{{ $b->id }}">
          <div class="row g-3 align-items-center">
            <div class="col-12 col-md-3">
              <img class="car-img"
                   src="{{ $b->image_cover ?? asset('img/placeholder-car.jpg') }}"
                   alt="{{ $b->brand }} {{ $b->car_name }}">
            </div>

            <div class="col-12 col-md-6">
              <div class="small text-uppercase text-muted">Booking ref</div>
              <div class="fw-semibold">{{ $b->ref_code }}</div>

              <h2 class="h5 mt-1 mb-0">{{ $b->brand }} {{ $b->car_name }}</h2>
              <div class="small meta">City: {{ $b->city }}</div>

              <div class="row g-3 mt-2">
                <div class="col-6">
                  <div class="small text-muted">Pick-up</div>
                  <div class="fw-semibold">{{ $fmtDate($b->pickup_date) }}</div>
                </div>
                <div class="col-6">
                  <div class="small text-muted">Return</div>
                  <div class="fw-semibold">{{ $fmtDate($b->return_date) }}</div>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-3 text-md-end">
              <div class="small text-muted">Total paid / est.</div>
              <div class="paid-badge d-inline-block mt-1">{{ $fmtMoney($b->total_price) }}</div>

              <div class="mt-2">
                @switch($b->status)
                  @case('CONFIRMED') @case('DEPOSIT_PAID')
                    <span class="status ok">Confirmed</span>
                    @break
                  @case('CANCELLED')
                    <span class="status cancelled">Cancelled</span>
                    @break
                  @default
                    <span class="status pending">{{ ucfirst(strtolower($b->status)) }}</span>
                @endswitch
              </div>

              <div class="d-grid gap-2 mt-3">
                <a href="{{ route('booking.confirmation', ['id' => $b->id]) }}" class="btn btn-gold">
                  <i class="bi bi-receipt me-1"></i> View receipt
                </a>

                @if($canCancel)
                  <form action="{{ route('bookings.cancel', $b->id) }}"
                        method="POST"
                        class="cancel-form"
                        data-id="{{ $b->id }}">
                    @csrf
                    <button type="submit" class="btn btn-cancel">
                      <i class="bi bi-x-circle me-1"></i> Cancel Booking
                    </button>
                  </form>
                @else
                  <button type="button" class="btn btn-cancel" disabled title="ยกเลิกไม่ได้">
                    <i class="bi bi-x-circle me-1"></i> Cancel Booking
                  </button>
                @endif
              </div>
            </div>
          </div>
        </article>
        @endforeach
      </div>
    @endif
  </div>
</section>

<footer class="footer text-center">
  © 2025 SuperCar. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>
document.querySelectorAll('.cancel-form').forEach(form => {
  form.addEventListener('submit', e => {
    if (!confirm('ยืนยันการยกเลิกการจองนี้ใช่ไหม?')) {
      e.preventDefault();
      return;
    }
    const card = document.querySelector(`#booking-${form.dataset.id}`);
    if (card) card.classList.add('removed');
  });
});
</script>

</body>
</html>
