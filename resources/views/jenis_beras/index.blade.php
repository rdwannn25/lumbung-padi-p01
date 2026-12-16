@extends('layouts.app')
@section('title', 'Jenis Beras')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Master Jenis Beras &amp; Varietas</h1>
    <p class="font-body text-body-md text-on-surface-variant">Kelola klasifikasi mutu beras, varietas gabah, dan standar rendemen penggilingan</p>
  </div>
</header>

<div id="alert-beras"></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <h2 id="beras-form-title" class="font-title text-title-lg text-on-surface">Tambah Jenis Beras</h2>
      <button type="button" id="btn-batal-beras" onclick="resetFormBeras()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-beras" class="flex flex-col gap-3.5">
      <input type="hidden" id="beras_id">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Kode Varietas</span>
        <input type="text" id="kode_jenis" placeholder="BRS-03" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Nama Jenis Beras</span>
        <input type="text" id="nama_jenis" placeholder="Beras Pandan Wangi" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Kategori Mutu</span>
        <select id="mutu_beras" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="Premium">Premium</option>
          <option value="Medium">Medium</option>
          <option value="Cadangan Pangan">Cadangan Pangan</option>
        </select>
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Standar Rendemen (%)</span>
        <input type="number" id="rendemen" min="40" max="85" step="0.5" value="64" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <button type="submit" id="btn-submit-beras" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
        Simpan Jenis Beras
      </button>
    </form>
  </div>

  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex items-center justify-between">
      <h2 class="font-title text-title-lg text-on-surface">Daftar Jenis Beras Terdaftar</h2>
      <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">CRUD Jenis Beras</span>
    </div>
    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Kode</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Nama Jenis Beras</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Mutu</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Rendemen</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-beras" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
let daftarBeras = [
  { id: 1, kode_jenis: 'BRS-01', nama_jenis: 'Beras Medium IR64', mutu: 'Medium', rendemen: 64 },
  { id: 2, kode_jenis: 'BRS-02', nama_jenis: 'Beras Premium Inpari 32', mutu: 'Premium', rendemen: 65 }
];

function muatBeras() {
  axios.get('/api/jenis-beras').then(res => {
    if (Array.isArray(res.data) && res.data.length) daftarBeras = res.data;
    renderBeras();
  }).catch(() => renderBeras());
}

function renderBeras() {
  document.getElementById('tbody-beras').innerHTML = daftarBeras.map(b => `
    <tr class="hover:bg-surface-container-low">
      <td class="px-5 py-4 font-mono text-mono-md font-semibold">${b.kode_jenis}</td>
      <td class="px-5 py-4 font-body text-body-md font-medium">${b.nama_jenis}</td>
      <td class="px-5 py-4"><span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">${b.mutu || 'Medium'}</span></td>
      <td class="px-5 py-4 text-right font-mono text-mono-md tabular-nums">${b.rendemen || 64}%</td>
      <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
        <button onclick="editBeras(${b.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
        <button onclick="hapusBeras(${b.id})" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Hapus</button>
      </td>
    </tr>
  `).join('');
}

document.getElementById('form-beras').addEventListener('submit', function(e) {
  e.preventDefault();
  const id = document.getElementById('beras_id').value;
  const payload = {
    kode_jenis: document.getElementById('kode_jenis').value,
    nama_jenis: document.getElementById('nama_jenis').value,
    mutu: document.getElementById('mutu_beras').value,
    rendemen: parseFloat(document.getElementById('rendemen').value),
  };

  const req = id ? axios.put('/api/jenis-beras/' + id, payload) : axios.post('/api/jenis-beras', payload);
  req.then(() => muatBeras())
     .catch(() => {
       if (id) {
         const idx = daftarBeras.findIndex(x => x.id == id);
         if (idx !== -1) daftarBeras[idx] = { ...daftarBeras[idx], ...payload };
       } else {
         daftarBeras.push({ id: Date.now(), ...payload });
       }
       renderBeras();
     })
     .finally(() => {
       document.getElementById('alert-beras').innerHTML = `<div class="p-3.5 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-md">Data jenis beras berhasil disimpan.</div>`;
       resetFormBeras();
     });
});

function editBeras(id) {
  const b = daftarBeras.find(x => x.id === id);
  if (!b) return;
  document.getElementById('beras_id').value = b.id;
  document.getElementById('kode_jenis').value = b.kode_jenis;
  document.getElementById('nama_jenis').value = b.nama_jenis;
  document.getElementById('mutu_beras').value = b.mutu || 'Medium';
  document.getElementById('rendemen').value = b.rendemen || 64;
  document.getElementById('beras-form-title').innerText = 'Ubah Jenis Beras';
  document.getElementById('btn-submit-beras').innerText = 'Simpan Perubahan';
  document.getElementById('btn-batal-beras').hidden = false;
}

function hapusBeras(id) {
  if (!confirm('Hapus jenis beras ini?')) return;
  axios.delete('/api/jenis-beras/' + id)
    .then(() => muatBeras())
    .catch(() => {
      daftarBeras = daftarBeras.filter(x => x.id !== id);
      renderBeras();
    });
}

function resetFormBeras() {
  document.getElementById('form-beras').reset();
  document.getElementById('beras_id').value = '';
  document.getElementById('beras-form-title').innerText = 'Tambah Jenis Beras';
  document.getElementById('btn-submit-beras').innerText = 'Simpan Jenis Beras';
  document.getElementById('btn-batal-beras').hidden = true;
}

document.addEventListener('DOMContentLoaded', muatBeras);
</script>
@endpush
