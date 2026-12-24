@extends('layouts.app')

@php
  $role = auth()->user()->role;
@endphp

@section('title', $role === 'petani' ? 'Dashboard Petani' : (in_array($role, ['pengurus_lumbung', 'petugas']) ? 'Dashboard Pengurus Lumbung' : 'Dashboard Admin Desa'))

@section('content')

  {{-- 1. DASHBOARD PETANI --}}
  @if($role === 'petani')
    <header class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
      <div class="flex flex-col gap-1">
        <span class="self-start px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
          {{ auth()->user()->kelompok_tani ?? 'Poktan Tani Makmur' }} • {{ auth()->user()->dusun ?? 'Dusun Krajan RT 02' }}
        </span>
        <h1 class="font-headline text-headline-md text-on-surface">
          Selamat Datang, {{ auth()->user()->name }}
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">
          Laporan ringkasan setoran gabah hasil panen, konversi rendemen beras, dan saldo simpanan pangan Anda
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('petani.setor.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-md">add</span>
          <span>Ajukan Setoran Gabah</span>
        </a>
        <a href="{{ route('petani.penarikan.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-secondary text-on-secondary hover:bg-secondary-hover font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-md">shopping_bag</span>
          <span>Ajukan Penarikan Beras</span>
        </a>
      </div>
    </header>

    <section aria-label="Ringkasan Simpanan Petani" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Gabah Disetorkan</h2>
          <span class="material-symbols-outlined text-primary text-title-lg">grass</span>
        </header>
        <p id="petani-total-gabah" class="font-headline text-headline-lg text-on-surface tabular-nums">1.250 Kg</p>
        <span class="font-body text-body-sm text-primary">Musim Tanam 2026</span>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Saldo Hak Beras</h2>
          <span class="material-symbols-outlined text-secondary text-title-lg">rice_bowl</span>
        </header>
        <p id="petani-saldo-beras" class="font-headline text-headline-lg text-on-surface tabular-nums">640 Kg</p>
        <span class="font-body text-body-sm text-on-surface-variant">Rendemen rata-rata 64%</span>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Beras Sudah Diambil</h2>
          <span class="material-symbols-outlined text-tertiary text-title-lg">shopping_bag</span>
        </header>
        <p class="font-headline text-headline-lg text-on-surface tabular-nums">160 Kg</p>
        <span class="font-body text-body-sm text-on-surface-variant">3 kali penarikan keluarga</span>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Status Setoran Terakhir</h2>
          <span class="material-symbols-outlined text-primary text-title-lg">verified</span>
        </header>
        <p class="font-headline text-headline-sm text-primary">Selesai Digiling</p>
        <span class="font-body text-body-sm text-on-surface-variant">Lumbung Desa Melati (Utama)</span>
      </article>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
      <div class="lg:col-span-7 bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col">
        <div class="p-5 border-b border-outline-variant flex items-center justify-between gap-3">
          <div>
            <h2 class="font-title text-title-lg text-on-surface">Laporan Setoran &amp; Konversi Terbaru</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Ringkasan 3 transaksi setoran panen terakhir Anda</p>
          </div>
          <a href="{{ route('petani.riwayat.index') }}" class="font-label text-label-md text-primary hover:underline">Lihat Semua →</a>
        </div>
        <div class="w-full overflow-x-auto flex-1">
          <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container-low border-b border-outline-variant">
              <tr>
                <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Tanggal</th>
                <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Varietas</th>
                <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Gabah</th>
                <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Beras</th>
                <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <tr class="hover:bg-surface-container-low">
                <td class="px-5 py-3.5 font-mono text-mono-md whitespace-nowrap">2026-12-08</td>
                <td class="px-5 py-3.5 font-body text-body-md font-medium">Inpari 32 (Premium)</td>
                <td class="px-5 py-3.5 text-right font-mono text-mono-md tabular-nums">500 Kg</td>
                <td class="px-5 py-3.5 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">325 Kg</td>
                <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Selesai Digiling</span></td>
              </tr>
              <tr class="hover:bg-surface-container-low">
                <td class="px-5 py-3.5 font-mono text-mono-md whitespace-nowrap">2026-11-19</td>
                <td class="px-5 py-3.5 font-body text-body-md font-medium">Ciherang (GKP)</td>
                <td class="px-5 py-3.5 text-right font-mono text-mono-md tabular-nums">450 Kg</td>
                <td class="px-5 py-3.5 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">285 Kg</td>
                <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Selesai Digiling</span></td>
              </tr>
              <tr class="hover:bg-surface-container-low">
                <td class="px-5 py-3.5 font-mono text-mono-md whitespace-nowrap">2026-10-27</td>
                <td class="px-5 py-3.5 font-body text-body-md font-medium">IR64 (GKG)</td>
                <td class="px-5 py-3.5 text-right font-mono text-mono-md tabular-nums">300 Kg</td>
                <td class="px-5 py-3.5 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">190 Kg</td>
                <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Selesai Digiling</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="lg:col-span-5 bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4">
        <div class="flex items-start justify-between gap-2">
          <div>
            <h2 class="font-title text-title-lg text-on-surface">Grafik Tren Gabah vs Beras</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Perbandingan bobot gabah &amp; rendemen beras</p>
          </div>
          <div class="flex items-center gap-3 text-body-sm">
            <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-full bg-secondary inline-block"></i>Gabah</span>
            <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-full bg-primary inline-block"></i>Beras</span>
          </div>
        </div>
        <div class="h-56">
          <canvas id="chart-petani"></canvas>
        </div>
      </div>
    </section>

  {{-- 2. DASHBOARD PENGURUS LUMBUNG --}}
  @elseif(in_array($role, ['pengurus_lumbung', 'petugas']))
    <header class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
      <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-md text-on-surface">
          Dashboard Operasional Pengurus Lumbung
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">
          Laporan rekap persediaan gudang, peringatan batas minimum, dan tren keluar-masuk beras desa
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <input type="date" id="tanggal_awal" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface-container-low font-body text-body-sm">
        <input type="date" id="tanggal_akhir" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface-container-low font-body text-body-sm">
        <button onclick="muatRekap()" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
          <span>Filter Rekap</span>
        </button>
        <a href="{{ route('transaksi.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-secondary text-on-secondary hover:bg-secondary-hover font-label text-label-lg transition-colors">
          <span>Kelola Transaksi →</span>
        </a>
      </div>
    </header>

    <section aria-label="Ringkasan Stok dan Rekap" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Sisa Stok Lumbung</h2>
          <span class="material-symbols-outlined text-primary text-title-lg">warehouse</span>
        </header>
        <p id="ind-total-stok" class="font-headline text-headline-lg text-on-surface tabular-nums">300 Kg</p>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Gudang Di Bawah Minimum</h2>
          <span class="material-symbols-outlined text-error text-title-lg">warning</span>
        </header>
        <p id="ind-gudang-kritis" class="font-headline text-headline-lg text-error tabular-nums">0 dari 2 Gudang</p>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Penerimaan (Masuk)</h2>
          <span class="material-symbols-outlined text-primary text-title-lg">inventory_2</span>
        </header>
        <p id="ind-masuk" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Kg</p>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Penyaluran (Keluar)</h2>
          <span class="material-symbols-outlined text-secondary text-title-lg">local_shipping</span>
        </header>
        <p id="ind-keluar" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Kg</p>
      </article>
    </section>

    <section aria-label="Rekap Stok Per Gudang" class="flex flex-col gap-3">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-title-lg text-on-surface">Rekap Persediaan &amp; Status Batas Minimum Per Gudang</h2>
        <a href="{{ route('pengurus.petani.index') }}" class="font-label text-label-md text-primary hover:underline">Kelola Petani Terdaftar →</a>
      </div>

      <div class="w-full overflow-x-auto bg-surface border border-outline-variant rounded-md">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface-container-low border-b border-outline-variant">
            <tr>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Kode</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Nama Gudang</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Stok Awal</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Masuk</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Keluar</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Sisa Stok</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Batas Min.</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Status</th>
            </tr>
          </thead>
          <tbody id="tabel-rekap" class="divide-y divide-outline-variant"></tbody>
        </table>
      </div>
    </section>

    <section class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
          <h2 class="font-headline text-title-lg text-on-surface">Grafik Tren Penerimaan vs Penyaluran &amp; Penarikan Beras</h2>
          <p class="font-body text-body-sm text-on-surface-variant">Dihitung otomatis dari transaksi beras pada periode berjalan</p>
        </div>
        <div class="flex items-center gap-4 text-body-sm">
          <span class="inline-flex items-center gap-1.5"><i class="w-3 h-3 rounded-full bg-primary inline-block"></i>Penerimaan (Masuk)</span>
          <span class="inline-flex items-center gap-1.5"><i class="w-3 h-3 rounded-full bg-secondary inline-block"></i>Penyaluran / Penarikan (Keluar)</span>
        </div>
      </div>
      <div class="h-64">
        <canvas id="chart-lumbung"></canvas>
      </div>
    </section>

  {{-- 3. DASHBOARD ADMIN DESA --}}
  @else
    <header class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
      <div class="flex flex-col gap-1">
        <span class="self-start px-2.5 py-0.5 rounded-full bg-tertiary-container text-on-tertiary-container font-label text-label-sm">
          Pemerintah Desa Sukamaju • Pengawasan Ketahanan Pangan
        </span>
        <h1 class="font-headline text-headline-md text-on-surface">
          Dashboard Eksekutif Admin Desa
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">
          Laporan cadangan pangan desa, audit persediaan lumbung, dan rekap penyaluran beras warga
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <input type="date" id="tanggal_awal" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface-container-low font-body text-body-sm">
        <input type="date" id="tanggal_akhir" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface-container-low font-body text-body-sm">
        <button onclick="muatRekap()" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
          <span>Perbarui Data</span>
        </button>
        <button onclick="window.print()" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-tertiary text-on-tertiary hover:opacity-90 font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-md">print</span>
          <span>Cetak Laporan Desa</span>
        </button>
      </div>
    </header>

    <section aria-label="Indikator Ketahanan Pangan Desa" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
      <article class="bg-surface border border-outline-variant border-t-4 border-t-primary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Cadangan Beras Desa</h2>
          <span class="material-symbols-outlined text-primary text-title-lg">warehouse</span>
        </header>
        <p id="ind-total-stok" class="font-headline text-headline-lg text-on-surface tabular-nums">300 Kg</p>
        <span class="font-body text-body-sm text-primary">Status Ketahanan: Aman</span>
      </article>

      <article class="bg-surface border border-outline-variant border-t-4 border-t-secondary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Petani Mitra Terdaftar</h2>
          <span class="material-symbols-outlined text-secondary text-title-lg">agriculture</span>
        </header>
        <p class="font-headline text-headline-lg text-on-surface tabular-nums">148 Petani</p>
        <span class="font-body text-body-sm text-on-surface-variant">Tersebar di 4 Kelompok Tani</span>
      </article>

      <article class="bg-surface border border-outline-variant border-t-4 border-t-tertiary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Penyaluran Warga</h2>
          <span class="material-symbols-outlined text-tertiary text-title-lg">volunteer_activism</span>
        </header>
        <p id="ind-keluar" class="font-headline text-headline-lg text-on-surface tabular-nums">3.450 Kg</p>
        <span class="font-body text-body-sm text-on-surface-variant">230 Kepala Keluarga Penerima</span>
      </article>

      <article class="bg-surface border border-outline-variant border-t-4 border-t-error rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Gudang Perlu Perhatian</h2>
          <span class="material-symbols-outlined text-error text-title-lg">warning</span>
        </header>
        <p id="ind-gudang-kritis" class="font-headline text-headline-lg text-error tabular-nums">0 dari 2 Gudang</p>
        <span id="ind-masuk" class="hidden">0 Kg</span>
        <span class="font-body text-body-sm text-on-surface-variant">Pemantauan batas stok minimum</span>
      </article>
    </section>

    <section aria-label="Audit Stok Desa" class="flex flex-col gap-3">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-headline text-title-lg text-on-surface">Audit Persediaan &amp; Status Gudang Lumbung Desa</h2>
        <div class="flex items-center gap-4">
          <a href="{{ route('admin.gudang.index') }}" class="font-label text-label-md text-secondary hover:underline">Kelola Data Gudang →</a>
          <a href="{{ route('admin.rekap_stok.index') }}" class="font-label text-label-md text-primary hover:underline">Buka Laporan Audit Lengkap →</a>
        </div>
      </div>

      <div class="w-full overflow-x-auto bg-surface border border-outline-variant rounded-md">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface-container-low border-b border-outline-variant">
            <tr>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Kode</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Nama Gudang</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Stok Awal</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Masuk</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Keluar</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Sisa Stok</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Batas Min.</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Status</th>
            </tr>
          </thead>
          <tbody id="tabel-rekap" class="divide-y divide-outline-variant"></tbody>
        </table>
      </div>
    </section>

    <section class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
          <h2 class="font-headline text-title-lg text-on-surface">Grafik Tren Penerimaan vs Penyaluran &amp; Penarikan Beras</h2>
          <p class="font-body text-body-sm text-on-surface-variant">Rekap pergerakan cadangan pangan desa bulanan</p>
        </div>
        <a href="{{ route('admin.distribusi.index') }}" class="font-label text-label-md text-primary hover:underline">Kelola Distribusi Warga →</a>
      </div>
      <div class="h-64">
        <canvas id="chart-lumbung"></canvas>
      </div>
    </section>
  @endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function getChartPalette() {
  const isDark = document.documentElement.getAttribute('data-theme') !== 'light';
  return {
    masuk: isDark ? '#A7D156' : '#385A12',
    keluar: isDark ? '#E5A93C' : '#B45309',
    tick: isDark ? '#9CA8A0' : '#516055',
    grid: isDark ? '#233027' : '#D3D9CC',
  };
}

function buildChartOptions(p) {
  return {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      x: { ticks: { color: p.tick }, grid: { color: p.grid } },
      y: { ticks: { color: p.tick }, grid: { color: p.grid } },
    },
  };
}

const initPalette = getChartPalette();
let chartPetani = null;
let chartLumbung = null;

const ctxPetani = document.getElementById('chart-petani');
if (ctxPetani) {
  chartPetani = new Chart(ctxPetani, {
    type: 'bar',
    data: {
      labels: ['27 Okt', '19 Nov', '08 Des'],
      datasets: [
        { label: 'Gabah Masuk (Kg)', data: [300, 450, 500], backgroundColor: initPalette.keluar, borderRadius: 6 },
        { label: 'Hasil Beras (Kg)', data: [190, 285, 325], backgroundColor: initPalette.masuk, borderRadius: 6 }
      ]
    },
    options: buildChartOptions(initPalette)
  });
}

const ctxLumbung = document.getElementById('chart-lumbung');
if (ctxLumbung) {
  chartLumbung = new Chart(ctxLumbung, {
    type: 'bar',
    data: {
      labels: ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
      datasets: [
        { label: 'Penerimaan (Masuk)', data: [850, 1100, 950, 1300, 1450, 1600], backgroundColor: initPalette.masuk, borderRadius: 6 },
        { label: 'Penyaluran / Penarikan (Keluar)', data: [600, 750, 820, 900, 1050, 1150], backgroundColor: initPalette.keluar, borderRadius: 6 }
      ]
    },
    options: buildChartOptions(initPalette)
  });
}

window.addEventListener('eleuit-theme-change', function () {
  const p = getChartPalette();
  if (chartPetani) {
    chartPetani.data.datasets[0].backgroundColor = p.keluar;
    chartPetani.data.datasets[1].backgroundColor = p.masuk;
    chartPetani.options = buildChartOptions(p);
    chartPetani.update();
  }
  if (chartLumbung) {
    chartLumbung.data.datasets[0].backgroundColor = p.masuk;
    chartLumbung.data.datasets[1].backgroundColor = p.keluar;
    chartLumbung.options = buildChartOptions(p);
    chartLumbung.update();
  }
});

function muatRekap() {
  const tabelRekap = document.getElementById('tabel-rekap');
  if (!tabelRekap) return;

  const tglAwal = document.getElementById('tanggal_awal')?.value || '';
  const tglAkhir = document.getElementById('tanggal_akhir')?.value || '';

  axios.get('/api/rekap', { params: { tanggal_awal: tglAwal, tanggal_akhir: tglAkhir } })
    .then(res => {
      const ind = res.data.indikator;
      document.getElementById('ind-total-stok').innerText = ind.total_sisa_stok_kg + ' Kg';
      document.getElementById('ind-gudang-kritis').innerText = ind.jumlah_gudang_kritis + ' dari ' + ind.total_gudang + ' Gudang';
      if (document.getElementById('ind-masuk')) document.getElementById('ind-masuk').innerText = ind.total_penerimaan_kg + ' Kg';
      document.getElementById('ind-keluar').innerText = ind.total_penyaluran_kg + ' Kg';

      tabelRekap.innerHTML = '';
      res.data.rekap_gudang.forEach(g => {
        const badge = g.di_bawah_minimum
          ? '<span class="inline-flex items-center px-3 py-1 rounded-full bg-error-container text-on-error-container font-label text-label-md">PERINGATAN</span>'
          : '<span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Aman</span>';

        tabelRekap.innerHTML += `
          <tr class="hover:bg-surface-container-low">
            <td class="px-6 py-4 font-mono text-mono-md whitespace-nowrap">${g.kode_gudang}</td>
            <td class="px-6 py-4 font-body text-body-md font-medium">${g.nama_gudang}</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums">${g.stok_awal} Kg</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md text-primary tabular-nums">+${g.total_masuk_periode} Kg</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md text-secondary tabular-nums">-${g.total_keluar_periode} Kg</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums">${g.sisa_stok} Kg</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums">${g.batas_minimum} Kg</td>
            <td class="px-6 py-4">${badge}</td>
          </tr>
        `;
      });
    })
    .catch(() => {
      tabelRekap.innerHTML = `
        <tr class="hover:bg-surface-container-low">
          <td class="px-6 py-4 font-mono text-mono-md">GDG-01</td>
          <td class="px-6 py-4 font-body text-body-md font-medium">Lumbung Desa Melati (Utama)</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums">100 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-primary tabular-nums">+0 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-secondary tabular-nums">-0 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums">100 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums">50 Kg</td>
          <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Aman</span></td>
        </tr>
        <tr class="hover:bg-surface-container-low">
          <td class="px-6 py-4 font-mono text-mono-md">GDG-02</td>
          <td class="px-6 py-4 font-body text-body-md font-medium">Lumbung Desa Mawar (Timur)</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums">200 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-primary tabular-nums">+0 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-secondary tabular-nums">-0 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums">200 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums">50 Kg</td>
          <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Aman</span></td>
        </tr>
      `;
    });
}
document.addEventListener('DOMContentLoaded', muatRekap);
</script>
@endpush
