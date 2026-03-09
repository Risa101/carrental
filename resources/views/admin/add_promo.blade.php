<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin — Add Promotion</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/admin-promotions.css') }}">

</head>
<body>


  @include('layouts.navbar')

  <div class="container-xxl py-3 admin-shell">
  @include('layouts.sidebar')
   <main class="content">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <div class="small text-uppercase muted">Marketing</div>
          <h1 class="h4 m-0">Add Promotion</h1>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.promotions') }}" class="btn btn-outline-light btn-sm">
            <i class="bi bi-list me-1"></i> All Promotions
          </a>
          <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">
            <i class="bi bi-house me-1"></i> Dashboard
          </a>
        </div>
      </div>

   
      @if ($errors->any())
        <div class="alert alert-danger">
          <div class="fw-bold mb-1">Please check the form again:</div>
          <ul class="m-0 ps-3">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif


      @if (session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
      @endif

      {{-- FORM --}}
      <form method="POST" action="{{ route('admin.promotions.store') }}" class="panel p-3 p-md-4" novalidate>
        @csrf
        <div class="row g-3">

          <div class="col-md-4">
            <label class="form-label small">Code <span class="req">*</span></label>
            <input name="code" class="control w-100 @error('code') is-invalid @enderror"
                   placeholder="THDEALS50" value="{{ old('code') }}" autocomplete="off" required>
            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="hint">ต้องไม่ซ้ำกัน เช่น NEWYEAR10</div>
          </div>

          <div class="col-md-4">
            <label class="form-label small">Discount Type <span class="req">*</span></label>
            <select id="discountType" name="discount_type"
                    class="form-select control @error('discount_type') is-invalid @enderror" required>
              <option value="FIXED"   {{ old('discount_type')==='FIXED'?'selected':'' }}>FIXED (฿)</option>
              <option value="PERCENT" {{ old('discount_type')==='PERCENT'?'selected':'' }}>PERCENT (%)</option>
            </select>
            @error('discount_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-4">
            <label class="form-label small">Discount Value <span class="req">*</span></label>
            <input id="discountValue" name="discount_value" type="number" min="1" step="1"
                   class="control w-100 @error('discount_value') is-invalid @enderror"
                   placeholder="เช่น 1000 หรือ 10" value="{{ old('discount_value') }}" required>
            @error('discount_value') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="hint">ถ้าเป็น PERCENT ให้ใส่ 1–100</div>
          </div>

          <div class="col-md-6">
            <label class="form-label small">Description</label>
            <input name="description" class="control w-100 @error('description') is-invalid @enderror"
                   placeholder="คำอธิบายสั้นๆ" value="{{ old('description') }}">
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-3">
            <label class="form-label small">Start Date (optional)</label>
            <input name="start_date" type="date"
                   class="control w-100 @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}">
            @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-3">
            <label class="form-label small">End Date</label>
            <input name="end_date" type="date"
                   class="control w-100 @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}">
            @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-4" id="wrapMaxDiscount">
            <label class="form-label small">Max Discount (optional)</label>
            <input id="maxDiscount" name="max_discount" type="number" min="0" step="1"
                   class="control w-100 @error('max_discount') is-invalid @enderror"
                   placeholder="สูงสุดที่ลดได้ (บาท)" value="{{ old('max_discount') }}">
            @error('max_discount') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-4">
            <label class="form-label small">Status</label>
            <select name="status" class="form-select control @error('status') is-invalid @enderror">
              <option value="ACTIVE"    {{ old('status','ACTIVE')==='ACTIVE'?'selected':'' }}>ACTIVE</option>
              <option value="INACTIVE"  {{ old('status')==='INACTIVE'?'selected':'' }}>INACTIVE</option>
            
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="hint">ไม่เลือกก็จะเป็น ACTIVE อัตโนมัติ</div>
          </div>

          <div class="col-md-4 d-flex align-items-end">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active"
                     {{ old('is_active', true) ? 'checked' : '' }}>
              <label class="form-check-label" for="is_active">Mark as active</label>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" type="button">Cancel</button>
          <button class="btn btn-gold" id="btnSave" type="submit">Save</button>
        </div>
      </form>

    </main>
  </div> 

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // uppercase code อัตโนมัติ
    document.querySelector('input[name="code"]').addEventListener('input', e=>{
      e.target.value = e.target.value.toUpperCase();
    });

    // โชว์/ซ่อน Max Discount เมื่อเลือก PERCENT
    const typeSel = document.getElementById('discountType');
    const wrapMax = document.getElementById('wrapMaxDiscount');
    function toggleMax(){
      if(typeSel && wrapMax){
        if(typeSel.value === 'PERCENT'){
          wrapMax.style.display = '';
        }else{
          wrapMax.style.display = 'none';
          const i = document.getElementById('maxDiscount');
          if(i) i.value = '';
        }
      }
    }
    typeSel?.addEventListener('change', toggleMax);
    toggleMax();
  </script>
</body>
</html>
