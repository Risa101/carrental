<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SuperCar — Reserve</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="{{ asset('css/reserve.css') }}" rel="stylesheet">
</head>
<body>

@include('layouts.navbar')

<!-- ตั้งค่าเริ่มกัน error -->
@php 
  $carPricePerDay = (int)($car->price_per_day ?? 0);
  $carImage       = $car->image_cover ?? asset('img/placeholder-car.jpg');
  $carDeposit     = (float)($car->deposit ?? 0); 
  $hasRealCar     = isset($car->id) && ($car->brand ?? '') !== 'Unknown';
@endphp

<section class="section pt-4">
  <div class="container-xxl">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <div>
        <div class="small text-uppercase muted">Checkout</div>
        <h1 class="h3 m-0">{{ $car->brand }} {{ $car->name }}</h1>
        <div class="small mt-1">{{ $car->tags }}</div>
      </div>
      <div class="badge-price">฿{{ number_format($carPricePerDay,0) }}/day</div>
    </div>

    @unless($hasRealCar)
      <div class="alert alert-warning mt-3" role="alert">
        ไม่พบรถในระบบหรือไม่ได้ส่งพารามิเตอร์ <code>?car_id=...</code> —
        โปรดเลือกคันจากหน้า <a href="{{ route('fleet') }}" class="alert-link">Fleet</a> แล้วกด Reserve อีกครั้ง
      </div>
    @endunless
  </div>
</section>

<section class="pb-5">
  <div class="container-xxl">
    <div class="row g-4">
   
      <div class="col-12 col-lg-8">
        <form id="checkoutForm" class="panel p-3" action="{{ route('bookings.store') }}" method="POST">
          @csrf
          <input type="hidden" name="car_id" value="{{ $car->id }}">
          <input type="hidden" name="promo_code"  id="promo_code">
          <input type="hidden" name="extra_price" id="extra_price">
          <input type="hidden" name="deposit"     id="deposit" value="{{ $carDeposit }}">

          <h5 class="mb-2">Details</h5>
          <div class="row g-2">
            <div class="col-md-4">
              <label class="form-label small">City</label>
              <input name="city" class="control w-100" value="{{ $city }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small">Pick-up</label>
              <input id="pickup" name="pickup" type="date" class="control w-100" value="{{ $pickup }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small">Return</label>
              <input id="ret" name="return" type="date" class="control w-100" value="{{ $ret }}">
            </div>
          </div>

          <div class="line my-3"></div>

  
          <h5 class="mb-2">Options</h5>
          <div class="d-flex flex-column gap-2">
            @forelse($opts as $op)
              @php
                $perDay = ($op->type === 'รายวัน') || (trim((string)$op->unit) === '/day');
                $label  = "{$op->name} +฿".number_format($op->price,0).($perDay ? '/day' : '');
              @endphp
              <label class="chip">
                <input type="checkbox"
                       name="options[]"
                       value="{{ $op->id }}"
                       class="form-check-input me-2 extra"
                       data-price="{{ (float)$op->price }}"
                       data-perday="{{ $perDay ? 1 : 0 }}">
                {{ $label }}
              </label>
            @empty
              <div class="small text-muted">No options available.</div>
            @endforelse
          </div>

          <div class="line my-3"></div>

          
          <h5 class="mb-2">Promotion</h5>
          <div class="d-flex gap-2">
            <input type="text" id="promoInput" class="control flex-grow-1" placeholder="Enter promo code (optional)">
            <button class="btn btn-outline-gold" id="applyPromo">Apply</button>
          </div>
          <div class="small mt-1" id="promoNote" style="opacity:.85;"></div>

          <div class="line my-3"></div>

<h5 class="mb-2">Payment</h5>
<div class="row g-2">

  <div class="col-md-8">
    <label for="cardNumber" class="form-label small text-uppercase fw-semibold">
      Card Number <span class="text-danger">*</span>
    </label>
    <input
      type="text"
      id="cardNumber"
      name="card_number"
      class="control w-100"
      placeholder="เช่น 4242 4242 4242 4242"
      inputmode="numeric"
      autocomplete="cc-number"
      maxlength="19"
      pattern="[0-9\s]{13,19}"
      required>
    </div>

 
  <div class="col-md-2">
    <label for="expDate" class="form-label small text-uppercase fw-semibold">
      Exp. (MM/YY) <span class="text-danger">*</span>
    </label>
    <input
      type="text"
      id="expDate"
      name="exp_date"
      class="control w-100"
      placeholder="MM/YY"
      inputmode="numeric"
      autocomplete="cc-exp"
      maxlength="5"
      pattern="(0[1-9]|1[0-2])\/[0-9]{2}"
      required
      title="กรุณากรอกเดือนและปีหมดอายุ เช่น 12/26">
    <div class="invalid-feedback mt-1">รูปแบบต้องเป็น MM/YY เช่น 12/26</div>
  </div>


  <div class="col-md-2">
    <label for="cvc" class="form-label small text-uppercase fw-semibold">
      CVC <span class="text-danger">*</span>
    </label>
    <input
      type="text"
      id="cvc"
      name="cvc"
      class="control w-100"
      placeholder="123"
      inputmode="numeric"
      autocomplete="cc-csc"
      maxlength="4"
      pattern="[0-9]{3,4}"
      required
      title="กรุณากรอกหมายเลข CVC ด้านหลังบัตร (3–4 หลัก)"
    >
    <div class="invalid-feedback mt-1">CVC ต้องเป็นตัวเลข 3–4 หลัก</div>
  </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-3">
  <a href="{{ route('fleet') }}" class="btn btn-outline-gold">Back</a>
  <button type="submit" class="btn btn-gold" {{ $hasRealCar ? '' : 'disabled' }}>
    <i class="bi bi-credit-card me-1"></i> Pay now
  </button>
</div>
          @unless($hasRealCar)
            <div class="small text-danger mt-2">* ไม่สามารถชำระเงินได้เพราะยังไม่ได้เลือกรถ</div>
          @endunless
        </form>
      </div>

      <div class="col-12 col-lg-4">
        <div class="panel p-3">
          <div class="d-flex gap-2">
            <img src="{{ $carImage }}" class="thumb-120" alt="{{ $car->brand }} {{ $car->name }}">
            <div>
              <div class="fw-semibold">{{ $car->brand }} {{ $car->name }}</div>
              <div class="small muted">{{ $car->tags }}</div>
              <div class="badge-price mt-1">฿{{ number_format($carPricePerDay,0) }}/day</div>
            </div>
          </div>

          <div class="line my-3"></div>
          <div class="d-flex justify-content-between"><span class="muted">Days</span><span id="daysTxt">{{ $days }}</span></div>
          <div class="d-flex justify-content-between"><span class="muted">Base</span><span id="baseTxt">฿{{ number_format($base,0) }}</span></div>
          <div class="d-flex justify-content-between"><span class="muted">Extras</span><span id="extraTxt">฿0</span></div>
          <div class="d-flex justify-content-between"><span class="muted">Discount</span><span id="discTxt">-฿0</span></div>
          <div class="d-flex justify-content-between"><span class="muted">Deposit</span><span id="depTxt">฿{{ number_format($carDeposit,0) }}</span></div>
          <div class="d-flex justify-content-between fw-bold fs-5 mt-1"><span>Total</span><span id="totalTxt">฿{{ number_format($base,0) }}</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="py-4 text-center footer-dark">
  © 2025 SuperCar. All rights reserved.
</footer>

<script>
  // ฟังก์ชันช่วยแปลงตัวเลขให้เป็นรูปแบบราคา 
  const fmt = n => '฿' + (Math.round(n)).toLocaleString('en-US');

  
  const PRICE_PER_DAY = {{ (int)($car->price_per_day ?? 0) }};  
  const FIXED_DEPOSIT = {{ (float)($carDeposit) }};             

  // ตัวแปรเก็บข้อมูลโปรโมชั่นที่ใช้ได้ในปัจจุบัน 
  let currentPromo = null;

  // ฟังก์ชันคำนวณส่วนลดจากยอดรวม 
  function calcDiscount(subtotal){
    // ถ้ายังไม่มีโปรโมชั่น คืนค่า 0 บาท
    if(!currentPromo) return 0;

    // อ่านประเภทและค่าของโปร
    const type  = String(currentPromo.type || 'FIXED').toUpperCase();
    const value = Number(currentPromo.value || 0);
    const max   = Number(currentPromo.max   || 0);

    // ถ้าเป็นเปอร์เซ็นต์  คิดตาม %
    // ถ้าเป็น FIXED  ลดตามจำนวนเงิน
    let discount = type === 'PERCENT' ? Math.round(subtotal * (value/100)) : value;

    // ถ้ามีส่วนลดสูงสุดไม่ให้เกินค่านั้น
    if(max > 0) discount = Math.min(discount, max);

    // ป้องกันส่วนลดไม่ให้มากกว่ายอดรวม
    return Math.min(discount, subtotal);
  }

  
  function recalc(){
   
    const pickupEl = document.getElementById('pickup');  // วันที่รับรถ
    const returnEl = document.getElementById('ret');     // วันที่คืนรถ
    const daysEl   = document.getElementById('daysTxt'); // ช่องแสดงจำนวนวัน
    const baseEl   = document.getElementById('baseTxt'); // ช่องแสดงราคา base
    const extraEl  = document.getElementById('extraTxt');// ช่องแสดงราคาออปชัน
    const discEl   = document.getElementById('discTxt'); // ช่องแสดงส่วนลด
    const depEl    = document.getElementById('depTxt');  // ช่องแสดงมัดจำ
    const totalEl  = document.getElementById('totalTxt');// ช่องแสดงราคารวม

    //แปลงวันที่รับและคืนเป็นจำนวนวัน (หน่วยเป็นมิลลิวินาที)
    const dayMs = 24 * 3600 * 1000; // 1 วัน = 86,400,000 ms
    const p = new Date(pickupEl.value);
    const r = new Date(returnEl.value);
    const days = Math.max(1, Math.round((r - p) / dayMs)); // นับวันอย่างน้อย 1 วัน
    daysEl.textContent = days;

    
    const base = PRICE_PER_DAY * days;
    let extras = 0;

    //รวมราคา options
    document.querySelectorAll('.extra:checked').forEach(el => {
      const price  = Number(el.dataset.price || 0);        // ราคาต่อชิ้น
      const perDay = Number(el.dataset.perday || 0) === 1; // เช็กว่าเป็นรายวันไหม
      extras += perDay ? price * days : price;             // ถ้ารายวัน คูณจำนวนวัน
    });

    // คำนวณยอดรวมย่อย
    const subtotal = base + extras;

    // คำนวณส่วนลด
    const discount = calcDiscount(subtotal);

    //  ถ้ามีมัดจำจาก DB ใช้อันนั้น ถ้าไม่มีให้คิด 30% ของยอดรวม
    const deposit = FIXED_DEPOSIT > 0 ? FIXED_DEPOSIT : Math.round(subtotal * 0.3);

    // ยอดรวมสุดท้าย  (base + extras) - discount + deposit
    const total = subtotal - discount + deposit;

    // แสดงผลตัวเลข(แปลงเป็นรูปแบบเงิน)
    baseEl.textContent  = fmt(base);
    extraEl.textContent = fmt(extras);
    discEl.textContent  = '-' + fmt(discount);
    depEl.textContent   = fmt(deposit);
    totalEl.textContent = fmt(total);

    // อัปเดตค่าไว้ในฟอร์ม 
    document.getElementById('extra_price').value = Math.round(extras);
    document.getElementById('promo_code').value  = currentPromo ? currentPromo.code : '';
    document.getElementById('deposit').value     = deposit;
  }

  // ฟังก์ชันตรวจสอบโค้ดโปรโมชั่น
  async function applyPromo(codeRaw){
    const note = document.getElementById('promoNote'); 
    const code = (codeRaw||'').trim().toUpperCase();   

  
    if(!code){
      currentPromo = null;
      note.textContent = 'โปรดกรอกโค้ดโปรโมชั่น';
      note.style.color = '#ffb3b3';
      recalc();
      return;
    }

    try{
      //  เรียก route('promo.check') เพื่อเช็กว่าโค้ดนี้ใช้ได้
      const res  = await fetch(`{{ route('promo.check') }}?code=${encodeURIComponent(code)}`);
      const data = await res.json();


      if(data && data.ok){
       
        currentPromo = { code, type: data.type, value: data.value, max: data.max || 0 };


        note.textContent = `ใช้โค้ด ${code} แล้ว (${data.type === 'PERCENT' ? data.value + '% off' : '฿'+Number(data.value).toLocaleString()+' off'}${data.max ? ', max ฿'+Number(data.max).toLocaleString() : ''})`;
        note.style.color = '#8bf59a';
      }else{
        // ถ้าโค้ดไม่ถูกต้อง
        currentPromo = null;
        note.textContent = 'โค้ดนี้ไม่สามารถใช้งานได้';
        note.style.color = '#ffb3b3';
      }
    }catch(e){
      // ถ้าเกิดข้อผิดพลาดในการเชื่อมต่อ
      currentPromo = null;
      note.textContent = 'ไม่สามารถตรวจสอบโค้ดได้';
      note.style.color = '#ffb3b3';
    }

    // หลังตรวจโค้ด คำนวณยอดใหม่ทันที
    recalc();
  }

  // มื่อผู้ใช้เปลี่ยนวันที่หรือเลือกออปชัน คำนวณใหม่อัตโนมัติ
  document.querySelectorAll('#pickup, #ret, .extra')
    .forEach(el => el.addEventListener('change', recalc));

  //กดปุ่ม Apply ตรวจโค้ดโปรโมชัน
  document.getElementById('applyPromo')?.addEventListener('click', e=>{
    e.preventDefault(); 
    applyPromo(document.getElementById('promoInput').value);
  });

  // เรียกคำนวณยอดครั้งแรกตอนโหลดหน้า
  recalc();
</script>


</body>
</html>
