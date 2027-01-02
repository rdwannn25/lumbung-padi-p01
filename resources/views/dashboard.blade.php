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

        <h1 class="font-headline text-headline-md text-on-surface">
          Selamat datang, {{ auth()->user()->name }}
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">
          Periksa saldo dan status setoran terakhir Anda.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('petani.setor.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
          <svg aria-hidden="true" class="local-icon" viewBox="0 0 24 24"><path d="M12 4v16M4 12h16"/></svg>
          <span>Setor gabah</span>
        </a>
        <a href="{{ route('petani.penarikan.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-secondary text-on-secondary hover:bg-secondary-hover font-label text-label-lg transition-colors">
          <svg aria-hidden="true" class="local-icon" viewBox="0 0 24 24"><path d="M4 8h16l1 13H3ZM8 9V6a4 4 0 0 1 8 0v3"/></svg>
          <span>Ambil beras</span>
        </a>
      </div>
    </header>
    <div id="status-data" role="status" class="text-on-surface-variant">Memuat data...</div>

    <section aria-label="Ringkasan Simpanan Petani" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Gabah disetor</h2>

        </header>
        <p id="petani-total-gabah" class="font-headline text-headline-lg text-on-surface tabular-nums">&mdash;</p>
        <span class="font-body text-body-sm text-on-surface-variant">Gabah yang sudah digiling</span>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Saldo beras</h2>

        </header>
        <p id="petani-saldo-beras" class="font-headline text-headline-lg text-on-surface tabular-nums">&mdash;</p>
        <span id="yield" class="font-body text-body-sm text-on-surface-variant">&mdash;</span>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Beras diambil</h2>
        </header>
        <p id="taken" class="font-headline text-headline-lg text-on-surface tabular-nums">&mdash;</p>
        <span id="times" class="font-body text-body-sm text-on-surface-variant">&mdash;</span>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Setoran terakhir</h2>

        </header>
        <p id="last" class="font-headline text-headline-sm text-primary">&mdash;</p>
        <span id="warehouse" class="font-body text-body-sm text-on-surface-variant">&mdash;</span>
      </article>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
      <div class="lg:col-span-7 bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col">
        <div class="p-5 border-b border-outline-variant flex items-center justify-between gap-3">
          <div>
            <h2 class="font-title text-title-lg text-on-surface">Setoran terbaru</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Berat gabah sebelum ditimbang masih berupa perkiraan.</p>
          </div>
          <a href="{{ route('petani.riwayat.index') }}" class="font-label text-label-md text-primary hover:underline">Lihat Semua →</a>
        </div>
        <div class="w-full overflow-x-auto flex-1">
          <table class="w-full text-left border-collapse compact-data">
            <thead class="bg-surface-container-low border-b border-outline-variant">
              <tr>
                <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Tanggal</th>
                <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Varietas</th>
                <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Gabah</th>
                <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Beras</th>
                <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Status</th>
              </tr>
            </thead>
            <tbody id="deposits"></tbody>
          </table>
        </div>
      </div>

      <div class="lg:col-span-5 bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4">
        <div class="flex items-start justify-between gap-2">
          <div>
            <h2 class="font-title text-title-lg text-on-surface">Hasil penggilingan</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Enam hasil giling terakhir dalam kg</p>
          </div>
          <div class="flex items-center gap-3 text-body-sm">
            <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-full bg-secondary inline-block"></i>Gabah</span>
            <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-full bg-primary inline-block"></i>Beras</span>
          </div>
        </div>
        <div class="plot" id="chart-petani"></div>
      </div>
    </section>

  {{-- 2. DASHBOARD PENGURUS LUMBUNG --}}
  @elseif(in_array($role, ['pengurus_lumbung', 'petugas']))
    <header class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
      <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-md text-on-surface">
          {{ request()->attributes->get('lumbung')->nama_gudang }}
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">
          Periksa stok gudang dan transaksi selama periode yang dipilih.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <input type="date" id="tanggal_awal" aria-label="Dari tanggal" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface-container-low font-body text-body-sm">
        <input type="date" id="tanggal_akhir" aria-label="Sampai tanggal" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface-container-low font-body text-body-sm">
        <button onclick="muatRekap()" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
          <span>Filter Rekap</span>
        </button>
        <a href="{{ route('transaksi.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-secondary text-on-secondary hover:bg-secondary-hover font-label text-label-lg transition-colors">
          <span>Kelola Transaksi →</span>
        </a>
      </div>
    </header>
    <div id="status-data" role="status" class="text-on-surface-variant">Memuat data...</div>

    <section aria-label="Ringkasan Stok dan Rekap" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Sisa stok</h2>

        </header>
        <p id="ind-total-stok" class="font-headline text-headline-lg text-on-surface tabular-nums">&mdash;</p>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Di bawah batas stok</h2>

        </header>
        <p id="ind-gudang-kritis" class="font-headline text-headline-lg text-error tabular-nums">&mdash;</p>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Beras masuk</h2>

        </header>
        <p id="ind-masuk" class="font-headline text-headline-lg text-on-surface tabular-nums">&mdash;</p>
      </article>

      <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Beras keluar</h2>

        </header>
        <p id="ind-keluar" class="font-headline text-headline-lg text-on-surface tabular-nums">&mdash;</p>
      </article>
    </section>

    <section aria-label="Rekap Stok Per Gudang" class="flex flex-col gap-3">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-title-lg text-on-surface">Stok lumbung saya</h2>
        <a href="{{ route('pengurus.petani.index') }}" class="font-label text-label-md text-primary hover:underline">Lihat petani lumbung →</a>
      </div>

      <div class="w-full overflow-x-auto bg-surface border border-outline-variant rounded-md">
        <table class="w-full text-left border-collapse compact-data">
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
          <h2 class="font-headline text-title-lg text-on-surface">Beras masuk dan keluar</h2>
          <p class="font-body text-body-sm text-on-surface-variant">Total per bulan dalam kg untuk periode yang dipilih.</p>
        </div>
        <div class="flex items-center gap-4 text-body-sm">
          <span class="inline-flex items-center gap-1.5"><i class="w-3 h-3 rounded-full bg-primary inline-block"></i>Masuk</span>
          <span class="inline-flex items-center gap-1.5"><i class="w-3 h-3 rounded-full bg-secondary inline-block"></i>Keluar</span>
        </div>
      </div>
      <div class="plot" id="chart-lumbung"></div>
    </section>

  {{-- 3. DASHBOARD ADMIN DESA --}}
  @else
    <header class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
      <div class="flex flex-col gap-1">

        <h1 class="font-headline text-headline-md text-on-surface">
          Cadangan pangan desa
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">
          Periksa stok dan penyaluran beras kepada warga.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <input type="date" id="tanggal_awal" aria-label="Dari tanggal" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface-container-low font-body text-body-sm">
        <input type="date" id="tanggal_akhir" aria-label="Sampai tanggal" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface-container-low font-body text-body-sm">
        <button onclick="muatRekap()" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
          <span>Perbarui Data</span>
        </button>
        <button onclick="window.print()" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-tertiary text-on-tertiary hover:opacity-90 font-label text-label-lg transition-colors">
          <svg aria-hidden="true" class="local-icon" viewBox="0 0 24 24"><path d="M6 8V3h12v5M6 17H2V8h20v9h-4M6 13h12v8H6Z"/></svg>
          <span>Cetak Laporan Desa</span>
        </button>
      </div>
    </header>
    <div id="status-data" role="status" class="text-on-surface-variant">Memuat data...</div>

    <section aria-label="Indikator Ketahanan Pangan Desa" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
      <article class="bg-surface border border-outline-variant border-t-4 border-t-primary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Cadangan beras</h2>

        </header>
        <p id="ind-total-stok" class="font-headline text-headline-lg text-on-surface tabular-nums">&mdash;</p>
        <span id="food" class="font-body text-body-sm text-primary">&mdash;</span>
      </article>

      <article class="bg-surface border border-outline-variant border-t-4 border-t-secondary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Petani terdaftar</h2>

        </header>
        <p id="members" class="font-headline text-headline-lg text-on-surface tabular-nums">&mdash;</p>
        <span id="groups" class="font-body text-body-sm text-on-surface-variant">&mdash;</span>
      </article>

      <article class="bg-surface border border-outline-variant border-t-4 border-t-tertiary rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Beras untuk warga</h2>

        </header>
        <p id="ind-keluar" class="font-headline text-headline-lg text-on-surface tabular-nums">&mdash;</p>
        <span id="families" class="font-body text-body-sm text-on-surface-variant">&mdash;</span>
      </article>

      <article class="bg-surface border border-outline-variant border-t-4 border-t-error rounded-md p-5 flex flex-col justify-between gap-3 h-full">
        <header class="flex items-center justify-between gap-2">
          <h2 class="font-body text-body-md text-on-surface-variant">Stok di bawah batas</h2>

        </header>
        <p id="ind-gudang-kritis" class="font-headline text-headline-lg text-error tabular-nums">&mdash;</p>

        <span class="font-body text-body-sm text-on-surface-variant">Jumlah gudang</span>
      </article>
    </section>

    <section aria-label="Audit Stok Desa" class="flex flex-col gap-3">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-headline text-title-lg text-on-surface">Stok per gudang</h2>
        <div class="flex items-center gap-4">
          <a href="{{ route('admin.gudang.index') }}" class="font-label text-label-md text-secondary hover:underline">Kelola Data Gudang →</a>
          <a href="{{ route('admin.rekap_stok.index') }}" class="font-label text-label-md text-primary hover:underline">Buka Laporan Audit Lengkap →</a>
        </div>
      </div>

      <div class="w-full overflow-x-auto bg-surface border border-outline-variant rounded-md">
        <table class="w-full text-left border-collapse compact-data">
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
          <h2 class="font-headline text-title-lg text-on-surface">Beras masuk dan keluar</h2>
          <p class="font-body text-body-sm text-on-surface-variant">Total beras masuk dan keluar per bulan dalam kg.</p>
        </div>
        <a href="{{ route('admin.distribusi.index') }}" class="font-label text-label-md text-primary hover:underline">Kelola Distribusi Warga →</a>
      </div>
      <div class="plot" id="chart-lumbung"></div>
    </section>
  @endif

@endsection


@push('scripts')

<script src="{{ asset('js/dashboard.js') }}"></script>
@endpush
