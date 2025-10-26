<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{background:#f8fafc}.container-narrow{max-width:920px}</style>
</head>
<body>
<nav class="navbar bg-white border-bottom sticky-top">
  <div class="container container-narrow">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Workout Log</a>
    <div class="d-flex gap-2">
      <a class="btn btn-sm btn-outline-primary" href="{{ route('workouts.index') }}">Data</a>
      <a class="btn btn-sm btn-primary" href="{{ route('workouts.create') }}">Tambah</a>
      <form method="post" action="{{ route('logout') }}">@csrf
        <button class="btn btn-sm btn-outline-danger">Logout</button>
      </form>
    </div>
  </div>
</nav>

<main class="container container-narrow py-4">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  <div class="card shadow-sm">
    <div class="card-body">
      <h1 class="h3">Dashboard</h1>
      <p class="text-muted mb-4">Selamat datang, {{ auth()->user()->name }}!</p>
      <a class="btn btn-primary" href="{{ route('workouts.index') }}">Lihat Data Workout</a>
      <a class="btn btn-outline-primary" href="{{ route('workouts.create') }}">Tambah Workout</a>
    </div>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
