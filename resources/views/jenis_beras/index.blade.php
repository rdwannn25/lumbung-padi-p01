@extends('layouts.app')
@section('title', 'Data Master Jenis Beras')

@section('content')
  <header class="flex flex-col gap-1">
    <h1 class="font-headline text-headline-md text-on-surface">Data Master Jenis Beras</h1>
    <p class="font-body text-body-md text-on-surface-variant">Kelola klasifikasi varietas dan kualitas beras di lumbung desa</p>
  </header>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
      <h2 id="form-title" class="font-title text-title-lg text-on-surface">Tambah Jenis Beras</h2>
      <div id="alert-box"></div>
      <form id="form-beras" class="flex flex-col gap-3.5">
        <input type="hidden" id="beras_id">
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Kode Jenis</span>
          <input type="text" id="kode_jenis" placeholder="BRS-03" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Nama Jenis Beras</span>
          <input type="text" id="nama_jenis" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Kualitas</span>
          <select id="kualitas" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="Medium">Medium</option>
            <option value="Premium">Premium</option>
            <option value="Cadangan Pemerintah">Cadangan Pemerintah</option>
          </select>
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Rendemen Default (0.10 - 1.00)</span>
          <input type="number" step="0.01" min="0.1" max="1" id="default_yield_rate" value="0.64" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Keterangan</span>
          <textarea id="keterangan" rows="2" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md"></textarea>
        </label>
        <div class="flex items-center gap-2 pt-1">
          <button type="submit" class="flex-1 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors duration-state-change">Simpan</button>
          <button type="button" onclick="resetForm()" class="px-4 py-2.5 rounded-DEFAULT bg-surface text-on-surface border border-outline hover:bg-surface-container font-label text-label-lg transition-colors duration-state-change">Batal</button>
        </div>
      </form>
    </div>

    <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
      <div class="p-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-title text-title-md text-on-surface">Daftar Jenis Beras</h2>
        <input type="text" id="cari-beras" onkeyup="muatBeras()" placeholder="Cari kode, nama, kualitas..." class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm w-64">
      </div>
      <div class="w-full overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface-container-low border-b border-outline-variant">
            <tr>
              <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Kode</th>
              <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Nama Jenis Beras</th>
              <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Kualitas</th>
              <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Rendemen</th>
              <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Keterangan</th>
              <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Aksi</th>
            </tr>
          </thead>
          <tbody id="tabel-beras" class="divide-y divide-outline-variant"></tbody>
        </table>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
function muatBeras() {
  const q = document.getElementById('cari-beras').value;
  axios.get('/api/jenis-beras', { params: { q } }).then(res => {
    const tbody = document.getElementById('tabel-beras');
    tbody.innerHTML = '';
    res.data.data.forEach(b => {
      tbody.innerHTML += `
        <tr class="hover:bg-surface-container-low transition-colors duration-state-change">
          <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface">${b.kode_jenis}</td>
          <td class="px-4 py-3.5 font-body text-body-md text-on-surface font-medium">${b.nama_jenis}</td>
          <td class="px-4 py-3.5"><span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">${b.kualitas}</span></td>
          <td class="px-4 py-3.5 text-right font-mono text-mono-md text-on-surface tabular-nums">${Math.round((b.default_yield_rate || 0.64) * 100)}%</td>
          <td class="px-4 py-3.5 font-body text-body-sm text-on-surface-variant">${b.keterangan || '-'}</td>
          <td class="px-4 py-3.5 whitespace-nowrap space-x-1">
            <button onclick='editBeras(${JSON.stringify(b)})' class="px-2.5 py-1 rounded-sm bg-secondary-container text-on-secondary-container font-label text-label-sm">Ubah</button>
            <button onclick="hapusBeras(${b.id})" class="px-2.5 py-1 rounded-sm bg-error-container text-on-error-container font-label text-label-sm">Hapus</button>
          </td>
        </tr>
      `;
    });
  });
}

document.getElementById('form-beras').addEventListener('submit', function(e) {
  e.preventDefault();
  const id = document.getElementById('beras_id').value;
  const payload = {
    kode_jenis: document.getElementById('kode_jenis').value,
    nama_jenis: document.getElementById('nama_jenis').value,
    kualitas: document.getElementById('kualitas').value,
    default_yield_rate: document.getElementById('default_yield_rate').value,
    keterangan: document.getElementById('keterangan').value,
  };
  const req = id ? axios.put(`/api/jenis-beras/${id}`, payload) : axios.post('/api/jenis-beras', payload);
  req.then(res => {
    document.getElementById('alert-box').innerHTML = `<div class="p-3 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-sm">${res.data.message}</div>`;
    resetForm();
    muatBeras();
    if (window.eleuitNotifySync) {
      window.eleuitNotifySync('varieties');
    }
  }).catch(err => {
    document.getElementById('alert-box').innerHTML = `<div class="p-3 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-sm">${err.response?.data?.message || 'Gagal menyimpan.'}</div>`;
  });
});

function editBeras(b) {
  document.getElementById('form-title').innerText = 'Ubah Jenis Beras';
  document.getElementById('beras_id').value = b.id;
  document.getElementById('kode_jenis').value = b.kode_jenis;
  document.getElementById('nama_jenis').value = b.nama_jenis;
  document.getElementById('kualitas').value = b.kualitas;
  document.getElementById('default_yield_rate').value = b.default_yield_rate || 0.64;
  document.getElementById('keterangan').value = b.keterangan || '';
}

function hapusBeras(id) {
  if (!confirm('Yakin menghapus jenis beras ini?')) return;
  axios.delete(`/api/jenis-beras/${id}`).then(res => {
    document.getElementById('alert-box').innerHTML = `<div class="p-3 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-sm">${res.data.message}</div>`;
    muatBeras();
    if (window.eleuitNotifySync) {
      window.eleuitNotifySync('varieties');
    }
  }).catch(err => {
    document.getElementById('alert-box').innerHTML = `<div class="p-3 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-sm">${err.response?.data?.message || 'Gagal menghapus.'}</div>`;
  });
}

function resetForm() {
  document.getElementById('form-title').innerText = 'Tambah Jenis Beras';
  document.getElementById('form-beras').reset();
  document.getElementById('beras_id').value = '';
  document.getElementById('default_yield_rate').value = '0.64';
}

document.addEventListener('DOMContentLoaded', muatBeras);
if (window.eleuitRegisterRefresh) {
  window.eleuitRegisterRefresh(muatBeras);
}
</script>
@endpush
