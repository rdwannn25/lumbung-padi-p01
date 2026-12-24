@extends('layouts.app')
@section('title', 'Transaksi Beras')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Transaksi Penerimaan &amp; Penyaluran Beras</h1>
    <p class="font-body text-body-md text-on-surface-variant">Catat beras masuk hasil panen/penggilingan dan beras keluar untuk warga atau penarikan petani</p>
  </div>
</header>

<div id="alert-trx"></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <!-- Form Create & Update Transaksi -->
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4" style="min-width: 0;">
    <div class="flex items-center justify-between">
      <h2 id="trx-form-title" class="font-title text-title-lg text-on-surface">Catat Transaksi Baru</h2>
      <button type="button" id="btn-batal-trx" onclick="resetFormTrx()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-trx" class="flex flex-col gap-3.5">
      <input type="hidden" id="trx_id">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Tanggal Transaksi</span>
        <input type="date" id="trx_tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Jenis Transaksi</span>
        <select id="trx_tipe" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="masuk">Penerimaan Beras (Masuk)</option>
          <option value="keluar">Penyaluran / Penarikan (Keluar)</option>
        </select>
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Gudang</span>
        <select id="trx_gudang" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="Lumbung Desa Melati (Utama)">Lumbung Desa Melati (Utama)</option>
          <option value="Lumbung Desa Mawar (Timur)">Lumbung Desa Mawar (Timur)</option>
        </select>
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Jenis Beras</span>
        <select id="trx_beras" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="Beras Medium IR64">Beras Medium IR64</option>
          <option value="Beras Premium Inpari 32">Beras Premium Inpari 32</option>
        </select>
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Berat Bersih (Kg)</span>
        <input type="number" id="trx_berat" min="1" step="0.5" placeholder="Contoh: 150" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Keterangan / Nama Petani atau Penerima</span>
        <input type="text" id="trx_keterangan" placeholder="Setoran gabah Bpk. Budi Santoso" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <button type="submit" id="btn-submit-trx" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
        Simpan Transaksi
      </button>
    </form>
  </div>

  <!-- Tabel Read, Update, Delete Transaksi -->
  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden" style="min-width: 0;">
    <div class="p-5 border-b border-outline-variant flex items-center justify-between">
      <h2 class="font-title text-title-lg text-on-surface">Riwayat Transaksi Gudang</h2>
      <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">CRUD Transaksi</span>
    </div>
    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Tanggal</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Tipe</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Gudang &amp; Keterangan</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Berat</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-trx" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </div>
</section>

{{-- Panel Verifikasi Pengajuan Petani --}}
<div class="w-full flex flex-col gap-6" style="min-width: 0;">
  @include('pengurus.partials.verifikasi-pengajuan')
</div>
@endsection

@push('scripts')
<script>
let daftarTransaksi = [
  { id: 1, tanggal: '2026-12-16', tipe: 'masuk', gudang: 'Lumbung Desa Melati (Utama)', beras: 'Beras Medium IR64', berat: 325, keterangan: 'Hasil giling gabah Budi Santoso' },
  { id: 2, tanggal: '2026-12-15', tipe: 'keluar', gudang: 'Lumbung Desa Mawar (Timur)', beras: 'Beras Medium IR64', berat: 120, keterangan: 'Penyaluran pangan Dusun Krajan' }
];

function renderTrx() {
  document.getElementById('tbody-trx').innerHTML = daftarTransaksi.map(t => `
    <tr class="hover:bg-surface-container-low">
      <td class="px-5 py-4 font-mono text-mono-md whitespace-nowrap">${t.tanggal}</td>
      <td class="px-5 py-4">
        <span class="px-2.5 py-1 rounded-full ${t.tipe === 'masuk' ? 'bg-primary-container text-on-primary-container' : 'bg-secondary-container text-on-secondary-container'} font-label text-label-sm">
          ${t.tipe === 'masuk' ? 'Masuk' : 'Keluar'}
        </span>
      </td>
      <td class="px-5 py-4">
        <div class="font-body text-body-md font-medium text-on-surface">${t.gudang} (${t.beras})</div>
        <div class="font-body text-body-sm text-on-surface-variant">${t.keterangan}</div>
      </td>
      <td class="px-5 py-4 text-right font-mono text-mono-md font-semibold ${t.tipe === 'masuk' ? 'text-primary' : 'text-secondary'} tabular-nums">
        ${t.tipe === 'masuk' ? '+' : '-'}${t.berat} Kg
      </td>
      <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
        <button onclick="editTrx(${t.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
        <button onclick="hapusTrx(${t.id})" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Hapus</button>
      </td>
    </tr>
  `).join('');
}

document.getElementById('form-trx').addEventListener('submit', function(e) {
  e.preventDefault();
  const id = document.getElementById('trx_id').value;
  const payload = {
    tanggal: document.getElementById('trx_tanggal').value,
    tipe: document.getElementById('trx_tipe').value,
    gudang: document.getElementById('trx_gudang').value,
    beras: document.getElementById('trx_beras').value,
    berat: parseFloat(document.getElementById('trx_berat').value),
    keterangan: document.getElementById('trx_keterangan').value,
  };

  if (id) {
    const idx = daftarTransaksi.findIndex(x => x.id == id);
    if (idx !== -1) daftarTransaksi[idx] = { ...daftarTransaksi[idx], ...payload };
  } else {
    daftarTransaksi.unshift({ id: Date.now(), ...payload });
  }
  document.getElementById('alert-trx').innerHTML = `<div class="p-3.5 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-md">Transaksi beras berhasil disimpan.</div>`;
  resetFormTrx();
  renderTrx();
});

function editTrx(id) {
  const t = daftarTransaksi.find(x => x.id === id);
  if (!t) return;
  document.getElementById('trx_id').value = t.id;
  document.getElementById('trx_tanggal').value = t.tanggal;
  document.getElementById('trx_tipe').value = t.tipe;
  document.getElementById('trx_gudang').value = t.gudang;
  document.getElementById('trx_beras').value = t.beras;
  document.getElementById('trx_berat').value = t.berat;
  document.getElementById('trx_keterangan').value = t.keterangan;
  document.getElementById('trx-form-title').innerText = 'Ubah Transaksi Beras';
  document.getElementById('btn-submit-trx').innerText = 'Simpan Perubahan';
  document.getElementById('btn-batal-trx').hidden = false;
}

function hapusTrx(id) {
  if (!confirm('Hapus transaksi ini?')) return;
  daftarTransaksi = daftarTransaksi.filter(x => x.id !== id);
  renderTrx();
}

function resetFormTrx() {
  document.getElementById('form-trx').reset();
  document.getElementById('trx_id').value = '';
  document.getElementById('trx_tanggal').value = new Date().toISOString().split('T')[0];
  document.getElementById('trx-form-title').innerText = 'Catat Transaksi Baru';
  document.getElementById('btn-submit-trx').innerText = 'Simpan Transaksi';
  document.getElementById('btn-batal-trx').hidden = true;
}

renderTrx();
</script>
@endpush
