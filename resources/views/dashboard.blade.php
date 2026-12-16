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
        <button type="button" onclick="bukaModalPenarikan()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-secondary text-on-secondary hover:bg-secondary-hover font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">shopping_bag</span>
          <span>Ajukan Penarikan Beras</span>
        </button>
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

      <div id="riwayat-petani" class="lg:col-span-8 flex flex-col gap-6">
        <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
          <div class="p-5 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="font-title text-title-lg text-on-surface">Riwayat Setoran Gabah &amp; Konversi Beras</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Klik baris atau tombol Struk untuk melihat rincian digital setoran</p>
            </div>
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
                  <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md text-right">Detail</th>
                </tr>
              </thead>
              <tbody id="tabel-riwayat-petani" class="divide-y divide-outline-variant">
                <tr>
                  <td colspan="6" class="px-5 py-6 text-center font-body text-body-md text-on-surface-variant">Memuat riwayat setoran...</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Grafik Tren Setoran Gabah vs Hasil Beras Petani -->
        <div class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col gap-3">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <h3 class="font-title text-title-md text-on-surface">Grafik Tren Gabah Masuk vs Hasil Beras</h3>
              <p class="font-body text-body-sm text-on-surface-variant">Perbandingan bobot gabah panen dan rendemen beras tiap tanggal setor</p>
            </div>
            <div class="flex items-center gap-4 text-xs font-medium text-on-surface-variant">
              <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-secondary inline-block"></span>Gabah Masuk</span>
              <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-primary inline-block"></span>Hasil Beras</span>
            </div>
          </div>
          <div id="petani-chart-container" class="w-full min-h-[180px] flex items-center justify-center text-body-sm text-on-surface-variant">Memuat grafik...</div>
        </div>

        <!-- Riwayat Pengajuan Penarikan Beras Petani -->
        <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
          <div class="p-5 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
            <div>
              <h3 class="font-title text-title-md text-on-surface">Pengajuan Penarikan Hak Beras</h3>
              <p class="font-body text-body-sm text-on-surface-variant">Pantau persetujuan penarikan beras oleh Pengurus Lumbung</p>
            </div>
            <button type="button" onclick="bukaModalPenarikan()" class="px-3 py-1.5 rounded-DEFAULT bg-primary-container text-on-primary-container hover:opacity-90 font-label text-label-md">+ Ajukan Penarikan</button>
          </div>
          <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                  <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Kode &amp; Tanggal</th>
                  <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Jumlah</th>
                  <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Gudang</th>
                  <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Keperluan</th>
                  <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Status</th>
                </tr>
              </thead>
              <tbody id="tabel-penarikan-petani" class="divide-y divide-outline-variant">
                <tr>
                  <td colspan="5" class="px-5 py-5 text-center font-body text-body-sm text-on-surface-variant">Memuat pengajuan penarikan...</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <!-- Modal Pengajuan Penarikan Beras Petani -->
    <div id="modal-penarikan-petani" class="hidden fixed inset-0 z-50 bg-on-surface/50 backdrop-blur-xs flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-penarikan-title">
      <div class="w-full max-w-md bg-surface border border-outline-variant rounded-md shadow-xl overflow-hidden">
        <div class="p-5 border-b border-outline-variant flex items-center justify-between gap-3">
          <div>
            <h3 id="modal-penarikan-title" class="font-title text-title-lg text-on-surface">Ajukan Penarikan Beras</h3>
            <p class="font-body text-body-sm text-on-surface-variant">Saldo Hak Beras Tersedia: <strong id="modal-saldo-tersedia" class="text-primary">0 Kg</strong></p>
          </div>
          <button type="button" onclick="tutupModalPenarikan()" class="inline-flex items-center justify-center w-8 h-8 rounded-DEFAULT hover:bg-surface-container text-on-surface-variant" aria-label="Tutup modal">
            <span class="material-symbols-outlined text-title-md">close</span>
          </button>
        </div>
        <form id="form-penarikan-petani" class="p-5 flex flex-col gap-4">
          <div id="alert-penarikan-modal"></div>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface">Jumlah Beras Ditarik (Kg)</span>
            <input type="number" id="penarikan_kg" min="0.5" step="0.5" placeholder="Contoh: 25" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface">Pilihan Gudang Pengambilan (Opsional)</span>
            <select id="penarikan_warehouse_id" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
              <option value="">Bebas / Ditentukan Pengurus</option>
            </select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface">Catatan Keperluan</span>
            <input type="text" id="penarikan_notes" placeholder="Kebutuhan konsumsi keluarga" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          </label>
          <div class="flex items-center justify-end gap-2 pt-2">
            <button type="button" onclick="tutupModalPenarikan()" class="px-4 py-2 rounded-DEFAULT border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md">Kirim Pengajuan</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Struk Digital Setoran -->
    <div id="modal-struk-digital" class="hidden fixed inset-0 z-50 bg-on-surface/50 backdrop-blur-xs flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-struk-title">
      <div class="w-full max-w-lg bg-surface border border-outline-variant rounded-md shadow-xl overflow-hidden">
        <div class="bg-primary text-on-primary px-5 py-4 flex items-center justify-between gap-3">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">receipt_long</span>
            <h3 id="modal-struk-title" class="font-title text-title-md">Struk Digital Setoran &amp; Konversi</h3>
          </div>
          <button type="button" onclick="tutupStrukDigital()" class="inline-flex items-center justify-center w-8 h-8 rounded-DEFAULT hover:bg-white/15" aria-label="Tutup struk">
            <span class="material-symbols-outlined text-title-md">close</span>
          </button>
        </div>
        <div id="modal-struk-body" class="p-5 flex flex-col gap-3 text-body-md"></div>
        <div class="px-5 py-3.5 bg-surface-container-low border-t border-outline-variant flex items-center justify-end">
          <button type="button" onclick="tutupStrukDigital()" class="px-4 py-2 rounded-DEFAULT bg-surface border border-outline-variant font-label text-label-md text-on-surface hover:bg-surface-container">Tutup</button>
        </div>
      </div>
    </div>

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

    <div id="banner-stok-minimum" class="hidden rounded-md border border-error/40 bg-error-container text-on-error-container p-4 flex items-start gap-3"></div>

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

    <section aria-label="Grafik Tren Mutasi Beras" class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col gap-3">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
          <h2 class="font-headline text-title-lg text-on-surface">Grafik Tren Penerimaan vs Penyaluran &amp; Penarikan Beras</h2>
          <p class="font-body text-body-sm text-on-surface-variant">Dihitung otomatis dari transaksi beras pada periode yang dipilih</p>
        </div>
        <div class="flex items-center gap-4 text-xs font-medium text-on-surface-variant">
          <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-primary inline-block"></span>Penerimaan (Masuk)</span>
          <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-secondary inline-block"></span>Penyaluran / Penarikan (Keluar)</span>
        </div>
      </div>
      <div id="rekap-chart-container" class="w-full min-h-[190px] flex items-center justify-center text-body-sm text-on-surface-variant">Memuat grafik tren...</div>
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
        <button onclick="bukaLaporanDesa()" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-tertiary text-on-tertiary hover:opacity-90 font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md">print</span>
          <span>Cetak Laporan Desa</span>
        </button>
      </div>
    </header>

    <div id="banner-stok-minimum" class="hidden rounded-md border border-error/40 bg-error-container text-on-error-container p-4 flex items-start gap-3"></div>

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

    <section aria-label="Grafik Tren Mutasi Beras" class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col gap-3">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
          <h2 class="font-headline text-title-lg text-on-surface">Grafik Tren Penerimaan vs Penyaluran &amp; Penarikan Beras</h2>
          <p class="font-body text-body-sm text-on-surface-variant">Dihitung otomatis dari transaksi beras pada periode yang dipilih</p>
        </div>
        <div class="flex items-center gap-4 text-xs font-medium text-on-surface-variant">
          <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-primary inline-block"></span>Penerimaan (Masuk)</span>
          <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-secondary inline-block"></span>Penyaluran / Penarikan (Keluar)</span>
        </div>
      </div>
      <div id="rekap-chart-container" class="w-full min-h-[190px] flex items-center justify-center text-body-sm text-on-surface-variant">Memuat grafik tren...</div>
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

    <section aria-label="Grafik Tren Ketahanan Pangan Desa" class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col gap-3">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
          <h2 class="font-headline text-title-lg text-on-surface">Grafik Tren Penerimaan (Masuk) vs Penyaluran (Keluar) Desa</h2>
          <p class="font-body text-body-sm text-on-surface-variant">Visualisasi real-time per periode bulan dari catatan transaksi lumbung</p>
        </div>
        <div class="flex items-center gap-4 text-xs font-medium text-on-surface-variant">
          <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-primary inline-block"></span>Penerimaan (Masuk)</span>
          <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-secondary inline-block"></span>Penyaluran &amp; Penarikan (Keluar)</span>
        </div>
      </div>
      <div id="rekap-chart-container" class="w-full min-h-[190px] flex items-center justify-center text-body-sm text-on-surface-variant">Memuat grafik tren...</div>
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

function renderSvgComparisonChart(containerId, items, firstKey, secondKey, firstLabel, secondLabel, firstColor, secondColor) {
  const container = document.getElementById(containerId);
  if (!container) return;

  if (!items || items.length === 0) {
    container.innerHTML = '<div class="py-8 text-center font-body text-body-sm text-on-surface-variant">Belum ada data transaksi pada periode ini untuk ditampilkan pada grafik.</div>';
    return;
  }

  const maxVal = Math.max(
    10,
    ...items.map(it => Math.max(Number(it[firstKey] || 0), Number(it[secondKey] || 0)))
  );

  const count = items.length;
  const chartW = Math.max(560, count * 110);
  const chartH = 200;
  const padL = 48;
  const padR = 16;
  const padT = 18;
  const padB = 38;
  const plotW = chartW - padL - padR;
  const plotH = chartH - padT - padB;
  const groupW = plotW / count;
  const barW = Math.min(28, Math.max(14, (groupW - 24) / 2));

  let gridLines = '';
  for (let i = 0; i <= 4; i++) {
    const y = padT + (plotH * i) / 4;
    const val = Math.round(maxVal * (1 - i / 4));
    gridLines += `<line x1="${padL}" y1="${y}" x2="${chartW - padR}" y2="${y}" stroke="#E7E5E4" stroke-dasharray="3 3" />`;
    gridLines += `<text x="${padL - 8}" y="${y + 4}" text-anchor="end" fill="#64748B" font-size="10" font-family="Red Hat Mono, monospace">${val}</text>`;
  }

  let bars = '';
  items.forEach((it, idx) => {
    const v1 = Number(it[firstKey] || 0);
    const v2 = Number(it[secondKey] || 0);
    const h1 = (v1 / maxVal) * plotH;
    const h2 = (v2 / maxVal) * plotH;
    const cx = padL + groupW * idx + groupW / 2;
    const x1 = cx - barW - 3;
    const x2 = cx + 3;
    const y1 = padT + plotH - h1;
    const y2 = padT + plotH - h2;

    bars += `<rect x="${x1}" y="${y1}" width="${barW}" height="${Math.max(2, h1)}" rx="4" fill="${firstColor}"><title>${escapeHtml(it.label || it.date)}: ${firstLabel} ${formatKg(v1)}</title></rect>`;
    bars += `<text x="${x1 + barW / 2}" y="${Math.max(10, y1 - 4)}" text-anchor="middle" fill="#1E293B" font-size="10" font-family="Red Hat Mono, monospace">${v1}</text>`;
    bars += `<rect x="${x2}" y="${y2}" width="${barW}" height="${Math.max(2, h2)}" rx="4" fill="${secondColor}"><title>${escapeHtml(it.label || it.date)}: ${secondLabel} ${formatKg(v2)}</title></rect>`;
    bars += `<text x="${x2 + barW / 2}" y="${Math.max(10, y2 - 4)}" text-anchor="middle" fill="#1E293B" font-size="10" font-family="Red Hat Mono, monospace">${v2}</text>`;
    bars += `<text x="${cx}" y="${chartH - 12}" text-anchor="middle" fill="#64748B" font-size="11" font-family="Plus Jakarta Sans, sans-serif">${escapeHtml(it.label || it.date || '-')}</text>`;
  });

  container.innerHTML = `
    <div class="w-full overflow-x-auto">
      <svg viewBox="0 0 ${chartW} ${chartH}" class="w-full min-w-[460px] h-52" role="img" aria-label="Grafik perbandingan ${escapeHtml(firstLabel)} dan ${escapeHtml(secondLabel)}">
        ${gridLines}
        ${bars}
      </svg>
    </div>
  `;
}

// =========================================================================
// 1. LOGIKA DASHBOARD PETANI MITRA (Single Source of Truth via API)
// =========================================================================
const formPetani = document.getElementById('form-petani-setor');
let cachedFarmerBalance = 0;

function renderPetaniDashboard(payload) {
  const metrics = payload.farmer_metrics || {};
  const deposits = payload.data || [];
  const varieties = payload.varieties || [];
  cachedFarmerBalance = Number(metrics.rice_balance_kg || 0);

  document.getElementById('petani-total-gabah').innerText = formatKg(metrics.total_gabah_kg);
  document.getElementById('petani-saldo-beras').innerText = formatKg(metrics.rice_balance_kg);
  document.getElementById('petani-rendemen-text').innerText = `Rendemen rata-rata ${Number(metrics.average_yield_pct || 64).toLocaleString('id-ID')}%`;
  document.getElementById('petani-beras-diambil').innerText = formatKg(metrics.total_rice_withdrawn_kg);
  document.getElementById('petani-penarikan-count').innerText = `${metrics.withdrawal_count || 0} kali penarikan keluarga`;

  const modalSaldoEl = document.getElementById('modal-saldo-tersedia');
  if (modalSaldoEl) modalSaldoEl.innerText = formatKg(metrics.rice_balance_kg);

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
  if (tbody) {
    tbody.innerHTML = '';
    if (deposits.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6" class="px-5 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada riwayat setoran gabah.</td></tr>';
    } else {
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
          <tr onclick="bukaStrukSetoran(${d.id})" class="${rowBg} cursor-pointer transition-colors duration-state-change">
            <td class="px-5 py-4 font-mono text-mono-md text-on-surface whitespace-nowrap">${escapeHtml(d.deposit_date)}</td>
            <td class="px-5 py-4 font-body text-body-md text-on-surface font-medium">${escapeHtml(d.jenis_beras?.nama_jenis || '-')}</td>
            <td class="px-5 py-4 text-right font-mono text-mono-md text-on-surface tabular-nums">${formatKg(gabahKg)}</td>
            <td class="px-5 py-4 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">${hasilBerasHtml}</td>
            <td class="px-5 py-4">${badgeHtml}</td>
            <td class="px-5 py-4 text-right">
              <button type="button" onclick="event.stopPropagation(); bukaStrukSetoran(${d.id})" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-sm bg-surface-container hover:bg-primary-container hover:text-primary font-label text-label-sm">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">receipt_long</span>
                <span>Struk</span>
              </button>
            </td>
          </tr>
        `;
      });
    }
  }

  renderSvgComparisonChart(
    'petani-chart-container',
    payload.farmer_chart_series || [],
    'gabah_kg',
    'beras_kg',
    'Gabah Masuk',
    'Hasil Beras',
    '#D97706',
    '#15803D'
  );
}

function renderPenarikanPetani(payload) {
  const warehouses = payload.warehouses || [];
  const selectWh = document.getElementById('penarikan_warehouse_id');
  if (selectWh) {
    const prev = selectWh.value;
    selectWh.innerHTML = '<option value="">Bebas / Ditentukan Pengurus</option>';
    warehouses.forEach(w => {
      selectWh.innerHTML += `<option value="${w.id}">${escapeHtml(w.kode_gudang)} - ${escapeHtml(w.nama_gudang)} (Sisa: ${formatKg(w.stok_saat_ini)})</option>`;
    });
    if (prev && Array.from(selectWh.options).some(o => o.value === prev)) {
      selectWh.value = prev;
    }
  }

  const tbody = document.getElementById('tabel-penarikan-petani');
  if (!tbody) return;
  const list = payload.data || [];
  tbody.innerHTML = '';

  if (list.length === 0) {
    tbody.innerHTML = '<tr><td colspan="5" class="px-5 py-5 text-center font-body text-body-sm text-on-surface-variant">Belum ada pengajuan penarikan beras.</td></tr>';
    return;
  }

  list.forEach(item => {
    let badge = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Menunggu Persetujuan</span>';
    if (item.status === 'Disetujui') {
      badge = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Disetujui</span>';
    } else if (item.status === 'Ditolak') {
      badge = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm">Ditolak</span>';
    }

    const tgl = (item.created_at || '').slice(0, 10);
    tbody.innerHTML += `
      <tr class="hover:bg-surface-container-low">
        <td class="px-5 py-3.5 font-mono text-mono-md text-on-surface whitespace-nowrap">${escapeHtml(item.request_code)}<br><span class="font-body text-body-sm text-on-surface-variant">${escapeHtml(tgl)}</span></td>
        <td class="px-5 py-3.5 text-right font-mono text-mono-md font-semibold text-on-surface tabular-nums">${formatKg(item.requested_kg)}</td>
        <td class="px-5 py-3.5 font-body text-body-sm text-on-surface-variant">${escapeHtml(item.warehouse?.nama_gudang || 'Ditentukan Pengurus')}</td>
        <td class="px-5 py-3.5 font-body text-body-sm text-on-surface-variant">${escapeHtml(item.notes || '-')}</td>
        <td class="px-5 py-3.5 whitespace-nowrap">${badge}</td>
      </tr>
    `;
  });
}

function bukaModalPenarikan() {
  const modal = document.getElementById('modal-penarikan-petani');
  if (!modal) return;
  document.getElementById('alert-penarikan-modal').innerHTML = '';
  document.getElementById('modal-saldo-tersedia').innerText = formatKg(cachedFarmerBalance);
  modal.classList.remove('hidden');
}

function tutupModalPenarikan() {
  const modal = document.getElementById('modal-penarikan-petani');
  if (modal) modal.classList.add('hidden');
}

function bukaStrukSetoran(id) {
  axios.get(`/api/setoran-gabah/${id}`).then(res => {
    const d = res.data.data;
    const gabah = d.status === 'Selesai Digiling' && d.actual_gabah_kg !== null ? d.actual_gabah_kg : d.estimated_gabah_kg;
    const beras = d.status === 'Selesai Digiling' && d.rice_yield_kg !== null ? d.rice_yield_kg : null;
    const rendemen = (beras !== null && gabah > 0) ? ((beras / gabah) * 100).toFixed(1) + '%' : '-';

    let badge = '<span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Selesai Digiling</span>';
    if (d.status === 'Menunggu Verifikasi') {
      badge = '<span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Menunggu Verifikasi</span>';
    } else if (d.status === 'Ditolak') {
      badge = '<span class="px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm">Ditolak</span>';
    }

    document.getElementById('modal-struk-body').innerHTML = `
      <div class="flex items-center justify-between pb-3 border-b border-outline-variant">
        <div>
          <p class="text-xs text-on-surface-variant">Kode Referensi</p>
          <p class="font-mono font-bold text-on-surface">${escapeHtml(d.deposit_code)}</p>
        </div>
        ${badge}
      </div>
      <div class="grid grid-cols-2 gap-3 text-sm">
        <div><span class="text-xs text-on-surface-variant block">Tanggal Setoran</span><strong>${escapeHtml(d.deposit_date)}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Petani &amp; Poktan</span><strong>${escapeHtml(d.farmer?.name || '-')}</strong><br><span class="text-xs text-on-surface-variant">${escapeHtml(d.farmer?.kelompok_tani || '-')}</span></div>
        <div><span class="text-xs text-on-surface-variant block">Varietas Padi</span><strong>${escapeHtml(d.jenis_beras?.nama_jenis || '-')}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Gudang Penyimpanan</span><strong>${escapeHtml(d.warehouse ? `${d.warehouse.kode_gudang} - ${d.warehouse.nama_gudang}` : 'Menunggu Penetapan')}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Gabah Masuk</span><strong class="font-mono">${formatKg(gabah)}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Hasil Beras (Rendemen)</span><strong class="font-mono text-primary">${beras !== null ? formatKg(beras) : '-'} (${rendemen})</strong></div>
      </div>
      <div class="p-3 rounded-DEFAULT bg-surface-container-low border border-outline-variant text-xs">
        <span class="text-on-surface-variant block">Catatan Lokasi Lahan / Keterangan:</span>
        <strong class="text-on-surface">${escapeHtml(d.land_location_note || '-')}</strong>
        ${d.notes ? `<div class="mt-1 text-on-surface-variant">Catatan Pengurus: ${escapeHtml(d.notes)}</div>` : ''}
      </div>
    `;
    document.getElementById('modal-struk-digital').classList.remove('hidden');
  });
}

function tutupStrukDigital() {
  const modal = document.getElementById('modal-struk-digital');
  if (modal) modal.classList.add('hidden');
}

function muatDashboardPetani() {
  if (!formPetani) return;
  axios.get('/api/setoran-gabah').then(res => {
    renderPetaniDashboard(res.data);
  });
  axios.get('/api/penarikan-beras').then(res => {
    renderPenarikanPetani(res.data);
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

  const formPenarikanPetani = document.getElementById('form-penarikan-petani');
  if (formPenarikanPetani) {
    formPenarikanPetani.addEventListener('submit', function(e) {
      e.preventDefault();
      const payload = {
        requested_kg: document.getElementById('penarikan_kg').value,
        warehouse_id: document.getElementById('penarikan_warehouse_id').value || null,
        notes: document.getElementById('penarikan_notes').value,
      };

      axios.post('/api/penarikan-beras', payload)
        .then(res => {
          tutupModalPenarikan();
          formPenarikanPetani.reset();
          document.getElementById('alert-petani').innerHTML = `
            <div class="p-3 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-sm">
              ${escapeHtml(res.data.message)}
            </div>
          `;
          muatDashboardPetani();
          if (window.eleuitNotifySync) {
            window.eleuitNotifySync('withdrawals');
          }
        })
        .catch(err => {
          const msg = err.response?.data?.message || 'Gagal mengajukan penarikan beras.';
          document.getElementById('alert-penarikan-modal').innerHTML = `
            <div class="p-3 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-sm">
              ${escapeHtml(msg)}
            </div>
          `;
        });
    });
  }

  document.addEventListener('DOMContentLoaded', muatDashboardPetani);
  if (window.eleuitRegisterRefresh) {
    window.eleuitRegisterRefresh(muatDashboardPetani);
  }
}

// =========================================================================
// 2. LOGIKA REKAP TERPADU (Pengurus Lumbung & Admin Desa - 100% Identik)
// =========================================================================
function bukaLaporanDesa() {
  const tglAwal = document.getElementById('tanggal_awal')?.value || '';
  const tglAkhir = document.getElementById('tanggal_akhir')?.value || '';
  const params = new URLSearchParams();
  if (tglAwal) params.set('start_date', tglAwal);
  if (tglAkhir) params.set('end_date', tglAkhir);
  const qs = params.toString();
  window.location.href = "{{ route('laporan.desa') }}" + (qs ? `?${qs}` : '');
}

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

      // Banner Peringatan Stok Minimum
      const bannerEl = document.getElementById('banner-stok-minimum');
      if (bannerEl) {
        const kritis = (res.data.rekap_gudang || []).filter(g => g.di_bawah_minimum);
        if (kritis.length > 0) {
          const daftar = kritis.map(g => `<strong>${escapeHtml(g.kode_gudang)} (${escapeHtml(g.nama_gudang)})</strong>: sisa ${formatKg(g.sisa_stok)} &lt; min. ${formatKg(g.batas_minimum)}`).join(' • ');
          bannerEl.innerHTML = `
            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">warning</span>
            <div class="text-body-sm">
              <p class="font-bold">Peringatan Stok Minimum Gudang Lumbung!</p>
              <p class="mt-0.5">Segera lakukan pengisian ulang untuk: ${daftar}</p>
            </div>
          `;
          bannerEl.classList.remove('hidden');
        } else {
          bannerEl.classList.add('hidden');
          bannerEl.innerHTML = '';
        }
      }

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

      renderSvgComparisonChart(
        'rekap-chart-container',
        res.data.chart_series || [],
        'masuk_kg',
        'keluar_kg',
        'Penerimaan (Masuk)',
        'Penyaluran & Penarikan (Keluar)',
        '#15803D',
        '#D97706'
      );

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
