<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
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
    @if($errors->any())
      <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm {{ $cardClass }}">
          <div class="card-body">
            <h1 class="h4 mb-3">Buat Akun</h1>
            <form method="post" action="{{ route('register.post') }}" class="row g-3">
              @csrf
              <div class="col-12">
                <label class="form-label">Nama</label>
                <input name="name" value="{{ old('name') }}" class="form-control" required>
              </div>
              <div class="col-12">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Konfirmasi</label>
                <input type="password" name="password_confirmation" class="form-control" required>
              </div>
              <div class="col-12 d-grid gap-2">
                <button class="btn btn-primary">Daftar</button>
                <a class="btn btn-outline-secondary" href="{{ route('login') }}">Sudah punya akun</a>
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
