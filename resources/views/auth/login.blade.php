<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk Sistem — e-Leuit Lumbung Padi Desa</title>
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
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '700' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.25px', fontWeight: '600' }],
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
  <style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; } [hidden] { display: none !important; } input[type="password"]::-ms-reveal, input[type="password"]::-ms-clear { display: none; }</style>
</head>
<body class="bg-background text-on-background font-body min-h-screen flex flex-col justify-center items-center p-6">

  <main class="w-full max-w-md flex flex-col gap-6">
    <section class="bg-surface text-on-surface border border-outline-variant rounded-md p-8 shadow-sm flex flex-col gap-6">
      <header class="flex flex-col items-center text-center gap-3">
        <span class="inline-flex items-center justify-center w-20 h-20 rounded-md overflow-hidden border border-outline-variant bg-background">
          <img src="{{ asset('images/screen.jpg') }}"
               onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Crect width=%27100%27 height=%27100%27 fill=%27%23FEFCE8%27/%3E%3Cpath d=%27M20 44 L50 18 L80 44 L74 49 L50 28 L26 49 Z%27 fill=%27%2378350F%27/%3E%3Ctext x=%2750%27 y=%2774%27 font-family=%27sans-serif%27 font-size=%2752%27 font-weight=%27bold%27 text-anchor=%27middle%27 fill=%27%2315803D%27%3Ee%3C/text%3E%3Cpath d=%27M72 68 Q82 48 78 26%27 stroke=%27%23D97706%27 stroke-width=%274%27 fill=%27none%27 stroke-linecap=%27round%27/%3E%3Cellipse cx=%2782%27 cy=%2734%27 rx=%274%27 ry=%277%27 transform=%27rotate(25 82 34)%27 fill=%27%23EAB308%27/%3E%3Cellipse cx=%2773%27 cy=%2742%27 rx=%274%27 ry=%277%27 transform=%27rotate(-25 73 42)%27 fill=%27%23EAB308%27/%3E%3C/svg%3E';"
               alt="Logo e-Leuit Lumbung Padi Desa" class="w-full h-full object-cover">
        </span>
        <div class="flex flex-col gap-1">
          <h1 class="font-headline text-headline-md text-on-surface">
            Masuk Sistem Lumbung Padi
          </h1>
          <p class="font-body text-body-md text-on-surface-variant text-pretty">
            Pilih peran atau masuk dengan akun Petani, Pengurus Lumbung, maupun Admin Desa
          </p>
        </div>
      </header>

      <!-- Pilih Cepat Peran Pengguna -->
      <div class="flex flex-col gap-2">
        <span class="font-label text-label-md text-on-surface-variant">Pilih Cepat Peran Pengguna (Placeholder):</span>
        <div class="grid grid-cols-3 gap-2">
          <button type="button" onclick="pilihPeran('petani@lumbung.desa.id', 'petani')" id="btn-role-petani"
                  class="role-btn flex flex-col items-center justify-center gap-1 p-2.5 rounded-DEFAULT border border-outline-variant bg-surface-container-low hover:border-primary hover:bg-primary-container/40 transition-colors duration-state-change text-center">
            <span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">agriculture</span>
            <span class="font-label text-label-sm text-on-surface">Petani</span>
          </button>

          <button type="button" onclick="pilihPeran('pengurus@lumbung.desa.id', 'pengurus')" id="btn-role-pengurus"
                  class="role-btn flex flex-col items-center justify-center gap-1 p-2.5 rounded-DEFAULT border border-outline-variant bg-surface-container-low hover:border-secondary hover:bg-secondary-container/40 transition-colors duration-state-change text-center">
            <span class="material-symbols-outlined text-secondary text-title-md" aria-hidden="true">engineering</span>
            <span class="font-label text-label-sm text-on-surface">Pengurus</span>
          </button>

          <button type="button" onclick="pilihPeran('admin@lumbung.desa.id', 'admin')" id="btn-role-admin"
                  class="role-btn flex flex-col items-center justify-center gap-1 p-2.5 rounded-DEFAULT border border-outline-variant bg-surface-container-low hover:border-tertiary hover:bg-tertiary-container/40 transition-colors duration-state-change text-center">
            <span class="material-symbols-outlined text-tertiary text-title-md" aria-hidden="true">shield_person</span>
            <span class="font-label text-label-sm text-on-surface">Admin Desa</span>
          </button>
        </div>
      </div>

      <!-- Akun Demo Cepat (1-Klik Isi Form) -->
      <div class="p-3.5 rounded-DEFAULT bg-surface-container-low border border-outline-variant flex flex-col gap-2">
        <div class="flex items-center justify-between gap-2">
          <span class="font-label text-label-sm text-on-surface">Akun Demo Cepat (1-Klik Isi Form)</span>
          <span class="font-mono text-[11px] text-on-surface-variant">Pass: password</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
          <button type="button" onclick="isiDemoCepat('admin@lumbung.desa.id', 'admin')" class="text-left px-2.5 py-2 rounded-sm bg-surface border border-outline-variant hover:border-tertiary hover:bg-tertiary-container/40 transition-colors">
            <span class="block font-label text-label-sm text-tertiary">Admin Desa</span>
            <span class="block font-body text-[11px] text-on-surface truncate">H. Ahmad Fauzi</span>
          </button>
          <button type="button" onclick="isiDemoCepat('pengurus@lumbung.desa.id', 'pengurus')" class="text-left px-2.5 py-2 rounded-sm bg-surface border border-outline-variant hover:border-secondary hover:bg-secondary-container/40 transition-colors">
            <span class="block font-label text-label-sm text-secondary">Pengurus Lumbung</span>
            <span class="block font-body text-[11px] text-on-surface truncate">Siti Aminah</span>
          </button>
          <button type="button" onclick="isiDemoCepat('petani@lumbung.desa.id', 'petani')" class="text-left px-2.5 py-2 rounded-sm bg-surface border border-outline-variant hover:border-primary hover:bg-primary-container/40 transition-colors">
            <span class="block font-label text-label-sm text-primary">Petani Mitra</span>
            <span class="block font-body text-[11px] text-on-surface truncate">Budi Santoso</span>
          </button>
        </div>
      </div>

      @if($errors->any())
        <div class="p-3 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-sm">
          {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-5">
        @csrf
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-lg text-on-surface">Email Pengguna</span>
          <input id="email-input" type="email" name="email" value="{{ old('email') }}" autocomplete="username" placeholder="nama@lumbung.desa.id" required class="h-12 px-4 rounded-DEFAULT bg-surface text-on-surface placeholder:text-on-surface-variant border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none font-body text-body-md transition-colors duration-state-change">
        </label>

        <div class="flex flex-col gap-1.5">
          <label for="password-input" class="font-label text-label-lg text-on-surface">Kata Sandi</label>
          <div class="relative flex items-center">
            <input id="password-input" type="password" name="password" autocomplete="current-password" placeholder="••••••••" required class="w-full h-12 pl-4 pr-12 rounded-DEFAULT bg-surface text-on-surface placeholder:text-on-surface-variant border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none font-body text-body-md transition-colors duration-state-change">
            <button id="toggle-password" type="button" aria-label="Tampilkan kata sandi" class="absolute right-2 inline-flex items-center justify-center w-9 h-9 rounded-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors duration-state-change">
              <span id="toggle-password-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
            </button>
          </div>
        </div>

        <div class="flex items-center justify-between">
          <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="remember" class="w-4 h-4 rounded-sm border-outline-variant text-primary focus:ring-primary">
            <span class="font-body text-body-md text-on-surface">Ingat saya</span>
          </label>
          <span id="role-hint" class="font-body text-body-sm text-primary font-medium">Mode: Petani</span>
        </div>

        <button type="submit" class="w-full h-12 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change font-label">
          <span class="text-label-lg">Masuk Sekarang</span>
        </button>
      </form>

      <footer class="pt-4 border-t border-outline-variant text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-primary-hover transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
          <span>Kembali ke Beranda</span>
        </a>
      </footer>
    </section>
  </main>

  <script>
    function pilihPeran(email, tipe) {
      document.getElementById('email-input').placeholder = email;
      document.getElementById('password-input').placeholder = '••••••••';

      document.querySelectorAll('.role-btn').forEach(btn => {
        btn.classList.remove('ring-2', 'ring-primary', 'ring-secondary', 'ring-tertiary', 'bg-primary-container/50', 'bg-secondary-container/50', 'bg-tertiary-container/50');
      });

      const hint = document.getElementById('role-hint');
      if (tipe === 'petani') {
        document.getElementById('btn-role-petani').classList.add('ring-2', 'ring-primary', 'bg-primary-container/50');
        hint.textContent = 'Mode: Petani';
        hint.className = 'font-body text-body-sm text-primary font-medium';
      } else if (tipe === 'pengurus') {
        document.getElementById('btn-role-pengurus').classList.add('ring-2', 'ring-secondary', 'bg-secondary-container/50');
        hint.textContent = 'Mode: Pengurus Lumbung';
        hint.className = 'font-body text-body-sm text-secondary font-medium';
      } else {
        document.getElementById('btn-role-admin').classList.add('ring-2', 'ring-tertiary', 'bg-tertiary-container/50');
        hint.textContent = 'Mode: Admin Desa';
        hint.className = 'font-body text-body-sm text-tertiary font-medium';
      }
    }

    function isiDemoCepat(email, tipe) {
      pilihPeran(email, tipe);
      document.getElementById('email-input').value = email;
      document.getElementById('password-input').value = 'password';
    }

    (function () {
      pilihPeran('petani@lumbung.desa.id', 'petani');

      var btn = document.getElementById('toggle-password');
      var input = document.getElementById('password-input');
      var icon = document.getElementById('toggle-password-icon');
      if (btn && input && icon) {
        btn.addEventListener('click', function () {
          var isPassword = input.type === 'password';
          input.type = isPassword ? 'text' : 'password';
          icon.textContent = isPassword ? 'visibility_off' : 'visibility';
          btn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
      }
    })();
  </script>

</body></html>
