<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>SuperCar Admin — Options</title>

  {{-- Bootstrap + Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin-options.css') }}">
</head>
<body>


@include('layouts.navbar')



<div class="container-xxl py-3 admin-shell">
  
    @include('layouts.sidebar')

  
  <main class="content">

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <div>
        <div class="small text-uppercase muted">INVENTORY</div>
        <h1 class="h4 m-0">Accessory Rentals</h1>
      </div>
      <div class="d-flex align-items-center gap-2">
        <div class="search has-icon">
          <i class="bi bi-search"></i>
          <input id="fExtra" class="form-control control" placeholder="ค้นหา: ชื่อ / รายละเอียด" oninput="filterOptionRows(this.value)">
        </div>
        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#createModal">
          <i class="bi bi-plus-circle me-1"></i> New Option
        </button>
      </div>
    </div>

    {{-- ตาราง --}}
    <div class="panel p-3">
      <div class="table-responsive">
        <table class="table table-dark table-striped align-middle" id="tblExtras">
          <thead>
            <tr>
              <th>Name</th>
              <th>Price</th>
              <th>Billing Type</th>
              <th>Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($options as $opt)
              <tr data-row>
                <td class="col-name fw-semibold">{{ $opt->name }} <div class="small text-muted">{{ $opt->unit }}</div></td>
                <td>฿{{ number_format($opt->price) }}</td>
                <td><span class="badge bg-secondary rounded-pill">{{ $opt->type }}</span></td>
                <td><span class="badge {{ $opt->active ? 'bg-success' : 'bg-secondary' }} rounded-pill">{{ $opt->active ? 'ACTIVE' : 'INACTIVE' }}</span></td>
                <td class="text-end">
                  
                  <button type="button"
                    class="btn btn-sm btn-outline-light me-1"
                    data-bs-toggle="modal"
                    data-bs-target="#editModal"
                    data-id="{{ $opt->id }}"
                    data-name="{{ $opt->name }}"
                    data-price="{{ $opt->price }}"
                    data-type="{{ $opt->type }}"
                    data-unit="{{ $opt->unit }}"
                    data-active="{{ $opt->active }}"
                    data-action="{{ route('admin.options.update', $opt) }}">
                    <i class="bi bi-pencil"></i>
                  </button>

                  
                  <form class="d-inline" method="POST" action="{{ route('admin.options.destroy', $opt) }}" onsubmit="return confirm('ลบ {{ $opt->name }} ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted">No data</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

{{-- Modal Create --}}
<div class="modal fade" id="createModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" method="POST" action="{{ route('admin.options.store') }}">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">New Option</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input name="name" class="form-control bg-dark text-light" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Price (฿)</label>
          <input name="price" type="number" class="form-control bg-dark text-light" min="0" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Billing Type</label>
          <select name="type" class="form-select bg-dark text-light">
            <option value="รายวัน">รายวัน</option>
            <option value="เหมา">เหมา</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Unit</label>
          <input name="unit" value="/day" class="form-control bg-dark text-light">
        </div>
        <div class="col-md-6">
          <label class="form-label">Status</label>
          <select name="active" class="form-select bg-dark text-light">
            <option value="1">ACTIVE</option>
            <option value="0">INACTIVE</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-gold">Save</button>
      </div>
    </form>
  </div>
</div>

{{--  Modal Edit  --}}
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="editForm" class="modal-content" method="POST" action="">
      @csrf @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title" id="editTitle">Edit Option</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input id="e_name" name="name" class="form-control bg-dark text-light" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Price (฿)</label>
          <input id="e_price" name="price" type="number" min="0" class="form-control bg-dark text-light" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Billing Type</label>
          <select id="e_type" name="type" class="form-select bg-dark text-light">
            <option value="รายวัน">รายวัน</option>
            <option value="เหมา">เหมา</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Unit</label>
          <input id="e_unit" name="unit" class="form-control bg-dark text-light">
        </div>
        <div class="col-md-6">
          <label class="form-label">Status</label>
          <select id="e_active" name="active" class="form-select bg-dark text-light">
            <option value="1">ACTIVE</option>
            <option value="0">INACTIVE</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-gold">Save</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
 
  function filterOptionRows(q){
    q = (q || '').toLowerCase();
    document.querySelectorAll('#tblExtras tbody tr[data-row]').forEach(tr=>{
      const name = tr.querySelector('.col-name')?.textContent.toLowerCase() || '';
      tr.style.display = (!q || name.includes(q)) ? '' : 'none';
    });
  }

  // โหลดข้อมูลเข้า Modal Edit
  const editModal = document.getElementById('editModal');
  editModal.addEventListener('show.bs.modal', event => {
    const btn = event.relatedTarget;
    if (!btn) return;

    const form = document.getElementById('editForm');
    form.action = btn.dataset.action;

    document.getElementById('editTitle').textContent = 'Edit Option — ' + btn.dataset.name;
    document.getElementById('e_name').value = btn.dataset.name || '';
    document.getElementById('e_price').value = btn.dataset.price || '';
    document.getElementById('e_type').value = btn.dataset.type || 'รายวัน';
    document.getElementById('e_unit').value = btn.dataset.unit || '';
    document.getElementById('e_active').value = btn.dataset.active || '1';
  });
</script>
</body>
</html>
