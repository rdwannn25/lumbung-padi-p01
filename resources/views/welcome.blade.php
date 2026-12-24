<!doctype html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>e-Leuit | Lumbung Padi Digital Desa</title>
  <meta name="description" content="Sistem informasi lumbung padi digital tingkat desa untuk mencatat tabungan dan penarikan gabah serta beras secara transparan bagi petani, pengelola, dan admin desa." />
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
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
  <link rel="stylesheet" href="{{ asset('css/eleuit.css') }}" />
</head>
<body>
  @php
    $totalCadanganKg = (float) ($metrics['total_cadangan_kg'] ?? 0);
    $totalKapasitasKg = (float) ($metrics['kapasitas_total_kg'] ?? 0);
    $totalPetani = (int) ($metrics['total_petani'] ?? 0);
    $totalMasukKg = (float) ($metrics['total_masuk_kg'] ?? 0);
    $totalKeluarKg = (float) ($metrics['total_keluar_kg'] ?? 0);
    $gudangKritis = (int) ($metrics['jumlah_gudang_kritis'] ?? 0);

    $hasLiveStock = $totalCadanganKg > 0 || $totalKapasitasKg > 0;
    $displayPetani = $totalPetani > 0 ? number_format($totalPetani, 0, ',', '.') : '324';
    $displayKapasitas = $totalKapasitasKg > 0
      ? (number_format($totalKapasitasKg / 1000, 1, ',', '.') . ' Ton')
      : '42 Ton';
    $displayCadangan = $totalCadanganKg > 0
      ? (number_format($totalCadanganKg / 1000, 1, ',', '.') . ' Ton')
      : '18,4 Ton';
    $displayMasuk = $totalMasukKg > 0
      ? (number_format($totalMasukKg / 1000, 1, ',', '.') . ' Ton')
      : '6,2 Ton';
    $capacityPct = $totalKapasitasKg > 0
      ? min(100, (int) round(($totalCadanganKg / $totalKapasitasKg) * 100))
      : 72;

    $liveCompartments = [];
    foreach (($gudangs ?? []) as $idx => $g) {
      $kode = $g->kode_gudang ?? $g['kode_gudang'] ?? ('B' . ($idx + 1));
      $nama = $g->nama_gudang ?? $g['nama_gudang'] ?? ('Blok ' . ($idx + 1));
      $sisa = (float) ($g->sisa_stok ?? $g['sisa_stok'] ?? 0);
      $kap = (float) ($g->kapasitas ?? $g['kapasitas'] ?? 1000);
      $persen = (int) ($g->persen ?? $g['persen'] ?? ($kap > 0 ? min(100, round(($sisa / $kap) * 100)) : 0));
      $kritis = (bool) ($g->is_kritis ?? $g['is_kritis'] ?? false);
      $liveCompartments[] = [
        'id' => $kode,
        'name' => $kode,
        'type' => $idx % 2 === 0 ? 'gabah' : 'beras',
        'commodity' => $nama,
        'fillPct' => $persen,
        'weight' => number_format($sisa, 0, ',', '.') . ' Kg',
        'moisture' => $persen . '%',
        'status' => $kritis ? 'Waspada' : 'Optimal',
        'statusClass' => $kritis ? 'status-warn' : 'status-optimal',
        'inspected' => $kritis ? 'Perlu Restok' : 'Aman',
        'note' => 'Lokasi: ' . ($g->lokasi ?? $g['lokasi'] ?? 'Desa Sukamaju')
          . ' · Batas min. ' . number_format((float) ($g->batas_minimum ?? $g['batas_minimum'] ?? 0), 0, ',', '.') . ' Kg',
      ];
    }

    $liveActivities = [];
    foreach (array_slice($transactions ?? [], 0, 3) as $tx) {
      $tipe = strtolower((string) ($tx->tipe ?? $tx['tipe'] ?? 'masuk'));
      $berat = (float) ($tx->berat ?? $tx['berat'] ?? 0);
      $liveActivities[] = [
        'title' => ($tipe === 'keluar' ? 'Penarikan ' : 'Setoran ') . number_format($berat, 0, ',', '.') . ' kg',
        'meta' => ($tx->keterangan ?? $tx['keterangan'] ?? 'Transaksi lumbung') . ' · #' . ($tx->id ?? $tx['id'] ?? '-'),
      ];
    }

    $livePayload = [
      'dashboardAll' => $hasLiveStock ? [
        'members' => $displayPetani,
        'membersSub' => 'Petani terdaftar di database',
        'stock' => $displayCadangan,
        'stockSub' => 'Masuk ' . $displayMasuk . ' · Keluar ' . number_format($totalKeluarKg / 1000, 1, ',', '.') . ' Ton',
        'capacityPct' => $capacityPct,
        'capacityNote' => $displayCadangan . ' dari ' . $displayKapasitas . ' terpakai',
        'delta' => $gudangKritis > 0 ? ($gudangKritis . ' gudang perlu restok') : 'Semua gudang aman',
        'roomStatus' => $gudangKritis > 0 ? 'Waspada' : 'Aman',
        'roomStatusClass' => $gudangKritis > 0 ? 'status-warn' : 'status-optimal',
      ] : null,
      'compartments' => $liveCompartments,
    ];
    if ($livePayload['dashboardAll'] && count($liveActivities)) {
      $livePayload['dashboardAll']['activities'] = $liveActivities;
    }
  @endphp

  <a href="#konten-utama" class="skip-link">Langsung ke konten utama</a>

  <header id="site-header" class="site-header over-hero">
    <div class="container nav-inner">
      <a href="#beranda" class="brand-link" aria-label="e-Leuit Beranda">
        <span class="brand-mark" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3 L19 13 H5 Z" />
            <path d="M7 13 V20 H17 V13" />
            <path d="M12 13 V20" />
            <path d="M12 7 L12 10" />
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">e-Leuit</span>
          <span class="brand-sub">Lumbung Padi Digital</span>
        </span>
      </a>

      <nav aria-label="Navigasi utama">
        <ul class="nav-links">
          <li><a href="#beranda" class="nav-link is-active" aria-current="true">Beranda</a></li>
          <li><a href="#layanan" class="nav-link">Layanan</a></li>
          <li><a href="#sistem" class="nav-link">Sistem</a></li>
          <li><a href="#panduan" class="nav-link">Panduan</a></li>
          <li><a href="#tentang" class="nav-link">Tentang</a></li>
          <li><a href="#kontak" class="nav-link">Kontak</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        @auth
          <a href="{{ route('dashboard') }}" class="btn-primary nav-cta-desktop">
            Dashboard
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
            </svg>
          </a>
        @else
          <button type="button" class="btn-primary nav-cta-desktop" data-open-auth="login">
            Masuk / Daftar
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
            </svg>
          </button>
        @endauth

        <button type="button" id="theme-toggle" class="icon-btn" aria-label="Ganti ke mode terang" aria-pressed="false">
          <svg id="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l1.41 1.41" />
          </svg>
          <svg id="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
          </svg>
        </button>

        <button type="button" id="mobile-menu-open" class="icon-btn menu-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-drawer">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h16" />
          </svg>
        </button>
      </div>
    </div>
  </header>

  <div id="mobile-drawer" class="mobile-drawer" aria-hidden="true">
    <div class="mobile-drawer-panel" role="dialog" aria-modal="true" aria-label="Menu navigasi">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:0.75rem;">
        <span class="brand-name">e-Leuit</span>
        <button type="button" id="mobile-menu-close" class="icon-btn" aria-label="Tutup menu navigasi">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6L6 18" />
          </svg>
        </button>
      </div>
      <ul class="mobile-drawer-list">
        <li><a href="#beranda" class="mobile-drawer-link is-active">Beranda</a></li>
        <li><a href="#layanan" class="mobile-drawer-link">Layanan</a></li>
        <li><a href="#sistem" class="mobile-drawer-link">Sistem</a></li>
        <li><a href="#panduan" class="mobile-drawer-link">Panduan</a></li>
        <li><a href="#tentang" class="mobile-drawer-link">Tentang</a></li>
        <li><a href="#kontak" class="mobile-drawer-link">Kontak</a></li>
      </ul>
      <div style="margin-top:auto;display:flex;flex-direction:column;gap:0.65rem;padding-top:1rem;border-top:1px solid var(--border-subtle);">
        @auth
          <a href="{{ route('dashboard') }}" class="btn-primary" style="width:100%;">Buka Dashboard</a>
        @else
          <button type="button" class="btn-primary" style="width:100%;" data-open-auth="login">Masuk / Daftar</button>
        @endauth
        <button type="button" id="mobile-theme-toggle" class="btn-outline" style="width:100%;">Aktifkan Mode Terang</button>
      </div>
    </div>
  </div>

  <main id="konten-utama">
    <section id="beranda" class="hero" aria-labelledby="hero-heading">
      <img
        src="{{ asset('images/hero-sawah.jpg') }}"
        alt="Petani Indonesia bertopi caping memegang tablet di tepi sawah terasering berkabut saat matahari terbit dengan lumbung kayu panggung di kejauhan"
        class="hero-media"
        width="1600"
        height="900"
        fetchpriority="high"
        onerror="this.onerror=null;this.src='{{ asset('images/hero-sawah.svg') }}';"
      />
      <div class="hero-scrim-x" aria-hidden="true"></div>
      <div class="hero-scrim-y" aria-hidden="true"></div>

      <div class="container hero-container">
        <div class="hero-main-grid">
          <div class="hero-left-col">
            <div class="hero-copy">
              <p class="eyebrow-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M12 21V9" />
                  <path d="M12 12c-4 0-6-3-6-7 4 0 6 3 6 7Z" />
                  <path d="M12 10c4 0 6-3 6-7-4 0-6 3-6 7Z" />
                </svg>
                Ketahanan pangan desa berbasis digital
              </p>
              <h1 id="hero-heading" class="hero-title">
                Jaga Tradisi.
                <span class="hero-title-accent">Kuatkan Pangan Desa.</span>
              </h1>
              <p class="hero-lead">
                Pencatatan setoran dan penarikan gabah kering giling maupun beras dalam satu buku saldo desa. Terbuka untuk petani, pengelola lumbung, dan admin desa.
              </p>
              <div class="hero-actions">
                <a href="#layanan" class="btn-primary">
                  Jelajahi Layanan
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
                  </svg>
                </a>
                <a href="#panduan" class="btn-play-link">
                  <span class="btn-play-circle" aria-hidden="true">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                      <polygon points="7,4 20,12 7,20" />
                    </svg>
                  </span>
                  Lihat Alur Kerja
                </a>
              </div>
            </div>

            <div class="hero-metrics-wrap">
              <div class="hero-metrics-bar" aria-label="Ringkasan lumbung desa">
                <div class="hero-metric">
                  <span class="hero-metric-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="8" r="3" />
                      <path d="M3 19c0-3 3-5 6-5s6 2 6 5" />
                      <path d="M16 11c2.2 0 4 1.6 4 4v4" />
                    </svg>
                  </span>
                  <div>
                    <span class="hero-metric-val tabular">{{ $displayPetani }}</span>
                    <span class="hero-metric-label">Petani terdaftar</span>
                  </div>
                </div>
                <div class="hero-metric">
                  <span class="hero-metric-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M4 11 12 4l8 7v9H4v-9Z" />
                      <path d="M9 20v-5h6v5" />
                    </svg>
                  </span>
                  <div>
                    <span class="hero-metric-val tabular">{{ $displayKapasitas }}</span>
                    <span class="hero-metric-label">Kapasitas lumbung</span>
                  </div>
                </div>
                <div class="hero-metric">
                  <span class="hero-metric-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M4 12.5 9.5 18 20 6.5" />
                    </svg>
                  </span>
                  <div>
                    <span class="hero-metric-val tabular">{{ $gudangKritis === 0 ? 'Aman' : ($gudangKritis . ' Kritis') }}</span>
                    <span class="hero-metric-label">Status gudang</span>
                  </div>
                </div>
                <div class="hero-metric">
                  <span class="hero-metric-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z" />
                    </svg>
                  </span>
                  <div>
                    <span class="hero-metric-val tabular">3 Peran</span>
                    <span class="hero-metric-label">Petani, pengelola, admin</span>
                  </div>
                </div>
              </div>
              <p class="hero-caption-note">
                <span>{{ $hasLiveStock ? 'Angka stok dan gudang ditarik langsung dari database aktif.' : 'Seluruh angka metrik dan pantauan adalah data ilustrasi skala satu desa.' }}</span>
              </p>
            </div>
          </div>

          <aside class="hero-status-card" aria-label="Pantauan ringkas kondisi lumbung">
            <div class="hero-status-head">
              <h2 class="hero-status-title">
                <span class="state-dot" aria-hidden="true"></span>
                Pantauan Lumbung
              </h2>
              <a href="#sistem" class="hero-status-link">Detail</a>
            </div>
            <div class="hero-status-list">
              <div class="hero-status-row">
                <div class="hero-status-meta">
                  <span class="hero-status-label">Kadar Air Gabah</span>
                  <span class="hero-status-val mono-num">13,8% <span class="tag-optimal">Optimal</span></span>
                </div>
                <div class="meter-track" aria-hidden="true"><div class="meter-fill" style="width:76%;"></div></div>
              </div>
              <div class="hero-status-row">
                <div class="hero-status-meta">
                  <span class="hero-status-label">Stok Aktif Lumbung</span>
                  <span class="hero-status-val mono-num">{{ $displayCadangan }}</span>
                </div>
                <div class="meter-track" aria-hidden="true"><div class="meter-fill" style="width:{{ $capacityPct }}%;"></div></div>
              </div>
              <div class="hero-status-row">
                <div class="hero-status-meta">
                  <span class="hero-status-label">Total Penerimaan</span>
                  <span class="hero-status-val mono-num">{{ $displayMasuk }}</span>
                </div>
                <div class="meter-track" aria-hidden="true"><div class="meter-fill" style="width:52%;"></div></div>
              </div>
            </div>
          </aside>
        </div>

        <a href="#layanan" class="scroll-cue">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="7" y="3" width="10" height="18" rx="5" />
            <path d="M12 8v4" />
          </svg>
          Gulir ke bawah
        </a>
      </div>
    </section>

    <section id="layanan" class="section section-services" aria-labelledby="layanan-heading">
      <svg class="leaf-watermark" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path d="M100 180 C100 120 120 60 175 25 C120 20 60 50 40 115 C30 148 52 175 100 180 Z" />
        <path d="M100 180 Q105 110 175 25" />
        <path d="M98 130 Q72 112 52 108" />
        <path d="M112 96 Q88 80 72 74" />
      </svg>

      <div class="container">
        <div class="services-header reveal">
          <div>
            <p class="section-eyebrow">Layanan Utama</p>
            <h2 id="layanan-heading" class="section-title">Pencatatan Rapi untuk Setiap Lumbung</h2>
          </div>
          <p class="section-desc">
            Dari timbangan musim panen sampai laporan musyawarah desa, setiap karung dicatat berdasarkan kompartemen penyimpanan dan bisa ditinjau sesuai peran masing-masing.
          </p>
        </div>

        <div class="services-grid">
          <article class="service-card reveal">
            <div>
              <span class="service-icon-badge badge-olive" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 20V8" /><path d="M12 13c-3 0-5-2-5-5 3 0 5 2 5 5Z" /><path d="M12 10c3 0 5-2 5-5-3 0-5 2-5 5Z" /><path d="M6 20h12" />
                </svg>
              </span>
              <h3 class="service-card-title">Tabungan Gabah &amp; Beras</h3>
              <p class="service-card-text">Setoran hasil panen tercatat per tanggal, berat bersih, varietas, dan kadar air di buku saldo petani.</p>
              <p class="service-meta">Parameter: kg bersih &amp; resi setoran</p>
            </div>
            <div>
              <button type="button" class="service-arrow-btn" data-service-key="tabungan" aria-label="Lihat rincian Tabungan Gabah dan Beras">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
                </svg>
              </button>
            </div>
          </article>

          <article class="service-card reveal">
            <div>
              <span class="service-icon-badge badge-teal" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="5" y="3" width="14" height="18" rx="2" /><path d="M9 12l2 2 4-4" /><path d="M9 17h6" />
                </svg>
              </span>
              <h3 class="service-card-title">Penarikan Terverifikasi</h3>
              <p class="service-card-text">Pengajuan pengambilan oleh petani diproses dengan persetujuan pengelola yang terdokumentasi dan mengurangi stok otomatis.</p>
              <p class="service-meta">Alur: ajukan, periksa, serah terima</p>
            </div>
            <div>
              <button type="button" class="service-arrow-btn" data-service-key="penarikan" aria-label="Lihat rincian Penarikan Terverifikasi">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
                </svg>
              </button>
            </div>
          </article>

          <article class="service-card reveal">
            <div>
              <span class="service-icon-badge badge-earth" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 14a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" /><path d="M12 3v3M5 19h14" /><path d="M4.5 14a8 8 0 0 1 15 0" />
                </svg>
              </span>
              <h3 class="service-card-title">Pantauan Mutu &amp; Stok</h3>
              <p class="service-card-text">Pemantauan ruang simpan, kondisi suhu serta kelembapan udara, jadwal penjemuran ulang, dan sisa kapasitas tiap blok.</p>
              <p class="service-meta">Kompartemen: Blok A hingga Blok D</p>
            </div>
            <div>
              <button type="button" class="service-arrow-btn" data-service-key="mutu" aria-label="Lihat rincian Pantauan Mutu dan Stok">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
                </svg>
              </button>
            </div>
          </article>

          <article class="service-card reveal">
            <div>
              <span class="service-icon-badge badge-plum" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 19h16" /><path d="M7 15v-5" /><path d="M12 15V7" /><path d="M17 15v-3" />
                </svg>
              </span>
              <h3 class="service-card-title">Laporan &amp; Transparansi Desa</h3>
              <p class="service-card-text">Rekap arus keluar-masuk dan buku saldo musiman siap diperiksa admin desa maupun dibacakan saat rapat anggota.</p>
              <p class="service-meta">Jejak revisi &amp; stok opname bulanan</p>
            </div>
            <div>
              <button type="button" class="service-arrow-btn" data-service-key="laporan" aria-label="Lihat rincian Laporan dan Transparansi Desa">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
                </svg>
              </button>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section id="sistem" class="section" aria-labelledby="sistem-heading">
      <div class="container system-grid">
        <div class="reveal">
          <p class="section-eyebrow">Sistem Terpadu</p>
          <h2 id="sistem-heading" class="section-title">Transparan. Terstruktur. Satu Lumbung.</h2>
          <p class="section-desc" style="margin-top:0.9rem;">
            Gunakan panel pratinjau di samping untuk menyaring komoditas, meninjau tiap kompartemen lumbung, dan menguji tampilan kondisi data.
          </p>

          <ul class="checklist">
            <li class="checklist-item">
              <span class="check-icon" aria-hidden="true">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5 9.5 18 20 6.5" /></svg>
              </span>
              <span>Buku saldo langsung terbarui setelah setoran atau penarikan disetujui</span>
            </li>
            <li class="checklist-item">
              <span class="check-icon" aria-hidden="true">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5 9.5 18 20 6.5" /></svg>
              </span>
              <span>Akses tiga peran terpisah: petani, pengelola lumbung, dan admin desa</span>
            </li>
            <li class="checklist-item">
              <span class="check-icon" aria-hidden="true">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5 9.5 18 20 6.5" /></svg>
              </span>
              <span>Verifikasi setoran dan penarikan berjenjang dengan riwayat audit</span>
            </li>
            <li class="checklist-item">
              <span class="check-icon" aria-hidden="true">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5 9.5 18 20 6.5" /></svg>
              </span>
              <span>Ringan dibuka dari ponsel warga di balai desa maupun komputer kantor</span>
            </li>
          </ul>

          <a href="{{ route('login') }}" class="btn-primary">
            Masuk Halaman Demo
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
            </svg>
          </a>
        </div>

        <div class="dashboard-shell reveal" aria-label="Pratinjau interaktif dashboard lumbung desa">
          <aside class="dash-rail" aria-label="Menu fokus panel dashboard">
            <span class="dash-rail-brand" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3 19 13H5Z" /><path d="M7 13v7h10v-7" />
              </svg>
            </span>
            <div class="dash-rail-nav">
              <button type="button" class="dash-rail-btn is-active" data-rail="overview" aria-label="Fokus ringkasan umum" aria-pressed="true" title="Ringkasan">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="7" rx="1" /><rect x="3" y="14" width="7" height="7" rx="1" /><rect x="14" y="14" width="7" height="7" rx="1" /></svg>
              </button>
              <button type="button" class="dash-rail-btn" data-rail="blocks" aria-label="Sorot peta kompartemen" aria-pressed="false" title="Kompartemen">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 10 12 4l9 6v10H3V10Z" /><path d="M9 20v-6h6v6" /></svg>
              </button>
              <button type="button" class="dash-rail-btn" data-rail="activity" aria-label="Sorot aktivitas terakhir" aria-pressed="false" title="Aktivitas">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h10" /></svg>
              </button>
              <button type="button" class="dash-rail-btn" data-rail="room" aria-label="Sorot kondisi ruang simpan" aria-pressed="false" title="Ruang Simpan">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14 14.76V5a2 2 0 1 0-4 0v9.76a4 4 0 1 0 4 0Z" /></svg>
              </button>
            </div>
          </aside>

          <div class="dash-main">
            <div class="dash-topbar">
              <div>
                <h3 class="dash-title">Ringkasan Lumbung Desa</h3>
                <p class="dash-subtitle">{{ $hasLiveStock ? 'Data terhubung ke database aktif' : 'Data ilustrasi musim panen 2026' }}</p>
              </div>
              <div class="tab-group" role="tablist" aria-label="Filter komoditas lumbung">
                <button type="button" role="tab" class="tab-btn is-active" data-filter="all" aria-selected="true">Semua Blok</button>
                <button type="button" role="tab" class="tab-btn" data-filter="gabah" aria-selected="false">Gabah</button>
                <button type="button" role="tab" class="tab-btn" data-filter="beras" aria-selected="false">Beras</button>
              </div>
            </div>

            <div id="dash-content-ready" class="dash-content-ready">
              <div class="dash-row-top">
                <div class="dash-pane">
                  <div class="kpi-stack">
                    <div class="kpi-block">
                      <p class="dash-pane-label">Total Anggota</p>
                      <span id="dash-members" class="kpi-val tabular">{{ $displayPetani }}</span>
                      <span id="dash-members-sub" class="kpi-sub">Anggota terdaftar aktif</span>
                    </div>
                    <div class="kpi-block">
                      <p class="dash-pane-label">Stok Aktif</p>
                      <span id="dash-stock" class="kpi-val mono-num">{{ $displayCadangan }}</span>
                      <span id="dash-stock-sub" class="kpi-sub">Gabah &amp; beras tersimpan</span>
                    </div>
                  </div>
                </div>

                <div class="dash-pane">
                  <div class="chart-head">
                    <p class="dash-pane-label" style="margin:0;">Tren setoran bulanan (ton)</p>
                    <span id="dash-delta" class="chart-delta tabular">+1,8 Ton vs Mei</span>
                  </div>
                  <svg id="dash-trend-svg" class="line-chart-svg" viewBox="0 0 260 92" role="img" aria-label="Grafik tren setoran bulanan dari Januari hingga Juni"></svg>
                </div>

                <div class="dash-pane donut-wrap">
                  <p class="dash-pane-label" style="margin:0;">Kapasitas Terpakai</p>
                  <svg class="donut-svg" viewBox="0 0 100 100" role="img" aria-label="Indikator kapasitas lumbung terpakai">
                    <circle cx="50" cy="50" r="38" fill="none" stroke="var(--border-subtle)" stroke-width="10" />
                    <circle id="dash-donut-ring" cx="50" cy="50" r="38" fill="none" stroke="var(--accent)" stroke-width="10" stroke-linecap="round" transform="rotate(-90 50 50)" />
                    <text id="dash-donut-pct" x="50" y="54" text-anchor="middle" font-size="18" font-weight="800" fill="var(--text-primary)">{{ $capacityPct }}%</text>
                  </svg>
                  <p id="dash-donut-note" class="donut-caption">30,2 dari 42 Ton terpakai</p>
                </div>

                <div id="pane-activity" class="dash-pane">
                  <p class="dash-pane-label">Aktivitas Terakhir</p>
                  <ul id="dash-activity-list" class="activity-list"></ul>
                </div>
              </div>

              <div class="dash-row-bottom">
                <div id="pane-blocks" class="dash-pane">
                  <div class="blocks-header">
                    <p class="dash-pane-label" style="margin:0;">Peta Kompartemen / Gudang Lumbung</p>
                    <span style="font-size:0.72rem;color:var(--text-muted);">Pilih blok untuk melihat rincian</span>
                  </div>
                  <div id="dash-blocks-grid" class="blocks-grid"></div>
                  <div id="dash-block-detail" class="block-detail-strip" aria-live="polite"></div>
                </div>

                <div id="pane-room" class="dash-pane">
                  <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                    <p class="dash-pane-label" style="margin:0;">Kondisi Ruang Simpan</p>
                    <span id="dash-room-status" class="status-chip status-optimal">Aman</span>
                  </div>
                  <div class="room-metric-main">
                    <span id="dash-room-temp" class="room-temp mono-num">25°C</span>
                    <div>
                      <span style="display:block;font-size:0.8rem;font-weight:700;color:var(--text-primary);">Suhu Ruang</span>
                      <span style="display:block;font-size:0.74rem;color:var(--text-muted);">Kelembapan <strong id="dash-room-humidity" class="mono-num">58%</strong></span>
                    </div>
                  </div>
                  <dl class="room-rows">
                    <div class="room-row"><dt>Sirkulasi</dt><dd id="dash-room-airflow">Ventilasi silang normal</dd></div>
                    <div class="room-row"><dt>Cek terakhir</dt><dd id="dash-room-check">Hari ini, 07:30 WIB</dd></div>
                  </dl>
                </div>
              </div>
            </div>

            <div id="dash-state-loading" hidden aria-live="polite">
              <div class="skeleton-grid">
                <div class="skeleton-block"></div><div class="skeleton-block"></div>
                <div class="skeleton-block"></div><div class="skeleton-block"></div>
              </div>
              <p style="margin:0.8rem 0 0;font-size:0.82rem;color:var(--text-muted);text-align:center;">
                Memuat ringkasan kompartemen dan buku saldo lumbung...
              </p>
            </div>

            <div id="dash-state-empty" class="dash-state-box" hidden aria-live="polite">
              <h4>Belum ada transaksi pada filter ini</h4>
              <p>Blok penyimpanan yang dipilih belum mencatat setoran baru pada periode aktif.</p>
              <button type="button" id="dash-reset-empty" class="btn-outline">Tampilkan Semua Blok</button>
            </div>

            <div id="dash-state-error" class="dash-state-box" hidden role="alert">
              <h4>Koneksi data lumbung terputus</h4>
              <p>Ringkasan stok tidak dapat dimuat sementara waktu. Coba muat ulang.</p>
              <button type="button" id="dash-retry-error" class="btn-outline">Muat Ulang Data</button>
            </div>

            <div class="dash-footer-bar">
              <span>Status pratinjau data:</span>
              <div class="state-switch" role="group" aria-label="Simulasi kondisi tampilan data">
                <button type="button" class="state-btn is-active" data-dash-state="ready" aria-pressed="true">Normal</button>
                <button type="button" class="state-btn" data-dash-state="loading" aria-pressed="false">Memuat</button>
                <button type="button" class="state-btn" data-dash-state="empty" aria-pressed="false">Kosong</button>
                <button type="button" class="state-btn" data-dash-state="error" aria-pressed="false">Gangguan</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="panduan" class="section section-alt" aria-labelledby="panduan-heading">
      <div class="container">
        <div class="services-header reveal" style="margin-bottom:1.5rem;">
          <div>
            <p class="section-eyebrow">Panduan Alur Kerja</p>
            <h2 id="panduan-heading" class="section-title">Pembagian Tugas Tiga Peran yang Jelas</h2>
          </div>
          <p class="section-desc">
            Pilih peran di bawah ini untuk melihat batasan hak akses dan urutan kerja harian dari setoran panen hingga audit musyawarah desa.
          </p>
        </div>

        <div class="role-tabs" role="tablist" aria-label="Pilih peran pengguna e-Leuit">
          <button type="button" role="tab" class="role-tab-btn is-active" data-role="petani" aria-selected="true">Petani</button>
          <button type="button" role="tab" class="role-tab-btn" data-role="pengelola" aria-selected="false">Pengelola Lumbung</button>
          <button type="button" role="tab" class="role-tab-btn" data-role="admin" aria-selected="false">Admin Desa</button>
        </div>

        <div class="role-panel-layout" role="tabpanel" aria-live="polite">
          <div>
            <h3 id="role-title" class="role-summary-title">Petani Anggota Lumbung</h3>
            <p id="role-summary" class="role-summary-text"></p>
            <ul id="role-perms" class="role-perms"></ul>
          </div>
          <ol id="role-steps" class="workflow-list"></ol>
        </div>
      </div>
    </section>

    <section id="tentang" class="section" aria-labelledby="tentang-heading">
      <div class="container">
        <div class="about-lead-grid reveal">
          <div>
            <p class="section-eyebrow">Tentang e-Leuit</p>
            <h2 id="tentang-heading" class="section-title">Merawat Kearifan Leuit dengan Pencatatan Terbuka</h2>
          </div>
          <p class="section-desc">
            Di banyak desa agraris Indonesia, <em>leuit</em> menjaga cadangan padi keluarga menghadapi masa paceklik. e-Leuit membawa disiplin yang sama ke pencatatan digital sederhana agar tidak ada lagi selisih timbangan atau buku kas yang hilang.
          </p>
        </div>

        <div class="cta-banner reveal">
          <img
            src="{{ asset('images/cta-gabah.jpg') }}"
            alt="Tangan petani menggenggam bulir gabah kering giling keemasan dengan latar belakang hijau hutan gelap"
            class="cta-banner-media"
            width="1280"
            height="720"
            loading="lazy"
          />
          <div class="cta-banner-scrim" aria-hidden="true"></div>
          <div class="cta-spacer" aria-hidden="true"></div>

          <div class="cta-body">
            <h3 class="cta-title">Bersama, jaga lumbung pangan desa untuk masa depan.</h3>
            <p class="cta-text">Siapkan pencatatan tabungan gabah dan beras yang rapi sebelum musim panen berikutnya dimulai.</p>
          </div>

          <div class="cta-side">
            <div class="role-avatars">
              <div class="avatar-stack" aria-hidden="true">
                <span class="avatar-monogram badge-olive">PT</span>
                <span class="avatar-monogram badge-teal">PL</span>
                <span class="avatar-monogram badge-plum">AD</span>
              </div>
              <span class="avatar-label">Dirancang untuk petani, pengelola, &amp; admin desa</span>
            </div>
            @auth
              <a href="{{ route('dashboard') }}" class="btn-primary">Buka Dashboard</a>
            @else
              <button type="button" class="btn-primary" data-open-auth="login">
                Mulai Gunakan e-Leuit
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
                </svg>
              </button>
            @endauth
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer id="kontak" class="site-footer">
    <div class="container">
      <div class="footer-row">
        <a href="#beranda" class="brand-link" aria-label="Kembali ke atas e-Leuit">
          <span class="brand-mark" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 3 19 13H5Z" /><path d="M7 13v7h10v-7" /><path d="M12 13v7" />
            </svg>
          </span>
          <span class="brand-text">
            <span class="brand-name">e-Leuit</span>
            <span class="brand-sub">Lumbung Padi Digital Desa</span>
          </span>
        </a>

        <nav aria-label="Navigasi footer">
          <ul class="footer-nav">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#layanan">Layanan</a></li>
            <li><a href="#sistem">Sistem</a></li>
            <li><a href="#panduan">Panduan</a></li>
            <li><a href="#tentang">Tentang</a></li>
          </ul>
        </nav>

        <div style="font-size:0.84rem;color:var(--text-body);">
          Sekretariat Balai Desa: <span style="color:var(--text-primary);font-weight:600;">admin@lumbung.desa.id</span>
        </div>
      </div>

      <div class="footer-note-bar">
        <span>Sistem Informasi Lumbung Padi Digital Desa Sukamaju.</span>
        <span>&copy; 2026 e-Leuit</span>
      </div>
    </div>
  </footer>

  <div id="service-modal" class="modal-backdrop" aria-hidden="true">
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="service-modal-title">
      <div class="modal-header">
        <div>
          <p id="service-modal-cat" class="section-eyebrow" style="margin-bottom:0.25rem;">Modul</p>
          <h3 id="service-modal-title" class="modal-title">Rincian Layanan</h3>
        </div>
        <button type="button" class="icon-btn" data-close-modal aria-label="Tutup rincian layanan">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6L6 18" />
          </svg>
        </button>
      </div>
      <p id="service-modal-summary" class="section-desc"></p>
      <ul id="service-modal-fields" class="detail-list"></ul>
      <p id="service-modal-note" style="margin:0 0 1.25rem;font-size:0.84rem;color:var(--text-muted);line-height:1.55;"></p>
      <div style="display:flex;flex-wrap:wrap;justify-content:flex-end;gap:0.65rem;">
        <button type="button" class="btn-outline" data-close-modal>Tutup</button>
        <a href="#sistem" class="btn-primary" data-close-modal>Lihat di Dashboard</a>
      </div>
    </div>
  </div>

  <div id="auth-modal" class="modal-backdrop" aria-hidden="true">
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
      <div class="modal-header">
        <div>
          <h3 id="auth-modal-title" class="modal-title">Akses Sistem e-Leuit</h3>
          <p class="modal-sub">Masuk dengan akun Petani, Pengurus Lumbung, atau Admin Desa.</p>
        </div>
        <button type="button" class="icon-btn" data-close-modal aria-label="Tutup formulir akses">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6L6 18" />
          </svg>
        </button>
      </div>

      <div class="tab-group" role="tablist" aria-label="Mode akses" style="margin-bottom:1.1rem;">
        <button type="button" id="auth-tab-login" role="tab" class="tab-btn is-active" aria-selected="true">Masuk</button>
        <button type="button" id="auth-tab-register" role="tab" class="tab-btn" aria-selected="false">Daftar Anggota</button>
      </div>

      <form id="auth-form" action="{{ route('login.post') }}" method="POST" novalidate>
        @csrf

        <div id="auth-login-fields">
          <div class="field-group">
            <label for="auth-email" class="field-label">Email pengguna</label>
            <input id="auth-email" name="email" type="email" value="{{ old('email') }}" class="field-input" placeholder="nama@lumbung.desa.id" autocomplete="username" />
          </div>
          <div class="field-group">
            <label for="auth-password" class="field-label">Kata sandi</label>
            <input id="auth-password" name="password" type="password" class="field-input" placeholder="••••••••" autocomplete="current-password" />
          </div>
          <p style="margin:0 0 0.9rem;font-size:0.8rem;color:var(--text-muted);">
            Ingin mencoba cepat dengan akun demo?
            <a href="{{ route('login') }}" style="color:var(--accent);font-weight:600;">Buka halaman login lengkap</a>.
          </p>
        </div>

        <div id="auth-register-fields" hidden>
          <div class="field-group">
            <label for="auth-name" class="field-label">Nama lengkap</label>
            <input id="auth-name" type="text" class="field-input" placeholder="Masukkan nama sesuai KTP" autocomplete="name" />
          </div>
          <div class="field-group">
            <label for="auth-dusun" class="field-label">Dusun atau kelompok tani</label>
            <input id="auth-dusun" type="text" class="field-input" placeholder="Contoh: Dusun Mekar" />
          </div>
        </div>

        <p id="auth-error" class="form-error" role="alert" hidden></p>
        <p id="auth-success" class="form-success" aria-live="polite" hidden></p>

        <div style="display:flex;flex-wrap:wrap;justify-content:flex-end;gap:0.65rem;margin-top:0.5rem;">
          <button type="button" class="btn-outline" data-close-modal>Batal</button>
          <button type="submit" id="auth-submit-btn" class="btn-primary">Masuk ke Sistem</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    window.ELEUIT_LIVE_DATA = @json($livePayload);
    window.ELEUIT_AUTO_OPEN_LOGIN = {{ $errors->any() ? 'true' : 'false' }};
    window.ELEUIT_LOGIN_ERROR = @json($errors->first() ?? '');
  </script>
  <script src="{{ asset('js/eleuit-data.js') }}" defer></script>
  <script src="{{ asset('js/eleuit-app.js') }}" defer></script>
</body>
</html>
