<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{background:#f8fafc}.container-narrow{max-width:920px}</style>
</head>

@php
  $isDark     = request()->cookie('theme','light') === 'dark';
  $bodyClass  = $isDark ? 'bg-dark text-light' : 'bg-light';
  $cardClass  = $isDark ? 'bg-dark border-secondary text-light' : 'bg-white';
  $btnOutline = $isDark ? 'btn-outline-light' : 'btn-outline-dark';
@endphp

<body class="{{ $bodyClass }}">
  <main class="container container-narrow py-4">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any())
      <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm {{ $cardClass }}">
          <div class="card-body">
            <h1 class="h4 mb-3">Login</h1>
            <form method="post" action="{{ route('login.post') }}" class="row g-3">
              @csrf
              <div class="col-12">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
              </div>
              <div class="col-12">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="col-12 d-grid gap-2">
                <button class="btn btn-primary">Masuk</button>
                <a class="btn btn-outline-secondary" href="{{ route('register') }}">Buat Akun</a>
              </div>
              <div class="col-12 form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                <label class="form-check-label" for="remember">Ingatkan saya (remember me)</label>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
