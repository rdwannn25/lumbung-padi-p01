<!DOCTYPE html>
<html lang="id" data-theme="dark">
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
  <style>
    :root,
    [data-theme="dark"] {
      color-scheme: dark;
      --c-bg: 12 18 14;
      --c-on-bg: 255 255 255;
      --c-surface: 20 29 23;
      --c-on-surface: 255 255 255;
      --c-surface-low: 17 26 20;
      --c-surface-ctr: 24 35 28;
      --c-on-variant: 156 168 160;
      --c-outline: 35 48 39;

      --c-primary: 167 209 86;
      --c-on-primary: 12 18 14;
      --c-primary-hover: 184 224 104;
      --c-primary-ctr: 43 79 42;
      --c-on-primary-ctr: 154 209 92;

      --c-secondary: 229 169 60;
      --c-on-secondary: 12 18 14;
      --c-secondary-hover: 212 149 43;
      --c-secondary-ctr: 61 48 24;
      --c-on-secondary-ctr: 229 169 60;

      --c-tertiary: 212 163 115;
      --c-on-tertiary: 12 18 14;
      --c-tertiary-ctr: 82 59 41;
      --c-on-tertiary-ctr: 212 163 115;

      --c-error: 226 133 118;
      --c-on-error: 12 18 14;
      --c-error-ctr: 74 35 30;
      --c-on-error-ctr: 245 183 173;
    }

    [data-theme="light"] {
      color-scheme: light;
      --c-bg: 244 245 239;
      --c-on-bg: 19 29 22;
      --c-surface: 255 255 255;
      --c-on-surface: 19 29 22;
      --c-surface-low: 240 242 234;
      --c-surface-ctr: 234 236 227;
      --c-on-variant: 81 96 85;
      --c-outline: 211 217 204;

      --c-primary: 56 90 18;
      --c-on-primary: 255 255 255;
      --c-primary-hover: 45 73 14;
      --c-primary-ctr: 227 238 209;
      --c-on-primary-ctr: 44 76 14;

      --c-secondary: 127 81 5;
      --c-on-secondary: 255 255 255;
      --c-secondary-hover: 102 66 29;
      --c-secondary-ctr: 248 235 208;
      --c-on-secondary-ctr: 127 81 5;

      --c-tertiary: 102 66 29;
      --c-on-tertiary: 255 255 255;
      --c-tertiary-ctr: 241 228 214;
      --c-on-tertiary-ctr: 102 66 29;

      --c-error: 156 48 34;
      --c-on-error: 255 255 255;
      --c-error-ctr: 246 223 219;
      --c-on-error-ctr: 156 48 34;
    }

    body input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="range"]),
    body select,
    body textarea {
      background-color: rgb(var(--c-surface-low));
      color: rgb(var(--c-on-surface));
      border-color: rgb(var(--c-outline));
    }
    body input::placeholder,
    body textarea::placeholder {
      color: rgb(var(--c-on-variant));
    }
    body input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="range"]):focus,
    body select:focus,
    body textarea:focus {
      border-color: rgb(var(--c-primary));
      box-shadow: 0 0 0 2px rgb(var(--c-primary-ctr));
      outline: none;
    }
    body input[type="checkbox"],
    body input[type="radio"] {
      accent-color: rgb(var(--c-primary));
    }

    .material-symbols-outlined {
      display: inline-block; width: 1em; height: 1em; line-height: 1 !important;
      box-sizing: content-box; overflow: hidden; white-space: nowrap;
      direction: ltr; vertical-align: middle;
    }
    [hidden] { display: none !important; }
  </style>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: ['class', '[data-theme="dark"]'],
      theme: {
        extend: {
          colors: {
            'primary': 'rgb(var(--c-primary) / <alpha-value>)',
            'on-primary': 'rgb(var(--c-on-primary) / <alpha-value>)',
            'primary-hover': 'rgb(var(--c-primary-hover) / <alpha-value>)',
            'primary-container': 'rgb(var(--c-primary-ctr) / <alpha-value>)',
            'on-primary-container': 'rgb(var(--c-on-primary-ctr) / <alpha-value>)',
            'secondary': 'rgb(var(--c-secondary) / <alpha-value>)',
            'on-secondary': 'rgb(var(--c-on-secondary) / <alpha-value>)',
            'secondary-hover': 'rgb(var(--c-secondary-hover) / <alpha-value>)',
            'secondary-container': 'rgb(var(--c-secondary-ctr) / <alpha-value>)',
            'on-secondary-container': 'rgb(var(--c-on-secondary-ctr) / <alpha-value>)',
            'tertiary': 'rgb(var(--c-tertiary) / <alpha-value>)',
            'on-tertiary': 'rgb(var(--c-on-tertiary) / <alpha-value>)',
            'tertiary-container': 'rgb(var(--c-tertiary-ctr) / <alpha-value>)',
            'on-tertiary-container': 'rgb(var(--c-on-tertiary-ctr) / <alpha-value>)',
            'error': 'rgb(var(--c-error) / <alpha-value>)',
            'on-error': 'rgb(var(--c-on-error) / <alpha-value>)',
            'error-container': 'rgb(var(--c-error-ctr) / <alpha-value>)',
            'on-error-container': 'rgb(var(--c-on-error-ctr) / <alpha-value>)',
            'background': 'rgb(var(--c-bg) / <alpha-value>)',
            'on-background': 'rgb(var(--c-on-bg) / <alpha-value>)',
            'surface': 'rgb(var(--c-surface) / <alpha-value>)',
            'on-surface': 'rgb(var(--c-on-surface) / <alpha-value>)',
            'surface-container-low': 'rgb(var(--c-surface-low) / <alpha-value>)',
            'surface-container': 'rgb(var(--c-surface-ctr) / <alpha-value>)',
            'on-surface-variant': 'rgb(var(--c-on-variant) / <alpha-value>)',
            'outline-variant': 'rgb(var(--c-outline) / <alpha-value>)',
          },
          borderRadius: {
            'sm': '6px',
            'DEFAULT': '8px',
            'md': '12px',
            'lg': '16px',
            'full': '9999px',
          },
          fontFamily: {
            'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
            'title': ['"Plus Jakarta Sans"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', 'sans-serif'],
            'mono': ['"IBM Plex Mono"', 'monospace'],
          },
          fontSize: {
            'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '700' }],
            'headline-sm': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
            'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
            'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.25px', fontWeight: '600' }],
            'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
</head>
<body class="bg-background text-on-background font-body min-h-screen flex flex-col lg:flex-row transition-colors duration-200">

  @php
    $role = auth()->user()->role;
  @endphp

  <!-- Mobile Top Header -->
  <header class="lg:hidden bg-surface border-b border-outline-variant px-4 py-3 flex items-center justify-between gap-3">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
      <span class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT bg-primary-container text-primary border border-outline-variant shrink-0" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 3 L19 13 H5 Z" /><path d="M7 13 V20 H17 V13" /><path d="M12 13 V20" /><path d="M12 7 L12 10" />
        </svg>
      </span>
      <span class="font-headline text-title-md text-on-surface">e-Leuit</span>
    </a>
    <div class="flex items-center gap-2">
      <button type="button" data-theme-toggle-btn aria-label="Ganti tema"
              class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT border border-outline-variant text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors">
        <span class="material-symbols-outlined text-title-sm" data-theme-icon>light_mode</span>
      </button>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-DEFAULT border border-outline-variant text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label text-label-md">
          <span class="material-symbols-outlined text-title-sm">logout</span>
          <span>Keluar</span>
        </button>
      </form>
    </div>
  </header>

  <!-- Desktop Sidebar -->
  <aside class="hidden lg:flex lg:flex-col w-64 shrink-0 min-h-screen bg-surface border-r border-outline-variant justify-between">
    <div class="p-6 flex flex-col gap-7">
      <div class="flex items-center gap-3 min-w-0">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT bg-primary-container text-primary border border-outline-variant shrink-0" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3 L19 13 H5 Z" /><path d="M7 13 V20 H17 V13" /><path d="M12 13 V20" /><path d="M12 7 L12 10" />
          </svg>
        </span>
        <div class="flex flex-col min-w-0">
          <span class="font-headline text-title-md text-on-surface">e-Leuit</span>
          @if($role === 'petani')
            <span class="inline-flex self-start items-center px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Petani Mitra</span>
          @elseif(in_array($role, ['pengurus_lumbung', 'petugas']))
            <span class="inline-flex self-start items-center px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Pengurus Lumbung</span>
          @else
            <span class="inline-flex self-start items-center px-2 py-0.5 rounded-full bg-tertiary-container text-on-tertiary-container font-label text-label-sm">Admin Desa</span>
          @endif
        </div>
      </div>

      <nav aria-label="Menu e-Leuit" class="flex flex-col gap-1.5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('dashboard') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">dashboard</span>
          <span>Dashboard</span>
        </a>

        @if($role === 'petani')
          <a href="{{ route('petani.setor.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('petani.setor.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add_circle</span>
            <span>Setor Gabah Panen</span>
          </a>
          <a href="{{ route('petani.penarikan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('petani.penarikan.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">shopping_bag</span>
            <span>Penarikan Beras</span>
          </a>
          <a href="{{ route('petani.riwayat.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('petani.riwayat.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">history</span>
            <span>Riwayat Simpanan</span>
          </a>
        @elseif(in_array($role, ['pengurus_lumbung', 'petugas']))
          <a href="{{ route('pengurus.petani.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('pengurus.petani.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">agriculture</span>
            <span>Petani Terdaftar</span>
          </a>
          <a href="{{ route('jenis_beras.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('jenis_beras.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">rice_bowl</span>
            <span>Jenis Beras</span>
          </a>
          <a href="{{ route('transaksi.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('transaksi.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">local_shipping</span>
            <span>Transaksi Beras</span>
          </a>
        @else
          <a href="{{ route('admin.gudang.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('admin.gudang.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">warehouse</span>
            <span>Data Gudang</span>
          </a>
          <a href="{{ route('admin.rekap_stok.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('admin.rekap_stok.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">monitoring</span>
            <span>Rekap Stok Desa</span>
          </a>
          <a href="{{ route('admin.distribusi.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('admin.distribusi.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">groups</span>
            <span>Distribusi Warga</span>
          </a>
          <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('admin.users.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">manage_accounts</span>
            <span>Kelola Pengguna</span>
          </a>
        @endif

        @if(in_array($role, ['admin_desa', 'petani'], true))
          <div class="pt-3 mt-2 border-t border-outline-variant/70 flex flex-col gap-1.5">
            <span class="px-3.5 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Transparansi &amp; Pantauan</span>
            <a href="{{ route('transaksi.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('transaksi.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">receipt_long</span>
              <span>{{ $role === 'admin_desa' ? 'Audit Transaksi Beras' : 'Riwayat Transaksi Beras' }}</span>
            </a>
          </div>
        @endif

        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">home</span>
          <span>Halaman Utama</span>
        </a>
      </nav>
    </div>

    <div class="p-5 border-t border-outline-variant flex flex-col gap-3">
      <div class="flex items-center gap-3">
        @if($role === 'petani')
          <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-on-primary-container shrink-0">
            <span class="material-symbols-outlined text-title-md">agriculture</span>
          </span>
        @elseif(in_array($role, ['pengurus_lumbung', 'petugas']))
          <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-secondary-container text-on-secondary-container shrink-0">
            <span class="material-symbols-outlined text-title-md">engineering</span>
          </span>
        @else
          <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-tertiary-container text-on-tertiary-container shrink-0">
            <span class="material-symbols-outlined text-title-md">shield_person</span>
          </span>
        @endif
        <div class="flex flex-col min-w-0">
          <span class="font-label text-label-md text-on-surface truncate">{{ auth()->user()->name }}</span>
          <span class="font-body text-body-sm text-on-surface-variant truncate">{{ auth()->user()->kelompok_tani ?? 'Lumbung Padi Desa' }}</span>
        </div>
      </div>

      <!-- Pengalih Peran Demo -->
      <form action="{{ route('demo.switch_role') }}" method="POST" class="flex flex-col gap-1">
        @csrf
        <label for="switch-role" class="font-label text-label-sm text-on-surface-variant">Ganti Peran Demo</label>
        <select id="switch-role" name="role" onchange="this.form.submit()" class="px-2.5 py-1.5 rounded-DEFAULT border border-outline-variant bg-surface-container-low text-on-surface font-body text-body-sm">
          <option value="petani" {{ $role === 'petani' ? 'selected' : '' }}>Petani Mitra</option>
          <option value="pengurus_lumbung" {{ in_array($role, ['pengurus_lumbung', 'petugas']) ? 'selected' : '' }}>Pengurus Lumbung</option>
          <option value="admin_desa" {{ $role === 'admin_desa' ? 'selected' : '' }}>Admin Desa</option>
        </select>
      </form>

      <button type="button" data-theme-toggle-btn
              class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-DEFAULT border border-outline-variant text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label text-label-md transition-colors">
        <span class="material-symbols-outlined text-title-sm" data-theme-icon>light_mode</span>
        <span data-theme-label>Mode Terang</span>
      </button>

      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-DEFAULT border border-outline-variant text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label text-label-md transition-colors">
          <span class="material-symbols-outlined text-title-sm">logout</span>
          <span>Keluar</span>
        </button>
      </form>
    </div>
  </aside>

  <div class="flex-1 min-w-0 flex flex-col">
    <main class="p-6 lg:p-8 flex flex-col gap-6 max-w-7xl w-full mx-auto">
      @yield('content')
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script>
    const token = document.querySelector('meta[name="api-token"]').getAttribute('content');
    if (token) {
      axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
    }
    axios.defaults.headers.common['Accept'] = 'application/json';

    (function () {
      function syncThemeUI(theme) {
        document.querySelectorAll('[data-theme-icon]').forEach(function (el) {
          el.textContent = theme === 'light' ? 'dark_mode' : 'light_mode';
        });
        document.querySelectorAll('[data-theme-label]').forEach(function (el) {
          el.textContent = theme === 'light' ? 'Mode Gelap' : 'Mode Terang';
        });
      }
      syncThemeUI(document.documentElement.getAttribute('data-theme') || 'dark');
      document.querySelectorAll('[data-theme-toggle-btn]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const next = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
          document.documentElement.setAttribute('data-theme', next);
          try { localStorage.setItem('eleuit-theme', next); } catch (_) {}
          syncThemeUI(next);
          window.dispatchEvent(new CustomEvent('eleuit-theme-change', { detail: next }));
        });
      });
    })();
  </script>
  @stack('scripts')

</body>
</html>
