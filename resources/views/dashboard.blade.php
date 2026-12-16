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
        <p id="petani-total-gabah" class="font-headline text-headline-lg text-on-surface tabular-nums">1.250 Kg</p>
        <span class="font-body text-body-sm text-primary">Musim Tanam 2026</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Saldo Hak Beras</h2>
          <span class="material-symbols-outlined text-secondary text-title-lg" aria-hidden="true">rice_bowl</span>
        </header>
        <p id="petani-saldo-beras" class="font-headline text-headline-lg text-on-surface tabular-nums">640 Kg</p>
        <span class="font-body text-body-sm text-on-surface-variant">Rendemen rata-rata 64%</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Beras Sudah Diambil</h2>
          <span class="material-symbols-outlined text-tertiary text-title-lg" aria-hidden="true">shopping_bag</span>
        </header>
        <p class="font-headline text-headline-lg text-on-surface tabular-nums">160 Kg</p>
        <span class="font-body text-body-sm text-on-surface-variant">3 kali penarikan keluarga</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Status Setoran Terakhir</h2>
          <span class="material-symbols-outlined text-primary text-title-lg" aria-hidden="true">verified</span>
        </header>
        <p class="font-headline text-headline-sm text-primary">Terverifikasi</p>
        <span class="font-body text-body-sm text-on-surface-variant">Gudang Utama Lumbung</span>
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
              <option value="Ciherang (GKP)">Ciherang — Gabah Kering Panen</option>
              <option value="IR64 (GKG)">IR64 — Gabah Kering Giling</option>
              <option value="Inpari 32 (Premium)">Inpari 32 — Premium</option>
            </select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface">Perkiraan Berat Gabah (Kg)</span>
            <input type="number" id="petani_berat" min="10" step="1" placeholder="Contoh: 250" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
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
              <tr class="hover:bg-surface-container-low">
                <td class="px-5 py-4 font-mono text-mono-md text-on-surface whitespace-nowrap">2026-12-08</td>
                <td class="px-5 py-4 font-body text-body-md text-on-surface font-medium">Inpari 32 (Premium)</td>
                <td class="px-5 py-4 text-right font-mono text-mono-md text-on-surface tabular-nums">500 Kg</td>
                <td class="px-5 py-4 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">325 Kg</td>
                <td class="px-5 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Selesai Digiling</span></td>
              </tr>
              <tr class="hover:bg-surface-container-low">
                <td class="px-5 py-4 font-mono text-mono-md text-on-surface whitespace-nowrap">2026-11-19</td>
                <td class="px-5 py-4 font-body text-body-md text-on-surface font-medium">Ciherang (GKP)</td>
                <td class="px-5 py-4 text-right font-mono text-mono-md text-on-surface tabular-nums">450 Kg</td>
                <td class="px-5 py-4 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">285 Kg</td>
                <td class="px-5 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Selesai Digiling</span></td>
              </tr>
              <tr class="hover:bg-surface-container-low">
                <td class="px-5 py-4 font-mono text-mono-md text-on-surface whitespace-nowrap">2026-10-27</td>
                <td class="px-5 py-4 font-body text-body-md text-on-surface font-medium">IR64 (GKG)</td>
                <td class="px-5 py-4 text-right font-mono text-mono-md text-on-surface tabular-nums">300 Kg</td>
                <td class="px-5 py-4 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">190 Kg</td>
                <td class="px-5 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Selesai Digiling</span></td>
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
        <p id="ind-total-stok" class="font-headline text-headline-lg text-on-surface tabular-nums">8.200 Kg</p>
        <span class="font-body text-body-sm text-primary">Status Ketahanan: Aman (4,5 Bulan)</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant border-t-4 border-t-secondary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Petani Mitra Terdaftar</h2>
          <span class="material-symbols-outlined text-secondary text-title-lg" aria-hidden="true">agriculture</span>
        </header>
        <p class="font-headline text-headline-lg text-on-surface tabular-nums">148 Petani</p>
        <span class="font-body text-body-sm text-on-surface-variant">Tersebar di 4 Kelompok Tani</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant border-t-4 border-t-tertiary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Total Penyaluran Warga</h2>
          <span class="material-symbols-outlined text-tertiary text-title-lg" aria-hidden="true">volunteer_activism</span>
        </header>
        <p id="ind-keluar" class="font-headline text-headline-lg text-on-surface tabular-nums">3.450 Kg</p>
        <span class="font-body text-body-sm text-on-surface-variant">230 Kepala Keluarga Penerima</span>
      </article>

      <article class="bg-surface text-on-surface border border-outline-variant border-t-4 border-t-error rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Gudang Perlu Perhatian</h2>
          <span class="material-symbols-outlined text-error text-title-lg" aria-hidden="true">warning</span>
        </header>
        <p id="ind-gudang-kritis" class="font-headline text-headline-lg text-error tabular-nums">0 Gudang</p>
        <span id="ind-masuk" class="hidden">0 Kg</span>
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
          <tbody class="divide-y divide-outline-variant">
            <tr class="hover:bg-surface-container-low">
              <td class="px-6 py-4 font-body text-body-md text-on-surface font-medium">Dusun Krajan</td>
              <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">Kadus Hendra Wijaya</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums">75 KK</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md font-semibold tabular-nums">1.125 Kg</td>
              <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Terverifikasi</span></td>
            </tr>
            <tr class="hover:bg-surface-container-low">
              <td class="px-6 py-4 font-body text-body-md text-on-surface font-medium">Dusun Sawah Indah</td>
              <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">Kadus Slamet Riyadi</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums">85 KK</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md font-semibold tabular-nums">1.275 Kg</td>
              <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Terverifikasi</span></td>
            </tr>
            <tr class="hover:bg-surface-container-low">
              <td class="px-6 py-4 font-body text-body-md text-on-surface font-medium">Dusun Mekar Sari</td>
              <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">Kadus Wahyu Pratama</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums">70 KK</td>
              <td class="px-6 py-4 text-right font-mono text-mono-md font-semibold tabular-nums">1.050 Kg</td>
              <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">Proses Penyaluran</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  @endif

@endsection

@push('scripts')
<script>
// Logika Interaktif Form Setoran Petani
const formPetani = document.getElementById('form-petani-setor');
if (formPetani) {
  let totalGabah = 1250;
  let saldoBeras = 640;

  formPetani.addEventListener('submit', function(e) {
    e.preventDefault();
    const tgl = document.getElementById('petani_tanggal').value;
    const varietas = document.getElementById('petani_varietas').value;
    const berat = parseFloat(document.getElementById('petani_berat').value) || 0;
    const estimasiBeras = Math.round(berat * 0.64);

    totalGabah += berat;
    saldoBeras += estimasiBeras;

    document.getElementById('petani-total-gabah').innerText = totalGabah.toLocaleString('id-ID') + ' Kg';
    document.getElementById('petani-saldo-beras').innerText = saldoBeras.toLocaleString('id-ID') + ' Kg';

    const tbody = document.getElementById('tabel-riwayat-petani');
    const row = `
      <tr class="bg-primary-container/25 hover:bg-surface-container-low">
        <td class="px-5 py-4 font-mono text-mono-md text-on-surface whitespace-nowrap">${tgl}</td>
        <td class="px-5 py-4 font-body text-body-md text-on-surface font-medium">${varietas}</td>
        <td class="px-5 py-4 text-right font-mono text-mono-md text-on-surface tabular-nums">${berat} Kg</td>
        <td class="px-5 py-4 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">~${estimasiBeras} Kg</td>
        <td class="px-5 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">Menunggu Timbang</span></td>
      </tr>
    `;
    tbody.insertAdjacentHTML('afterbegin', row);

    document.getElementById('alert-petani').innerHTML = `
      <div class="p-3 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-sm">
        Jadwal setoran ${berat} Kg (${varietas}) berhasil dicatat. Silakan bawa gabah ke Gudang Lumbung.
      </div>
    `;
    formPetani.reset();
    document.getElementById('petani_tanggal').value = new Date().toISOString().split('T')[0];
  });
}

// Logika Rekap Gudang (Untuk Pengurus Lumbung & Admin Desa)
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
      document.getElementById('ind-masuk').innerText = ind.total_penerimaan_kg + ' Kg';
      document.getElementById('ind-keluar').innerText = ind.total_penyaluran_kg + ' Kg';

      tabelRekap.innerHTML = '';
      res.data.rekap_gudang.forEach(g => {
        const badge = g.di_bawah_minimum
          ? '<span class="inline-flex items-center px-3 py-1 rounded-full bg-error-container text-on-error-container font-label text-label-md">PERINGATAN (&lt; Min)</span>'
          : '<span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Aman</span>';
        const rowClass = g.di_bawah_minimum ? 'bg-error-container/30' : 'hover:bg-surface-container-low';

        tabelRekap.innerHTML += `
          <tr class="${rowClass} transition-colors duration-state-change">
            <td class="px-6 py-4 font-mono text-mono-md text-on-surface whitespace-nowrap">${g.kode_gudang}</td>
            <td class="px-6 py-4 font-body text-body-md text-on-surface font-medium">${g.nama_gudang}</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface tabular-nums whitespace-nowrap">${g.stok_awal} Kg</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md text-primary tabular-nums whitespace-nowrap">+${g.total_masuk_periode} Kg</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md text-secondary tabular-nums whitespace-nowrap">-${g.total_keluar_periode} Kg</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface font-bold tabular-nums whitespace-nowrap">${g.sisa_stok} Kg</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums whitespace-nowrap">${g.batas_minimum} Kg</td>
            <td class="px-6 py-4 whitespace-nowrap">${badge}</td>
          </tr>
        `;
      });
    })
    .catch(() => {
      // Data bawaan jika API belum terisi
      tabelRekap.innerHTML = `
        <tr class="hover:bg-surface-container-low">
          <td class="px-6 py-4 font-mono text-mono-md text-on-surface">GDG-01</td>
          <td class="px-6 py-4 font-body text-body-md text-on-surface font-medium">Gudang Utama Balai Desa</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums">5.000 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-primary tabular-nums">+1.450 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-secondary tabular-nums">-1.200 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums">5.250 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums">1.000 Kg</td>
          <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Aman</span></td>
        </tr>
        <tr class="hover:bg-surface-container-low">
          <td class="px-6 py-4 font-mono text-mono-md text-on-surface">GDG-02</td>
          <td class="px-6 py-4 font-body text-body-md text-on-surface font-medium">Gudang Cadangan Dusun Selatan</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums">3.200 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-primary tabular-nums">+600 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-secondary tabular-nums">-850 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums">2.950 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums">800 Kg</td>
          <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Aman</span></td>
        </tr>
      `;
    });
}

document.addEventListener('DOMContentLoaded', muatRekap);
</script>
@endpush
