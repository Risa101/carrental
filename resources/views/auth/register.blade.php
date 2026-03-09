<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SuperCar — Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>

  @include('layouts.navbar')

  <section class="auth-wrap">
    <div class="auth-card">
      <div class="text-center mb-3">
        <h1 class="h4 fw-bold">Create Account</h1>
        <div class="small muted">For customers only</div>
      </div>

      <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div class="mb-2">
          <label class="form-label small">Full name</label>
          <input type="text" name="name" class="control w-100" placeholder="John Doe" required>
        </div>
        <div class="mb-2">
          <label class="form-label small">Phone (optional)</label>
          <input type="text" name="phone" class="control w-100" placeholder="08x-xxx-xxxx">
        </div>
        <div class="mb-2">
          <label class="form-label small">Email</label>
          <input type="email" name="email" class="control w-100" placeholder="you@example.com" required>
        </div>
        <div class="mb-2">
          <label class="form-label small">Password</label>
          <input type="password" name="password" class="control w-100" placeholder="••••••••" required>
        </div>
        <div class="mb-3">
          <label class="form-label small">Confirm Password</label>
          <input type="password" name="password_confirmation" class="control w-100" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-gold w-100 fw-semibold">Create Account</button>
      </form>

      <div class="text-center small mt-3">
        Already have an account? 
        <a href="{{ route('login') }}" class="text-decoration-underline" style="color:var(--gold)">Sign in</a>
      </div>
    </div>
  </section>
</body>
</html>
