<aside class="sidebar">
  <div class="brand">Admin Panel</div>

  <nav class="nav flex-column gap-1 mt-3">
    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
       href="{{ route('admin.dashboard') }}">
      <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>

    <a class="nav-link {{ request()->routeIs('admin.options.*') ? 'active' : '' }}"
       href="{{ route('admin.options.index') }}">
      <i class="bi bi-sliders me-2"></i> Options
    </a>

    <a class="nav-link {{ request()->routeIs('admin.cars') ? 'active' : '' }}"
       href="{{ route('admin.cars') }}">
      <i class="bi bi-car-front-fill me-2"></i> Cars Management
    </a>

    <a class="nav-link {{ request()->routeIs('admin.customers') ? 'active' : '' }}"
       href="{{ route('admin.customers') }}">
      <i class="bi bi-people-fill me-2"></i> Customers Management
    </a>

    <a class="nav-link {{ request()->routeIs('admin.bookings') ? 'active' : '' }}"
       href="{{ route('admin.bookings') }}">
      <i class="bi bi-journal-bookmark-fill me-2"></i> Bookings
    </a>

    <a class="nav-link {{ request()->routeIs('admin.promotions') ? 'active' : '' }}"
       href="{{ route('admin.promotions') }}">
      <i class="bi bi-gift-fill me-2"></i> Promotions
    </a>

    <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}"
       href="{{ route('admin.reports') }}">
      <i class="bi bi-bar-chart-line-fill me-2"></i> Reports
    </a>
  </nav>

  <hr class="my-4" />

  <div class="small muted fw-semibold mb-2">Quick actions</div>
  <div class="d-grid gap-2">
    <a class="btn btn-sm btn-gold shadow-sm" href="{{ route('admin.promotions') }}">
      <i class="bi bi-megaphone me-1"></i> New promo
    </a>
    <a class="btn btn-sm btn-outline-light shadow-sm" href="{{ route('admin.bookings') }}">
      <i class="bi bi-plus-circle me-1"></i> Create booking
    </a>
  </div>
</aside>

<style>
  :root{
    --bg:#0a0a0a; --panel:#141113; --stroke:#2e2728;
    --text:#f8f8f8; --muted:#cfcfcf; --gold:#d6b35f; --gold-2:#f0d98a;
  }

  .sidebar{
    width:260px;
    background:linear-gradient(180deg,#1a1516,#141113);
    border:1px solid var(--stroke);
    border-radius:1rem;
    padding:22px 18px 28px;
    position:sticky; top:56px;
    min-height:calc(100vh - 56px);
    display:flex; flex-direction:column;
  }

  .sidebar .brand{
    color:#fff;
    font-weight:700;
    font-size:1.1rem;
    letter-spacing:.3px;
    margin-bottom:4px;
  }

  .sidebar hr{ border-color:var(--stroke); margin:20px 0; }
  .sidebar .muted{ color:var(--muted); }

  .sidebar .nav-link{
    display:flex; align-items:center; gap:.75rem;
    color:#f0f0f0; text-decoration:none;
    font-weight:500;
    font-size:0.95rem;
    line-height:1.3;
    padding:.65rem .95rem;
    margin:.2rem 0;
    border-radius:12px;
    border:1px solid transparent;
    background:transparent;
    transition:all .18s ease;
  }

  .sidebar .nav-link .bi{ font-size:1.1rem; opacity:.9; }

  /* Hover */
  .sidebar .nav-link:hover{
    background:rgba(255,255,255,.04);
    border-color:rgba(255,255,255,.05);
    color:#fff;
  }

  /* Active */
  .sidebar .nav-link.active{
    background:rgba(255,255,255,.06);
    border:1px solid rgba(255,255,255,.08);
    box-shadow:inset 0 0 0 1px rgba(255,255,255,.05);
    color:#fff;
  }

  /* ปุ่ม Quick actions */
  .btn-gold{
    background:var(--gold);
    border:1px solid var(--gold-2);
    color:#1a1416;
    font-weight:600;
    border-radius:8px;
  }
  .btn-gold:hover{ filter:brightness(.95); color:#1a1416; }
  .btn-outline-light{
    border:1px solid #ccc;
    color:#f8f8f8;
    border-radius:8px;
  }
  .btn-outline-light:hover{ background:rgba(255,255,255,.05); }

  @media (max-width:991.98px){
    .sidebar{ position:static; min-height:auto; width:100%; }
  }
</style>
