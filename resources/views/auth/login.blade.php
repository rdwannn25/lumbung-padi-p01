<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk Sistem — e-Leuit Lumbung Padi Desa</title>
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

    body input:not([type="checkbox"]) {
      background-color: rgb(var(--c-surface-low));
      color: rgb(var(--c-on-surface));
      border-color: rgb(var(--c-outline));
    }
    body input::placeholder {
      color: rgb(var(--c-on-variant));
    }
    body input[type="checkbox"] {
      accent-color: rgb(var(--c-primary));
    }

    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    [hidden] { display: none !important; }
    input[type="password"]::-ms-reveal, input[type="password"]::-ms-clear { display: none; }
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
            'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '700' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
            'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.25px', fontWeight: '600' }],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
</head>
<body class="bg-background text-on-background font-body min-h-screen flex flex-col justify-center items-center p-6 transition-colors duration-200">

  <button type="button" id="login-theme-toggle" aria-label="Ganti tema"
          class="fixed top-5 right-5 inline-flex items-center justify-center w-10 h-10 rounded-full bg-surface border border-outline-variant text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors">
    <span class="material-symbols-outlined text-title-md" id="login-theme-icon">light_mode</span>
  </button>

  <main class="w-full max-w-md flex flex-col gap-6">
    <section class="bg-surface text-on-surface border border-outline-variant rounded-lg p-8 shadow-xl flex flex-col gap-6">
      <header class="flex flex-col items-center text-center gap-3">
        <span class="inline-flex items-center justify-center w-16 h-16 rounded-md bg-primary-container text-primary border border-outline-variant" aria-hidden="true">
          <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3 L19 13 H5 Z" /><path d="M7 13 V20 H17 V13" /><path d="M12 13 V20" /><path d="M12 7 L12 10" />
          </svg>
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

      <div class="flex flex-col gap-2">
        <span class="font-label text-label-md text-on-surface-variant">Pilih Cepat Peran Pengguna:</span>
        <div class="grid grid-cols-3 gap-2">
          <button type="button" onclick="pilihPeran('petani@lumbung.desa.id', 'petani')" id="btn-role-petani"
                  class="role-btn flex flex-col items-center justify-center gap-1 p-2.5 rounded-DEFAULT border border-outline-variant bg-surface-container-low hover:border-primary hover:bg-primary-container/40 transition-colors text-center">
            <span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">agriculture</span>
            <span class="font-label text-label-sm text-on-surface">Petani</span>
          </button>

          <button type="button" onclick="pilihPeran('pengurus@lumbung.desa.id', 'pengurus')" id="btn-role-pengurus"
                  class="role-btn flex flex-col items-center justify-center gap-1 p-2.5 rounded-DEFAULT border border-outline-variant bg-surface-container-low hover:border-secondary hover:bg-secondary-container/40 transition-colors text-center">
            <span class="material-symbols-outlined text-secondary text-title-md" aria-hidden="true">engineering</span>
            <span class="font-label text-label-sm text-on-surface">Pengurus</span>
          </button>

          <button type="button" onclick="pilihPeran('admin@lumbung.desa.id', 'admin')" id="btn-role-admin"
                  class="role-btn flex flex-col items-center justify-center gap-1 p-2.5 rounded-DEFAULT border border-outline-variant bg-surface-container-low hover:border-tertiary hover:bg-tertiary-container/40 transition-colors text-center">
            <span class="material-symbols-outlined text-tertiary text-title-md" aria-hidden="true">shield_person</span>
            <span class="font-label text-label-sm text-on-surface">Admin Desa</span>
          </button>
        </div>
      </div>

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
          <input id="email-input" type="email" name="email" value="{{ old('email') }}" autocomplete="username" placeholder="nama@lumbung.desa.id" required class="h-12 px-4 rounded-DEFAULT bg-surface-container-low text-on-surface placeholder:text-on-surface-variant border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none font-body text-body-md transition-colors">
        </label>

        <div class="flex flex-col gap-1.5">
          <label for="password-input" class="font-label text-label-lg text-on-surface">Kata Sandi</label>
          <div class="relative flex items-center">
            <input id="password-input" type="password" name="password" autocomplete="current-password" placeholder="••••••••" required class="w-full h-12 pl-4 pr-12 rounded-DEFAULT bg-surface-container-low text-on-surface placeholder:text-on-surface-variant border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none font-body text-body-md transition-colors">
            <button id="toggle-password" type="button" aria-label="Tampilkan kata sandi" class="absolute right-2 inline-flex items-center justify-center w-9 h-9 rounded-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors">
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

        <button type="submit" class="w-full h-12 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors font-label">
          <span class="text-label-lg">Masuk Sekarang</span>
        </button>
      </form>

      <footer class="pt-4 border-t border-outline-variant text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-primary-hover transition-colors">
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

      var tBtn = document.getElementById('login-theme-toggle');
      var tIcon = document.getElementById('login-theme-icon');
      function syncT(t) {
        if (tIcon) tIcon.textContent = t === 'light' ? 'dark_mode' : 'light_mode';
      }
      syncT(document.documentElement.getAttribute('data-theme') || 'dark');
      if (tBtn) {
        tBtn.addEventListener('click', function () {
          var next = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
          document.documentElement.setAttribute('data-theme', next);
          try { localStorage.setItem('eleuit-theme', next); } catch (_) {}
          syncT(next);
        });
      }
    })();
  </script>

</body>
</html>
