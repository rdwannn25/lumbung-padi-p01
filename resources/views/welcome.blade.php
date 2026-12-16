<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>e-Leuit — Sistem Informasi Lumbung Padi Desa Sukamaju</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF8F2] text-slate-800 font-['Inter',sans-serif] antialiased min-h-screen flex flex-col selection:bg-[#DCFCE7] selection:text-[#166534]">

  {{-- 1. Sticky Glassmorphism Navigation Bar --}}
  <header id="site-navbar" class="sticky top-0 z-50 backdrop-blur-md bg-white/85 border-b border-stone-200/70 transition-all duration-200">
    <div id="navbar-inner" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4 transition-all duration-200">
      <a href="#beranda" class="flex items-center gap-3 shrink-0 group focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#15803D] rounded-lg">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[#FAF8F2] border border-stone-200 shadow-xs group-hover:border-[#15803D]/40 transition-colors shrink-0">
          <svg viewBox="0 0 100 100" class="w-8 h-8" aria-hidden="true">
            <rect width="100" height="100" rx="18" fill="#FAF8F2" />
            <path d="M18 44 L50 17 L82 44 L75 50 L50 28 L25 50 Z" fill="#9A3412" />
            <text x="48" y="76" font-family="Plus Jakarta Sans, sans-serif" font-size="50" font-weight="800" text-anchor="middle" fill="#15803D">e</text>
            <path d="M72 70 Q83 48 79 25" stroke="#D97706" stroke-width="4.5" fill="none" stroke-linecap="round" />
            <ellipse cx="83" cy="34" rx="4.5" ry="7.5" transform="rotate(24 83 34)" fill="#EAB308" />
            <ellipse cx="73" cy="43" rx="4.5" ry="7.5" transform="rotate(-24 73 43)" fill="#EAB308" />
          </svg>
        </span>
        <div class="flex flex-col leading-tight">
          <span class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-lg text-slate-900 tracking-tight">e-Leuit</span>
          <span class="text-[11px] font-medium text-slate-500">Lumbung Padi Desa Sukamaju</span>
        </div>
      </a>

      <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-1.5">
        <a href="#beranda" data-spy-link="beranda" class="nav-spy-link px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors bg-[#DCFCE7] text-[#166534] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15803D]">Beranda</a>
        <a href="#tentang" data-spy-link="tentang" class="nav-spy-link px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-stone-100/80 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15803D]">Tentang Web</a>
        <a href="#alur-simulasi" data-spy-link="alur-simulasi" class="nav-spy-link px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-stone-100/80 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15803D]">Alur &amp; Simulasi</a>
        <a href="#visi-misi" data-spy-link="visi-misi" class="nav-spy-link px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-stone-100/80 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15803D]">Visi &amp; Misi</a>
        <a href="#tujuan" data-spy-link="tujuan" class="nav-spy-link px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-stone-100/80 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15803D]">Tujuan</a>
      </nav>

      <div class="flex items-center gap-2.5 shrink-0">
        @auth
          <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#15803D] text-white hover:bg-[#166534] text-sm font-semibold shadow-xs transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15803D]">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
            <span>Buka Dashboard</span>
          </a>
        @else
          <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#15803D] text-white hover:bg-[#166534] text-sm font-semibold shadow-xs transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15803D]">
            <span>Masuk ke Sistem</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
          </a>
        @endauth

        <button id="mobile-nav-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav-drawer"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-stone-200 bg-white text-slate-700 hover:bg-stone-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15803D]">
          <span id="mobile-nav-icon" class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
        </button>
      </div>
    </div>

    {{-- Mobile Drawer --}}
    <div id="mobile-nav-drawer" class="hidden lg:hidden border-t border-stone-200/80 bg-white/95 backdrop-blur-md px-4 py-4">
      <nav aria-label="Navigasi Mobile" class="flex flex-col gap-1.5">
        <a href="#beranda" data-spy-link="beranda" class="mobile-nav-link px-3.5 py-2.5 rounded-lg text-sm font-semibold bg-[#DCFCE7] text-[#166534]">Beranda</a>
        <a href="#tentang" data-spy-link="tentang" class="mobile-nav-link px-3.5 py-2.5 rounded-lg text-sm font-semibold text-slate-700 hover:bg-stone-100">Tentang Web</a>
        <a href="#alur-simulasi" data-spy-link="alur-simulasi" class="mobile-nav-link px-3.5 py-2.5 rounded-lg text-sm font-semibold text-slate-700 hover:bg-stone-100">Alur &amp; Simulasi</a>
        <a href="#visi-misi" data-spy-link="visi-misi" class="mobile-nav-link px-3.5 py-2.5 rounded-lg text-sm font-semibold text-slate-700 hover:bg-stone-100">Visi &amp; Misi</a>
        <a href="#tujuan" data-spy-link="tujuan" class="mobile-nav-link px-3.5 py-2.5 rounded-lg text-sm font-semibold text-slate-700 hover:bg-stone-100">Tujuan</a>
        <div class="pt-2 mt-1 border-t border-stone-200">
          @auth
            <a href="{{ route('dashboard') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#15803D] text-white font-semibold text-sm">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
              <span>Buka Dashboard</span>
            </a>
          @else
            <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#15803D] text-white font-semibold text-sm">
              <span>Masuk ke Sistem</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
          @endauth
        </div>
      </nav>
    </div>
  </header>

  <main class="flex-1">
    {{-- 2. Asymmetric 2-Column Hero Section (Anti-Broken-Image & Live Telemetry Card) --}}
    <section id="beranda" class="scroll-mt-28 relative overflow-hidden bg-gradient-to-br from-[#0F172A] via-[#132A24] to-[#16222F] text-white border-b border-emerald-950/60">
      {{-- Ambient Radial Glow --}}
      <div aria-hidden="true" class="pointer-events-none absolute -top-28 -left-24 w-[420px] h-[420px] rounded-full bg-[#15803D]/25 blur-3xl"></div>
      <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 right-0 w-[460px] h-[460px] rounded-full bg-[#D97706]/15 blur-3xl"></div>

      {{-- Rice Terrace Contour SVG Pattern --}}
      <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.14]" preserveAspectRatio="none" viewBox="0 0 1440 700">
        <defs>
          <pattern id="terrace-grid" width="1440" height="700" patternUnits="userSpaceOnUse">
            <path d="M0 160 Q360 110 720 165 T1440 150" fill="none" stroke="#86EFAC" stroke-width="1.2" />
            <path d="M0 245 Q360 195 720 250 T1440 235" fill="none" stroke="#86EFAC" stroke-width="1" />
            <path d="M0 330 Q360 280 720 335 T1440 320" fill="none" stroke="#FDE68A" stroke-width="1" />
            <path d="M0 415 Q360 365 720 420 T1440 405" fill="none" stroke="#86EFAC" stroke-width="1.2" />
            <path d="M0 500 Q360 450 720 505 T1440 490" fill="none" stroke="#86EFAC" stroke-width="1" />
            <path d="M0 585 Q360 535 720 590 T1440 575" fill="none" stroke="#FDE68A" stroke-width="0.9" />
          </pattern>
        </defs>
        <rect width="1440" height="700" fill="url(#terrace-grid)" />
      </svg>

      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          {{-- Kolom Kiri (7 Kolom) --}}
          <div class="lg:col-span-7 flex flex-col gap-6">
            <div class="inline-flex self-start items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-sm text-emerald-200 text-xs sm:text-sm font-medium">
              <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse" aria-hidden="true"></span>
              <span>Sistem Ketahanan Pangan Digital Desa Sukamaju</span>
            </div>

            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] font-extrabold text-3xl sm:text-4xl lg:text-[46px] lg:leading-[1.15] tracking-tight text-white text-balance">
              Pengelolaan Hasil Panen &amp; Ketahanan Pangan Desa yang <span class="text-amber-300">Modern &amp; Transparan</span>
            </h1>

            <p class="text-base sm:text-lg text-slate-200/90 leading-relaxed max-w-2xl text-pretty">
              Satu sistem terpadu bagi Petani Mitra, Pengurus Lumbung, dan Admin Desa untuk mencatat setoran gabah, memantau konversi rendemen beras, menjaga batas minimum gudang, dan menyalurkan cadangan pangan warga secara real-time.
            </p>

            <div class="flex flex-wrap items-center gap-3.5 pt-1">
              @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-semibold text-sm sm:text-base shadow-lg shadow-emerald-950/40 transition-all hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-300">
                  <span>Buka Dashboard</span>
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                </a>
              @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-semibold text-sm sm:text-base shadow-lg shadow-emerald-950/40 transition-all hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-300">
                  <span>Masuk ke Sistem</span>
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                </a>
              @endauth

              <a href="#alur-simulasi" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold text-sm sm:text-base backdrop-blur-sm transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                <span class="material-symbols-outlined text-[20px] text-amber-300" aria-hidden="true">calculate</span>
                <span>Simulasi &amp; Transparansi</span>
              </a>
            </div>
          </div>

          {{-- Kolom Kanan (5 Kolom): Live Village Reserve Telemetry Card --}}
          <div class="lg:col-span-5">
            <aside aria-label="Telemetri Cadangan Beras Desa" class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 p-6 shadow-2xl shadow-slate-950/40 flex flex-col gap-5">
              <div class="flex items-center justify-between gap-3 pb-4 border-b border-white/15">
                <div class="flex items-center gap-2.5">
                  <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#15803D]/30 border border-emerald-400/30 text-emerald-300">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">monitoring</span>
                  </span>
                  <div>
                    <p class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-sm text-white">Telemetri Cadangan Desa</p>
                    <p class="text-xs text-slate-300">Pembaruan otomatis lintas lumbung</p>
                  </div>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-xs font-semibold">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse" aria-hidden="true"></span>
                  <span>Data Real-Time</span>
                </span>
              </div>

              <div class="grid grid-cols-2 gap-3.5">
                <div class="rounded-xl bg-slate-950/35 border border-white/10 p-4 flex flex-col gap-1">
                  <span class="text-xs text-slate-300">Total Cadangan Beras</span>
                  <span class="font-['Red_Hat_Mono',monospace] font-semibold text-2xl text-white tabular-nums">
                    {{ number_format($metrics['total_cadangan_kg'], 0, ',', '.') }} Kg
                  </span>
                  <span class="text-[11px] text-emerald-300">
                    {{ $metrics['jumlah_gudang_kritis'] === 0 ? 'Seluruh gudang aman' : $metrics['jumlah_gudang_kritis'] . ' gudang perlu perhatian' }}
                  </span>
                </div>

                <div class="rounded-xl bg-slate-950/35 border border-white/10 p-4 flex flex-col gap-1">
                  <span class="text-xs text-slate-300">Ketahanan Pangan</span>
                  <span class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-2xl {{ $metrics['ketahanan_status'] === 'Aman' ? 'text-emerald-300' : 'text-amber-300' }}">
                    {{ $metrics['ketahanan_status'] }}
                  </span>
                  <span class="font-['Red_Hat_Mono',monospace] text-[11px] text-slate-300 tabular-nums">
                    Estimasi {{ number_format($metrics['ketahanan_bulan'], 1, ',', '.') }} Bulan ({{ $metrics['total_kk_penerima'] }} KK)
                  </span>
                </div>
              </div>

              <div class="flex flex-col gap-2.5">
                <div class="flex items-center justify-between text-xs text-slate-300">
                  <span class="font-medium">Status Gudang Lumbung</span>
                  <span class="font-['Red_Hat_Mono',monospace]">{{ $metrics['total_gudang'] }} Unit Aktif</span>
                </div>

                @foreach($metrics['warehouses'] as $wh)
                  <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-white/8 border border-white/10">
                    <div class="flex items-center gap-2.5 min-w-0">
                      <span class="font-['Red_Hat_Mono',monospace] text-xs font-semibold px-2 py-0.5 rounded bg-white/10 text-amber-200 shrink-0">
                        {{ $wh['kode_gudang'] }}
                      </span>
                      <span class="text-xs sm:text-sm text-slate-100 truncate">{{ $wh['nama_gudang'] }}</span>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                      <span class="font-['Red_Hat_Mono',monospace] text-xs sm:text-sm font-semibold text-white tabular-nums">
                        {{ number_format($wh['sisa_stok'], 0, ',', '.') }} Kg
                      </span>
                      @if(!empty($wh['di_bawah_minimum']))
                        <span class="px-2 py-0.5 rounded-full bg-red-500/25 border border-red-400/40 text-red-200 text-[11px] font-semibold">Perlu Perhatian</span>
                      @else
                        <span class="px-2 py-0.5 rounded-full bg-emerald-500/25 border border-emerald-400/40 text-emerald-200 text-[11px] font-semibold">Aman</span>
                      @endif
                    </div>
                  </div>
                @endforeach
              </div>
            </aside>
          </div>
        </div>
      </div>
    </section>

    {{-- 3. Tentang Web Lumbung Padi + Live Animated Counters --}}
    <section id="tentang" class="scroll-mt-28 relative bg-[#FAF8F2] border-b border-stone-200/80 py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          <div class="lg:col-span-6 flex flex-col gap-5">
            <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#DCFCE7] text-[#166534] text-xs font-semibold">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
              <span>Platform Resmi Desa Sukamaju</span>
            </span>

            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-3xl sm:text-4xl text-slate-900 tracking-tight text-balance">
              Tentang Web Lumbung Padi e-Leuit
            </h2>

            <p class="text-base sm:text-lg text-slate-600 leading-relaxed text-pretty">
              Platform digital resmi desa untuk mengelola cadangan pangan masyarakat secara terhubung: mulai dari pengajuan setoran gabah petani mitra, verifikasi penggilingan oleh pengurus lumbung, pemantauan batas minimum gudang, hingga audit transparansi distribusi beras ke seluruh dusun.
            </p>

            <div class="flex flex-wrap items-center gap-4 pt-1 text-sm text-slate-600">
              <span class="inline-flex items-center gap-1.5 font-medium">
                <span class="material-symbols-outlined text-[#15803D] text-[18px]" aria-hidden="true">check_circle</span>
                <span>3 Peran Terintegrasi</span>
              </span>
              <span class="inline-flex items-center gap-1.5 font-medium">
                <span class="material-symbols-outlined text-[#D97706] text-[18px]" aria-hidden="true">check_circle</span>
                <span>Validasi Stok Otomatis</span>
              </span>
              <span class="inline-flex items-center gap-1.5 font-medium">
                <span class="material-symbols-outlined text-[#9A3412] text-[18px]" aria-hidden="true">check_circle</span>
                <span>Audit Real-Time</span>
              </span>
            </div>
          </div>

          {{-- 3 Live Animated Counter Cards --}}
          <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <article class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-xs hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between gap-3 border-t-4 border-t-[#15803D]">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#DCFCE7] text-[#15803D]">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">agriculture</span>
                </span>
                <span class="text-[11px] font-semibold text-[#166534] bg-[#DCFCE7]/70 px-2 py-0.5 rounded-full">{{ $metrics['poktan_count'] }} Poktan</span>
              </div>
              <div>
                <p class="font-['Red_Hat_Mono',monospace] font-bold text-2xl sm:text-3xl text-slate-900 tabular-nums"
                   data-countup="{{ (int) $metrics['registered_farmers_count'] }}" data-suffix=" Petani">
                  {{ number_format($metrics['registered_farmers_count'], 0, ',', '.') }} Petani
                </p>
                <p class="text-xs font-medium text-slate-500 mt-1">Petani Mitra Aktif</p>
              </div>
            </article>

            <article class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-xs hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between gap-3 border-t-4 border-t-[#D97706]">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 text-[#B45309]">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">warehouse</span>
                </span>
                <span class="text-[11px] font-semibold text-[#B45309] bg-amber-50 px-2 py-0.5 rounded-full">{{ $metrics['total_gudang'] }} Gudang</span>
              </div>
              <div>
                <p class="font-['Red_Hat_Mono',monospace] font-bold text-2xl sm:text-3xl text-slate-900 tabular-nums"
                   data-countup="{{ (int) round($metrics['total_cadangan_kg']) }}" data-suffix=" Kg">
                  {{ number_format($metrics['total_cadangan_kg'], 0, ',', '.') }} Kg
                </p>
                <p class="text-xs font-medium text-slate-500 mt-1">Total Cadangan Beras</p>
              </div>
            </article>

            <article class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-xs hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between gap-3 border-t-4 border-t-[#9A3412]">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-100 text-[#9A3412]">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">volunteer_activism</span>
                </span>
                <span class="text-[11px] font-semibold text-[#9A3412] bg-orange-50 px-2 py-0.5 rounded-full">{{ $metrics['total_kk_penerima'] }} KK</span>
              </div>
              <div>
                <p class="font-['Red_Hat_Mono',monospace] font-bold text-2xl sm:text-3xl text-slate-900 tabular-nums"
                   data-countup="{{ (int) round($metrics['total_gabah_terkumpul_kg']) }}" data-suffix=" Kg">
                  {{ number_format($metrics['total_gabah_terkumpul_kg'], 0, ',', '.') }} Kg
                </p>
                <p class="text-xs font-medium text-slate-500 mt-1">Gabah Terkelola • {{ number_format($metrics['total_penyaluran_warga_kg'], 0, ',', '.') }} Kg Tersalur</p>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    {{-- 4. Interactive 3-Stage Process Explorer & Simulasi Rendemen --}}
    <section id="alur-simulasi" class="scroll-mt-28 bg-[#F5F2EA] border-b border-stone-200/80 py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-12">
        <div class="text-center max-w-2xl mx-auto flex flex-col gap-3">
          <span class="self-center inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-stone-200 text-[#15803D] text-xs font-semibold">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">sync_alt</span>
            <span>Alur Terintegrasi &amp; Kalkulator Panen</span>
          </span>
          <h2 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-3xl sm:text-4xl text-slate-900 tracking-tight">
            Alur Pengelolaan Pangan Desa
          </h2>
          <p class="text-base text-slate-600 text-balance">
            Pilih setiap tahapan untuk melihat bagaimana data bergerak otomatis antar peran, lalu simulasikan hasil rendemen gabah Anda.
          </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          {{-- Interactive 3-Stage Process Explorer (7 Kolom) --}}
          <div class="lg:col-span-7 bg-white border border-stone-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-[#15803D] text-white px-6 py-4 flex items-center justify-between gap-3">
              <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_tree</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-base">Explorer 3 Tahap Terpadu</h3>
              </div>
              <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-emerald-100 text-xs font-semibold">Single Source of Truth</span>
            </div>

            <div class="p-6 flex flex-col gap-5">
              {{-- Stage Tabs --}}
              <div role="tablist" aria-label="Tahapan pengelolaan pangan" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <button type="button" role="tab" aria-selected="true" data-stage="1"
                        class="stage-tab text-left p-3.5 rounded-xl border-2 border-[#15803D] bg-[#DCFCE7]/50 transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15803D]">
                  <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#166534]">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">inventory_2</span>
                    <span>Tahap 1</span>
                  </span>
                  <p class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-sm text-slate-900 mt-1">Penerimaan Gabah</p>
                  <p class="text-xs text-slate-600 mt-0.5">Peran: Petani Mitra</p>
                </button>

                <button type="button" role="tab" aria-selected="false" data-stage="2"
                        class="stage-tab text-left p-3.5 rounded-xl border border-stone-200 bg-stone-50/70 hover:border-[#D97706]/60 hover:bg-amber-50/40 transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D97706]">
                  <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#B45309]">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">precision_manufacturing</span>
                    <span>Tahap 2</span>
                  </span>
                  <p class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-sm text-slate-900 mt-1">Penggilingan &amp; Giling</p>
                  <p class="text-xs text-slate-600 mt-0.5">Peran: Pengurus Lumbung</p>
                </button>

                <button type="button" role="tab" aria-selected="false" data-stage="3"
                        class="stage-tab text-left p-3.5 rounded-xl border border-stone-200 bg-stone-50/70 hover:border-[#9A3412]/60 hover:bg-orange-50/40 transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#9A3412]">
                  <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#9A3412]">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">local_shipping</span>
                    <span>Tahap 3</span>
                  </span>
                  <p class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-sm text-slate-900 mt-1">Distribusi &amp; Hak Beras</p>
                  <p class="text-xs text-slate-600 mt-0.5">Peran: Pengurus &amp; Admin</p>
                </button>
              </div>

              {{-- Dynamic Detail Panel --}}
              <div id="stage-detail-panel" class="rounded-xl bg-[#FAF8F2] border border-stone-200 p-5 flex flex-col gap-4 transition-all">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <span id="stage-role-badge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#DCFCE7] text-[#166534] text-xs font-semibold">
                    Peran: Petani Mitra
                  </span>
                  <span id="stage-status-badge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-semibold">
                    Status Awal: Menunggu Verifikasi
                  </span>
                </div>

                <div>
                  <h4 id="stage-title" class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-lg text-slate-900">
                    1. Penerimaan Gabah Petani
                  </h4>
                  <p id="stage-desc" class="text-sm text-slate-600 mt-1 leading-relaxed">
                    Petani Mitra mengajukan jadwal setoran panen berisi tanggal setor, pilihan varietas padi, estimasi berat gabah (Kg), serta catatan lokasi lahan.
                  </p>
                </div>

                <ul id="stage-points" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs sm:text-sm text-slate-700">
                  <li class="flex items-start gap-2 bg-white border border-stone-200/80 rounded-lg p-3">
                    <span class="material-symbols-outlined text-[#15803D] text-[18px] shrink-0" aria-hidden="true">arrow_circle_right</span>
                    <span>Langsung tercatat di Buku Digital Petani</span>
                  </li>
                  <li class="flex items-start gap-2 bg-white border border-stone-200/80 rounded-lg p-3">
                    <span class="material-symbols-outlined text-[#15803D] text-[18px] shrink-0" aria-hidden="true">sync</span>
                    <span>Masuk antrean Transaksi Beras Pengurus</span>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          {{-- Mini Kalkulator Simulasi Rendemen Gabah -> Beras (5 Kolom) --}}
          <div class="lg:col-span-5 bg-white border border-stone-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-[#0F172A] text-white px-6 py-4 flex items-center justify-between gap-3">
              <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-amber-300 text-[20px]" aria-hidden="true">calculate</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-base">Simulasi Rendemen Gabah</h3>
              </div>
              <span class="px-2.5 py-0.5 rounded-full bg-amber-400/20 text-amber-200 text-xs font-semibold">Interaktif</span>
            </div>

            <div class="p-6 flex flex-col gap-5">
              <div class="flex flex-col gap-1.5">
                <label for="sim-variety" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pilih Varietas Padi</label>
                <select id="sim-variety" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-[#FAF8F2] text-sm font-semibold text-slate-900 focus:border-[#15803D] focus:ring-2 focus:ring-[#DCFCE7] focus:outline-none">
                  @foreach($varieties as $v)
                    <option value="{{ $v['default_yield_rate'] }}" data-name="{{ $v['nama_jenis'] }}" data-quality="{{ $v['kualitas'] }}">
                      {{ $v['nama_jenis'] }} — Rendemen {{ round($v['default_yield_rate'] * 100) }}%
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                  <label for="sim-weight-slider" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Berat Gabah Kering</label>
                  <span id="sim-weight-label" class="font-['Red_Hat_Mono',monospace] font-bold text-base text-[#15803D] tabular-nums">500 Kg</span>
                </div>
                <input id="sim-weight-slider" type="range" min="50" max="2000" step="10" value="500"
                       class="w-full accent-[#15803D] cursor-pointer">
                <div class="flex items-center justify-between text-[11px] font-['Red_Hat_Mono',monospace] text-slate-400">
                  <span>50 Kg</span>
                  <div class="flex gap-1.5">
                    <button type="button" class="sim-preset px-2 py-0.5 rounded bg-stone-100 hover:bg-[#DCFCE7] hover:text-[#166534] text-slate-600 transition-colors" data-weight="250">250</button>
                    <button type="button" class="sim-preset px-2 py-0.5 rounded bg-stone-100 hover:bg-[#DCFCE7] hover:text-[#166534] text-slate-600 transition-colors" data-weight="500">500</button>
                    <button type="button" class="sim-preset px-2 py-0.5 rounded bg-stone-100 hover:bg-[#DCFCE7] hover:text-[#166534] text-slate-600 transition-colors" data-weight="1000">1.000</button>
                  </div>
                  <span>2.000 Kg</span>
                </div>
              </div>

              {{-- Output Estimasi --}}
              <div class="rounded-xl bg-gradient-to-br from-[#FAF8F2] to-[#DCFCE7]/45 border border-[#15803D]/20 p-4 flex flex-col gap-3">
                <div class="flex items-end justify-between gap-3">
                  <div>
                    <p class="text-xs font-medium text-slate-600">Estimasi Beras Siap Konsumsi</p>
                    <p id="sim-rice-output" class="font-['Red_Hat_Mono',monospace] font-bold text-3xl text-[#15803D] tabular-nums mt-0.5">325 Kg</p>
                  </div>
                  <div class="text-right">
                    <span id="sim-yield-badge" class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#DCFCE7] text-[#166534] font-['Red_Hat_Mono',monospace] text-xs font-semibold">
                      65% Rendemen
                    </span>
                  </div>
                </div>

                <div class="w-full h-2.5 rounded-full bg-stone-200 overflow-hidden">
                  <div id="sim-yield-bar" class="h-full rounded-full bg-[#15803D] transition-all duration-200" style="width: 65%;"></div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-600 pt-1 border-t border-stone-200/70">
                  <span>Estimasi Sekam &amp; Dedak</span>
                  <span id="sim-byproduct-output" class="font-['Red_Hat_Mono',monospace] font-semibold text-slate-800 tabular-nums">175 Kg</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- 5. Section Visi & Misi Lumbung (Elevated Editorial Layout) --}}
    <section id="visi-misi" class="scroll-mt-28 bg-[#FAF8F2] py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-10">
        <div class="text-center max-w-2xl mx-auto flex flex-col gap-2.5">
          <h2 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-3xl sm:text-4xl text-slate-900 tracking-tight">Visi &amp; Misi Lumbung</h2>
          <p class="text-base sm:text-lg text-slate-600 text-balance">
            Arah pengelolaan cadangan pangan untuk kemandirian dan kesejahteraan masyarakat Desa Sukamaju.
          </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
          {{-- Kartu Visi Emerald --}}
          <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#15803D] to-[#166534] text-white p-8 flex flex-col justify-between gap-8 shadow-lg">
            <svg aria-hidden="true" class="pointer-events-none absolute -right-10 -bottom-10 w-56 h-56 opacity-10" viewBox="0 0 120 120">
              <path d="M20 100 Q65 65 85 15" stroke="white" stroke-width="6" fill="none" stroke-linecap="round" />
              <ellipse cx="75" cy="35" rx="10" ry="18" transform="rotate(28 75 35)" fill="white" />
              <ellipse cx="55" cy="55" rx="10" ry="18" transform="rotate(-28 55 55)" fill="white" />
              <ellipse cx="82" cy="60" rx="10" ry="18" transform="rotate(28 82 60)" fill="white" />
            </svg>

            <div class="relative z-10 flex flex-col gap-6">
              <header class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                  <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-white/15 text-white">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">visibility</span>
                  </span>
                  <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-2xl text-white">Visi</h3>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#DCFCE7] text-[#166534] text-xs font-semibold">Tujuan Jangka Panjang</span>
              </header>

              <blockquote class="font-['Plus_Jakarta_Sans',sans-serif] font-semibold text-xl sm:text-2xl text-white leading-relaxed text-pretty">
                “Mewujudkan kemandirian dan ketahanan pangan desa melalui pengelolaan lumbung padi yang modern, transparan, dan berkelanjutan bagi kesejahteraan petani serta warga desa.”
              </blockquote>
            </div>

            <footer class="relative z-10 pt-4 border-t border-white/20 flex items-center gap-2 text-emerald-100 text-sm font-medium">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">eco</span>
              <span>Ketahanan Pangan Berkelanjutan</span>
            </footer>
          </article>

          {{-- Kartu Misi Warm Surface --}}
          <article class="bg-white border border-stone-200 border-t-4 border-t-[#D97706] rounded-2xl p-8 flex flex-col justify-between gap-6 shadow-md">
            <header class="flex items-center justify-between gap-3">
              <div class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[#D97706] text-white">
                  <span class="material-symbols-outlined text-[24px]" aria-hidden="true">task_alt</span>
                </span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-2xl text-slate-900">Misi</h3>
              </div>
              <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-semibold">3 Langkah Utama</span>
            </header>

            <ul class="flex flex-col gap-3.5">
              <li class="group flex items-start gap-3.5 p-4 rounded-xl bg-[#FAF8F2] border border-stone-200/80 hover:border-[#15803D]/50 hover:bg-[#DCFCE7]/30 transition-all">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white border border-stone-300 text-xs font-bold text-slate-700 group-hover:bg-[#15803D] group-hover:text-white group-hover:border-[#15803D] transition-colors shrink-0">1</span>
                <span class="text-sm sm:text-base text-slate-700 leading-relaxed">Mencatat hasil panen petani desa secara akurat, tervalidasi, dan terstruktur.</span>
              </li>
              <li class="group flex items-start gap-3.5 p-4 rounded-xl bg-[#FAF8F2] border border-stone-200/80 hover:border-[#D97706]/50 hover:bg-amber-50/60 transition-all">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white border border-stone-300 text-xs font-bold text-slate-700 group-hover:bg-[#D97706] group-hover:text-white group-hover:border-[#D97706] transition-colors shrink-0">2</span>
                <span class="text-sm sm:text-base text-slate-700 leading-relaxed">Mengoptimalkan pengolahan gabah menjadi beras berkualitas dengan pantauan rendemen.</span>
              </li>
              <li class="group flex items-start gap-3.5 p-4 rounded-xl bg-[#FAF8F2] border border-stone-200/80 hover:border-[#9A3412]/50 hover:bg-orange-50/50 transition-all">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white border border-stone-300 text-xs font-bold text-slate-700 group-hover:bg-[#9A3412] group-hover:text-white group-hover:border-[#9A3412] transition-colors shrink-0">3</span>
                <span class="text-sm sm:text-base text-slate-700 leading-relaxed">Menjamin ketersediaan stok gudang dan distribusi beras yang adil bagi seluruh warga desa.</span>
              </li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    {{-- 6. Section Tujuan Sistem (Interactive Pillar Cards) --}}
    <section id="tujuan" class="scroll-mt-28 bg-[#F5F2EA] border-t border-stone-200/80 py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-10">
        <div class="text-center max-w-2xl mx-auto flex flex-col gap-2.5">
          <h2 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-3xl sm:text-4xl text-slate-900 tracking-tight">Tujuan Sistem</h2>
          <p class="text-base sm:text-lg text-slate-600 text-balance">
            Tiga pilar utama digitalisasi lumbung padi untuk menjaga kualitas dan transparansi cadangan pangan desa.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
          <article class="group bg-white border border-stone-200 border-t-4 border-t-[#15803D] rounded-2xl p-6 flex flex-col justify-between gap-6 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
            <div class="flex flex-col gap-4">
              <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-[#DCFCE7] text-[#15803D] group-hover:bg-[#15803D] group-hover:text-white transition-colors">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">fact_check</span>
              </span>
              <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-lg text-slate-900">Pencatatan Terstruktur</h3>
              <p class="text-sm text-slate-600 leading-relaxed">
                Data petani mitra, varietas padi, dan berat gabah masuk tersimpan rapi dalam satu basis data yang mudah diaudit.
              </p>
            </div>
            <div class="pt-4 border-t border-stone-200/80 flex items-center justify-between">
              <span class="text-xs font-semibold text-[#166534]">Arsip Digital Desa</span>
              <span class="material-symbols-outlined text-[#15803D] text-[18px]" aria-hidden="true">verified</span>
            </div>
          </article>

          <article class="group bg-white border border-stone-200 border-t-4 border-t-[#D97706] rounded-2xl p-6 flex flex-col justify-between gap-6 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
            <div class="flex flex-col gap-4">
              <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-amber-100 text-[#B45309] group-hover:bg-[#D97706] group-hover:text-white transition-colors">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">precision_manufacturing</span>
              </span>
              <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-lg text-slate-900">Pengolahan Efisien</h3>
              <p class="text-sm text-slate-600 leading-relaxed">
                Pemantauan konversi rendemen dari gabah kering panen menjadi beras siap konsumsi berlangsung jelas dan terukur.
              </p>
            </div>
            <div class="pt-4 border-t border-stone-200/80 flex items-center justify-between">
              <span class="text-xs font-semibold text-[#B45309]">Rendemen Terpantau</span>
              <span class="material-symbols-outlined text-[#D97706] text-[18px]" aria-hidden="true">trending_up</span>
            </div>
          </article>

          <article class="group bg-white border border-stone-200 border-t-4 border-t-[#9A3412] rounded-2xl p-6 flex flex-col justify-between gap-6 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
            <div class="flex flex-col gap-4">
              <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-orange-100 text-[#9A3412] group-hover:bg-[#9A3412] group-hover:text-white transition-colors">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">local_shipping</span>
              </span>
              <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-lg text-slate-900">Distribusi Transparan</h3>
              <p class="text-sm text-slate-600 leading-relaxed">
                Laporan mutasi stok beras, penarikan hak petani, dan penyaluran warga per dusun terpantau serentak secara real-time.
              </p>
            </div>
            <div class="pt-4 border-t border-stone-200/80 flex items-center justify-between">
              <span class="text-xs font-semibold text-[#9A3412]">Saldo Real-Time</span>
              <span class="material-symbols-outlined text-[#9A3412] text-[18px]" aria-hidden="true">visibility</span>
            </div>
          </article>
        </div>
      </div>
    </section>

    {{-- 7. Pre-Footer CTA Banner --}}
    <section class="bg-[#FAF8F2] py-12 lg:py-16 border-t border-stone-200/80">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-gradient-to-r from-[#16222F] via-[#132A24] to-[#15803D] text-white p-8 sm:p-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 shadow-lg">
          <div class="flex flex-col gap-2 max-w-2xl">
            <span class="text-xs font-semibold uppercase tracking-wider text-amber-300">Portal Terpadu Desa Sukamaju</span>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-2xl sm:text-3xl text-white text-balance">
              Siap Mengelola Setoran, Stok Gudang, &amp; Distribusi Warga?
            </h2>
            <p class="text-sm sm:text-base text-slate-200/90">
              Masuk sesuai peran Anda sebagai Petani Mitra, Pengurus Lumbung, atau Admin Desa dalam satu pintu sistem e-Leuit.
            </p>
          </div>
          <div class="shrink-0">
            @auth
              <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white text-[#166534] hover:bg-[#DCFCE7] font-semibold text-sm sm:text-base shadow-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                <span>Buka Dashboard Sekarang</span>
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
              </a>
            @else
              <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white text-[#166534] hover:bg-[#DCFCE7] font-semibold text-sm sm:text-base shadow-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                <span>Masuk ke Portal e-Leuit</span>
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
              </a>
            @endauth
          </div>
        </div>
      </div>
    </section>
  </main>

  {{-- 8. Informative Dark Slate Footer --}}
  <footer class="bg-[#0F172A] text-slate-200 border-t border-slate-800 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
        <div class="md:col-span-6 flex items-start gap-3.5">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-[#FAF8F2] shrink-0">
            <svg viewBox="0 0 100 100" class="w-9 h-9" aria-hidden="true">
              <rect width="100" height="100" rx="18" fill="#FAF8F2" />
              <path d="M18 44 L50 17 L82 44 L75 50 L50 28 L25 50 Z" fill="#9A3412" />
              <text x="48" y="76" font-family="Plus Jakarta Sans, sans-serif" font-size="50" font-weight="800" text-anchor="middle" fill="#15803D">e</text>
              <path d="M72 70 Q83 48 79 25" stroke="#D97706" stroke-width="4.5" fill="none" stroke-linecap="round" />
              <ellipse cx="83" cy="34" rx="4.5" ry="7.5" transform="rotate(24 83 34)" fill="#EAB308" />
              <ellipse cx="73" cy="43" rx="4.5" ry="7.5" transform="rotate(-24 73 43)" fill="#EAB308" />
            </svg>
          </span>
          <div class="flex flex-col gap-1">
            <p class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-base text-white">Lumbung Padi Desa Sukamaju</p>
            <p class="text-sm text-slate-300 leading-relaxed">
              Jl. Raya Balai Desa No. 14, Kec. Sukamaju<br>
              Telp. (0274) 558-219 • Email: lumbung@sukamaju.desa.id
            </p>
          </div>
        </div>

        <div class="md:col-span-6 flex flex-wrap gap-x-6 gap-y-2 md:justify-end text-sm">
          <a href="#beranda" class="text-slate-300 hover:text-white transition-colors">Beranda</a>
          <a href="#tentang" class="text-slate-300 hover:text-white transition-colors">Tentang Web</a>
          <a href="#alur-simulasi" class="text-slate-300 hover:text-white transition-colors">Alur &amp; Simulasi</a>
          <a href="#visi-misi" class="text-slate-300 hover:text-white transition-colors">Visi &amp; Misi</a>
          <a href="#tujuan" class="text-slate-300 hover:text-white transition-colors">Tujuan</a>
        </div>
      </div>

      <div class="pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-slate-400">
        <p>© 2026 Sistem Informasi Lumbung Padi Desa (e-Leuit). Hak cipta dilindungi.</p>
        <p>Transparansi Cadangan Pangan Desa Sukamaju</p>
      </div>
    </div>
  </footer>

  <script>
    (function () {
      // 1. Navbar scroll shrink + Mobile Drawer
      const navbarInner = document.getElementById('navbar-inner');
      const mobileToggle = document.getElementById('mobile-nav-toggle');
      const mobileDrawer = document.getElementById('mobile-nav-drawer');
      const mobileIcon = document.getElementById('mobile-nav-icon');

      function updateNavbarScroll() {
        if (!navbarInner) return;
        if (window.scrollY > 24) {
          navbarInner.classList.remove('h-20');
          navbarInner.classList.add('h-16');
        } else {
          navbarInner.classList.remove('h-16');
          navbarInner.classList.add('h-20');
        }
      }
      window.addEventListener('scroll', updateNavbarScroll, { passive: true });
      updateNavbarScroll();

      if (mobileToggle && mobileDrawer && mobileIcon) {
        mobileToggle.addEventListener('click', function () {
          const isHidden = mobileDrawer.classList.toggle('hidden');
          mobileToggle.setAttribute('aria-expanded', String(!isHidden));
          mobileIcon.textContent = isHidden ? 'menu' : 'close';
        });

        mobileDrawer.querySelectorAll('a').forEach(function (link) {
          link.addEventListener('click', function () {
            mobileDrawer.classList.add('hidden');
            mobileToggle.setAttribute('aria-expanded', 'false');
            mobileIcon.textContent = 'menu';
          });
        });

        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape' && !mobileDrawer.classList.contains('hidden')) {
            mobileDrawer.classList.add('hidden');
            mobileToggle.setAttribute('aria-expanded', 'false');
            mobileIcon.textContent = 'menu';
          }
        });
      }

      // 2. Active Scroll-Spy Navigation
      const sectionIds = ['beranda', 'tentang', 'alur-simulasi', 'visi-misi', 'tujuan'];
      const spyLinks = document.querySelectorAll('[data-spy-link]');

      function setActiveSection(id) {
        spyLinks.forEach(function (link) {
          const isMatch = link.getAttribute('data-spy-link') === id;
          if (link.classList.contains('nav-spy-link')) {
            link.classList.toggle('bg-[#DCFCE7]', isMatch);
            link.classList.toggle('text-[#166534]', isMatch);
            link.classList.toggle('text-slate-600', !isMatch);
          } else {
            link.classList.toggle('bg-[#DCFCE7]', isMatch);
            link.classList.toggle('text-[#166534]', isMatch);
            link.classList.toggle('text-slate-700', !isMatch);
          }
        });
      }

      if ('IntersectionObserver' in window) {
        const spyObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              setActiveSection(entry.target.id);
            }
          });
        }, { rootMargin: '-35% 0px -55% 0px', threshold: 0.01 });

        sectionIds.forEach(function (id) {
          const el = document.getElementById(id);
          if (el) spyObserver.observe(el);
        });
      }

      // 3. Smooth Count-Up Counters
      const counterElements = document.querySelectorAll('[data-countup]');
      function animateCounter(el) {
        if (el.dataset.counted === '1') return;
        el.dataset.counted = '1';
        const target = parseInt(el.dataset.countup || '0', 10);
        const suffix = el.dataset.suffix || '';
        const duration = 700;
        const start = performance.now();

        function frame(now) {
          const progress = Math.min((now - start) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          const current = Math.round(target * eased);
          el.textContent = current.toLocaleString('id-ID') + suffix;
          if (progress < 1) {
            requestAnimationFrame(frame);
          }
        }
        requestAnimationFrame(frame);
      }

      if ('IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
            }
          });
        }, { threshold: 0.25 });

        counterElements.forEach(function (el) {
          counterObserver.observe(el);
        });
      }

      // 4. Interactive 3-Stage Process Explorer
      const stageData = {
        '1': {
          role: 'Peran: Petani Mitra',
          roleClass: 'bg-[#DCFCE7] text-[#166534]',
          status: 'Status Awal: Menunggu Verifikasi',
          statusClass: 'bg-amber-100 text-amber-900',
          title: '1. Penerimaan Gabah Petani',
          desc: 'Petani Mitra mengajukan jadwal setoran panen berisi tanggal setor, pilihan varietas padi, estimasi berat gabah (Kg), serta catatan lokasi lahan.',
          points: [
            { icon: 'arrow_circle_right', color: 'text-[#15803D]', text: 'Langsung tercatat di Buku Digital Petani' },
            { icon: 'sync', color: 'text-[#15803D]', text: 'Masuk antrean Transaksi Beras Pengurus' }
          ]
        },
        '2': {
          role: 'Peran: Pengurus Lumbung',
          roleClass: 'bg-amber-100 text-[#B45309]',
          status: 'Status Akhir: Selesai Digiling',
          statusClass: 'bg-[#DCFCE7] text-[#166534]',
          title: '2. Penggilingan & Rendemen',
          desc: 'Pengurus Lumbung memverifikasi kualitas gabah, menimbang bobot aktual, mencatat hasil giling beras, lalu menempatkan stok ke GDG-01 atau GDG-02.',
          points: [
            { icon: 'warehouse', color: 'text-[#D97706]', text: 'Stok gudang & Total Penerimaan otomatis bertambah' },
            { icon: 'rice_bowl', color: 'text-[#D97706]', text: 'Saldo Hak Beras & rendemen petani terhitung ulang' }
          ]
        },
        '3': {
          role: 'Peran: Pengurus Lumbung & Admin Desa',
          roleClass: 'bg-orange-100 text-[#9A3412]',
          status: 'Audit: Saldo & Batas Min. Real-Time',
          statusClass: 'bg-[#DCFCE7] text-[#166534]',
          title: '3. Distribusi & Hak Beras',
          desc: 'Pengurus mencatat penarikan hak beras keluarga petani maupun penyaluran ke warga 3 dusun dengan validasi anti-minus dan pemantauan batas minimum.',
          points: [
            { icon: 'verified_user', color: 'text-[#9A3412]', text: 'Otomatis cegah transaksi melebihi saldo/stok gudang' },
            { icon: 'monitoring', color: 'text-[#9A3412]', text: 'Rekap per dusun & audit Admin Desa selalu identik 100%' }
          ]
        }
      };

      const stageTabs = document.querySelectorAll('.stage-tab');
      stageTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          const key = tab.getAttribute('data-stage');
          const info = stageData[key];
          if (!info) return;

          stageTabs.forEach(function (t) {
            const active = t === tab;
            t.setAttribute('aria-selected', String(active));
            t.classList.remove('border-2', 'border-[#15803D]', 'bg-[#DCFCE7]/50', 'border-[#D97706]', 'bg-amber-50/70', 'border-[#9A3412]', 'bg-orange-50/70');
            t.classList.add('border', 'border-stone-200', 'bg-stone-50/70');
          });

          tab.classList.remove('border', 'border-stone-200', 'bg-stone-50/70');
          if (key === '1') {
            tab.classList.add('border-2', 'border-[#15803D]', 'bg-[#DCFCE7]/50');
          } else if (key === '2') {
            tab.classList.add('border-2', 'border-[#D97706]', 'bg-amber-50/70');
          } else {
            tab.classList.add('border-2', 'border-[#9A3412]', 'bg-orange-50/70');
          }

          const roleBadge = document.getElementById('stage-role-badge');
          const statusBadge = document.getElementById('stage-status-badge');
          roleBadge.textContent = info.role;
          roleBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold ' + info.roleClass;
          statusBadge.textContent = info.status;
          statusBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold ' + info.statusClass;

          document.getElementById('stage-title').textContent = info.title;
          document.getElementById('stage-desc').textContent = info.desc;

          const pointsEl = document.getElementById('stage-points');
          pointsEl.innerHTML = info.points.map(function (pt) {
            return '<li class="flex items-start gap-2 bg-white border border-stone-200/80 rounded-lg p-3">'
              + '<span class="material-symbols-outlined ' + pt.color + ' text-[18px] shrink-0" aria-hidden="true">' + pt.icon + '</span>'
              + '<span>' + pt.text + '</span>'
              + '</li>';
          }).join('');
        });
      });

      // 5. Mini Kalkulator Simulasi Rendemen Gabah -> Beras
      const simVariety = document.getElementById('sim-variety');
      const simSlider = document.getElementById('sim-weight-slider');
      const simWeightLabel = document.getElementById('sim-weight-label');
      const simRiceOutput = document.getElementById('sim-rice-output');
      const simYieldBadge = document.getElementById('sim-yield-badge');
      const simYieldBar = document.getElementById('sim-yield-bar');
      const simByproduct = document.getElementById('sim-byproduct-output');

      function updateRendemenSim() {
        if (!simVariety || !simSlider) return;
        const gabah = parseFloat(simSlider.value) || 0;
        const rate = parseFloat(simVariety.value) || 0.64;
        const rice = Math.round(gabah * rate);
        const byproduct = Math.max(0, Math.round(gabah - rice));
        const pct = Math.round(rate * 100);

        simWeightLabel.textContent = gabah.toLocaleString('id-ID') + ' Kg';
        simRiceOutput.textContent = rice.toLocaleString('id-ID') + ' Kg';
        simYieldBadge.textContent = pct + '% Rendemen';
        simYieldBar.style.width = pct + '%';
        simByproduct.textContent = byproduct.toLocaleString('id-ID') + ' Kg';
      }

      if (simVariety && simSlider) {
        simVariety.addEventListener('change', updateRendemenSim);
        simSlider.addEventListener('input', updateRendemenSim);
        document.querySelectorAll('.sim-preset').forEach(function (btn) {
          btn.addEventListener('click', function () {
            simSlider.value = btn.getAttribute('data-weight');
            updateRendemenSim();
          });
        });
        updateRendemenSim();
      }
    })();
  </script>

</body>
</html>
