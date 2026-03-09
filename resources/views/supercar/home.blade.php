<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <title>SuperCar — Premium Rentals</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>


  @include('layouts.navbar')


  <header class="hero">
    <div class="container">
      <h1 class="hero-title">Luxury & Supercar <span style="color:var(--gold)">Rentals</span></h1>
      <p class="hero-sub mt-2">BANGKOK · PHUKET · CHIANG MAI</p>
      <div class="mt-4 d-flex justify-content-center gap-3">
      
        <a href="#fleet" class="btn btn-outline-gold btn-lg">View Fleet</a>
      </div>
    </div>
  </header>


  <section id="fleet" class="section">
    <div class="container">
      <h2 class="mb-3">Our Fleet</h2>

      <div class="row g-3">
        @forelse($cars as $c)
          <div class="col-12 col-sm-6 col-lg-4">
            <article class="card-car h-100">
              <img src="{{ asset($c->image_cover ?? 'img/placeholder.jpg') }}"
                   alt="{{ $c->name }}"
                   loading="lazy">

              <div class="p-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <h6 class="m-0">{{ $c->name }}</h6>
                    <small>{{ $c->tags }}</small>
                  </div>
                  <span class="price">฿{{ number_format($c->price_per_day) }}</span>
                </div>

                <div class="d-flex gap-2 justify-content-end mt-3">
                  <a class="btn btn-sm btn-outline-gold"
                     href="{{ route('fleet', ['car' => $c->slug]) }}">
                    <i class="bi bi-eye me-1"></i>View
                  </a>
                  <a class="btn btn-sm btn-gold"
                     href="{{ route('reserve', ['car_id' => $c->id]) }}">
                    <i class="bi bi-calendar-check me-1"></i>Book
                  </a>
                </div>
              </div>
            </article>
          </div>
        @empty
          <div class="col-12">
            <div class="alert alert-secondary">ยังไม่มีรถในระบบ</div>
          </div>
        @endforelse
      </div>
    </div>
  </section>


<section id="reviews" class="section pt-0">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
      <div class="d-flex align-items-baseline gap-3">
        <h2 class="m-0">Review feedback</h2>

        <div class="d-flex align-items-center small" aria-label="average rating">
          <span class="me-1 text-warning">
            @php $rounded = (int) round($avgRating ?? 0); @endphp
            @for($i=1;$i<=5;$i++)
              <i class="bi {{ $i <= $rounded ? 'bi-star-fill' : 'bi-star' }}"></i>
            @endfor
          </span>
          <span class="text-secondary">{{ $avgRating ?? 0 }} / 5 · {{ $reviewCount ?? 0 }} reviews</span>
        </div>
      </div>

      <a href="#addReview" class="btn btn-gold btn-sm">
        <i class="bi bi-star-half me-1"></i> Write a review
      </a>
    </div>


    <div id="addReview" class="mt-4">
      <div class="row g-3">
        <div class="col-lg-7">
          <div class="p-3"
               style="background:linear-gradient(180deg,#1a1516,#141113);border:1px solid var(--stroke);border-radius:1rem">

            <h3 class="h5 mb-3">Leave a review</h3>

            @if(session('ok'))   <div class="alert alert-success py-2">{{ session('ok') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger py-2">{{ session('error') }}</div>@endif

            @if($canReview)
              <form method="POST" action="{{ route('reviews.store') }}">
                @csrf
                <div class="mb-2">
                  <label class="form-label small d-block">Rating</label>
                  <div id="starPicker" class="fs-4 text-warning" style="cursor:pointer">
                    @for($i=1;$i<=5;$i++)
                      <i data-v="{{ $i }}" class="bi bi-star"></i>
                    @endfor
                  </div>
                  <input type="hidden" name="rating" id="rating" value="{{ old('rating', 5) }}">
                  @error('rating')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="mb-2">
                  <label class="form-label small">Title (optional)</label>
                  <input name="title" class="form-control"
                         maxlength="160"
                         style="background:#141114;border:1px solid var(--stroke);color:var(--text)"
                         value="{{ old('title') }}">
                  @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                  <label class="form-label small">Your review</label>
                  <textarea name="comment" rows="4" class="form-control"
                            style="background:#141114;border:1px solid var(--stroke);color:var(--text)"
                            placeholder="ประสบการณ์ใช้บริการของคุณเป็นอย่างไรบ้าง?" required>{{ old('comment') }}</textarea>
                  @error('comment')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <button class="btn btn-gold"><i class="bi bi-send me-1"></i> Submit review</button>
              </form>
            @else
              <div class="alert alert-secondary mb-3">
                รีวิวได้เฉพาะลูกค้าที่เคยมีการจองเท่านั้น
              </div>
              <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                  <i class="bi bi-box-arrow-in-right me-1"></i> เข้าสู่ระบบ
                </a>
                <a href="{{ route('fleet') }}" class="btn btn-gold btn-sm">
                  <i class="bi bi-car-front me-1"></i> เลือกรถเพื่อจอง
                </a>
              </div>
            @endif

          </div>
        </div>

        <div class="col-lg-5">
          <div class="p-3 h-100"
               style="background:linear-gradient(180deg,#1a1516,#141113);border:1px solid var(--stroke);border-radius:1rem">
            <h3 class="h6 mb-2">Why people love us</h3>
            <ul class="small mb-0">
              <li>รถระดับ Luxury/Supercar สภาพใหม่ พร้อมประกัน</li>
              <li>ส่ง–รับรถถึงที่: สนามบิน/โรงแรม/ที่พัก</li>
              <li>ราคาโปร่งใส จ่ายง่าย รองรับมัดจำ</li>
              <li>ทีมซัพพอร์ต 24/7</li>
            </ul>
          </div>
        </div>
        <div class="row g-3">
  @forelse($reviews as $rv)
    <div class="col-12 col-md-6 col-lg-4">
      <article class="p-3 h-100"
               style="background:linear-gradient(180deg,#1a1516,#141113);border:1px solid var(--stroke);border-radius:1rem">
        <div class="d-flex align-items-center justify-content-between">
          <div class="text-warning">
            @for($i=1;$i<=5;$i++)
              <i class="bi {{ $i <= (int)$rv->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
            @endfor
          </div>
          <small class="text-secondary">
            {{ \Carbon\Carbon::parse($rv->created_at)->diffForHumans() }}
          </small>
        </div>

        @if($rv->title)
          <div class="fw-semibold mt-2">{{ e($rv->title) }}</div>
        @endif
        <p class="mt-1 mb-2">{{ e($rv->comment) }}</p>

        <div class="d-flex align-items-center gap-2">
          <div class="rounded-circle d-inline-block"
               style="width:34px;height:34px;background:#222;border:1px solid var(--stroke)"></div>
          <div>
            <div class="fw-semibold">{{ $rv->user_name ?? 'Anonymous' }}</div>
          </div>
        </div>
      </article>
    </div>
  @empty
    <div class="col-12">
      <div class="p-4 text-center"
           style="background:linear-gradient(180deg,#1a1516,#141113);border:1px solid var(--stroke);border-radius:1rem">
        ยังไม่มีรีวิว — มาเป็นคนแรกกันเลย!
      </div>
    </div>
  @endforelse
</div>

      </div>
    </div>

  </div>
</section>




  <footer id="contact" class="footer py-4 text-center">
    <div class="container small">© 2025 SuperCar — All rights reserved.</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 

<script>
  (function(){
    const wrap = document.getElementById('starPicker');
    if(!wrap) return;
    const input = document.getElementById('rating');
    let cur = Number(input.value||5);

    function render(n){
      [...wrap.querySelectorAll('i')].forEach(i=>{
        const v = Number(i.dataset.v);
        i.className = 'bi ' + (v<=n ? 'bi-star-fill' : 'bi-star');
      });
    }
    render(cur);
    wrap.addEventListener('mousemove', e=>{
      const t = e.target.closest('i'); if(!t) return;
      render(Number(t.dataset.v));
    });
    wrap.addEventListener('mouseleave', ()=>render(cur));
    wrap.addEventListener('click', e=>{
      const t = e.target.closest('i'); if(!t) return;
      cur = Number(t.dataset.v); input.value = cur; render(cur);
    });
  })();
</script>
</body>
</html>
