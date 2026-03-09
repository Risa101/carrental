<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SuperCar — Profile</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
</head>
<body>

  @include('layouts.navbar')

  <section class="section pt-4">
    <div class="container-xxl">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
          <div class="avatar-upload">
            <img id="avatarPreview" class="avatar" src="{{ asset('img/profile-placeholder.jpg') }}" alt="Avatar">
            <input id="avatarFile" type="file" accept="image/*" aria-label="Upload avatar">
          </div>
          <div>
            <h1 class="h4 m-0">Your Profile</h1>
            <div class="muted small">Manage your account and documents</div>
            <div class="d-flex gap-2 mt-2">
              <span class="chip">Verified email</span>
              <span class="chip">Thailand</span>
            </div>
          </div>
        </div>
        <div class="d-flex gap-2">
          <button id="saveAllTop" class="btn btn-gold" type="button">Save changes</button>
          <a class="btn btn-outline-gold" href="{{ route('bookings.index') }}">My bookings</a>
        </div>
      </div>
    </div>
  </section>


  <section class="pb-5">
    <div class="container-xxl">
      <div class="row g-4">
        {{-- LEFT: Sidebar --}}
        <div class="col-12 col-lg-3">
          <div class="side">
            <div class="list-group">
              <a class="list-group-item active" data-bs-toggle="list" href="#tab-account">Account</a>
              <a class="list-group-item" data-bs-toggle="list" href="#tab-docs">Driver License</a>
            </div>
          </div>

          <div class="panel mt-3 p-3">
            <div class="fw-semibold mb-2">Membership</div>
            <div class="d-flex justify-content-between"><span class="muted">Tier</span><span>Elite</span></div>
            <div class="d-flex justify-content-between"><span class="muted">Trips</span><span>6</span></div>
            <div class="d-flex justify-content-between"><span class="muted">Last booking</span><span>Aug 2025</span></div>
          </div>
        </div>

        <div class="col-12 col-lg-9">
          <div class="tab-content">


            @php
              [$first, $last] = array_pad(explode(' ', $user->name ?? '', 2), 2, '');
            @endphp
            <div class="tab-pane fade show active" id="tab-account">
              <form class="panel p-3" method="POST" action="{{ route('profile.update') }}">
                @csrf

                @if(session('ok'))
                  <div class="alert alert-success py-2">{{ session('ok') }}</div>
                @endif
                @if($errors->any())
                  <div class="alert alert-danger py-2">
                    <ul class="m-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                  </div>
                @endif

                <div class="row g-3">
                  <div class="col-md-4">
                    <label class="label small mb-1">First name</label>
                    <input name="first_name" class="control w-100" value="{{ old('first_name', $first) }}" required>
                  </div>
                
                  <div class="col-md-4">
                    <label class="label small mb-1">Date of birth</label>
                    <input name="date_of_birth" type="date" class="control w-100" value="{{ old('date_of_birth', $user->date_of_birth ?? '') }}">
                  </div>
                  <div class="col-md-6">
                    <label class="label small mb-1">Email</label>
                    <input name="email" type="email" class="control w-100" value="{{ old('email', $user->email ?? '') }}" required>
                  </div>
                  <div class="col-md-6">
                    <label class="label small mb-1">Phone</label>
                    <input name="phone" class="control w-100" value="{{ old('phone', $user->phone ?? '') }}">
                  </div>
                </div>

                <div class="d-flex justify-content-end mt-3">
                  <button type="submit" class="btn btn-gold">Save</button>
                </div>
              </form>
            </div>

            
            <div class="tab-pane fade" id="tab-docs">
              <div class="panel p-3">
                <h3 class="h6 mb-3">Driver’s License</h3>

                
                <form id="licenseForm" class="row g-3" enctype="multipart/form-data">
                  @csrf
                  <div class="col-md-6">
                    <label class="label small mb-1">License number</label>
                    <input name="number" id="licNumber" class="control w-100" placeholder="e.g. 5601-XXXX-XXXX" required>
                  </div>
                  <div class="col-md-3">
                    <label class="label small mb-1">Expiry</label>
                    <input name="expire" id="licExpire" type="date" class="control w-100" required>
                  </div>
                  <div class="col-md-12">
                    <label class="label small mb-1">Upload file</label>
                    <input name="file" id="licFile" type="file" class="form-control"
                           accept="image/*,application/pdf" required>
                    <div class="small muted mt-1">รองรับ: JPG, PNG, PDF (สูงสุด 4MB)</div>
                  </div>
                  <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-gold" type="submit">
                      <i class="bi bi-cloud-arrow-up me-1"></i> Upload
                    </button>
                  </div>
                </form>

                <div id="licMsg" class="mt-3" style="display:none"></div>
              </div>

              <div class="panel-light p-3 mt-3">
                <div class="fw-semibold mb-2">Your driver’s licenses</div>
                <div class="table-responsive">
                  <table class="table table-sm tbl align-middle">
                    <thead>
                      <tr>
                        <th style="width:40%">File</th>
                        <th>License no.</th>
                        <th>Expiry</th>
                        <th>Uploaded</th>
                        <th class="text-end">Action</th>
                      </tr>
                    </thead>
                    <tbody id="licRows">
                      @forelse($licenses ?? [] as $l)
                        @php
                          $url = $l->file_path
                            ? \Illuminate\Support\Facades\Storage::url($l->file_path)
                            : null;
                        @endphp
                        <tr>
                          <td class="text-truncate" style="max-width:340px">
                            @if($url)
                              <a href="{{ $url }}" target="_blank" class="text-decoration-underline">
                                {{ $l->file_path }}
                              </a>
                            @else
                              <span class="text-secondary">—</span>
                            @endif
                          </td>
                          <td>{{ $l->license_no }}</td>
                          <td>{{ \Carbon\Carbon::parse($l->expire_at)->format('d M Y') }}</td>
                          <td class="small text-secondary">{{ \Carbon\Carbon::parse($l->created_at)->format('d M Y H:i') }}</td>
                          <td class="text-end">
                            @if($url)
                              <a href="{{ $url }}" target="_blank" class="btn btn-outline-gold btn-sm">
                                <i class="bi bi-box-arrow-up-right"></i>
                              </a>
                            @endif
                           <td class="text-end">
  <form action="{{ route('profile.license.delete', $l->id) }}" method="POST"
        onsubmit="return confirm('ลบไฟล์นี้ใช่ไหม?')" class="d-inline">
    @csrf
    @method('DELETE')
    <button class="btn btn-outline-danger btn-sm" type="submit" title="Delete">
      <i class="bi bi-trash"></i>
    </button>
  </form>
</td>

</form>
</td>
</tr>
    @empty
  <tr><td colspan="5" class="text-center text-secondary">ยังไม่มีข้อมูลใบขับขี่</td></tr>
    @endforelse
  </tbody>
  </table>
  </div>
  </div>
  </div>

  </div>
  </div>
  </div>
  </div>
  </section>

  <footer class="py-4 text-center" style="border-top:1px solid var(--stroke);color:var(--muted)">
    © 2025 SuperCar. All rights reserved.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Avatar preview
    document.getElementById('avatarFile')?.addEventListener('change', (e)=>{
      const f = e.target.files?.[0]; if(!f) return;
      const url = URL.createObjectURL(f);
      document.getElementById('avatarPreview').src = url;
    });

    // Demo toast for “Save changes”
    document.getElementById('saveAllTop')?.addEventListener('click', ()=>{
      const div = document.createElement('div');
      div.className = 'toast align-items-center text-bg-dark border-0 show';
      div.style.position='fixed'; div.style.bottom='24px'; div.style.right='24px';
      div.innerHTML = `<div class="d-flex">
        <div class="toast-body">Saved successfully (demo)</div>
        <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>`;
      document.body.appendChild(div);
      setTimeout(()=>div.remove(),2000);
    });

    // เปิดแท็บตาม hash ถ้ามี
    const hash = window.location.hash;
    if(hash && document.querySelector(`[href="${hash}"]`)){
      new bootstrap.Tab(document.querySelector(`[href="${hash}"]`)).show();
    }

    // ===== ใบขับขี่: AJAX upload ไป route('license.upload') =====
    (function(){
      const f = document.getElementById('licenseForm');
      if(!f) return;

      const msg  = document.getElementById('licMsg');
      const rows = document.getElementById('licRows');

      function flash(html, ok=true){
        msg.className = 'alert ' + (ok ? 'alert-success' : 'alert-danger');
        msg.innerHTML = html;
        msg.style.display = '';
        setTimeout(()=>{ msg.style.display='none'; }, 3000);
      }

      f.addEventListener('submit', async (e)=>{
        e.preventDefault();
        const fd = new FormData(f);

        try{
          const res = await fetch('{{ route('license.upload') }}', {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: fd
          });
          const j = await res.json();
          if(!j.ok) throw new Error(j.message || 'Upload failed');

          flash('อัปโหลดสำเร็จ', true);

          const now = new Date();
          const uploaded = now.toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'})
                         + ' ' + now.toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
          const fileUrl = j.path ? ('{{ asset('storage') }}/' + j.path) : '#';

          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td class="text-truncate" style="max-width:340px">
              <a href="${fileUrl}" target="_blank" class="text-decoration-underline">${j.path}</a>
            </td>
            <td>${fd.get('number')}</td>
            <td>${fd.get('expire')}</td>
            <td class="small text-secondary">${uploaded}</td>
            <td class="text-end">
              <a href="${fileUrl}" target="_blank" class="btn btn-outline-gold btn-sm">
                <i class="bi bi-box-arrow-up-right"></i>
              </a>
            </td>`;
          rows.prepend(tr);

          f.reset();
        }catch(err){
          flash(err.message || 'Upload failed', false);
        }
      });
    })();
  </script>
</body>
</html>
