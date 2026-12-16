@extends('layouts.app')

@php
  $role = auth()->user()->role;
@endphp

@section('title', $role === 'petani' ? 'Dashboard Petani' : (in_array($role, ['pengurus_lumbung', 'petugas']) ? 'Dashboard Pengurus Lumbung' : 'Dashboard Admin Desa'))

@section('content')

  {{-- ===================================================================== --}}
  {{-- TAMPILAN 1: DASHBOARD PETANI                                          --}}
  {{-- ===================================================================== --}}
  @if($role === 'petani')
    <header class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
      <div class="flex flex-col gap-1">
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
            {{ auth()->user()->kelompok_tani ?? 'Poktan Tani Makmur' }} • {{ auth()->user()->dusun ?? 'Dusun Krajan' }}
          </span>
        </div>
        <h1 class="font-headline text-headline-md text-on-surface">
          Selamat Datang, {{ auth()->user()->name }}
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">
          Pantau riwayat setoran gabah hasil panen, konversi rendemen beras, dan saldo simpanan pangan Anda
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <a href="#form-setoran-petani" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
          <span>Ajukan Setoran Gabah</span>
        </a>
      </div>
    </header>

    <!-- KPI Cards Petani -->
    <section aria-label="Ringkasan Simpanan Petani" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Gabah Disetorkan</h2>
          <span class="material-symbols-outlined text-primary text-title-lg" aria-hidden="true">grass</span>
        </header>
        <p id="petani-total-gabah" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Kg</p>
        <span class="font-body text-body-sm text-primary">Musim Tanam 2026</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Saldo Hak Beras</h2>
          <span class="material-symbols-outlined text-secondary text-title-lg" aria-hidden="true">rice_bowl</span>
        </header>
        <p id="petani-saldo-beras" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Kg</p>
        <span id="petani-rendemen-text" class="font-body text-body-sm text-on-surface-variant">Rendemen rata-rata 64%</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Beras Sudah Diambil</h2>
          <span class="material-symbols-outlined text-tertiary text-title-lg" aria-hidden="true">shopping_bag</span>
        </header>
        <p id="petani-beras-diambil" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Kg</p>
        <span id="petani-penarikan-count" class="font-body text-body-sm text-on-surface-variant">0 kali penarikan keluarga</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Status Setoran Terakhir</h2>
          <span class="material-symbols-outlined text-primary text-title-lg" aria-hidden="true">verified</span>
        </header>
        <p id="petani-status-terakhir" class="font-headline text-headline-sm text-primary">-</p>
        <span id="petani-status-gudang" class="font-body text-body-sm text-on-surface-variant">Memuat data...</span>
      </article>
    </section>

    <!-- Form Setoran Panen & Riwayat Setoran Petani -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <div id="form-setoran-petani" class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
        <div class="flex items-center gap-2.5">
          <span class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT bg-primary-container text-primary">
            <span class="material-symbols-outlined text-title-md">inventory_2</span>
          </span>
          <h2 class="font-title text-title-lg text-on-surface">Ajukan Setoran Panen</h2>
        </div>

        <div id="alert-petani"></div>

        <form id="form-petani-setor" class="flex flex-col gap-3.5">
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface">Tanggal Panen / Setor</span>
            <input type="date" id="petani_tanggal" value="{{ date('Y-m-d') }}" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface">Varietas Padi</span>
            <select id="petani_varietas" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
              <option value="">Memuat varietas...</option>
            </select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface">Perkiraan Berat Gabah (Kg)</span>
            <input type="number" id="petani_berat" min="10" step="0.1" placeholder="Contoh: 250" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface">Catatan Lokasi Lahan</span>
            <input type="text" id="petani_catatan" placeholder="Blok Sawah Timur RT 02" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          </label>
          <button type="submit" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors duration-state-change">
            Kirim Jadwal Setoran
          </button>
        </form>
      </div>

      <div id="riwayat-petani" class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
        <div class="p-5 border-b border-outline-variant flex items-center justify-between gap-3">
          <h2 class="font-title text-title-lg text-on-surface">Riwayat Setoran Gabah &amp; Konversi Beras</h2>
          <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">Buku Digital Petani</span>
        </div>
        <div class="w-full overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container-low border-b border-outline-variant">
              <tr>
                <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md">Tanggal</th>
                <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md">Varietas Gabah</th>
                <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md text-right">Gabah Masuk</th>
                <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md text-right">Hasil Beras</th>
                <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md">Status</th>
              </tr>
            </thead>
            <tbody id="tabel-riwayat-petani" class="divide-y divide-outline-variant">
              <tr>
                <td colspan="5" class="px-5 py-6 text-center font-body text-body-md text-on-surface-variant">Memuat riwayat setoran...</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

  {{-- ===================================================================== --}}
  {{-- TAMPILAN 2: DASHBOARD PENGURUS LUMBUNG                                --}}
  {{-- ===================================================================== --}}
  @elseif(in_array($role, ['pengurus_lumbung', 'petugas']))
    <header class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
      <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-md text-on-surface">
          Dashboard Operasional Pengurus Lumbung
        </h1>
        <p class="font-body text-body-md text-on-surface-variant text-balance">
          Kelola penerimaan gabah petani, penggilingan, stok gudang, dan penyaluran beras desa
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <input type="date" id="tanggal_awal" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-body text-body-sm">
        <input type="date" id="tanggal_akhir" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-body text-body-sm">
        <button onclick="muatRekap()" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors duration-state-change">
          <span>Filter Rekap</span>
        </button>
        <a href="{{ route('transaksi.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-secondary text-on-secondary hover:bg-secondary-hover font-label text-label-lg transition-colors duration-state-change">
          <span>+ Transaksi Beras</span>
        </a>
      </div>
    </header>

    <section aria-label="Ringkasan Stok dan Rekap" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Sisa Stok Lumbung</h2>
          <span class="material-symbols-outlined text-primary text-title-lg" aria-hidden="true">warehouse</span>
        </header>
        <p id="ind-total-stok" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Kg</p>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Gudang Di Bawah Minimum</h2>
          <span class="material-symbols-outlined text-error text-title-lg" aria-hidden="true">warning</span>
        </header>
        <p id="ind-gudang-kritis" class="font-headline text-headline-lg text-error tabular-nums">0 Gudang</p>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Penerimaan (Masuk)</h2>
          <span class="material-symbols-outlined text-primary text-title-lg" aria-hidden="true">inventory_2</span>
        </header>
        <p id="ind-masuk" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Kg</p>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Penyaluran (Keluar)</h2>
          <span class="material-symbols-outlined text-secondary text-title-lg" aria-hidden="true">local_shipping</span>
        </header>
        <p id="ind-keluar" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Kg</p>
      </article>
    </section>

    <section aria-label="Rekap Stok Per Gudang" class="flex flex-col gap-3">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-title-lg text-on-surface">Rekap Persediaan &amp; Status Batas Minimum Per Gudang</h2>
      </div>

      <div class="w-full overflow-x-auto bg-surface border border-outline-variant rounded-md">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface-container-low border-b border-outline-variant">
            <tr>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Kode</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Nama Gudang</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Stok Awal</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Masuk</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Keluar</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Sisa Stok</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Batas Min.</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Status</th>
            </tr>
          </thead>
          <tbody id="tabel-rekap" class="divide-y divide-outline-variant"></tbody>
        </table>
      </div>
    </section>

  {{-- ===================================================================== --}}
  {{-- TAMPILAN 3: DASHBOARD ADMIN DESA                                      --}}
  {{-- ===================================================================== --}}
  @else
    <header class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
      <div class="flex flex-col gap-1">
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-tertiary-container text-on-tertiary-container font-label text-label-sm">
            Pemerintah Desa Sukamaju • Pengawasan Ketahanan Pangan
          </span>
        </div>
        <h1 class="font-headline text-headline-md text-on-surface">
          Dashboard Eksekutif Admin Desa
        </h1>
        <p class="font-body text-body-md text-on-surface-variant text-balance">
          Pemantauan cadangan pangan desa, audit persediaan lumbung, dan transparansi penyaluran beras warga
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <input type="date" id="tanggal_awal" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-body text-body-sm">
        <input type="date" id="tanggal_akhir" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-body text-body-sm">
        <button onclick="muatRekap()" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors duration-state-change">
          <span>Perbarui Data</span>
        </button>
        <button onclick="window.print()" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-tertiary text-on-tertiary hover:opacity-90 font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md">print</span>
          <span>Cetak Laporan Desa</span>
        </button>
      </div>
    </header>

    <!-- KPI Cards Admin Desa -->
    <section aria-label="Indikator Ketahanan Pangan Desa" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
      <article class="bg-surface text-on-surface border border-outline-variant border-t-4 border-t-primary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Cadangan Beras Desa</h2>
          <span class="material-symbols-outlined text-primary text-title-lg" aria-hidden="true">warehouse</span>
        </header>
        <p id="ind-total-stok" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Kg</p>
        <span id="ind-ketahanan-subtitle" class="font-body text-body-sm text-primary">Memuat status ketahanan...</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant border-t-4 border-t-secondary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Petani Mitra Terdaftar</h2>
          <span class="material-symbols-outlined text-secondary text-title-lg" aria-hidden="true">agriculture</span>
        </header>
        <p id="ind-petani-count" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Petani</p>
        <span id="ind-poktan-subtitle" class="font-body text-body-sm text-on-surface-variant">Memuat kelompok tani...</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant border-t-4 border-t-tertiary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Penyaluran Warga</h2>
          <span class="material-symbols-outlined text-tertiary text-title-lg" aria-hidden="true">volunteer_activism</span>
        </header>
        <p id="ind-penyaluran-warga" class="font-headline text-headline-lg text-on-surface tabular-nums">0 Kg</p>
        <span id="ind-kk-subtitle" class="font-body text-body-sm text-on-surface-variant">0 Kepala Keluarga Penerima</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant border-t-4 border-t-error rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Gudang Perlu Perhatian</h2>
          <span class="material-symbols-outlined text-error text-title-lg" aria-hidden="true">warning</span>
        </header>
        <p id="ind-gudang-kritis" class="font-headline text-headline-lg text-error tabular-nums">0 dari 0 Gudang</p>
        <span id="ind-masuk" class="hidden">0 Kg</span>
        <span id="ind-keluar" class="hidden">0 Kg</span>
        <span class="font-body text-body-sm text-on-surface-variant">Pemantauan batas stok minimum</span>
      </article>
    </section>

    <!-- Tabel Rekap Gudang (Admin Desa) -->
    <section id="rekap-ketahanan-desa" aria-label="Rekap Stok Per Gudang" class="flex flex-col gap-3">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-title-lg text-on-surface">Audit Persediaan &amp; Status Gudang Lumbung Desa</h2>
        <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Data Real-Time</span>
      </div>

      <div class="w-full overflow-x-auto bg-surface border border-outline-variant rounded-md">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface-container-low border-b border-outline-variant">
            <tr>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Kode</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Nama Gudang</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Stok Awal</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Masuk</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Keluar</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Sisa Stok</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Batas Min.</th>
              <th scope="col" class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Status</th>
            </tr>
          </thead>
          <tbody id="tabel-rekap" class="divide-y divide-outline-variant"></tbody>
        </table>
      </div>
    </section>

    <!-- Laporan Transparansi Distribusi Per Dusun -->
    <section id="distribusi-warga-desa" class="flex flex-col gap-3">
      <h2 class="font-headline text-title-lg text-on-surface">Rekap Distribusi Beras Pangan Per Dusun</h2>
      <div class="w-full overflow-x-auto bg-surface border border-outline-variant rounded-md">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface-container-low border-b border-outline-variant">
            <tr>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Wilayah Dusun</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Koordinator</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Jumlah KK</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Total Tersalur</th>
              <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Status Laporan</th>
            </tr>
          </thead>
          <tbody id="tabel-distribusi-dusun" class="divide-y divide-outline-variant">
            <tr>
              <td colspan="5" class="px-6 py-6 text-center font-body text-body-md text-on-surface-variant">Memuat data distribusi dusun...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  @endif

@endsection

@push('scripts')
<script>
function formatKg(val) {
  return Number(val || 0).toLocaleString('id-ID') + ' Kg';
}

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text ?? '';
  return div.innerHTML;
}

// =========================================================================
// 1. LOGIKA DASHBOARD PETANI MITRA (Single Source of Truth via /api/setoran-gabah)
// =========================================================================
const formPetani = document.getElementById('form-petani-setor');

function renderPetaniDashboard(payload) {
  const metrics = payload.farmer_metrics || {};
  const deposits = payload.data || [];
  const varieties = payload.varieties || [];

  document.getElementById('petani-total-gabah').innerText = formatKg(metrics.total_gabah_kg);
  document.getElementById('petani-saldo-beras').innerText = formatKg(metrics.rice_balance_kg);
  document.getElementById('petani-rendemen-text').innerText = `Rendemen rata-rata ${Number(metrics.average_yield_pct || 64).toLocaleString('id-ID')}%`;
  document.getElementById('petani-beras-diambil').innerText = formatKg(metrics.total_rice_withdrawn_kg);
  document.getElementById('petani-penarikan-count').innerText = `${metrics.withdrawal_count || 0} kali penarikan keluarga`;

  const statusEl = document.getElementById('petani-status-terakhir');
  statusEl.innerText = metrics.last_deposit_status || '-';
  statusEl.className = 'font-headline text-headline-sm ' + (
    metrics.last_deposit_code === 'pending'
      ? 'text-secondary'
      : metrics.last_deposit_code === 'rejected'
        ? 'text-error'
        : 'text-primary'
  );
  document.getElementById('petani-status-gudang').innerText = metrics.last_deposit_subtitle || '-';

  const selectVarietas = document.getElementById('petani_varietas');
  if (selectVarietas && varieties.length > 0) {
    const prevValue = selectVarietas.value;
    selectVarietas.innerHTML = '';
    varieties.forEach(v => {
      const opt = document.createElement('option');
      opt.value = v.id;
      opt.textContent = `${v.nama_jenis} (${v.kualitas})`;
      selectVarietas.appendChild(opt);
    });
    if (prevValue && Array.from(selectVarietas.options).some(o => o.value === prevValue)) {
      selectVarietas.value = prevValue;
    }
  }

  const tbody = document.getElementById('tabel-riwayat-petani');
  if (!tbody) return;
  tbody.innerHTML = '';

  if (deposits.length === 0) {
    tbody.innerHTML = '<tr><td colspan="5" class="px-5 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada riwayat setoran gabah.</td></tr>';
    return;
  }

  deposits.forEach(d => {
    const gabahKg = d.status === 'Selesai Digiling' && d.actual_gabah_kg !== null ? d.actual_gabah_kg : d.estimated_gabah_kg;
    const hasilBerasHtml = d.status === 'Selesai Digiling' && d.rice_yield_kg !== null
      ? formatKg(d.rice_yield_kg)
      : '<span class="text-on-surface-variant">-</span>';

    let badgeHtml = '<span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Selesai Digiling</span>';
    if (d.status === 'Menunggu Verifikasi') {
      badgeHtml = '<span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">Menunggu Verifikasi</span>';
    } else if (d.status === 'Ditolak') {
      badgeHtml = '<span class="inline-flex items-center px-3 py-1 rounded-full bg-error-container text-on-error-container font-label text-label-md">Ditolak</span>';
    }

    const rowBg = d.status === 'Menunggu Verifikasi' ? 'bg-secondary-container/20 hover:bg-surface-container-low' : 'hover:bg-surface-container-low';

    tbody.innerHTML += `
      <tr class="${rowBg}">
        <td class="px-5 py-4 font-mono text-mono-md text-on-surface whitespace-nowrap">${escapeHtml(d.deposit_date)}</td>
        <td class="px-5 py-4 font-body text-body-md text-on-surface font-medium">${escapeHtml(d.jenis_beras?.nama_jenis || '-')}</td>
        <td class="px-5 py-4 text-right font-mono text-mono-md text-on-surface tabular-nums">${formatKg(gabahKg)}</td>
        <td class="px-5 py-4 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">${hasilBerasHtml}</td>
        <td class="px-5 py-4">${badgeHtml}</td>
      </tr>
    `;
  });
}

function muatDashboardPetani() {
  if (!formPetani) return;
  axios.get('/api/setoran-gabah').then(res => {
    renderPetaniDashboard(res.data);
  });
}

if (formPetani) {
  formPetani.addEventListener('submit', function(e) {
    e.preventDefault();
    const payload = {
      deposit_date: document.getElementById('petani_tanggal').value,
      jenis_beras_id: document.getElementById('petani_varietas').value,
      estimated_gabah_kg: document.getElementById('petani_berat').value,
      land_location_note: document.getElementById('petani_catatan').value,
    };

    axios.post('/api/setoran-gabah', payload)
      .then(res => {
        document.getElementById('alert-petani').innerHTML = `
          <div class="p-3 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-sm">
            ${escapeHtml(res.data.message)}
          </div>
        `;
        formPetani.reset();
        document.getElementById('petani_tanggal').value = new Date().toISOString().split('T')[0];
        muatDashboardPetani();
        if (window.eleuitNotifySync) {
          window.eleuitNotifySync('deposits');
        }
      })
      .catch(err => {
        const msg = err.response?.data?.message || 'Gagal mengajukan jadwal setoran.';
        document.getElementById('alert-petani').innerHTML = `
          <div class="p-3 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-sm">
            ${escapeHtml(msg)}
          </div>
        `;
      });
  });

  document.addEventListener('DOMContentLoaded', muatDashboardPetani);
  if (window.eleuitRegisterRefresh) {
    window.eleuitRegisterRefresh(muatDashboardPetani);
  }
}

// =========================================================================
// 2. LOGIKA REKAP TERPADU (Pengurus Lumbung & Admin Desa - 100% Identik)
// =========================================================================
function muatRekap() {
  const tabelRekap = document.getElementById('tabel-rekap');
  if (!tabelRekap) return;

  const tglAwal = document.getElementById('tanggal_awal')?.value || '';
  const tglAkhir = document.getElementById('tanggal_akhir')?.value || '';

  axios.get('/api/rekap', { params: { tanggal_awal: tglAwal, tanggal_akhir: tglAkhir } })
    .then(res => {
      const ind = res.data.indikator;

      const elTotalStok = document.getElementById('ind-total-stok');
      if (elTotalStok) elTotalStok.innerText = formatKg(ind.total_sisa_stok_kg);

      const elGudangKritis = document.getElementById('ind-gudang-kritis');
      if (elGudangKritis) elGudangKritis.innerText = `${ind.jumlah_gudang_kritis} dari ${ind.total_gudang} Gudang`;

      const elMasuk = document.getElementById('ind-masuk');
      if (elMasuk) elMasuk.innerText = formatKg(ind.total_penerimaan_kg);

      const elKeluar = document.getElementById('ind-keluar');
      if (elKeluar) elKeluar.innerText = formatKg(ind.total_penyaluran_kg);

      const elKetahanan = document.getElementById('ind-ketahanan-subtitle');
      if (elKetahanan) {
        elKetahanan.innerText = `Status Ketahanan: ${ind.ketahanan_status} (${Number(ind.ketahanan_bulan || 0).toLocaleString('id-ID')} Bulan)`;
      }

      const elPetaniCount = document.getElementById('ind-petani-count');
      if (elPetaniCount) elPetaniCount.innerText = `${Number(ind.registered_farmers_count || 0).toLocaleString('id-ID')} Petani`;

      const elPoktan = document.getElementById('ind-poktan-subtitle');
      if (elPoktan) elPoktan.innerText = `Tersebar di ${ind.poktan_count || 0} Kelompok Tani`;

      const elPenyaluranWarga = document.getElementById('ind-penyaluran-warga');
      if (elPenyaluranWarga) elPenyaluranWarga.innerText = formatKg(ind.total_penyaluran_warga_kg);

      const elKk = document.getElementById('ind-kk-subtitle');
      if (elKk) elKk.innerText = `${Number(ind.total_kk_penerima || 0).toLocaleString('id-ID')} Kepala Keluarga Penerima`;

      tabelRekap.innerHTML = '';
      if (res.data.rekap_gudang.length === 0) {
        tabelRekap.innerHTML = '<tr><td colspan="8" class="px-6 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada data gudang.</td></tr>';
      } else {
        res.data.rekap_gudang.forEach(g => {
          const badge = g.di_bawah_minimum
            ? '<span class="inline-flex items-center px-3 py-1 rounded-full bg-error-container text-on-error-container font-label text-label-md">Perlu Perhatian (&lt; Min)</span>'
            : '<span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Aman</span>';
          const rowClass = g.di_bawah_minimum ? 'bg-error-container/30' : 'hover:bg-surface-container-low';

          tabelRekap.innerHTML += `
            <tr class="${rowClass} transition-colors duration-state-change">
              <td class="px-6 py-4 font-mono text-mono-md text-on-surface whitespace-nowrap">${escapeHtml(g.kode_gudang)}</td>
              <td class="px-6 py-4 font-body text-body-md text-on-surface font-medium">${escapeHtml(g.nama_gudang)}</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface tabular-nums whitespace-nowrap">${formatKg(g.stok_awal)}</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md text-primary tabular-nums whitespace-nowrap">+${formatKg(g.total_masuk_periode)}</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md text-secondary tabular-nums whitespace-nowrap">-${formatKg(g.total_keluar_periode)}</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface font-bold tabular-nums whitespace-nowrap">${formatKg(g.sisa_stok)}</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums whitespace-nowrap">${formatKg(g.batas_minimum)}</td>
              <td class="px-6 py-4 whitespace-nowrap">${badge}</td>
            </tr>
          `;
        });
      }

      const tabelDusun = document.getElementById('tabel-distribusi-dusun');
      if (tabelDusun) {
        const dusuns = res.data.dusun_distributions || [];
        tabelDusun.innerHTML = '';
        if (dusuns.length === 0) {
          tabelDusun.innerHTML = '<tr><td colspan="5" class="px-6 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada data distribusi dusun.</td></tr>';
        } else {
          dusuns.forEach(d => {
            const nextStatus = d.report_status === 'Terverifikasi' ? 'Proses Penyaluran' : 'Terverifikasi';
            const badgeClass = d.report_status === 'Terverifikasi'
              ? 'bg-primary-container text-on-primary-container'
              : 'bg-secondary-container text-on-secondary-container';

            tabelDusun.innerHTML += `
              <tr class="hover:bg-surface-container-low">
                <td class="px-6 py-4 font-body text-body-md text-on-surface font-medium">${escapeHtml(d.dusun_name)}</td>
                <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">${escapeHtml(d.coordinator_name)}</td>
                <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums">${Number(d.kk_count).toLocaleString('id-ID')} KK</td>
                <td class="px-6 py-4 text-right font-mono text-mono-md font-semibold tabular-nums">${formatKg(d.distributed_kg)}</td>
                <td class="px-6 py-4">
                  <button type="button" onclick="ubahStatusDusun(${d.id}, '${nextStatus}')" title="Klik untuk ubah status verifikasi"
                    class="inline-flex items-center px-3 py-1 rounded-full ${badgeClass} font-label text-label-md transition-opacity hover:opacity-80">
                    ${escapeHtml(d.report_status)}
                  </button>
                </td>
              </tr>
            `;
          });
        }
      }
    });
}

function ubahStatusDusun(id, reportStatus) {
  axios.put(`/api/dusun/${id}/status`, { report_status: reportStatus }).then(() => {
    muatRekap();
    if (window.eleuitNotifySync) {
      window.eleuitNotifySync('dusun');
    }
  });
}

if (document.getElementById('tabel-rekap')) {
  document.addEventListener('DOMContentLoaded', muatRekap);
  if (window.eleuitRegisterRefresh) {
    window.eleuitRegisterRefresh(muatRekap);
  }
}
</script>
@endpush
