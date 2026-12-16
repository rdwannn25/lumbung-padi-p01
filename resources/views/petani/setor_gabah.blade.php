@extends('layouts.app')
@section('title', 'Setor Gabah Panen')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Kelola Setoran Gabah Panen</h1>
    <p class="font-body text-body-md text-on-surface-variant">Ajukan, ubah, atau batalkan jadwal penyetoran gabah hasil panen ke lumbung desa</p>
  </div>
  <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:bg-surface-container">
    <span class="material-symbols-outlined text-title-sm">arrow_back</span>
    <span>Kembali ke Dashboard</span>
  </a>
</header>

<div id="alert-box"></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <!-- Form Create & Update -->
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <h2 id="form-title" class="font-title text-title-lg text-on-surface">Ajukan Setoran Baru</h2>
      <button type="button" id="btn-batal-edit" onclick="resetFormSetoran()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-setor" class="flex flex-col gap-3.5">
      <input type="hidden" id="edit_id">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Tanggal Panen / Setor</span>
        <input type="date" id="tanggal_setor" value="{{ date('Y-m-d') }}" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Gudang Tujuan</span>
        <select id="gudang_tujuan" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="Lumbung Desa Melati (Utama)">Lumbung Desa Melati (Utama)</option>
          <option value="Lumbung Desa Mawar (Timur)">Lumbung Desa Mawar (Timur)</option>
        </select>
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Varietas Padi</span>
        <select id="varietas" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="Beras Medium IR64 (Medium)">Beras Medium IR64 (Medium)</option>
          <option value="Ciherang (GKP)">Ciherang (GKP)</option>
          <option value="Inpari 32 (Premium)">Inpari 32 (Premium)</option>
        </select>
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Perkiraan Berat Gabah (Kg)</span>
        <input type="number" id="berat_gabah" min="10" step="1" placeholder="Contoh: 250" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Catatan Lokasi Lahan</span>
        <input type="text" id="catatan_lahan" placeholder="Blok Sawah Timur RT 02" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <button type="submit" id="btn-submit" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
        Simpan Pengajuan Setoran
      </button>
    </form>
  </div>

  <!-- Tabel Read, Update, Delete -->
  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex items-center justify-between">
      <h2 class="font-title text-title-lg text-on-surface">Daftar Pengajuan Setoran Gabah</h2>
      <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">CRUD Petani</span>
    </div>
    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Tanggal</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Gudang &amp; Varietas</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Berat (Kg)</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Status</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-setor" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
let dataSetoran = [
  { id: 1, tanggal: '2026-12-16', gudang: 'Lumbung Desa Melati (Utama)', varietas: 'Beras Medium IR64 (Medium)', berat: 250, catatan: 'Blok Sawah Timur RT 02', status: 'Menunggu Timbang' },
  { id: 2, tanggal: '2026-12-08', gudang: 'Lumbung Desa Melati (Utama)', varietas: 'Inpari 32 (Premium)', berat: 500, catatan: 'Sawah Utara', status: 'Selesai Digiling' }
];

function renderSetoran() {
  const tbody = document.getElementById('tbody-setor');
  tbody.innerHTML = dataSetoran.map(item => `
    <tr class="hover:bg-surface-container-low">
      <td class="px-5 py-4 font-mono text-mono-md whitespace-nowrap">${item.tanggal}</td>
      <td class="px-5 py-4">
        <div class="font-body text-body-md font-medium text-on-surface">${item.varietas}</div>
        <div class="font-body text-body-sm text-on-surface-variant">${item.gudang} • ${item.catatan || '-'}</div>
      </td>
      <td class="px-5 py-4 text-right font-mono text-mono-md font-semibold tabular-nums">${item.berat} Kg</td>
      <td class="px-5 py-4">
        <span class="px-2.5 py-1 rounded-full ${item.status === 'Selesai Digiling' ? 'bg-primary-container text-on-primary-container' : 'bg-secondary-container text-on-secondary-container'} font-label text-label-sm">
          ${item.status}
        </span>
      </td>
      <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
        ${item.status === 'Menunggu Timbang' ? `
          <button onclick="editSetoran(${item.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
          <button onclick="hapusSetoran(${item.id})" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Hapus</button>
        ` : `<span class="font-body text-body-sm text-on-surface-variant">Terkunci</span>`}
      </td>
    </tr>
  `).join('');
}

document.getElementById('form-setor').addEventListener('submit', function(e) {
  e.preventDefault();
  const editId = document.getElementById('edit_id').value;
  const payload = {
    tanggal: document.getElementById('tanggal_setor').value,
    gudang: document.getElementById('gudang_tujuan').value,
    varietas: document.getElementById('varietas').value,
    berat: parseFloat(document.getElementById('berat_gabah').value),
    catatan: document.getElementById('catatan_lahan').value,
    status: 'Menunggu Timbang'
  };

  if (editId) {
    const idx = dataSetoran.findIndex(x => x.id == editId);
    if (idx !== -1) dataSetoran[idx] = { ...dataSetoran[idx], ...payload };
    tampilAlert('Pengajuan setoran gabah berhasil diperbarui.');
  } else {
    dataSetoran.unshift({ id: Date.now(), ...payload });
    tampilAlert('Pengajuan setoran gabah baru berhasil ditambahkan.');
  }
  resetFormSetoran();
  renderSetoran();
});

function editSetoran(id) {
  const item = dataSetoran.find(x => x.id === id);
  if (!item) return;
  document.getElementById('edit_id').value = item.id;
  document.getElementById('tanggal_setor').value = item.tanggal;
  document.getElementById('gudang_tujuan').value = item.gudang;
  document.getElementById('varietas').value = item.varietas;
  document.getElementById('berat_gabah').value = item.berat;
  document.getElementById('catatan_lahan').value = item.catatan;
  document.getElementById('form-title').innerText = 'Ubah Pengajuan Setoran';
  document.getElementById('btn-submit').innerText = 'Simpan Perubahan';
  document.getElementById('btn-batal-edit').hidden = false;
}

function hapusSetoran(id) {
  if (!confirm('Batalkan dan hapus pengajuan setoran ini?')) return;
  dataSetoran = dataSetoran.filter(x => x.id !== id);
  tampilAlert('Pengajuan setoran berhasil dihapus.');
  renderSetoran();
}

function resetFormSetoran() {
  document.getElementById('form-setor').reset();
  document.getElementById('edit_id').value = '';
  document.getElementById('tanggal_setor').value = new Date().toISOString().split('T')[0];
  document.getElementById('form-title').innerText = 'Ajukan Setoran Baru';
  document.getElementById('btn-submit').innerText = 'Simpan Pengajuan Setoran';
  document.getElementById('btn-batal-edit').hidden = true;
}

function tampilAlert(msg) {
  document.getElementById('alert-box').innerHTML = `<div class="p-3.5 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-md">${msg}</div>`;
}

renderSetoran();
</script>
@endpush
