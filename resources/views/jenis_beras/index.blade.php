@extends('layouts.app')
@section('title', 'Jenis Beras')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Jenis beras</h1>
    <p class="font-body text-body-md text-on-surface-variant">{{ $canManage ? 'Kelola varietas, mutu, dan acuan rendemen penggilingan.' : 'Lihat varietas, mutu, dan acuan rendemen. Perubahan data dilakukan oleh pengurus lumbung.' }}</p>
  </div>
</header>

<div id="alert-beras" role="status" hidden></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  @if($canManage)
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <h2 id="beras-form-title" class="font-title text-title-lg text-on-surface">Tambah Jenis Beras</h2>
      <button type="button" id="btn-batal-beras" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-beras" novalidate class="flex flex-col gap-3.5">
      <input type="hidden" id="beras_id">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Kode Varietas</span>
        <input type="text" id="kode_jenis" placeholder="BRS-05" maxlength="20" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Nama Jenis Beras</span>
        <input type="text" id="nama_jenis" placeholder="Contoh: Sintanur" maxlength="100" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Kategori Mutu</span>
        <select id="mutu_beras" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          @foreach($qualities as $quality)
            <option value="{{ $quality }}">{{ $quality }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Standar Rendemen (%)</span>
        <input type="number" id="rendemen" min="10" max="100" step="0.01" value="64" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <span class="text-body-sm text-on-surface-variant">Isi 10–100. Contoh, 64 berarti 100 kg gabah menghasilkan sekitar 64 kg beras.</span>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md">Keterangan (opsional)</span>
        <textarea id="keterangan" rows="2" maxlength="1000" class="px-3 py-2 rounded-DEFAULT border border-outline-variant text-body-md"></textarea>
      </label>
      <button type="submit" id="btn-submit-beras" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
        Simpan Jenis Beras
      </button>
    </form>
    <div id="form-error" role="alert" class="bg-error-container text-on-error-container rounded-md p-3 text-body-md" hidden></div>
  </div>

  @endif
  <div class="{{ $canManage ? 'lg:col-span-8' : 'lg:col-span-12' }} bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex flex-col gap-3">
      <h2 class="font-title text-title-lg">Daftar varietas <span id="count" class="text-body-md text-on-surface-variant"></span></h2>
      <form id="filter-beras" class="flex flex-wrap items-end gap-3">
        <label class="flex flex-col gap-1 flex-1 text-label-md">Cari nama atau kode
          <input type="search" id="search" maxlength="100" placeholder="Misalnya IR64" class="px-3 py-2 rounded-DEFAULT border min-w-0">
        </label>
        <label class="flex flex-col gap-1 text-label-md">Mutu
          <select id="filter-mutu" class="px-3 py-2 rounded-DEFAULT border">
            <option value="">Semua mutu</option>
            @foreach($qualities as $quality)
              <option value="{{ $quality }}">{{ $quality }}</option>
            @endforeach
          </select>
        </label>
        <div class="flex gap-2">
          <button type="submit" class="bg-primary text-on-primary hover:bg-primary-hover rounded-DEFAULT px-4 py-2.5 font-label text-label-lg">Cari</button>
          <button type="reset" class="rounded-DEFAULT border px-3 py-2.5 text-label-lg">Reset</button>
        </div>
      </form>
    </div>
    <div class="w-full overflow-x-auto">
      <table class="compact-data w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Kode</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Nama Jenis Beras</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Mutu</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Rendemen</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">{{ $canManage ? 'Aksi' : 'Rincian' }}</th>
          </tr>
        </thead>
        <tbody id="tbody-beras" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </div>
</section>

<dialog id="detail-beras" aria-labelledby="detail-title" class="bg-surface text-on-surface border rounded-lg w-full max-w-md p-6 shadow-xl">
  <div class="flex flex-col gap-4">
    <h2 id="detail-title" class="text-title-lg"></h2>
    <p id="detail-quality"></p>
    <p id="detail-rate" class="text-primary font-semibold"></p>
    <p id="detail-note" class="break-words text-on-surface-variant"></p>
    <form method="dialog"><button class="bg-primary text-on-primary rounded-DEFAULT py-2 px-4">Tutup</button></form>
  </div>
</dialog>
@endsection

@push('scripts')
  <script src="{{ asset('js/jenis-beras.js') }}"></script>
@endpush
