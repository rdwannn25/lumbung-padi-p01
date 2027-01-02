<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="api-token" content="{{ auth()->user()->api_token ?? '' }}">
  <title>@yield('title') — e-Leuit Lumbung Padi Desa</title>
  <script>
    (function () {
      try {
        var t = localStorage.getItem('eleuit-theme');
        if (t === 'light' || t === 'dark') {
          document.documentElement.setAttribute('data-theme', t);
        }
      } catch (_) {}
    })();
  </script>
  <link rel="stylesheet" href="{{ asset('css/workspace.css') }}">
</head>
<body>
  @php
    $role = auth()->user()->role;
    $lumbung = request()->attributes->get('lumbung');
    $roleLabel = $role === 'petani' ? 'Petani' : (in_array($role, ['pengurus_lumbung','petugas']) ? 'Pengurus lumbung' : 'Admin desa');
  @endphp
  <header class="mobile-head">
    <a href="{{ route('dashboard') }}">@include('partials.brand')</a>
    <button type="button" id="open-nav" aria-controls="side" aria-expanded="false">&#9776; &nbsp;Menu</button>
  </header>
  <div class="backdrop" hidden></div>
  <aside id="side">
    <div class="identity">
      <a href="{{ route('dashboard') }}">@include('partials.brand')</a>
      <button type="button" id="close-nav" aria-label="Tutup menu">&times;</button>
    </div>
    <div class="account"><b>{{ auth()->user()->name }}</b><span>{{ $roleLabel }}</span>
      @if($lumbung)
        <span class="block mt-2 break-words">{{ $lumbung->kode_gudang }} · {{ $lumbung->nama_gudang }}</span>
      @endif
    </div>
    <nav aria-label="Menu e-Leuit" class="flex flex-col gap-1.5">
        <span class="caption">Menu Utama</span>
        <a href="{{ route('dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}">
          
          <span>Dasbor</span>
        </a>

        @if($role === 'petani')
        <a href="{{ route('petani.profil') }}" aria-current="{{ request()->routeIs('petani.profil*') ? 'page' : 'false' }}">
          <span>Biodata Petani</span>
        </a>
        <a href="{{ route('admin.gudang.index') }}"
   aria-current="{{ request()->routeIs('admin.gudang.*') ? 'page' : 'false' }}">
    <span>Data Gudang</span>
</a>
          <a href="{{ route('petani.setor.index') }}" aria-current="{{ request()->routeIs('petani.setor.*') ? 'page' : 'false' }}">
            
            <span>Setor Gabah</span>
          </a>
          <a href="{{ route('petani.penarikan.index') }}" aria-current="{{ request()->routeIs('petani.penarikan.*') ? 'page' : 'false' }}">
            
            <span>Penarikan Beras</span>
          </a>
          <a href="{{ route('petani.riwayat.index') }}" aria-current="{{ request()->routeIs('petani.riwayat.*') ? 'page' : 'false' }}">
            
            <span>Riwayat Simpanan</span>
          </a>
        @elseif(in_array($role, ['pengurus_lumbung', 'petugas']))
        <a href="{{ route('admin.gudang.index') }}"
   aria-current="{{ request()->routeIs('admin.gudang.*') ? 'page' : 'false' }}">
    <span>Lumbung Saya</span>
</a>
          <a href="{{ route('pengurus.petani.index') }}" aria-current="{{ request()->routeIs('pengurus.petani.*') ? 'page' : 'false' }}">
            
            <span>Petani Terdaftar</span>
          </a>
          <a href="{{ route('jenis_beras.index') }}" aria-current="{{ request()->routeIs('jenis_beras.*') ? 'page' : 'false' }}">
            
            <span>Jenis Beras</span>
          </a>
          <a href="{{ route('transaksi.index') }}" aria-current="{{ request()->routeIs('transaksi.*') ? 'page' : 'false' }}">
            
            <span>Transaksi Beras</span>
          </a>
        @else
          <a href="{{ route('admin.gudang.index') }}" aria-current="{{ request()->routeIs('admin.gudang.*') ? 'page' : 'false' }}">
            
            <span>Data Gudang</span>
          </a>
          <a href="{{ route('admin.rekap_stok.index') }}" aria-current="{{ request()->routeIs('admin.rekap_stok.*') ? 'page' : 'false' }}">
            
            <span>Rekap Stok Desa</span>
          </a>
          <a href="{{ route('admin.distribusi.index') }}" aria-current="{{ request()->routeIs('admin.distribusi.*') ? 'page' : 'false' }}">
            
            <span>Distribusi Warga</span>
          </a>
          <a href="{{ route('admin.petani.index') }}" aria-current="{{ request()->routeIs('admin.petani.*') ? 'page' : 'false' }}">
            
            <span>Petani Terdaftar</span>
          </a>
          <a href="{{ route('admin.users.index') }}" aria-current="{{ request()->routeIs('admin.users.*') ? 'page' : 'false' }}">
            
            <span>Kelola Pengguna</span>
          </a>
        @endif

        @if(in_array($role, ['admin_desa', 'petani'], true))
          <div class="report-links">
            <span class="caption">Transparansi &amp; Pantauan</span>
            <a href="{{ route('jenis_beras.index') }}" aria-current="{{ request()->routeIs('jenis_beras.*') ? 'page' : 'false' }}">
              <span>Jenis Beras</span>
            </a>
            <a href="{{ route('transaksi.index') }}" aria-current="{{ request()->routeIs('transaksi.*') ? 'page' : 'false' }}">
              
              <span>{{ $role === 'admin_desa' ? 'Audit Transaksi Beras' : 'Riwayat Transaksi Beras' }}</span>
            </a>
          </div>
        @endif

        @if(in_array($role, ['admin_desa','pengurus_lumbung','petugas','pimpinan'], true))
          <a href="{{ route('laporan.desa') }}"><span>{{ $lumbung ? 'Laporan Lumbung' : 'Laporan Desa' }}</span></a>
        @endif
        @unless($lumbung)
        <a href="{{ route('home') }}" class="home-link">
          
          <span>Beranda</span>
        </a>
        @endunless
      </nav>
    <div class="settings">
      @if(app()->environment('local') && ! $lumbung)
      <form action="{{ route('demo.switch_role') }}" method="POST" class="flex flex-col gap-1">
        @csrf
        <label for="switch-role" class="font-label text-label-sm text-on-surface-variant">Ganti Peran Demo</label>
        <select id="switch-role" name="role" onchange="this.form.submit()" class="px-2.5 py-1.5 rounded-DEFAULT border border-outline-variant bg-surface-container-low text-on-surface font-body text-body-sm">
          <option value="petani" {{ $role === 'petani' ? 'selected' : '' }}>Petani Mitra</option>
          <option value="pengurus_lumbung" {{ in_array($role, ['pengurus_lumbung', 'petugas']) ? 'selected' : '' }}>Pengurus Lumbung</option>
          <option value="admin_desa" {{ $role === 'admin_desa' ? 'selected' : '' }}>Admin Desa</option>
        </select>
      </form>
      @endif
      <div class="actions">
        <button type="button" data-theme-toggle-btn><span data-theme-label>Mode gelap</span></button>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit">Keluar</button>
        </form>
      </div>
    </div>
  </aside>
  <main class="workspace">
    @yield('content')
  </main>
  <script src="{{ asset('js/workspace.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script>
    const token = document.querySelector('meta[name="api-token"]').content;
    if (window.axios) {
      if (token) axios.defaults.headers.common.Authorization = 'Bearer ' + token;
      axios.defaults.headers.common.Accept = 'application/json';
    }
  </script>
  @stack('scripts')
</body>
</html>