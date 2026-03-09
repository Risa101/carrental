<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin — Customers</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="{{ asset('css/admin-customers.css') }}" rel="stylesheet">
</head>
<body>
@include('layouts.navbar')

<div class="container-xxl py-3 admin-shell">
  @include('layouts.sidebar')
  <main class="content">

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
      <div>
        <div class="small text-uppercase muted">Customers</div>
        <h1 class="h4 m-0">Customers Management</h1>
      </div>

      
     <form class="d-flex gap-2" method="get" action="{{ route('admin.customers') }}">

        <input name="q" value="{{ request('q') }}" class="control" placeholder="Search name/email/phone">
        <select name="status" class="form-select control sel-status">
          <option value="">All status</option>
          <option value="ACTIVE"     @selected(request('status')==='ACTIVE')>ACTIVE</option>
          <option value="SUSPENDED"  @selected(request('status')==='SUSPENDED')>SUSPENDED</option>
        </select>
        <button class="btn btn-outline-light">Search</button>
      </form>
    </div>

    <div class="panel p-3">
      <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
          <thead>
          <tr>
            <th>Customer</th>
            <th>Email / Phone</th>
            <th>Since</th>
            <th>Bookings</th>
            <th>Total Spend</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
          </thead>
          <tbody>
  @forelse($customers as $c)
    <tr>
      <td>
        <a href="{{ url('/admin/customers/'.$c->id) }}" class="text-white d-flex align-items-center">
          <img class="avatar me-2" src="{{ $c->avatar }}" alt="avatar">
          <span class="fw-semibold text-decoration-underline">{{ $c->name }}</span>
        </a>
      </td>
      <td class="small">
        {{ $c->email }}<br><span class="text-secondary">{{ $c->phone }}</span>
      </td>
      <td>{{ \Carbon\Carbon::parse($c->created_at)->format('d M Y') }}</td>
      <td>{{ $c->total_bookings }}</td>
      <td>฿{{ number_format($c->total_spend,0) }}</td>
      <td>
        @php $status = $c->status ?: 'ACTIVE'; @endphp
        <span class="badge {{ $status==='ACTIVE'?'bg-success':'bg-secondary' }}">{{ $status }}</span>
      </td>
      <td class="text-end">
        <button class="btn btn-sm btn-outline-light me-1"><i class="bi bi-envelope"></i></button>
        <button class="btn btn-sm btn-outline-warning"><i class="bi bi-exclamation-triangle"></i></button>
      </td>
    </tr>
  @empty
    <tr><td colspan="7" class="text-center text-muted">No customers found</td></tr>
  @endforelse
</tbody>


<div class="mt-2">
  {{ $customers->links() }}
</div>

        </table>
      </div>

      <div class="mt-2">
        {{ $customers->links() }}
      </div>
    </div>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
