<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="api-token" content="{{ auth()->user()->api_token ?? '' }}">
    <title>Lumbung Beras Desa (P01) - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Lumbung Desa P01</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">Rekap & Indikator</a>
                </li>
                @if(auth()->user()->role === 'petugas')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gudang.*') ? 'active fw-bold' : '' }}" href="{{ route('gudang.index') }}">Master Gudang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jenis_beras.*') ? 'active fw-bold' : '' }}" href="{{ route('jenis_beras.index') }}">Master Jenis Beras</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('transaksi.*') ? 'active fw-bold' : '' }}" href="{{ route('transaksi.index') }}">Transaksi Beras</a>
                </li>
                @endif
            </ul>
            <div class="d-flex align-items-center text-white gap-3">
                <span class="badge bg-light text-success text-uppercase">{{ auth()->user()->role }}</span>
                <small>{{ auth()->user()->name }}</small>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    const token = document.querySelector('meta[name="api-token"]').getAttribute('content');
    axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
    axios.defaults.headers.common['Accept'] = 'application/json';
</script>
@stack('scripts')
</body>
</html>
