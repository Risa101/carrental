<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SuperCar — Sign in</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

  @include('layouts.navbar')

  <section class="auth-wrap">
    <div class="auth-card">
      <div class="text-center mb-3">
        <div class="small text-uppercase muted">Sign in</div>
        <h1 class="h4 fw-bold mt-1">Welcome back</h1>
      </div>

      <form method="POST" action="{{ route('login.post') }}" novalidate>
        @csrf
        <div class="mb-2">
          <label class="form-label small">Email</label>
          <input type="email" name="email" class="control w-100" placeholder="you@example.com" required>
        </div>
        <div class="mb-2">
          <label class="form-label small">Password</label>
          <input type="password" name="password" class="control w-100" placeholder="••••••••" required>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Remember me</label>
          </div>
          <a class="small muted" href="#">Forgot password?</a>
        </div>
        <button type="submit" class="btn btn-gold w-100 fw-semibold">Sign in</button>
      </form>

      <div class="divider my-3"></div>

      <div class="text-center small">
        New here? <a href="{{ route('register') }}" class="text-decoration-underline" style="color:var(--gold)">Create account</a>
      </div>
    </div>
  </section>

  <footer class="py-4 text-center" style="border-top:1px solid var(--stroke);color:var(--muted)">
    © 2025 SuperCar. All rights reserved.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
