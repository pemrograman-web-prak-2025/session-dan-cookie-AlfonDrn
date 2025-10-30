<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Workout</title>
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
    @if($errors->any())
      <div class="alert alert-danger"><strong>Periksa lagi:</strong>
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <div class="card shadow-sm {{ $cardClass }}">
      <div class="card-body">
        <h1 class="h4 mb-3">Tambah Workout</h1>
        <form method="post" action="{{ route('workouts.store') }}" class="row g-3">
          @csrf
          <div class="col-md-4">
            <label class="form-label">Tanggal</label>
            <input type="date" name="workout_date"
                  value="{{ old('workout_date', now()->toDateString()) }}"
                  class="form-control @error('workout_date') is-invalid @enderror" required>
            @error('workout_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-4">
            <label class="form-label">Jenis</label>
            <input name="type" value="{{ old('type') }}" class="form-control" placeholder="mis. Lari" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Durasi (menit)</label>
            <input type="number" name="duration" value="{{ old('duration',30) }}" min="1" max="1440" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Intensitas</label>
            <select name="intensity" class="form-select" required>
              @foreach(['low','medium','high'] as $opt)
                <option value="{{ $opt }}" @selected(old('intensity','medium')===$opt)>{{ ucfirst($opt) }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">Catatan</label>
            <textarea name="notes" class="form-control" rows="3" placeholder="opsional">{{ old('notes') }}</textarea>
          </div>
          <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('workouts.index') }}" class="btn {{ $btnOutline }}">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
