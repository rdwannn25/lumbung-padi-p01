<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Resmi Ketahanan Pangan Desa — e-Leuit</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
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
  </style>
</head>
<body class="bg-[#FAF8F2] text-slate-900 font-['Inter',sans-serif] min-h-screen py-8 px-4 sm:px-6">
  @php
    $ind = $rekap['indikator'] ?? [];
    $gudangs = $rekap['rekap_gudang'] ?? [];
    $dusuns = $rekap['dusun_distributions'] ?? [];
    $periodeLabel = ($startDate || $endDate)
      ? ($startDate ?: 'Awal') . ' s/d ' . ($endDate ?: 'Sekarang')
      : 'Semua Periode';
  @endphp

  {{-- Toolbar Aksi Cetak (Tersembunyi Saat Print) --}}
  <div class="no-print max-w-5xl mx-auto mb-6 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white border border-stone-300 text-slate-700 hover:bg-stone-50 text-sm font-semibold">
      <span>← Kembali ke Dashboard</span>
    </a>
    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#15803D] hover:bg-[#166534] text-white text-sm font-semibold shadow-sm">
      <span>Cetak / Simpan PDF</span>
    </button>
  </div>

  {{-- Lembar Laporan Resmi --}}
  <main class="print-sheet max-w-5xl mx-auto bg-white border border-stone-200 rounded-xl shadow-md p-8 sm:p-10 flex flex-col gap-8">
    {{-- Kop Resmi --}}
    <header class="border-b-4 border-double border-slate-900 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-start gap-4">
        <span class="inline-flex items-center justify-center w-14 h-14 rounded-xl bg-[#FAF8F2] border border-stone-300 shrink-0">
          <svg viewBox="0 0 100 100" class="w-10 h-10" aria-hidden="true">
            <rect width="100" height="100" rx="18" fill="#FAF8F2" />
            <path d="M18 44 L50 17 L82 44 L75 50 L50 28 L25 50 Z" fill="#9A3412" />
            <text x="48" y="76" font-family="Plus Jakarta Sans, sans-serif" font-size="50" font-weight="800" text-anchor="middle" fill="#15803D">e</text>
          </svg>
        </span>
        <div>
          <p class="text-xs font-bold uppercase tracking-wider text-[#15803D]">Pemerintah Kabupaten • Kecamatan Sukamaju</p>
          <h1 class="font-['Plus_Jakarta_Sans',sans-serif] font-extrabold text-xl sm:text-2xl text-slate-900 mt-0.5">
            PEMERINTAH DESA SUKAMAJU
          </h1>
          <p class="text-sm font-bold text-slate-700">
            LAPORAN KETAHANAN PANGAN &amp; AUDIT LUMBUNG (e-LEUIT)
          </p>
          <p class="text-xs text-slate-500 mt-0.5">Jl. Raya Balai Desa No. 14, Kec. Sukamaju • Telp. (0274) 558-219</p>
        </div>
      </div>

      <div class="text-left sm:text-right text-xs text-slate-600 bg-stone-50 border border-stone-200 rounded-lg px-4 py-3 shrink-0">
        <p><span class="text-slate-500">Periode Laporan:</span> <strong class="text-slate-900">{{ $periodeLabel }}</strong></p>
        <p class="mt-1"><span class="text-slate-500">Tanggal Cetak:</span> <strong class="text-slate-900 font-['Red_Hat_Mono',monospace]">{{ $printedAt }}</strong></p>
      </div>
    </header>

    {{-- Ringkasan KPI Utama --}}
    <section aria-label="Ringkasan Indikator Ketahanan Pangan">
      <h2 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-base text-slate-900 mb-3">I. Ringkasan Indikator Ketahanan Pangan</h2>
      <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <div class="p-3.5 rounded-lg border border-stone-200 bg-[#FAF8F2]">
          <p class="text-[11px] font-medium text-slate-500">Total Cadangan Beras</p>
          <p class="font-['Red_Hat_Mono',monospace] font-bold text-lg text-slate-900 tabular-nums mt-1">
            {{ number_format($ind['total_sisa_stok_kg'] ?? 0, 0, ',', '.') }} Kg
          </p>
        </div>
        <div class="p-3.5 rounded-lg border border-stone-200 bg-[#FAF8F2]">
          <p class="text-[11px] font-medium text-slate-500">Ketahanan Pangan</p>
          <p class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-lg text-[#15803D] mt-1">
            {{ $ind['ketahanan_status'] ?? 'Aman' }} ({{ number_format($ind['ketahanan_bulan'] ?? 0, 1, ',', '.') }} Bln)
          </p>
        </div>
        <div class="p-3.5 rounded-lg border border-stone-200 bg-[#FAF8F2]">
          <p class="text-[11px] font-medium text-slate-500">Petani Mitra</p>
          <p class="font-['Red_Hat_Mono',monospace] font-bold text-lg text-slate-900 tabular-nums mt-1">
            {{ number_format($ind['registered_farmers_count'] ?? 0, 0, ',', '.') }} Petani
          </p>
        </div>
        <div class="p-3.5 rounded-lg border border-stone-200 bg-[#FAF8F2]">
          <p class="text-[11px] font-medium text-slate-500">Penyaluran Warga</p>
          <p class="font-['Red_Hat_Mono',monospace] font-bold text-lg text-slate-900 tabular-nums mt-1">
            {{ number_format($ind['total_penyaluran_warga_kg'] ?? 0, 0, ',', '.') }} Kg
          </p>
        </div>
        <div class="p-3.5 rounded-lg border border-stone-200 bg-[#FAF8F2] col-span-2 sm:col-span-1">
          <p class="text-[11px] font-medium text-slate-500">Status Gudang</p>
          <p class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-lg {{ ($ind['jumlah_gudang_kritis'] ?? 0) > 0 ? 'text-red-700' : 'text-[#15803D]' }} mt-1">
            {{ ($ind['jumlah_gudang_kritis'] ?? 0) === 0 ? 'Semua Aman' : ($ind['jumlah_gudang_kritis'] . ' Perlu Perhatian') }}
          </p>
        </div>
      </div>
    </section>

    {{-- Tabel Audit Persediaan & Status Gudang --}}
    <section aria-label="Audit Persediaan dan Status Gudang">
      <h2 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-base text-slate-900 mb-3">II. Audit Persediaan &amp; Status Gudang Lumbung Desa</h2>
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
                <td class="px-4 py-2.5 font-['Red_Hat_Mono',monospace] font-semibold">{{ $g['kode_gudang'] }}</td>
                <td class="px-4 py-2.5 font-medium">{{ $g['nama_gudang'] }}</td>
                <td class="px-4 py-2.5 text-right font-['Red_Hat_Mono',monospace] tabular-nums">{{ number_format($g['stok_awal'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 text-right font-['Red_Hat_Mono',monospace] text-[#15803D] tabular-nums">+{{ number_format($g['total_masuk_periode'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 text-right font-['Red_Hat_Mono',monospace] text-[#B45309] tabular-nums">-{{ number_format($g['total_keluar_periode'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 text-right font-['Red_Hat_Mono',monospace] font-bold tabular-nums">{{ number_format($g['sisa_stok'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 text-right font-['Red_Hat_Mono',monospace] text-slate-500 tabular-nums">{{ number_format($g['batas_minimum'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 font-semibold {{ !empty($g['di_bawah_minimum']) ? 'text-red-700' : 'text-[#15803D]' }}">
                  {{ $g['status_stok'] }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    {{-- Tabel Rekap Distribusi Per Dusun --}}
    <section aria-label="Rekap Distribusi Beras Per Dusun">
      <h2 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-base text-slate-900 mb-3">III. Rekap Distribusi Beras Pangan Per Dusun</h2>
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
                <td class="px-4 py-2.5 text-right font-['Red_Hat_Mono',monospace] tabular-nums">{{ number_format($d['kk_count'], 0, ',', '.') }} KK</td>
                <td class="px-4 py-2.5 text-right font-['Red_Hat_Mono',monospace] font-semibold tabular-nums">{{ number_format($d['distributed_kg'], 0, ',', '.') }} Kg</td>
                <td class="px-4 py-2.5 font-semibold {{ $d['report_status'] === 'Terverifikasi' ? 'text-[#15803D]' : 'text-[#B45309]' }}">
                  {{ $d['report_status'] }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    {{-- Blok Tanda Tangan Pengesahan --}}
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
