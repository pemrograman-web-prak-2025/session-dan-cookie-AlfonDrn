<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Workout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.container-narrow{max-width:920px}</style>
</head>

@php
$isDark = request()->cookie('theme', 'light') === 'dark';
// Kumpulan kelas siap pakai
$bodyClass  = $isDark ? 'bg-dark text-light' : 'bg-light';
$cardClass  = $isDark ? 'bg-dark border-secondary text-light' : 'bg-white';
$tableClass = $isDark ? 'table table-dark table-striped align-middle mb-0'
                      : 'table table-striped table-bordered align-middle mb-0';
$theadClass = $isDark ? '' : 'table-light';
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
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="card shadow-sm mb-3 {{ $cardClass }}">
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
        <a href="{{ route('workouts.index') }}" class="link-dark text-decoration-underline">Reset</a>
      </div>
    @endif

    <div class="card shadow-sm {{ $cardClass }}">
      <div class="table-responsive">
        <table class="{{ $tableClass }}">
          <thead class="{{ $theadClass }}">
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
