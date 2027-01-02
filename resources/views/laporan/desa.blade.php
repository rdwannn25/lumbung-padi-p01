<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Resmi Ketahanan Pangan Desa — e-Leuit</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="{{ asset('css/terasering.css') }}">
  <script>
    try {
      if (localStorage.getItem('eleuit-theme') === 'dark') document.documentElement.dataset.theme = 'dark';
    } catch (_) {}
  </script>
  <style>
    @media print {
      .no-print {
        display: none !important;
      }
      body {
        background: #FFFFFF !important;
        color: #0F172A !important;
      }
      .print-sheet {
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
      }
    }
    @media screen {
      html[data-theme="dark"] { color-scheme:dark; }
      .no-print :focus-visible { outline:3px solid rgb(var(--c-secondary)); outline-offset:4px; }
      .no-print button:last-child:hover { background:rgb(var(--c-secondary-hover)); }
      .no-print :is(a,button):hover { background:rgb(var(--c-primary-hover)); }
      @media(max-width:639px) {
        main.print-sheet { padding:16px; }
        .print-sheet section { min-width:0; }
      }
      body.bg-obsidian { background:rgb(var(--c-bg)); color:rgb(var(--c-on-bg)); }
      .no-print a, .no-print button { background:rgb(var(--c-primary));color:rgb(var(--c-on-primary));border-radius:5px; }
      .no-print button:last-child { background:rgb(var(--c-secondary));color:rgb(var(--c-on-secondary)); }
      main.print-sheet { background:rgb(var(--c-surface));color:rgb(var(--c-on-surface));box-shadow:none;border-radius:8px; }
      main.print-sheet, .print-sheet * { border-color:rgb(var(--c-outline)); }
      .print-sheet h1 { font:bold 1.6rem Georgia,serif; }
      .print-sheet section { overflow-x:auto; }
      .print-sheet :is(thead,[class*="bg-stone"],[class*="bg-[#"]) { background:rgb(var(--c-surface-low)); }
      .print-sheet [class*="text-slate"] { color:rgb(var(--c-on-variant)); }
      .print-sheet :is(h1,h2,.text-slate-900) { color:rgb(var(--c-on-surface)); }
      .print-sheet [class*="text-[#385A12]"] { color:rgb(var(--c-primary)); }
      .print-sheet [class*="text-[#B45309]"] { color:rgb(var(--c-secondary)); }
      .print-sheet .text-red-700 { color:rgb(var(--c-error)); }
    }
    @media print { tr,header { break-inside:avoid } }
  </style>
</head>
<body class="bg-obsidian text-white print:bg-white print:text-slate-900 font-sans min-h-screen py-8 px-4 sm:px-6">
  @php
    $ind = $rekap['indikator'] ?? [];
    $gudangs = $rekap['rekap_gudang'] ?? [];
    $dusuns = $rekap['dusun_distributions'] ?? [];
    $periodeLabel = ($startDate || $endDate)
      ? ($startDate ?: 'Awal') . ' s/d ' . ($endDate ?: 'Sekarang')
      : 'Semua Periode';
  @endphp

  <div class="no-print max-w-5xl mx-auto mb-6 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-moss border border-moss-border text-white hover:border-lime-sprout text-sm font-semibold transition-colors">
      <span>← Kembali ke dasbor</span>
    </a>
    <button type="button" id="report-theme" class="px-4 py-2 text-sm font-semibold">Ganti tema</button>
    <script>
      (() => {
        const root = document.documentElement;
        const button = document.getElementById('report-theme');
        const label = () => button.textContent = root.dataset.theme === 'dark' ? 'Mode terang' : 'Mode gelap';
        label();
        button.onclick = () => {
          root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
          try { localStorage.setItem('eleuit-theme', root.dataset.theme); } catch (_) {}
          label();
        };
      })();
    </script>
    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-lime-sprout hover:bg-lime-bright text-obsidian text-sm font-bold shadow-sm transition-colors">
      <span>Cetak / Simpan PDF</span>
    </button>
  </div>

  <main class="print-sheet max-w-5xl mx-auto bg-white text-slate-900 border border-stone-200 rounded-xl shadow-2xl p-8 sm:p-10 flex flex-col gap-8">
    <header class="border-b-4 border-double border-slate-900 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-start gap-4">
        <span class="inline-flex items-center justify-center w-14 h-14 rounded-xl bg-[#F4F5EF] border border-[#D3D9CC] text-[#385A12] shrink-0">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3 L19 13 H5 Z" /><path d="M7 13 V20 H17 V13" /><path d="M12 13 V20" /><path d="M12 7 L12 10" />
          </svg>
        </span>
        <div>
          <p class="text-xs font-bold uppercase tracking-wider text-[#385A12]">Kecamatan Sukamaju</p>
          <h1 class="font-extrabold text-xl sm:text-2xl text-slate-900 mt-0.5">
            PEMERINTAH DESA SUKAMAJU
          </h1>
          <p class="text-sm font-bold text-slate-700">
            @if(request()->attributes->has('lumbung'))
              LAPORAN LUMBUNG · {{ request()->attributes->get('lumbung')->nama_gudang }}
            @else
              LAPORAN KETAHANAN PANGAN &amp; AUDIT LUMBUNG (e-LEUIT)
            @endif
          </p>
          <p class="text-xs text-slate-500 mt-0.5">Jl. Raya Balai Desa No. 14, Kec. Sukamaju • Telp. (0274) 558-219</p>
        </div>
      </div>

      <div class="text-left sm:text-right text-xs text-slate-600 bg-stone-50 border border-stone-200 rounded-lg px-4 py-3 shrink-0">
        <p><span class="text-slate-500">Periode Laporan:</span> <strong class="text-slate-900">{{ $periodeLabel }}</strong></p>
        <p class="mt-1"><span class="text-slate-500">Tanggal Cetak:</span> <strong class="text-slate-900 font-mono">{{ $printedAt }}</strong></p>
      </div>
    </header>

    <section aria-label="Ringkasan Indikator Ketahanan Pangan">
      <h2 class="font-bold text-base text-slate-900 mb-3">I. Ringkasan Indikator Ketahanan Pangan</h2>
      <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <div class="p-3.5 rounded-lg border border-[#D3D9CC] bg-[#F4F5EF]">
          <p class="text-[11px] font-medium text-slate-500">Total Cadangan Beras</p>
          <p class="font-mono font-bold text-lg text-slate-900 tabular-nums mt-1">
            {{ number_format($ind['total_sisa_stok_kg'] ?? 0, 0, ',', '.') }} Kg
          </p>
        </div>
        <div class="p-3.5 rounded-lg border border-[#D3D9CC] bg-[#F4F5EF]">
          <p class="text-[11px] font-medium text-slate-500">Ketahanan Pangan</p>
          <p class="font-bold text-lg mt-1 {{ match ($ind['ketahanan_status'] ?? null) {
            'Kritis' => 'text-red-700',
            'Waspada' => 'text-[#B45309]',
            'Aman' => 'text-[#385A12]',
            default => 'text-slate-600',
          } }}">
            {{ $ind['ketahanan_status'] ?? 'Belum tersedia' }} ({{ number_format($ind['ketahanan_bulan'] ?? 0, 1, ',', '.') }} Bln)
          </p>
        </div>
        <div class="p-3.5 rounded-lg border border-[#D3D9CC] bg-[#F4F5EF]">
          <p class="text-[11px] font-medium text-slate-500">Petani Mitra</p>
          <p class="font-mono font-bold text-lg text-slate-900 tabular-nums mt-1">
            {{ number_format($ind['registered_farmers_count'] ?? 0, 0, ',', '.') }} Petani
          </p>
        </div>
        <div class="p-3.5 rounded-lg border border-[#D3D9CC] bg-[#F4F5EF]">
          <p class="text-[11px] font-medium text-slate-500">Penyaluran Warga</p>
          <p class="font-mono font-bold text-lg text-slate-900 tabular-nums mt-1">
            {{ number_format($ind['total_penyaluran_warga_kg'] ?? 0, 0, ',', '.') }} Kg
          </p>
        </div>
        <div class="p-3.5 rounded-lg border border-[#D3D9CC] bg-[#F4F5EF] col-span-2 sm:col-span-1">
          <p class="text-[11px] font-medium text-slate-500">Status Gudang</p>
          <p class="font-bold text-lg {{ ($ind['jumlah_gudang_kritis'] ?? 0) > 0 ? 'text-red-700' : 'text-[#385A12]' }} mt-1">
            {{ ($ind['jumlah_gudang_kritis'] ?? 0) === 0 ? 'Semua Aman' : ($ind['jumlah_gudang_kritis'] . ' Perlu Perhatian') }}
          </p>
        </div>
      </div>
    </section>

    <section aria-label="Audit Persediaan dan Status Gudang">
      <h2 class="font-bold text-base text-slate-900 mb-3">II. Audit Persediaan &amp; Status Gudang Lumbung Desa</h2>
      <div class="overflow-x-auto border border-stone-300 rounded-lg">
        <table class="w-full text-left border-collapse text-sm">
          <thead class="bg-stone-100 border-b border-stone-300 text-xs uppercase text-slate-600">
            <tr>
              <th class="px-4 py-2.5">Kode</th>
              <th class="px-4 py-2.5">Nama Gudang</th>
              <th class="px-4 py-2.5 text-right">Stok Awal</th>
              <th class="px-4 py-2.5 text-right">Masuk</th>
              <th class="px-4 py-2.5 text-right">Keluar</th>
              <th class="px-4 py-2.5 text-right">Sisa Stok</th>
              <th class="px-4 py-2.5 text-right">Batas Min.</th>
              <th class="px-4 py-2.5">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-200">
            @foreach($gudangs as $g)
              <tr>
                <td class="px-4 py-2.5 font-mono font-semibold">{{ $g['kode_gudang'] }}</td>
                <td class="px-4 py-2.5 font-medium">{{ $g['nama_gudang'] }}</td>
                <td class="px-4 py-2.5 text-right font-mono tabular-nums">{{ number_format($g['stok_awal'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 text-right font-mono text-[#385A12] tabular-nums">+{{ number_format($g['total_masuk_periode'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 text-right font-mono text-[#B45309] tabular-nums">-{{ number_format($g['total_keluar_periode'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 text-right font-mono font-bold tabular-nums">{{ number_format($g['sisa_stok'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 text-right font-mono text-slate-500 tabular-nums">{{ number_format($g['batas_minimum'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 font-semibold {{ !empty($g['di_bawah_minimum']) ? 'text-red-700' : 'text-[#385A12]' }}">
                  {{ $g['status_stok'] }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    <section aria-label="Rekap Distribusi Beras Per Dusun">
      <h2 class="font-bold text-base text-slate-900 mb-3">III. Rekap Distribusi Beras Pangan Per Dusun</h2>
      <div class="overflow-x-auto border border-stone-300 rounded-lg">
        <table class="w-full text-left border-collapse text-sm">
          <thead class="bg-stone-100 border-b border-stone-300 text-xs uppercase text-slate-600">
            <tr>
              <th class="px-4 py-2.5">Wilayah Dusun</th>
              <th class="px-4 py-2.5">Koordinator</th>
              <th class="px-4 py-2.5 text-right">Jumlah KK</th>
              <th class="px-4 py-2.5 text-right">Total Tersalur</th>
              <th class="px-4 py-2.5">Status Laporan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-200">
            @foreach($dusuns as $d)
              <tr>
                <td class="px-4 py-2.5 font-medium">{{ $d['dusun_name'] }}</td>
                <td class="px-4 py-2.5 text-slate-600">{{ $d['coordinator_name'] }}</td>
                <td class="px-4 py-2.5 text-right font-mono tabular-nums">{{ number_format($d['kk_count'], 0, ',', '.') }} KK</td>
                <td class="px-4 py-2.5 text-right font-mono font-semibold tabular-nums">{{ number_format($d['distributed_kg'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 font-semibold {{ $d['report_status'] === 'Terverifikasi' ? 'text-[#385A12]' : 'text-[#B45309]' }}">
                  {{ $d['report_status'] }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    <footer class="pt-6 grid grid-cols-1 sm:grid-cols-2 gap-10 text-sm">
      <div class="text-center flex flex-col items-center">
        <p class="text-slate-600">Disiapkan oleh,</p>
        <p class="font-semibold text-slate-900">Pengurus Unit Lumbung Desa Sukamaju</p>
        <div class="h-20"></div>
        <p class="font-bold text-slate-900 underline underline-offset-4">{{ $pengurusName }}</p>
      </div>
      <div class="text-center flex flex-col items-center">
        <p class="text-slate-600">Mengetahui &amp; Mengesahkan,</p>
        <p class="font-semibold text-slate-900">Kepala Desa / Admin Desa Sukamaju</p>
        <div class="h-20"></div>
        <p class="font-bold text-slate-900 underline underline-offset-4">{{ $adminName }}</p>
      </div>
    </footer>
  </main>
</body>
</html>
