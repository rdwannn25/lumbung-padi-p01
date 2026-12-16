@extends('layouts.app')
@section('title', 'Penarikan Beras')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Pengajuan Penarikan Beras</h1>
    <p class="font-body text-body-md text-on-surface-variant">Kelola permohonan pengambilan saldo hak beras Anda dari lumbung desa</p>
  </div>
  <div class="px-4 py-2 rounded-DEFAULT bg-secondary-container text-on-secondary-container font-label text-label-md">
    Saldo Hak Beras Tersedia: <strong class="font-mono">640 Kg</strong>
  </div>
</header>

<div id="alert-tarik"></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <h2 id="tarik-title" class="font-title text-title-lg text-on-surface">Ajukan Penarikan Baru</h2>
      <button type="button" id="btn-batal-tarik" onclick="resetFormTarik()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-tarik" class="flex flex-col gap-3.5">
      <input type="hidden" id="tarik_edit_id">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Tanggal Pengambilan</span>
        <input type="date" id="tarik_tanggal" value="{{ date('Y-m-d') }}" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Gudang Pengambilan</span>
        <select id="tarik_gudang" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="Lumbung Desa Melati (Utama)">Lumbung Desa Melati (Utama)</option>
          <option value="Lumbung Desa Mawar (Timur)">Lumbung Desa Mawar (Timur)</option>
        </select>
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Jumlah Beras Diambil (Kg)</span>
        <input type="number" id="tarik_jumlah" min="5" max="640" step="1" placeholder="Contoh: 50" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Keperluan</span>
        <input type="text" id="tarik_keperluan" placeholder="Konsumsi rumah tangga" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <button type="submit" id="btn-submit-tarik" class="w-full px-4 py-2.5 rounded-DEFAULT bg-secondary text-on-secondary hover:bg-secondary-hover font-label text-label-lg transition-colors">
        Kirim Permohonan Penarikan
      </button>
    </form>
  </div>

  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex items-center justify-between">
      <h2 class="font-title text-title-lg text-on-surface">Daftar Permohonan Penarikan Beras</h2>
      <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">CRUD Penarikan</span>
    </div>
    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Tanggal</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Gudang &amp; Keperluan</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Jumlah (Kg)</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Status</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-tarik" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
let dataPenarikan = [
  { id: 1, tanggal: '2026-12-16', gudang: 'Lumbung Desa Melati (Utama)', jumlah: 50, keperluan: 'Konsumsi keluarga bulan Desember', status: 'Menunggu Persetujuan' },
  { id: 2, tanggal: '2026-11-25', gudang: 'Lumbung Desa Melati (Utama)', jumlah: 60, keperluan: 'Kebutuhan rumah tangga', status: 'Disetujui & Diambil' }
];

function renderPenarikan() {
  const tbody = document.getElementById('tbody-tarik');
  tbody.innerHTML = dataPenarikan.map(item => `
    <tr class="hover:bg-surface-container-low">
      <td class="px-5 py-4 font-mono text-mono-md whitespace-nowrap">${item.tanggal}</td>
      <td class="px-5 py-4">
        <div class="font-body text-body-md font-medium text-on-surface">${item.gudang}</div>
        <div class="font-body text-body-sm text-on-surface-variant">${item.keperluan}</div>
      </td>
      <td class="px-5 py-4 text-right font-mono text-mono-md font-semibold tabular-nums">${item.jumlah} Kg</td>
      <td class="px-5 py-4">
        <span class="px-2.5 py-1 rounded-full ${item.status === 'Disetujui & Diambil' ? 'bg-primary-container text-on-primary-container' : 'bg-secondary-container text-on-secondary-container'} font-label text-label-sm">
          ${item.status}
        </span>
      </td>
      <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
        ${item.status === 'Menunggu Persetujuan' ? `
          <button onclick="editTarik(${item.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
          <button onclick="hapusTarik(${item.id})" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Batal</button>
        ` : `<span class="font-body text-body-sm text-on-surface-variant">Selesai</span>`}
      </td>
    </tr>
  `).join('');
}

document.getElementById('form-tarik').addEventListener('submit', function(e) {
  e.preventDefault();
  const editId = document.getElementById('tarik_edit_id').value;
  const payload = {
    tanggal: document.getElementById('tarik_tanggal').value,
    gudang: document.getElementById('tarik_gudang').value,
    jumlah: parseFloat(document.getElementById('tarik_jumlah').value),
    keperluan: document.getElementById('tarik_keperluan').value,
    status: 'Menunggu Persetujuan'
  };

  if (editId) {
    const idx = dataPenarikan.findIndex(x => x.id == editId);
    if (idx !== -1) dataPenarikan[idx] = { ...dataPenarikan[idx], ...payload };
    document.getElementById('alert-tarik').innerHTML = `<div class="p-3.5 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-md">Permohonan penarikan beras berhasil diperbarui.</div>`;
  } else {
    dataPenarikan.unshift({ id: Date.now(), ...payload });
    document.getElementById('alert-tarik').innerHTML = `<div class="p-3.5 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-md">Permohonan penarikan beras berhasil diajukan.</div>`;
  }
  resetFormTarik();
  renderPenarikan();
});

function editTarik(id) {
  const item = dataPenarikan.find(x => x.id === id);
  if (!item) return;
  document.getElementById('tarik_edit_id').value = item.id;
  document.getElementById('tarik_tanggal').value = item.tanggal;
  document.getElementById('tarik_gudang').value = item.gudang;
  document.getElementById('tarik_jumlah').value = item.jumlah;
  document.getElementById('tarik_keperluan').value = item.keperluan;
  document.getElementById('tarik-title').innerText = 'Ubah Permohonan Penarikan';
  document.getElementById('btn-submit-tarik').innerText = 'Simpan Perubahan';
  document.getElementById('btn-batal-tarik').hidden = false;
}

function hapusTarik(id) {
  if (!confirm('Batalkan permohonan penarikan beras ini?')) return;
  dataPenarikan = dataPenarikan.filter(x => x.id !== id);
  renderPenarikan();
}

function resetFormTarik() {
  document.getElementById('form-tarik').reset();
  document.getElementById('tarik_edit_id').value = '';
  document.getElementById('tarik_tanggal').value = new Date().toISOString().split('T')[0];
  document.getElementById('tarik-title').innerText = 'Ajukan Penarikan Baru';
  document.getElementById('btn-submit-tarik').innerText = 'Kirim Permohonan Penarikan';
  document.getElementById('btn-batal-tarik').hidden = true;
}

renderPenarikan();
</script>
@endpush
