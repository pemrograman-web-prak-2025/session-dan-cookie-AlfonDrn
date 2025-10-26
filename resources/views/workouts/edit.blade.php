<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Workout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{background:#f8fafc}.container-narrow{max-width:920px}</style>
</head>
<body>
<nav class="navbar bg-white border-bottom sticky-top">
  <div class="container container-narrow">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Workout Log</a>
    <div class="d-flex gap-2">
      <a class="btn btn-sm btn-outline-primary" href="{{ route('workouts.index') }}">Data</a>
      <form method="post" action="{{ route('logout') }}">@csrf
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

  <div class="card shadow-sm">
    <div class="card-body">
      <h1 class="h4 mb-3">Edit Workout</h1>
      <form method="post" action="{{ route('workouts.update',$workout) }}" class="row g-3">
        @csrf @method('PUT')
        <div class="col-md-4">
          <label class="form-label">Tanggal</label>
          <input type="date" name="workout_date" value="{{ old('workout_date',$workout->workout_date) }}" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Jenis</label>
          <input name="type" value="{{ old('type',$workout->type) }}" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Durasi (menit)</label>
          <input type="number" name="duration" value="{{ old('duration',$workout->duration) }}" min="1" max="1440" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Intensitas</label>
          <select name="intensity" class="form-select" required>
            @foreach(['low','medium','high'] as $opt)
              <option value="{{ $opt }}" @selected(old('intensity',$workout->intensity)===$opt)>{{ ucfirst($opt) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Catatan</label>
          <textarea name="notes" class="form-control" rows="3">{{ old('notes',$workout->notes) }}</textarea>
        </div>
        <div class="col-12 d-flex gap-2">
          <button class="btn btn-primary">Update</button>
          <a href="{{ route('workouts.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
