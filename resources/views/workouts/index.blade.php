<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Workout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{background:#f8fafc}.container-narrow{max-width:920px}</style>
</head>
<body>
<nav class="navbar bg-white border-bottom sticky-top">
  <div class="container container-narrow">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Workout Log</a>
    <div class="d-flex gap-2">
      <a class="btn btn-sm btn-outline-primary" href="{{ route('dashboard') }}">Dashboard</a>
      <a class="btn btn-sm btn-primary" href="{{ route('workouts.create') }}">Tambah</a>
      <form method="post" action="{{ route('logout') }}">@csrf
        <button class="btn btn-sm btn-outline-danger">Logout</button>
      </form>
    </div>
  </div>
</nav>

<main class="container container-narrow py-4">
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <div class="card shadow-sm mb-3">
    <div class="card-body">
      <form class="row g-2 align-items-end" method="get" action="{{ route('workouts.index') }}">
        <div class="col-md-4">
          <label class="form-label">Cari (jenis/notes)</label>
          <input name="q" value="{{ $q }}" class="form-control" placeholder="mis. lari">
        </div>
        <div class="col-md-3">
          <label class="form-label">Dari</label>
          <input type="date" name="from" value="{{ $from ?? '' }}" class="form-control">
        </div>
        <div class="col-md-3">
          <label class="form-label">Sampai</label>
          <input type="date" name="to" value="{{ $to ?? '' }}" class="form-control">
        </div>
        <div class="col-md-2 d-grid">
          <button class="btn btn-outline-secondary">Terapkan</button>
        </div>
      </form>
    </div>
  </div>

  @if(isset($totalSesi))
    <div class="alert alert-info d-flex justify-content-between">
      <div><strong>Rekap:</strong> Sesi {{ $totalSesi }} | Durasi {{ $totalMenit }} menit</div>
      <a href="{{ route('workouts.index') }}" class="link-dark">Reset</a>
    </div>
  @endif

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:130px">Tanggal</th>
            <th>Jenis</th>
            <th style="width:130px">Durasi</th>
            <th style="width:120px">Intensitas</th>
            <th>Catatan</th>
            <th style="width:140px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($list as $w)
            <tr>
              <td>{{ $w->workout_date }}</td>
              <td class="fw-semibold">{{ $w->type }}</td>
              <td>{{ $w->duration }} menit</td>
              <td>
                <span class="badge text-bg-{{ $w->intensity==='high'?'danger':($w->intensity==='medium'?'warning':'success') }}">
                  {{ ucfirst($w->intensity) }}
                </span>
              </td>
              <td>{{ $w->notes }}</td>
              <td>
                <div class="d-flex gap-2">
                  <a class="btn btn-sm btn-outline-primary" href="{{ route('workouts.edit',$w) }}">Edit</a>
                  <form method="post" action="{{ route('workouts.destroy',$w) }}" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-body">
      {{ $list->links() }}
    </div>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
