<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda — Sistem Informasi Lumbung Padi Desa</title>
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
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'page-margin': '32px',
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
        'display-lg': ['44px', { lineHeight: '52px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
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
        'surface-enter': '200ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;family=Red+Hat+Mono:wght@400;500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="bg-background text-on-background font-body min-h-screen flex flex-col">

  <!-- Top Navbar -->
  <header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 h-20 flex items-center justify-between gap-6">
      <a href="#beranda" class="flex items-center gap-3 shrink-0">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-DEFAULT overflow-hidden border border-outline-variant bg-background shrink-0">
          <img src="{{ asset('images/screen.jpg') }}"
               onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Crect width=%27100%27 height=%27100%27 fill=%27%23FEFCE8%27/%3E%3Cpath d=%27M20 44 L50 18 L80 44 L74 49 L50 28 L26 49 Z%27 fill=%27%2378350F%27/%3E%3Ctext x=%2750%27 y=%2774%27 font-family=%27sans-serif%27 font-size=%2752%27 font-weight=%27bold%27 text-anchor=%27middle%27 fill=%27%2315803D%27%3Ee%3C/text%3E%3Cpath d=%27M72 68 Q82 48 78 26%27 stroke=%27%23D97706%27 stroke-width=%274%27 fill=%27none%27 stroke-linecap=%27round%27/%3E%3Cellipse cx=%2782%27 cy=%2734%27 rx=%274%27 ry=%277%27 transform=%27rotate(25 82 34)%27 fill=%27%23EAB308%27/%3E%3Cellipse cx=%2773%27 cy=%2742%27 rx=%274%27 ry=%277%27 transform=%27rotate(-25 73 42)%27 fill=%27%23EAB308%27/%3E%3C/svg%3E';"
               alt="Logo e-Leuit Lumbung Padi Desa" class="w-full h-full object-cover">
        </span>
        <span class="font-headline text-title-lg text-on-surface">e-Leuit</span>
      </a>

      <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-8">
        <a href="#beranda" class="font-label text-label-lg text-primary">Beranda</a>
        <a href="#tentang" class="font-label text-label-lg text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">Tentang Web</a>
        <a href="#visi-misi" class="font-label text-label-lg text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">Visi &amp; Misi</a>
        <a href="#tujuan" class="font-label text-label-lg text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">Tujuan</a>
      </nav>

      <div class="flex items-center gap-3 shrink-0">
        @auth
          <a href="{{ route('dashboard') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change font-label">
            <span data-design-text-token="label-lg" class="text-label-lg">Dashboard</span>
          </a>
        @else
          <a href="{{ route('login') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change font-label">
            <span data-design-text-token="label-lg" class="text-label-lg">Login Pengurus</span>
          </a>
        @endauth
      </div>
    </div>
  </header>

  <main class="flex-1">
    <!-- Hero Section (Tetap Memakai Foto Sebelumnya) -->
    <section id="beranda" class="relative overflow-hidden border-b border-outline-variant bg-on-surface">
      <img src="https://lh3.googleusercontent.com/aida/ALJJyrBtDCyRRk5dtYoaRU_qb3uFtwAaPBqu1QkFEA9EL8xQcwHSuuhJ4ApUZDV8vcgGkIgxHdMznlGGzi61S8bzVxYLyudYcOMXq1i__I-PqrNubSLkW3PKdjyYdjd2rgYhkt60Ha-e945NHylVSx0b2MvWb5aod3C8GAcT0luzCIsQGxMHlGPgyQj-KOuAPZ4Tw6rvDlzuDJbEUczwBZSB-GiUyNyj5OemjNTNrG7FoS05LSgbp-PhIjC-pUE" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover object-center">
      <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-on-surface/85 via-on-surface/50 to-on-surface/15"></div>

      <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-20 lg:py-28">
        <div class="max-w-2xl flex flex-col gap-6">
          <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-surface text-balance">
            Pengelolaan Hasil Panen &amp; Ketahanan Pangan Desa yang Modern
          </h1>
          <p class="font-body text-body-lg text-surface/90 text-pretty max-w-prose">
            Sistem digital terpadu untuk mencatat penerimaan gabah petani, memantau proses penggilingan beras, dan menjaga transparansi stok pangan desa.
          </p>
          <div class="flex flex-wrap items-center gap-4 pt-2">
            <a href="{{ route('login') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change font-label">
              <span data-design-text-token="label-lg" class="text-label-lg">Masuk ke Sistem</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>

            <a href="#tentang" data-component-id="button-tertiary" data-component-type="button" data-component-variant="tertiary" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-DEFAULT bg-surface text-primary border border-surface hover:bg-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-surface transition-colors duration-state-change ease-state-change font-label">
              <span data-design-text-token="label-lg" class="text-label-lg">Pelajari Lebih Lanjut</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Pembungkus Background hero-padi.jpg untuk Bagian ke Bawah -->
    <div class="relative bg-cover bg-center bg-fixed" style="background-image: url('{{ asset('images/hero-padi.jpg') }}');">
      <div aria-hidden="true" class="absolute inset-0 bg-background/80"></div>

      <!-- Tentang Web -->
      <section id="tentang" class="relative z-10 border-b border-outline-variant/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          <div class="lg:col-span-6 flex flex-col gap-6">
            <div class="flex flex-col gap-3">
              <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md shadow-sm">
                <span class="material-symbols-outlined text-title-sm" aria-hidden="true">verified</span>
                <span>Platform Resmi Desa</span>
              </span>
              <h2 class="font-headline text-headline-lg text-on-surface text-balance">
                Tentang Web Lumbung Padi
              </h2>
              <p class="font-body text-body-lg text-on-surface text-pretty max-w-prose">
                Platform digital resmi desa untuk mengelola cadangan pangan masyarakat mulai dari pencatatan hasil panen petani, pemantauan konversi gabah menjadi beras siap konsumsi, hingga distribusi yang adil dan akuntabel bagi seluruh warga.
              </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
              <div class="bg-surface/95 backdrop-blur-sm border border-outline-variant rounded-md p-4 flex flex-col gap-1 shadow-sm">
                <span class="font-headline text-headline-sm text-primary tabular-nums">148+</span>
                <span class="font-body text-body-sm text-on-surface-variant">Petani Mitra Aktif</span>
              </div>
              <div class="bg-surface/95 backdrop-blur-sm border border-outline-variant rounded-md p-4 flex flex-col gap-1 shadow-sm">
                <span class="font-headline text-headline-sm text-secondary tabular-nums">12.450 Kg</span>
                <span class="font-body text-body-sm text-on-surface-variant">Stok Gabah Terjaga</span>
              </div>
              <div class="bg-surface/95 backdrop-blur-sm border border-outline-variant rounded-md p-4 flex flex-col gap-1 shadow-sm">
                <span class="font-headline text-headline-sm text-tertiary tabular-nums">8.200 Kg</span>
                <span class="font-body text-body-sm text-on-surface-variant">Beras Siap Salur</span>
              </div>
            </div>
          </div>

          <div class="lg:col-span-6">
            <article class="bg-surface/95 backdrop-blur-sm border border-outline-variant rounded-lg overflow-hidden shadow-sm">
              <header class="bg-primary text-on-primary px-6 py-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">sync_alt</span>
                  <h3 class="font-headline text-title-md">Alur Pengelolaan Pangan Desa</h3>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Terpadu</span>
              </header>

              <div class="p-6 flex flex-col gap-4">
                <div class="flex items-start gap-4 p-4 rounded-DEFAULT bg-primary-container/45 border border-primary-container">
                  <span class="inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT bg-primary text-on-primary shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">inventory_2</span>
                  </span>
                  <div class="flex flex-col gap-0.5">
                    <h4 class="font-title text-title-sm text-on-surface">1. Penerimaan Gabah Petani</h4>
                    <p class="font-body text-body-sm text-on-surface-variant">Penimbangan dan pencatatan kualitas gabah kering panen langsung saat masuk gudang.</p>
                  </div>
                </div>

                <div class="flex items-start gap-4 p-4 rounded-DEFAULT bg-secondary-container/55 border border-secondary-container">
                  <span class="inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT bg-secondary text-on-secondary shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">precision_manufacturing</span>
                  </span>
                  <div class="flex flex-col gap-0.5">
                    <h4 class="font-title text-title-sm text-on-surface">2. Penggilingan &amp; Rendemen</h4>
                    <p class="font-body text-body-sm text-on-surface-variant">Konversi gabah menjadi beras berkualitas dengan pencatatan hasil rendemen yang akurat.</p>
                  </div>
                </div>

                <div class="flex items-start gap-4 p-4 rounded-DEFAULT bg-tertiary-container/65 border border-tertiary/20">
                  <span class="inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT bg-tertiary text-on-tertiary shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">local_shipping</span>
                  </span>
                  <div class="flex flex-col gap-0.5">
                    <h4 class="font-title text-title-sm text-on-surface">3. Distribusi ke Warga Desa</h4>
                    <p class="font-body text-body-sm text-on-surface-variant">Penyaluran beras terjadwal dan transparan ke dusun serta keluarga penerima manfaat.</p>
                  </div>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- Visi & Misi Section -->
      <section id="visi-misi" class="relative z-10 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col gap-8">
          <div class="text-center max-w-2xl mx-auto flex flex-col gap-2">
            <h2 class="font-headline text-headline-lg text-on-surface">Visi &amp; Misi Lumbung</h2>
            <p class="font-body text-body-lg text-on-surface font-medium text-balance">
              Arah pengelolaan cadangan pangan untuk kemandirian dan kesejahteraan masyarakat desa.
            </p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
            <article data-component-id="card-visi" data-component-type="card" data-component-variant="filled" class="bg-primary text-on-primary rounded-lg p-8 flex flex-col justify-between gap-6 h-full shadow-md">
              <div class="flex flex-col gap-5">
                <header class="flex items-center justify-between gap-3">
                  <div class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-DEFAULT bg-on-primary/15 text-on-primary">
                      <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">visibility</span>
                    </span>
                    <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-on-primary">Visi</h3>
                  </div>
                  <span class="px-3 py-1 rounded-full bg-primary-container font-label text-label-md text-on-primary-container">Tujuan Jangka Panjang</span>
                </header>

                <p data-design-text-token="body-lg" class="font-headline text-title-lg text-on-primary text-pretty leading-relaxed">
                  “Mewujudkan kemandirian dan ketahanan pangan desa melalui pengelolaan lumbung padi yang modern, transparan, dan berkelanjutan bagi kesejahteraan petani serta warga desa.”
                </p>
              </div>

              <footer class="pt-4 border-t border-on-primary/20 flex items-center gap-2 text-on-primary font-label text-label-md">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">eco</span>
                <span>Ketahanan Pangan Berkelanjutan</span>
              </footer>
            </article>

            <article data-component-id="card-misi" data-component-type="card" data-component-variant="filled" class="bg-surface/95 backdrop-blur-sm text-on-surface border border-outline-variant border-t-4 border-t-secondary rounded-lg p-8 flex flex-col gap-5 h-full shadow-md">
              <header class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                  <span class="inline-flex items-center justify-center w-11 h-11 rounded-DEFAULT bg-secondary text-on-secondary">
                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">task_alt</span>
                  </span>
                  <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-on-surface">Misi</h3>
                </div>
                <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">3 Langkah Utama</span>
              </header>

              <ul class="flex flex-col gap-3">
                <li class="flex items-start gap-3 p-3.5 rounded-DEFAULT bg-surface-container-low border border-outline-variant">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0" aria-hidden="true">check_circle</span>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Mencatat hasil panen petani desa secara akurat dan terstruktur.</span>
                </li>
                <li class="flex items-start gap-3 p-3.5 rounded-DEFAULT bg-surface-container-low border border-outline-variant">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0" aria-hidden="true">check_circle</span>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Mengoptimalkan pengolahan gabah menjadi beras berkualitas.</span>
                </li>
                <li class="flex items-start gap-3 p-3.5 rounded-DEFAULT bg-surface-container-low border border-outline-variant">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0" aria-hidden="true">check_circle</span>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Menjamin ketersediaan dan distribusi beras yang adil bagi warga desa.</span>
                </li>
              </ul>
            </article>
          </div>
        </div>
      </section>

      <!-- Tujuan Sistem -->
      <section id="tujuan" class="relative z-10 border-t border-outline-variant/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col gap-10">
          <div class="text-center max-w-2xl mx-auto flex flex-col gap-3">
            <h2 class="font-headline text-headline-lg text-on-surface">Tujuan Sistem</h2>
            <p class="font-body text-body-lg text-on-surface font-medium text-balance">
              Tiga pilar utama digitalisasi lumbung padi untuk menjaga kualitas cadangan pangan desa.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            <article data-component-id="card-pilar" data-component-type="card" data-component-variant="outlined" class="bg-surface/95 backdrop-blur-sm text-on-surface border border-outline-variant border-t-4 border-t-primary rounded-md p-6 flex flex-col justify-between gap-5 h-full shadow-md">
              <div class="flex flex-col gap-3">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-DEFAULT bg-primary text-on-primary">
                  <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">fact_check</span>
                </span>
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">Pencatatan Terstruktur</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty">
                  Data petani mitra, varietas padi, dan berat gabah masuk tersimpan rapi serta mudah diaudit.
                </p>
              </div>
              <div class="pt-3 border-t border-outline-variant flex items-center justify-between">
                <span class="font-label text-label-md text-primary">Arsip Digital Desa</span>
                <span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">verified</span>
              </div>
            </article>

            <article data-component-id="card-pilar" data-component-type="card" data-component-variant="outlined" class="bg-surface/95 backdrop-blur-sm text-on-surface border border-outline-variant border-t-4 border-t-secondary rounded-md p-6 flex flex-col justify-between gap-5 h-full shadow-md">
              <div class="flex flex-col gap-3">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-DEFAULT bg-secondary text-on-secondary">
                  <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">precision_manufacturing</span>
                </span>
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">Pengolahan Efisien</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty">
                  Pemantauan rendemen dari gabah kering panen ke beras siap konsumsi secara jelas dan terukur.
                </p>
              </div>
              <div class="pt-3 border-t border-outline-variant flex items-center justify-between">
                <span class="font-label text-label-md text-on-secondary-container">Rendemen Terpantau</span>
                <span class="material-symbols-outlined text-on-secondary-container text-title-md" aria-hidden="true">trending_up</span>
              </div>
            </article>

            <article data-component-id="card-pilar" data-component-type="card" data-component-variant="outlined" class="bg-surface/95 backdrop-blur-sm text-on-surface border border-outline-variant border-t-4 border-t-tertiary rounded-md p-6 flex flex-col justify-between gap-5 h-full shadow-md">
              <div class="flex flex-col gap-3">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-DEFAULT bg-tertiary text-on-tertiary">
                  <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">local_shipping</span>
                </span>
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">Distribusi Transparan</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty">
                  Laporan stok beras keluar, penerima manfaat, dan saldo gudang terpantau secara real-time.
                </p>
              </div>
              <div class="pt-3 border-t border-outline-variant flex items-center justify-between">
                <span class="font-label text-label-md text-tertiary">Saldo Real-Time</span>
                <span class="material-symbols-outlined text-tertiary text-title-md" aria-hidden="true">visibility</span>
              </div>
            </article>
          </div>
        </div>
      </section>
    </div>
  </main>

  <!-- Dark Slate Footer -->
  <footer class="bg-on-background text-surface py-10">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div class="flex items-center gap-3">
        <span class="inline-flex items-center justify-center w-12 h-12 rounded-DEFAULT overflow-hidden bg-background shrink-0">
          <img src="{{ asset('images/screen.jpg') }}"
               onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Crect width=%27100%27 height=%27100%27 fill=%27%23FEFCE8%27/%3E%3Cpath d=%27M20 44 L50 18 L80 44 L74 49 L50 28 L26 49 Z%27 fill=%27%2378350F%27/%3E%3Ctext x=%2750%27 y=%2774%27 font-family=%27sans-serif%27 font-size=%2752%27 font-weight=%27bold%27 text-anchor=%27middle%27 fill=%27%2315803D%27%3Ee%3C/text%3E%3Cpath d=%27M72 68 Q82 48 78 26%27 stroke=%27%23D97706%27 stroke-width=%274%27 fill=%27none%27 stroke-linecap=%27round%27/%3E%3Cellipse cx=%2782%27 cy=%2734%27 rx=%274%27 ry=%277%27 transform=%27rotate(25 82 34)%27 fill=%27%23EAB308%27/%3E%3Cellipse cx=%2773%27 cy=%2742%27 rx=%274%27 ry=%277%27 transform=%27rotate(-25 73 42)%27 fill=%27%23EAB308%27/%3E%3C/svg%3E';"
               alt="Logo e-Leuit Lumbung Padi Desa" class="w-full h-full object-cover">
        </span>
        <div class="flex flex-col gap-0.5">
          <p class="font-headline text-title-md text-surface">Lumbung Padi Desa Sukamaju</p>
          <p class="font-body text-body-sm text-surface/85">Jl. Raya Balai Desa No. 14, Kec. Sukamaju • Telp. (0274) 558-219 • lumbung@sukamaju.desa.id</p>
        </div>
      </div>
      <p class="font-body text-body-sm text-surface/80">
        © 2026 Sistem Informasi Lumbung Padi Desa. Hak cipta dilindungi.
      </p>
    </div>
  </footer>

</body></html>
