<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>SuperCar — Booking Confirmation</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="bookingcon.css">
<style>
    :root{
      --bg:#070607;
      --panel:#0f0c0d;
      --card:#141013;
      --ink:#f6f6f6;
      --muted:#bfb8b8;
      --line:#2c2527;
      --gold:#d8b86a;
      --gold-2:#f3df98;
      --gold-3:#9b7f3a;
      --green:#8bf59a;
      --radius:20px;
      --shadow:0 30px 80px rgba(0,0,0,.6);
    }
    *{box-sizing:border-box}
    body{background:var(--bg); color:var(--ink); font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial}
    a{color:var(--gold)}
    .wrap{max-width:980px; margin:auto}

    /* ===== Gold frame card ===== */
    .lux-card{
      position:relative;
      background:linear-gradient(180deg,var(--card),#0e0b0c 60%);
      border-radius:var(--radius);
      padding:0; box-shadow:var(--shadow);
      overflow:hidden;
      isolation:isolate;
    }
    .lux-card::before{
      content:"";
      position:absolute; inset:-2px;
      border-radius:calc(var(--radius) + 2px);
      background:
        radial-gradient(100% 120% at 0% 0%, rgba(243,223,152,.25), transparent 60%),
        radial-gradient(140% 140% at 100% 0%, rgba(216,184,106,.18), transparent 60%),
        radial-gradient(120% 120% at 100% 100%, rgba(155,127,58,.25), transparent 60%);
      z-index:-1;
      filter:blur(1px);
    }
    .lux-header{
      padding:28px 28px 18px;
      border-bottom:1px solid var(--line);
      background:linear-gradient(180deg,rgba(248,232,165,.06),rgba(0,0,0,0));
    }
    .lux-title{
      display:flex; align-items:center; gap:12px; margin:0 0 6px;
      font-weight:800; font-size:1.9rem; letter-spacing:.3px;
      color:var(--gold-2);
      text-shadow:0 0 24px rgba(248,232,165,.2);
    }
    .status-badge{
      display:inline-flex; gap:8px; align-items:center;
      padding:.35rem .75rem; border-radius:999px;
      font-weight:700; font-size:.85rem;
      color:#0b1510; background:linear-gradient(180deg,#a7f0b5,#66d78a);
      border:1px solid rgba(255,255,255,.15);
      box-shadow: inset 0 1px 0 #fff3, 0 8px 20px rgba(0,0,0,.25);
    }

    .lux-body{ padding:24px 28px 8px }
    .section-title{ color:var(--gold-2); font-weight:700; margin-bottom:.35rem; letter-spacing:.2px }
    .mini{ color:var(--muted); font-size:.9rem }

    .detail-grid{
      display:grid; gap:14px 20px;
      grid-template-columns: 1fr 1fr;
    }
    .kv{display:grid; grid-template-columns:140px 1fr; gap:10px; align-items:center; border-bottom:1px dashed var(--line); padding:10px 0}
    .kv b{color:var(--gold)}

    .divider{ height:1px; background:var(--line); margin:18px 0 }

    /* Receipt */
    .receipt{
      background:linear-gradient(180deg,#100d0f,#0b0a0a);
      border:1px solid var(--line); border-radius:14px; padding:16px 18px;
    }
    .row-price{display:flex; justify-content:space-between; padding:6px 0; color:#e8e4e4}
    .row-price small{color:var(--muted)}
    .row-price.total{
      margin-top:6px; padding-top:10px; border-top:1px solid var(--line);
      font-size:1.25rem; font-weight:800; color:var(--gold-2);
      text-shadow:0 0 20px rgba(243,223,152,.15);
    }
    .row-price.negative{color:#ffb3b3}

    .footer-actions{
      display:flex; gap:12px; justify-content:center; padding:22px; border-top:1px solid var(--line);
      background:linear-gradient(180deg,rgba(248,232,165,.05),rgba(0,0,0,0));
    }
    .btn-gold{
      background:linear-gradient(180deg,var(--gold-2), var(--gold));
      color:#1b1409; border:none; font-weight:800; letter-spacing:.2px;
      padding:.6rem 1.1rem; border-radius:12px;
      box-shadow:0 10px 24px rgba(216,184,106,.25), inset 0 1px 0 #fff6;
    }
    .btn-gold:hover{ filter:brightness(1.05) }
    .btn-ghost{
      background:transparent; color:var(--gold-2);
      border:1px solid var(--gold-3); padding:.58rem 1rem; border-radius:12px; font-weight:700;
    }
    .label-chip{
      display:inline-flex; gap:8px; align-items:center;
      padding:.25rem .6rem; border-radius:999px; background:#1a1517; border:1px solid var(--line); color:#e9e1e1; font-size:.85rem
    }

    /* Print */
    @media print{
      .footer-actions, .navbar {display:none !important}
      body{background:#fff;color:#000}
      .lux-card,.receipt{box-shadow:none;border:none}
      .lux-card::before{display:none}
    }
</style>
  
</head>
<body>

  @include('layouts.navbar')

  <div class="container-xxl py-5 wrap">
    <div class="lux-card">
      <div class="lux-header">
        <h1 class="lux-title">
          <i class="bi "></i> Booking Confirmation
        </h1>
        <div class="d-flex align-items-center gap-2">
          <span class="status-badge">
            <i class="bi bi-shield-check"></i>
            {{ $booking->status }}
          </span>
          <span class="label-chip"><i class="bi bi-hash"></i> {{ $booking->ref_code }}</span>
          @if($booking->promo_code)
            <span class="label-chip"><i class="bi bi-tags"></i> Promo: {{ $booking->promo_code }}</span>
          @endif
        </div>
      </div>

      <div class="lux-body">
       
        <div class="row g-4">
          <div class="col-md-6">
            <div class="section-title">Reservation</div>
            <div class="receipt">
              <div class="kv"><b>Reference</b> <span>{{ $booking->ref_code }}</span></div>
              <div class="kv"><b>Status</b>    <span>{{ $booking->status }}</span></div>
              <div class="kv"><b>Guest</b>     <span>{{ $booking->user_name }}</span></div>
              <div class="kv"><b>Email</b>     <span class="mini">{{ $booking->email }}</span></div>
              <div class="kv"><b>City</b>      <span>{{ $booking->city }}</span></div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="section-title">Vehicle & Schedule</div>
            <div class="receipt">
              <div class="kv"><b>Car</b>     <span>{{ $booking->brand }} {{ $booking->car_name }}</span></div>
              <div class="kv"><b>Pick-up</b> <span>{{ \Carbon\Carbon::parse($booking->pickup_date)->format('d/m/Y') }}</span></div>
              <div class="kv"><b>Return</b>  <span>{{ \Carbon\Carbon::parse($booking->return_date)->format('d/m/Y') }} <small class="mini">({{ $booking->days }} วัน)</small></span></div>
            </div>
          </div>
        </div>


        @php $names = trim($optionNames ?? ''); @endphp
        @if($names !== '')
          <div class="divider"></div>
          <div class="section-title mb-1">Options</div>
          <div class="mini mb-2">{{ $names }}</div>
        @endif

        <div class="divider"></div>

        {{-- Receipt summary --}}
        <div class="section-title mb-2">Payment Summary</div>
        <div class="receipt">
          <div class="row-price"><span>Base</span>      <span>฿{{ number_format($booking->base_price,0) }}</span></div>
          <div class="row-price"><span>Extras</span>    <span>฿{{ number_format($booking->extra_price,0) }}</span></div>
          @if(($booking->discount ?? 0) > 0)
            <div class="row-price negative"><span>Discount</span> <span>-฿{{ number_format($booking->discount,0) }}</span></div>
          @endif
          @if(($booking->deposit ?? 0) > 0)
            <div class="row-price"><span>Deposit</span>  <span>฿{{ number_format($booking->deposit,0) }}</span></div>
          @endif
          <div class="row-price total">
            <span>Total</span>
            <span>฿{{ number_format($booking->total_price,0) }}</span>
          </div>
          <div class="mini mt-1">
            * โปรดเก็บอ้างอิงการจองไว้เสมอ หากต้องการใบกำกับภาษี กรุณาติดต่อเจ้าหน้าที่
          </div>
        </div>
      </div>

      <div class="footer-actions">
        <a href="{{ route('home') }}" class="btn btn-ghost">
          <i class="bi bi-house-door-fill me-1"></i> กลับหน้าหลัก
        </a>
        <button class="btn btn-gold" onclick="window.print()">
          <i class="bi bi-printer-fill me-1"></i> พิมพ์ใบยืนยัน
        </button>
      </div>
    </div>
  </div>

  <footer class="py-4 text-center text-muted small">
    © 2025 SuperCar. Crafted with style.
  </footer>
</body>
</html>
