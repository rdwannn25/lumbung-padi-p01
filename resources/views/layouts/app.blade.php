<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="api-token" content="{{ auth()->user()->api_token ?? '' }}">
  <title>@yield('title') — e-Leuit Lumbung Padi Desa</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'primary': '#15803D',
        'on-primary': '#FFFFFF',
        'primary-hover': '#166534',
        'primary-container': '#DCFCE7',
        'on-primary-container': '#166534',
        'secondary': '#D97706',
        'on-secondary': '#451A03',
        'secondary-hover': '#B45309',
        'secondary-bright': '#EAB308',
        'secondary-container': '#FEF3C7',
        'on-secondary-container': '#92400E',
        'tertiary': '#78350F',
        'on-tertiary': '#FFFFFF',
        'tertiary-container': '#F5EBE0',
        'on-tertiary-container': '#78350F',
        'info-container': '#DBEAFE',
        'on-info-container': '#1E40AF',
        'error': '#BA1A1A',
        'on-error': '#FFFFFF',
        'error-container': '#FFDAD6',
        'on-error-container': '#93000A',
        'background': '#FEFCE8',
        'on-background': '#1E293B',
        'surface': '#FFFFFF',
        'on-surface': '#1E293B',
        'surface-container-low': '#FAFAF9',
        'surface-container': '#F5F5F4',
        'surface-container-high': '#E7E5E4',
        'on-surface-variant': '#64748B',
        'outline': '#A8A29E',
        'outline-variant': '#E7E5E4',
      },
      borderRadius: {
        'sm': '6px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      fontFamily: {
        'display': ['"Plus Jakarta Sans"', 'sans-serif'],
        'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
        'title': ['"Plus Jakarta Sans"', 'sans-serif'],
        'body': ['"Plus Jakarta Sans"', 'sans-serif'],
        'label': ['"Plus Jakarta Sans"', 'sans-serif'],
        'mono': ['"Red Hat Mono"', 'monospace'],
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
      transitionDuration: {
        'state-change': '120ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
      },
    },
  },
};
</script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;family=Red+Hat+Mono:wght@400;500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; } [hidden] { display: none !important; }</style>
</head>
<body class="bg-background text-on-background font-body min-h-screen flex flex-col lg:flex-row">

  @php
    $role = auth()->user()->role;
  @endphp

  <!-- Mobile Top Header -->
  <header class="lg:hidden bg-surface border-b border-outline-variant px-4 py-3 flex items-center justify-between gap-3">
    <div class="flex items-center gap-2.5">
      <span class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT overflow-hidden border border-outline-variant bg-background">
        <img src="{{ asset('images/screen.jpg') }}"
             onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Crect width=%27100%27 height=%27100%27 fill=%27%23FEFCE8%27/%3E%3Cpath d=%27M20 44 L50 18 L80 44 L74 49 L50 28 L26 49 Z%27 fill=%27%2378350F%27/%3E%3Ctext x=%2750%27 y=%2774%27 font-family=%27sans-serif%27 font-size=%2752%27 font-weight=%27bold%27 text-anchor=%27middle%27 fill=%27%2315803D%27%3Ee%3C/text%3E%3C/svg%3E';"
             alt="Logo e-Leuit" class="w-full h-full object-cover">
      </span>
      <span class="font-headline text-title-md text-on-surface">e-Leuit</span>
    </div>
    <div class="flex items-center gap-2">
      @if(app()->environment('local'))
        <form action="{{ route('demo.switch_role') }}" method="POST">
          @csrf
          <select name="role" onchange="this.form.submit()" aria-label="Ganti Peran Demo" class="px-2.5 py-1.5 rounded-DEFAULT border border-outline-variant bg-surface-container-low text-on-surface font-body text-body-sm">
            <option value="petani" {{ $role === 'petani' ? 'selected' : '' }}>Petani</option>
            <option value="pengurus_lumbung" {{ in_array($role, ['pengurus_lumbung', 'petugas']) ? 'selected' : '' }}>Pengurus</option>
            <option value="admin_desa" {{ in_array($role, ['admin_desa', 'pimpinan']) ? 'selected' : '' }}>Admin</option>
          </select>
        </form>
      @endif
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-DEFAULT border border-outline-variant text-on-surface-variant font-label text-label-md">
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
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT overflow-hidden border border-outline-variant bg-background shrink-0">
          <img src="{{ asset('images/screen.jpg') }}"
               onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Crect width=%27100%27 height=%27100%27 fill=%27%23FEFCE8%27/%3E%3Cpath d=%27M20 44 L50 18 L80 44 L74 49 L50 28 L26 49 Z%27 fill=%27%2378350F%27/%3E%3Ctext x=%2750%27 y=%2774%27 font-family=%27sans-serif%27 font-size=%2752%27 font-weight=%27bold%27 text-anchor=%27middle%27 fill=%27%2315803D%27%3Ee%3C/text%3E%3Cpath d=%27M72 68 Q82 48 78 26%27 stroke=%27%23D97706%27 stroke-width=%274%27 fill=%27none%27 stroke-linecap=%27round%27/%3E%3Cellipse cx=%2782%27 cy=%2734%27 rx=%274%27 ry=%277%27 transform=%27rotate(25 82 34)%27 fill=%27%23EAB308%27/%3E%3Cellipse cx=%2773%27 cy=%2742%27 rx=%274%27 ry=%277%27 transform=%27rotate(-25 73 42)%27 fill=%27%23EAB308%27/%3E%3C/svg%3E';"
               alt="Logo e-Leuit" class="w-full h-full object-cover">
        </span>
        <div class="flex flex-col min-w-0">
          <span class="font-headline text-title-md text-on-surface">e-Leuit</span>
          @if($role === 'petani')
            <span class="inline-flex self-start items-center px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Petani Mitra</span>
          @elseif(in_array($role, ['pengurus_lumbung', 'petugas']))
            <span class="inline-flex self-start items-center px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Pengurus Lumbung</span>
          @else
            <span class="inline-flex self-start items-center px-2 py-0.5 rounded-full bg-tertiary text-on-tertiary font-label text-label-sm">Admin Desa</span>
          @endif
        </div>
      </div>

      <nav aria-label="Menu e-Leuit" class="flex flex-col gap-1.5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('dashboard') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">dashboard</span>
          <span>Dashboard</span>
        </a>

        @if($role === 'petani')
          <a href="#form-setoran-petani" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add_circle</span>
            <span>Setor Gabah Panen</span>
          </a>
          <a href="#riwayat-petani" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">history</span>
            <span>Riwayat Simpanan</span>
          </a>
        @elseif(in_array($role, ['pengurus_lumbung', 'petugas']))
          <a href="{{ route('gudang.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('gudang.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">warehouse</span>
            <span>Data Gudang</span>
          </a>
          <a href="{{ route('jenis_beras.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('jenis_beras.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">rice_bowl</span>
            <span>Jenis Beras</span>
          </a>
          <a href="{{ route('transaksi.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT {{ request()->routeIs('transaksi.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">local_shipping</span>
            <span class="flex-1">Transaksi Beras</span>
            <span id="sidebar-queue-badge" class="hidden px-2 py-0.5 rounded-full bg-error text-on-error font-mono text-[11px] font-bold tabular-nums">0</span>
          </a>
        @else
          <a href="#rekap-ketahanan-desa" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">monitoring</span>
            <span>Rekap Stok Desa</span>
          </a>
          <a href="#distribusi-warga-desa" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">groups</span>
            <span>Distribusi Warga</span>
          </a>
        @endif

        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">home</span>
          <span>Halaman Utama</span>
        </a>
      </nav>
    </div>

    <div class="p-5 border-t border-outline-variant flex flex-col gap-3">
      <div class="flex items-center gap-3">
        @if($role === 'petani')
          <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-primary shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">agriculture</span>
          </span>
        @elseif(in_array($role, ['pengurus_lumbung', 'petugas']))
          <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-secondary-container text-secondary shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">engineering</span>
          </span>
        @else
          <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-tertiary-container text-tertiary shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">shield_person</span>
          </span>
        @endif
        <div class="flex flex-col min-w-0">
          <span class="font-label text-label-md text-on-surface truncate">{{ auth()->user()->name }}</span>
          <span class="font-body text-body-sm text-on-surface-variant truncate">{{ auth()->user()->kelompok_tani ?? 'Lumbung Padi Desa' }}</span>
        </div>
      </div>
      @if(app()->environment('local'))
        <form action="{{ route('demo.switch_role') }}" method="POST" class="flex flex-col gap-1.5 pt-2 border-t border-outline-variant/70">
          @csrf
          <label for="demo-role-select" class="font-label text-label-sm text-on-surface-variant">Ganti Peran Demo</label>
          <div class="flex items-center gap-1.5">
            <select id="demo-role-select" name="role" onchange="this.form.submit()" class="flex-1 min-w-0 px-2.5 py-1.5 rounded-DEFAULT border border-outline-variant bg-surface-container-low text-on-surface font-body text-body-sm focus:border-primary focus:outline-none">
              <option value="petani" {{ $role === 'petani' ? 'selected' : '' }}>Petani Mitra</option>
              <option value="pengurus_lumbung" {{ in_array($role, ['pengurus_lumbung', 'petugas']) ? 'selected' : '' }}>Pengurus Lumbung</option>
              <option value="admin_desa" {{ in_array($role, ['admin_desa', 'pimpinan']) ? 'selected' : '' }}>Admin Desa</option>
            </select>
          </div>
        </form>
      @endif

      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-DEFAULT border border-outline-variant text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label text-label-md transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-sm" aria-hidden="true">logout</span>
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
      const SYNC_KEY = 'eleuit:last-sync';
      const listeners = [];
      let channel = null;

      if ('BroadcastChannel' in window) {
        channel = new BroadcastChannel('eleuit-sync');
        channel.onmessage = function () {
          triggerRefreshes();
        };
      }

      function triggerRefreshes() {
        listeners.forEach(function (fn) {
          try {
            fn();
          } catch (e) {}
        });
      }

      window.eleuitRegisterRefresh = function (fn) {
        if (typeof fn === 'function') {
          listeners.push(fn);
        }
      };

      window.eleuitNotifySync = function (scope) {
        const payload = { scope: scope || 'all', ts: Date.now(), nonce: Math.random() };
        try {
          localStorage.setItem(SYNC_KEY, JSON.stringify(payload));
        } catch (e) {}
        if (channel) {
          try {
            channel.postMessage(payload);
          } catch (e) {}
        }
      };

      window.addEventListener('storage', function (e) {
        if (e.key === SYNC_KEY) {
          triggerRefreshes();
        }
      });

      document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
          triggerRefreshes();
        }
      });

      window.addEventListener('focus', function () {
        triggerRefreshes();
      });

      setInterval(function () {
        if (!document.hidden && listeners.length > 0) {
          triggerRefreshes();
        }
      }, 5000);

      function updateSidebarQueueBadge() {
        const badge = document.getElementById('sidebar-queue-badge');
        if (!badge || !token) return;
        axios.get('/api/rekap').then(function (res) {
          const total = Number(res.data?.indikator?.pending_queue_total || 0);
          badge.textContent = String(total);
          badge.classList.toggle('hidden', total <= 0);
        }).catch(function () {});
      }

      document.addEventListener('DOMContentLoaded', updateSidebarQueueBadge);
      window.eleuitRegisterRefresh(updateSidebarQueueBadge);
    })();
  </script>
  @stack('scripts')

</body></html>
