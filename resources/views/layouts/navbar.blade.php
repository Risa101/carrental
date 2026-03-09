<nav class="navbar navbar-dark navbar-expand-lg sc-navbar">
  <div class="container-xxl py-2">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">SUPER&nbsp;CAR</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#scNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div id="scNav" class="collapse navbar-collapse">
      @php
        $isAdmin = session('admin_id');
        $user    = session('user');   // ['id','name','email',...]
        $onAdmin = request()->is('admin*');
      @endphp

    
      <ul class="navbar-nav me-auto align-items-lg-center gap-3">
        @if ($onAdmin)
          <li class="nav-item"><span class="nav-link text-white-50">Admin Panel</span></li>
        @else
          <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
         <a class="nav-link" href="{{ route('bookings.index') }}">Bookings</a>

          <li class="nav-item"><a class="nav-link" href="{{ route('promo') }}">Promotions</a></li>
        @endif
      </ul>

   
      <ul class="navbar-nav ms-auto align-items-lg-center gap-3">
        @if ($isAdmin)
          
          <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-light">Dashboard</a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.logout') }}" class="btn btn-sm btn-gold ms-lg-1 text-dark">Logout</a>
          </li>

        @elseif ($user)
          
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              <span class="sc-avatar">
                @php
                  $name = trim($user['name'] ?? 'User');
                  $initials = strtoupper(collect(explode(' ', $name))->map(fn($p)=>mb_substr($p,0,1))->take(2)->implode(''));
                @endphp
                <span class="sc-initials">{{ $initials }}</span>
              </span>
              <span class="sc-username">{{ $name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end sc-dropdown">
              <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}" class="px-3 pb-2">@csrf
                  <button class="btn btn-sm w-100 btn-outline-gold">Sign out</button>
                </form>
              </li>
            </ul>
          </li>

        @else
          {{-- ยังไม่ล็อกอิน --}}
          <li class="nav-item"><a class="btn btn-sm btn-outline-gold" href="{{ route('login') }}">Sign in</a></li>
          <li class="nav-item"><a class="btn btn-sm btn-gold ms-lg-1" href="{{ route('register') }}">Create account</a></li>
        @endif
      </ul>
    </div>
  </div>
</nav>

<style>
  .sc-navbar{background:#0d0d0d; border-bottom:1px solid #2e2728; backdrop-filter: blur(10px);}
  .navbar-brand{color:#fff!important; letter-spacing:.02em}
  .nav-link{color:#fff!important; opacity:.92}
  .nav-link:hover{opacity:1}
  .btn-gold{background:#d6b35f;color:#111;border:none}
  .btn-gold:hover{background:#f0d98a;color:#111}
  .btn-outline-gold{border:1px solid #d6b35f;color:#d6b35f}
  .btn-outline-gold:hover{background:#d6b35f;color:#111}

  /* Avatar วงกลม + ตัวอักษรย่อ */
  .sc-avatar{
    width:32px;height:32px;border-radius:50%;
    background:#2a2324;border:1px solid #3a2f30; display:inline-flex;
    align-items:center;justify-content:center; position:relative; overflow:hidden;
  }
  .sc-initials{font-size:.85rem;color:#e7e7e7; font-weight:700; line-height:1;}
  .sc-username{color:#fff; font-weight:700}
  .dropdown-toggle::after{margin-left:.35rem;}

  /* Dropdown */
  .sc-dropdown{background:#141113; border:1px solid #2e2728}
  .sc-dropdown .dropdown-item{color:#f5f5f5}
  .sc-dropdown .dropdown-item:hover{background:#1a1516}
  .sc-dropdown .dropdown-divider{border-color:#2e2728}
</style>
