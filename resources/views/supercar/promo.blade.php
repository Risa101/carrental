<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>SuperCar — Promo & Coupons</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/promo.css') }}">
</head>
<body>

  @include('layouts.navbar')

  <section class="hero">
    <div class="container-xxl">
      <div class="d-flex flex-wrap align-items-end justify-content-between gap-2">
        <div>
          <div class="kicker small text-uppercase">Deals</div>
          <h1 class="display-6 fw-800 m-0">Promo & Coupons</h1>
          <p class="muted mb-0">
            Copy the promo code and apply it manually on the Reserve page.
          </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <span class="chip"><i class="bi bi-shield-check me-1"></i>Verified</span>
          <span class="chip"><i class="bi bi-lightning-charge me-1"></i>Instant apply</span>
          <span class="chip"><i class="bi bi-calendar-check me-1"></i>Auto expire</span>
        </div>
      </div>
    </div>
  </section>


  <section class="py-3">
    <div class="container-xxl">
      <div class="feature d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-3">
          <div class="display-6 fw-bold" style="color:var(--gold)">{{ $coupons->count() }}</div>
          <div class="small muted">active deals now</div>
        </div>
        <div class="d-flex gap-2">
          <a class="btn btn-glass" href="{{ route('fleet') }}"><i class="bi bi-grid me-1"></i> Browse cars</a>
        </div>
      </div>
    </div>
  </section>


  <section class="py-2 pb-5">
    <div class="container-xxl">
      <div id="grid" class="row g-3 g-lg-4">
        @foreach($coupons as $c)
          <div class="col-12 col-lg-4 grid-item">
            <div class="coupon h-100">
              <div class="body d-flex flex-column gap-2">
                <div class="d-flex align-items-center justify-content-between">
                  <div class="code">{{ $c->code }}</div>
                  <span class="badge-exp"><i class="bi bi-calendar2 me-1"></i>{{ $c->end_date ?? '-' }}</span>
                </div>

                <div class="d-flex align-items-baseline gap-2">
                  <div class="h5 fw-bold m-0">
                    @if($c->discount_type === 'PERCENT')
                      {{ $c->discount_value }}% OFF
                    @else
                      ฿{{ number_format($c->discount_value) }} OFF
                    @endif
                  </div>
                  <span class="small muted">— {{ $c->description ?? '' }}</span>
                </div>

                <div class="bar mt-1"><span style="width:0%"></span></div>
                <div class="small" style="color:#bfb9b8">Not linked to "uses" yet</div>

                <div class="mt-1 d-flex">
                  <button class="btn btn-outline-gold flex-grow-1 btn-copy" data-code="{{ $c->code }}">
                    <i class="bi bi-clipboard-check me-1"></i> Copy code
                  </button>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="row g-3 mt-4">
        <div class="col-lg-7">
          <div class="feature">
            <h5 class="mb-2"><i class="bi bi-mortarboard me-1"></i> How to use</h5>
            <ol class="m-0 small">
              <li>Click <strong>Copy code</strong> for the promo you want.</li>
              <li>Go to the <strong>Reserve</strong> page and choose your rental dates.</li>
              <li>Paste the code into the <em>Promo code</em> field and click <strong>Apply</strong>.</li>
            </ol>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="feature">
            <h5 class="mb-2"><i class="bi bi-file-earmark-text me-1"></i> General terms</h5>
            <ul class="m-0 small">
              <li>1 code per booking (unless marked “Stacks”).</li>
              <li>Discount applies to rental subtotal before tax/fees.</li>
              <li>Expires on the stated date or when usage limit is reached.</li>
              <li>Company reserves the right to modify terms without notice.</li>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </section>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>

    document.querySelectorAll('.btn-copy').forEach(btn=>{
      btn.addEventListener('click', async ()=>{
        try{
          await navigator.clipboard.writeText(btn.dataset.code || '');
          alert('Copied code: ' + (btn.dataset.code || ''));
        }catch(e){
          alert('Failed to copy');
        }
      });
    });
  </script>
</body>
</html>
