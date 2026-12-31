<!doctype html>
<html lang="id">
<head>
  @include('partials.public-head')
  <title>e-Leuit · Lumbung Padi Desa Sukamaju</title>
  <meta name="description" content="Lihat stok beras Desa Sukamaju, cek simpanan gabah, dan ajukan pengambilan beras di e-Leuit.">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  <script defer src="{{ asset('js/landing.js') }}"></script>
</head>
<body id="beranda">
@php
    $kg = static fn ($value) => rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',') . ' kg';
    $destination = auth()->check() ? route('dashboard') : route('login');
    $action = auth()->check() ? 'Buka dasbor' : 'Masuk';
@endphp
<a href="#konten" class="skip">Langsung ke isi halaman</a>
<header class="masthead">
  <div class="wrap bar">
  <a href="#beranda">@include('partials.brand')</a>
  <nav id="nav" aria-label="Menu utama">
    <a href="#sistem">Stok desa</a><a href="#layanan">Layanan</a><a href="#panduan">Panduan</a><a href="#tentang">Tentang</a>
  </nav>
  <div class="tools">
    @include('partials.theme')
    <a class="btn" href="{{ $destination }}">{{ $action }} <span aria-hidden="true">↗</span></a>
    <button id="menu" aria-expanded="false" aria-controls="nav" aria-label="Menu"><span></span><span></span></button>
  </div>
  </div>
</header>
<main id="konten">
  <section class="hero">
    <div class="wrap">
      <div class="intro">
        <p class="label">Desa Sukamaju</p>
        <h1>Lumbung padi<br><em>desa kita.</em></h1>
        <p>Catat setoran gabah, cek saldo beras, dan ajukan pengambilan dari lumbung desa.</p>
        <a class="btn" href="{{ $destination }}">{{ auth()->check() ? 'Lihat akun saya' : 'Masuk ke e-Leuit' }} <span aria-hidden="true">→</span></a>
        <a class="plain" href="#panduan">Cara pakai</a>
      </div>
    </div>
    <img src="{{ asset('images/leuit.svg') }}" alt="Dua leuit di tepi sawah bertingkat" fetchpriority="high">
  </section>
  <section id="sistem" class="stock">
    <div class="wrap metrics">
      <div><h2>Stok desa</h2><a href="#gudang">Rincian gudang ↓</a></div>
      <div>Cadangan beras<strong>{{ count($gudangs) ? $kg($metrics['total_cadangan_kg']) : '—' }}</strong></div>
      <div>Gudang<strong>{{ count($gudangs) }}</strong></div>
      <div>Petani terdaftar<strong>{{ $metrics['total_petani'] }}</strong></div>
    </div>
  </section>
  <div class="wrap">
    <section class="row" id="gudang">
      <div><p class="label">Persediaan</p><h2>Isi lumbung</h2>
        <div class="landscape">
          <img src="{{ asset('images/hero-sawah.jpg') }}" alt="Petani di tepi sawah terasering" loading="lazy">
          <span>{{ count($gudangs) ? $metrics['jumlah_gudang_kritis'].' dari '.count($gudangs).' gudang di bawah stok minimum' : 'Belum ada gudang terdaftar' }}</span>
        </div>
      </div>
      <div>
        <div class="tabs" aria-label="Tampilan stok">
          <button aria-pressed="true" data-panel="stok">Per gudang</button>
          <button aria-pressed="false" data-panel="mutasi">Transaksi terakhir</button>
        </div>
        <div id="stok">
          @forelse($gudangs as $g)
            <details>
              <summary><span>{{ $g->nama_gudang }}
                  <small class="condition {{ $g->is_kritis ? 'low' : '' }}">{{ $g->is_kritis ? 'Di bawah minimum' : ($g->sisa_stok > 0 ? 'Stok tersedia' : 'Stok kosong') }}</small>
                </span><b>{{ $kg($g->sisa_stok) }}</b></summary>
              <p>{{ $g->lokasi }} · Batas minimum {{ $kg($g->batas_minimum) }}. {{ $g->is_kritis ? 'Stok di bawah batas minimum.' : 'Stok memenuhi batas minimum.' }}</p>
            </details>
          @empty
            <p class="empty">Belum ada data gudang yang bisa ditampilkan.</p>
          @endforelse
        </div>
        <div id="mutasi" hidden>
          @forelse($transactions as $tx)
            <div class="entry"><span>{{ substr((string) ($tx->tanggal_transaksi ?? $tx->tanggal ?? $tx->created_at ?? ''), 0, 10) }}</span>
              <span>{{ in_array(strtolower((string) $tx->tipe), ['masuk','in']) ? 'Beras masuk' : 'Beras keluar' }}</span>
              <b>{{ $kg($tx->berat) }}</b></div>
          @empty
            <p class="empty">Belum ada transaksi yang tercatat.</p>
          @endforelse
        </div>
      </div>
    </section>
    <section id="layanan" class="row">
      <div><p class="label">Layanan</p><h2>Dari gabah <br>ke beras</h2>
        @if(count($varieties))
        <div class="mill" hidden>
          <h3>Simulasi hasil giling</h3>
          <label for="variety">Varietas dan mutu</label>
          <select id="variety">
            @foreach($varieties as $variety)
              <option value="{{ $variety->default_yield_rate }}">{{ $variety->kode_jenis }} · {{ $variety->nama_jenis }} · {{ $variety->kualitas }}</option>
            @endforeach
          </select>
          <label for="grain">Berat gabah <output for="grain" id="weight">100 kg</output></label>
          <input type="range" id="grain" min="1" max="1000" value="100">
          <div>Perkiraan beras <output for="grain variety" id="rice">—</output></div>
          <small>Acuan rendemen <strong id="rate"></strong>. Saldo mengikuti hasil giling yang dicatat pengurus.</small>
        </div>
        @else
          <p class="empty">Simulasi tersedia setelah pengurus mendaftarkan varietas beras.</p>
        @endif
      </div>
      <div class="steps">
        <article><h3>Setor gabah</h3><p>Ajukan tanggal setoran, jenis padi, dan perkiraan berat. Pengurus mencatat berat hasil timbang saat gabah diterima.</p></article>
        <article><h3>Cek hasil giling</h3><p>Setelah pengurus mencatat hasil giling, buka Riwayat Simpanan untuk melihat jumlah beras yang masuk ke saldo.</p></article>
        <article><h3>Ambil beras</h3><p>Pilih Penarikan Beras dan masukkan jumlah yang dibutuhkan. Cek status pengajuan sebelum datang ke lumbung.</p></article>
      </div>
    </section>
    <section id="panduan" class="row">
      <div><p class="label">Panduan</p><h2>Mulai dari sini</h2></div>
      <div>
        <details open><summary>Bagaimana cara masuk?</summary><p>Gunakan email dan kata sandi yang diberikan pengelola desa. Kalau belum punya akun, hubungi pengurus lumbung di balai desa.</p></details>
        <details><summary>Mengapa berat gabah dan saldo beras berbeda?</summary><p>Saldo dihitung dari hasil giling. Misalnya, jika 100 kg gabah menghasilkan 62 kg beras, saldo bertambah 62 kg. Angka sebenarnya mengikuti hasil yang dicatat pengurus.</p></details>
        <details><summary>Bagaimana cara memperbaiki setoran?</summary><p>Buka Setor Gabah, pilih pengajuan yang masih menunggu verifikasi, lalu ubah rinciannya. Jika sudah diverifikasi, sampaikan kode setoran kepada pengurus.</p></details>
        <details><summary>Apa tugas pengurus dan admin desa?</summary><p>Pengurus memeriksa pengajuan petani dan mencatat transaksi beras. Admin desa mengelola gudang, akun, serta penyaluran beras ke dusun dan memeriksa laporan stok.</p></details>
      </div>
    </section>
    <section id="tentang" class="row">
      <div><p class="label">Tentang e-Leuit</p><h2>Satu buku lumbung</h2></div>
      <p>Leuit adalah sebutan dalam bahasa Sunda untuk tempat menyimpan padi. Di Desa Sukamaju, e-Leuit menjadi buku catatan bersama bagi petani dan pengurus. Warga bisa melihat cadangan desa di halaman ini. Rincian simpanan pribadi tersedia setelah masuk.</p>
    </section>
  </div>
</main>
<a href="#beranda" class="to-top" aria-label="Kembali ke atas" hidden>↑</a>
<footer id="kontak"><div class="wrap bar">
  <a href="#beranda">@include('partials.brand')</a>
  <a href="mailto:admin@lumbung.desa.id">admin@lumbung.desa.id</a>
  <a href="#beranda">Kembali ke atas ↑</a>
</div></footer>
</body>
</html>
