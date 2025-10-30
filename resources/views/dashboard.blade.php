<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.container-narrow{max-width:920px}</style>
</head>

@php
$isDark = request()->cookie('theme', 'light') === 'dark';
// Kumpulan kelas siap pakai
$bodyClass  = $isDark ? 'bg-dark text-light' : 'bg-light';
$cardClass  = $isDark ? 'bg-dark border-secondary text-light' : 'bg-white';
$btnOutline = $isDark ? 'btn-outline-light' : 'btn-outline-dark';
@endphp

<body class="{{ $bodyClass }}">
  <nav class="navbar {{ $isDark ? 'bg-dark navbar-dark' : 'bg-white' }} border-bottom sticky-top">
    <div class="container container-narrow d-flex align-items-center justify-content-between">
      <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Workout Log</a>

      <div class="d-flex gap-2 align-items-center">
        <div class="btn-group me-2">
          <a href="{{ route('theme.set','light') }}" class="btn btn-sm {{ $isDark ? 'btn-outline-light' : 'btn-outline-secondary' }}">Light</a>
          <a href="{{ route('theme.set','dark')  }}" class="btn btn-sm {{ $isDark ? 'btn-light' : 'btn-outline-secondary' }}">Dark</a>
        </div>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('workouts.index') }}">Data</a>
        <a class="btn btn-sm btn-primary" href="{{ route('workouts.create') }}">Tambah</a>
        <form method="post" action="{{ route('logout') }}" class="ms-1">@csrf
          <button class="btn btn-sm btn-outline-danger">Logout</button>
        </form>
      </div>
    </div>
  </nav>

  <main class="container container-narrow py-4">
    @if(session('success'))
      <div class="alert {{ $isDark ? 'alert-secondary' : 'alert-success' }}">
        {{ session('success') }}
      </div>
    @endif
    <div class="card shadow-sm {{ $cardClass }}">
      <div class="card-body">
        <h1 class="h3">Dashboard</h1>
        <p class="{{ $isDark ? 'text-secondary' : 'text-muted' }} mb-4">
          Selamat datang, {{ auth()->user()->name }}!
        </p>
        <a class="btn btn-primary" href="{{ route('workouts.index') }}">Lihat Data Workout</a>
        <a class="btn btn-outline-primary" href="{{ route('workouts.create') }}">Tambah Workout</a>
      </div>
    </div>
  </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
