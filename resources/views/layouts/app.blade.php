<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tabungan Digital - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f7f9fc; }
        .card { border-radius: 12px; }
        .nav-brand { font-weight:700; letter-spacing: .4px; }
    </style>

    @stack('head')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand nav-brand" href="{{ url('/transactions') }}">Cuan-Cuan💸</a>

    <div class="collapse navbar-collapse">
      @auth
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('transactions.index') }}">Transaksi</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('reports.index') }}">Laporan</a></li>
      </ul>

      <div class="d-flex ms-auto">
        <span class="navbar-text text-light me-3">Hi, {{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light btn-sm">Logout</button>
        </form>
      </div>
      @endauth

      @guest
      <div class="ms-auto">
        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">Login</a>
        <a href="{{ route('register') }}" class="btn btn-light btn-sm">Register</a>
      </div>
      @endguest
    </div>
  </div>
</nav>

<div class="container my-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
