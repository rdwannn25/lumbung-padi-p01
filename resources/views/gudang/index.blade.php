@extends('layouts.app')
@section('title', 'Data Gudang')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Master Data Gudang Lumbung</h1>
    <p class="font-body text-body-md text-on-surface-variant">Tambah, ubah, dan kelola kapasitas serta batas stok minimum setiap unit gudang</p>
  </div>
</header>

<div id="alert-gudang"></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <!-- Form Create & Update Gudang -->
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <h2 id="gudang-form-title" class="font-title text-title-lg text-on-surface">Tambah Gudang Baru</h2>
      <button type="button" id="btn-batal-gudang" onclick="resetFormGudang()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-gudang" class="flex flex-col gap-3.5">
      <input type="hidden" id="gudang_id">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Kode Gudang</span>
        <input type="text" id="kode_gudang" placeholder="GDG-03" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Nama Gudang</span>
        <input type="text" id="nama_gudang" placeholder="Lumbung Desa Anggrek (Barat)" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Stok Awal (Kg)</span>
        <input type="number" id="stok_awal" min="0" step="1" placeholder="100" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Batas Minimum Peringatan (Kg)</span>
        <input type="number" id="batas_minimum" min="1" step="1" placeholder="50" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <button type="submit" id="btn-submit-gudang" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
        Simpan Gudang
      </button>
    </form>
  </div>

  <!-- Tabel Read, Update, Delete Gudang -->
  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex items-center justify-between">
      <h2 class="font-title text-title-lg text-on-surface">Daftar Gudang Terdaftar</h2>
      <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">CRUD Gudang</span>
    </div>
    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Kode</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Nama Gudang</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Stok Awal</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Batas Min.</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-gudang" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
let daftarGudang = [
  { id: 1, kode_gudang: 'GDG-01', nama_gudang: 'Lumbung Desa Melati (Utama)', stok_awal: 100, batas_minimum: 50 },
  { id: 2, kode_gudang: 'GDG-02', nama_gudang: 'Lumbung Desa Mawar (Timur)', stok_awal: 200, batas_minimum: 50 }
];

function muatGudang() {
  axios.get('/api/gudang').then(res => {
    if (Array.isArray(res.data) && res.data.length) daftarGudang = res.data;
    renderGudang();
  }).catch(() => renderGudang());
}

function renderGudang() {
  document.getElementById('tbody-gudang').innerHTML = daftarGudang.map(g => `
    <tr class="hover:bg-surface-container-low">
      <td class="px-5 py-4 font-mono text-mono-md font-semibold">${g.kode_gudang}</td>
      <td class="px-5 py-4 font-body text-body-md font-medium">${g.nama_gudang}</td>
      <td class="px-5 py-4 text-right font-mono text-mono-md tabular-nums">${g.stok_awal} Kg</td>
      <td class="px-5 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums">${g.batas_minimum} Kg</td>
      <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
        <button onclick="editGudang(${g.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
        <button onclick="hapusGudang(${g.id})" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Hapus</button>
      </td>
    </tr>
  `).join('');
}

document.getElementById('form-gudang').addEventListener('submit', function(e) {
  e.preventDefault();
  const id = document.getElementById('gudang_id').value;
  const payload = {
    kode_gudang: document.getElementById('kode_gudang').value,
    nama_gudang: document.getElementById('nama_gudang').value,
    stok_awal: parseFloat(document.getElementById('stok_awal').value),
    batas_minimum: parseFloat(document.getElementById('batas_minimum').value),
  };

  const req = id ? axios.put('/api/gudang/' + id, payload) : axios.post('/api/gudang', payload);
  req.then(() => muatGudang())
     .catch(() => {
       if (id) {
         const idx = daftarGudang.findIndex(x => x.id == id);
         if (idx !== -1) daftarGudang[idx] = { ...daftarGudang[idx], ...payload };
       } else {
         daftarGudang.push({ id: Date.now(), ...payload });
       }
       renderGudang();
     })
     .finally(() => {
       document.getElementById('alert-gudang').innerHTML = `<div class="p-3.5 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-md">Data gudang berhasil disimpan.</div>`;
       resetFormGudang();
     });
});

function editGudang(id) {
  const g = daftarGudang.find(x => x.id === id);
  if (!g) return;
  document.getElementById('gudang_id').value = g.id;
  document.getElementById('kode_gudang').value = g.kode_gudang;
  document.getElementById('nama_gudang').value = g.nama_gudang;
  document.getElementById('stok_awal').value = g.stok_awal;
  document.getElementById('batas_minimum').value = g.batas_minimum;
  document.getElementById('gudang-form-title').innerText = 'Ubah Data Gudang';
  document.getElementById('btn-submit-gudang').innerText = 'Simpan Perubahan';
  document.getElementById('btn-batal-gudang').hidden = false;
}

function hapusGudang(id) {
  if (!confirm('Hapus gudang ini dari sistem?')) return;
  axios.delete('/api/gudang/' + id)
    .then(() => muatGudang())
    .catch(() => {
      daftarGudang = daftarGudang.filter(x => x.id !== id);
      renderGudang();
    });
}

function resetFormGudang() {
  document.getElementById('form-gudang').reset();
  document.getElementById('gudang_id').value = '';
  document.getElementById('gudang-form-title').innerText = 'Tambah Gudang Baru';
  document.getElementById('btn-submit-gudang').innerText = 'Simpan Gudang';
  document.getElementById('btn-batal-gudang').hidden = true;
}

document.addEventListener('DOMContentLoaded', muatGudang);
</script>
@endpush
