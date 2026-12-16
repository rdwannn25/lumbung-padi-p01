@extends('layouts.app')
@section('title', 'Distribusi Warga')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Kelola Distribusi Beras Warga Desa</h1>
    <p class="font-body text-body-md text-on-surface-variant">Tambah jadwal penyaluran, perbarui status penerimaan per dusun, atau hapus data penyaluran</p>
  </div>
</header>

<div id="alert-dist"></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <!-- Form Create & Update Distribusi -->
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <h2 id="dist-form-title" class="font-title text-title-lg text-on-surface">Tambah Penyaluran Dusun</h2>
      <button type="button" id="btn-batal-dist" onclick="resetFormDist()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-dist" class="flex flex-col gap-3.5">
      <input type="hidden" id="dist_id">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Wilayah Dusun</span>
        <input type="text" id="dist_dusun" placeholder="Dusun Krajan" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Koordinator (Kepala Dusun)</span>
        <input type="text" id="dist_kadus" placeholder="Kadus Hendra Wijaya" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Jumlah Kepala Keluarga (KK)</span>
        <input type="number" id="dist_kk" min="1" placeholder="75" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Total Beras Disalurkan (Kg)</span>
        <input type="number" id="dist_berat" min="5" placeholder="1125" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Status Penyaluran</span>
        <select id="dist_status" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="Terverifikasi">Terverifikasi</option>
          <option value="Proses Penyaluran">Proses Penyaluran</option>
        </select>
      </label>
      <button type="submit" id="btn-submit-dist" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
        Simpan Data Distribusi
      </button>
    </form>
  </div>

  <!-- Tabel Read, Update, Delete Distribusi -->
  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex items-center justify-between">
      <h2 class="font-title text-title-lg text-on-surface">Rekap Penyaluran Beras Per Dusun</h2>
      <span class="px-3 py-1 rounded-full bg-tertiary-container text-on-tertiary-container font-label text-label-sm">CRUD Distribusi</span>
    </div>
    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Dusun &amp; Kadus</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Penerima</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Total Beras</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Status</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-dist" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
let daftarDistribusi = [
  { id: 1, dusun: 'Dusun Krajan', kadus: 'Kadus Hendra Wijaya', kk: 75, berat: 1125, status: 'Terverifikasi' },
  { id: 2, dusun: 'Dusun Sawah Indah', kadus: 'Kadus Slamet Riyadi', kk: 85, berat: 1275, status: 'Terverifikasi' },
  { id: 3, dusun: 'Dusun Mekar Sari', kadus: 'Kadus Wahyu Pratama', kk: 70, berat: 1050, status: 'Proses Penyaluran' }
];

function renderDist() {
  document.getElementById('tbody-dist').innerHTML = daftarDistribusi.map(d => `
    <tr class="hover:bg-surface-container-low">
      <td class="px-5 py-4">
        <div class="font-body text-body-md font-medium text-on-surface">${d.dusun}</div>
        <div class="font-body text-body-sm text-on-surface-variant">${d.kadus}</div>
      </td>
      <td class="px-5 py-4 text-right font-mono text-mono-md tabular-nums">${d.kk} KK</td>
      <td class="px-5 py-4 text-right font-mono text-mono-md font-semibold tabular-nums">${d.berat.toLocaleString('id-ID')} Kg</td>
      <td class="px-5 py-4">
        <span class="px-2.5 py-1 rounded-full ${d.status === 'Terverifikasi' ? 'bg-primary-container text-on-primary-container' : 'bg-secondary-container text-on-secondary-container'} font-label text-label-sm">
          ${d.status}
        </span>
      </td>
      <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
        <button onclick="editDist(${d.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
        <button onclick="hapusDist(${d.id})" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Hapus</button>
      </td>
    </tr>
  `).join('');
}

document.getElementById('form-dist').addEventListener('submit', function(e) {
  e.preventDefault();
  const id = document.getElementById('dist_id').value;
  const payload = {
    dusun: document.getElementById('dist_dusun').value,
    kadus: document.getElementById('dist_kadus').value,
    kk: parseInt(document.getElementById('dist_kk').value, 10),
    berat: parseFloat(document.getElementById('dist_berat').value),
    status: document.getElementById('dist_status').value,
  };

  if (id) {
    const idx = daftarDistribusi.findIndex(x => x.id == id);
    if (idx !== -1) daftarDistribusi[idx] = { ...daftarDistribusi[idx], ...payload };
  } else {
    daftarDistribusi.push({ id: Date.now(), ...payload });
  }
  document.getElementById('alert-dist').innerHTML = `<div class="p-3.5 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-md">Data distribusi warga berhasil disimpan.</div>`;
  resetFormDist();
  renderDist();
});

function editDist(id) {
  const d = daftarDistribusi.find(x => x.id === id);
  if (!d) return;
  document.getElementById('dist_id').value = d.id;
  document.getElementById('dist_dusun').value = d.dusun;
  document.getElementById('dist_kadus').value = d.kadus;
  document.getElementById('dist_kk').value = d.kk;
  document.getElementById('dist_berat').value = d.berat;
  document.getElementById('dist_status').value = d.status;
  document.getElementById('dist-form-title').innerText = 'Ubah Penyaluran Dusun';
  document.getElementById('btn-submit-dist').innerText = 'Simpan Perubahan';
  document.getElementById('btn-batal-dist').hidden = false;
}

function hapusDist(id) {
  if (!confirm('Hapus data distribusi dusun ini?')) return;
  daftarDistribusi = daftarDistribusi.filter(x => x.id !== id);
  renderDist();
}

function resetFormDist() {
  document.getElementById('form-dist').reset();
  document.getElementById('dist_id').value = '';
  document.getElementById('dist-form-title').innerText = 'Tambah Penyaluran Dusun';
  document.getElementById('btn-submit-dist').innerText = 'Simpan Data Distribusi';
  document.getElementById('btn-batal-dist').hidden = true;
}

renderDist();
</script>
@endpush
