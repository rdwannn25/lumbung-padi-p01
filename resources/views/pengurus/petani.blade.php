@extends('layouts.app')
@section('title', 'Petani Terdaftar')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Daftar petani</h1>
    <p class="font-body text-body-md text-on-surface-variant">Perbarui data kelompok tani dan luas lahan setiap anggota.</p>
  </div>
  <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:bg-surface-container">
    <svg aria-hidden="true" class="local-icon" viewBox="0 0 24 24"><path d="M20 12H4l7-7M4 12l7 7"/></svg>
    <span>Kembali ke dasbor</span>
  </a>
</header>


<p class="demo-note">Data contoh. Perubahan di halaman ini hilang saat halaman dimuat ulang.</p>

<div id="alert-petani"></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <!-- Form Create & Update Petani Terdaftar -->
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <h2 id="petani-form-title" class="font-title text-title-lg text-on-surface">Daftarkan Petani Baru</h2>
      <button type="button" id="btn-batal-petani" onclick="resetFormPetani()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-petani" class="flex flex-col gap-3.5">
      <input type="hidden" id="petani_id">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Kode Anggota</span>
        <input type="text" id="kode_petani" placeholder="PTN-004" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Nama Lengkap Petani</span>
        <input type="text" id="nama_petani" placeholder="Contoh: Asep Saepudin" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Kelompok Tani (Poktan)</span>
        <select id="poktan_petani" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="Poktan Tani Makmur">Poktan Tani Makmur</option>
          <option value="Poktan Sri Rejeki">Poktan Sri Rejeki</option>
          <option value="Poktan Subur Jaya">Poktan Subur Jaya</option>
          <option value="Poktan Harapan Tani">Poktan Harapan Tani</option>
        </select>
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Dusun / Blok Sawah</span>
        <input type="text" id="dusun_petani" placeholder="Dusun Krajan RT 02" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <div class="grid grid-cols-2 gap-3">
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Luas Lahan (Ha)</span>
          <input type="number" id="luas_lahan" min="0.05" step="0.05" placeholder="0.75" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Status</span>
          <select id="status_petani" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
          </select>
        </label>
      </div>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Nomor HP / WhatsApp</span>
        <input type="text" id="no_hp_petani" placeholder="081234567890" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
      </label>
      <button type="submit" id="btn-submit-petani" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
        Simpan Data Petani
      </button>
    </form>
  </div>

  <!-- Tabel Read, Search, Update, Delete Petani Terdaftar -->
  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h2 class="font-title text-title-lg text-on-surface">Daftar Petani Mitra Lumbung</h2>
        <p class="font-body text-body-sm text-on-surface-variant">Total <span id="jumlah-petani-aktif" class="font-semibold text-primary">3</span> petani mitra terdaftar</p>
      </div>
      <input type="text" id="cari-petani" oninput="renderPetani()" placeholder="Cari nama, kode, atau poktan..." class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm sm:w-64">
    </div>

    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Kode</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Nama &amp; Kontak</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Poktan &amp; Dusun</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Lahan</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Status</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-petani" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
let daftarPetani = [
  { id: 1, kode: 'PTN-001', nama: 'Budi Santoso', poktan: 'Poktan Tani Makmur', dusun: 'Dusun Krajan RT 02', luas: 0.85, hp: '081220458811', status: 'Aktif' },
  { id: 2, kode: 'PTN-002', nama: 'Suryadi', poktan: 'Poktan Sri Rejeki', dusun: 'Dusun Sawah Indah RT 01', luas: 1.20, hp: '085794112233', status: 'Aktif' },
  { id: 3, kode: 'PTN-003', nama: 'Encep Ruhiyat', poktan: 'Poktan Subur Jaya', dusun: 'Dusun Mekar Sari RT 04', luas: 0.60, hp: '082117890045', status: 'Aktif' }
];

function renderPetani() {
  const keyword = (document.getElementById('cari-petani')?.value || '').toLowerCase();
  const hasil = daftarPetani.filter(p =>
    p.nama.toLowerCase().includes(keyword) ||
    p.kode.toLowerCase().includes(keyword) ||
    p.poktan.toLowerCase().includes(keyword) ||
    p.dusun.toLowerCase().includes(keyword)
  );

  document.getElementById('jumlah-petani-aktif').innerText = daftarPetani.length;

  document.getElementById('tbody-petani').innerHTML = hasil.map(p => `
    <tr class="hover:bg-surface-container-low">
      <td class="px-5 py-4 font-mono text-mono-md font-semibold whitespace-nowrap">${p.kode}</td>
      <td class="px-5 py-4">
        <div class="font-body text-body-md font-medium text-on-surface">${p.nama}</div>
        <div class="font-mono text-body-sm text-on-surface-variant">${p.hp}</div>
      </td>
      <td class="px-5 py-4">
        <div class="font-body text-body-md text-on-surface">${p.poktan}</div>
        <div class="font-body text-body-sm text-on-surface-variant">${p.dusun}</div>
      </td>
      <td class="px-5 py-4 text-right font-mono text-mono-md tabular-nums">${Number(p.luas).toFixed(2)} Ha</td>
      <td class="px-5 py-4">
        <span class="px-2.5 py-1 rounded-full ${p.status === 'Aktif' ? 'bg-primary-container text-on-primary-container' : 'bg-error-container text-on-error-container'} font-label text-label-sm">
          ${p.status}
        </span>
      </td>
      <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
        <button onclick="editPetani(${p.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
        <button onclick="hapusPetani(${p.id})" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Hapus</button>
      </td>
    </tr>
  `).join('');
}

document.getElementById('form-petani').addEventListener('submit', function(e) {
  e.preventDefault();
  const id = document.getElementById('petani_id').value;
  const payload = {
    kode: document.getElementById('kode_petani').value.trim(),
    nama: document.getElementById('nama_petani').value.trim(),
    poktan: document.getElementById('poktan_petani').value,
    dusun: document.getElementById('dusun_petani').value.trim(),
    luas: parseFloat(document.getElementById('luas_lahan').value),
    status: document.getElementById('status_petani').value,
    hp: document.getElementById('no_hp_petani').value.trim(),
  };

  if (id) {
    const idx = daftarPetani.findIndex(x => x.id == id);
    if (idx !== -1) daftarPetani[idx] = { ...daftarPetani[idx], ...payload };
    tampilAlertPetani('Data petani terdaftar berhasil diperbarui.');
  } else {
    daftarPetani.unshift({ id: Date.now(), ...payload });
    tampilAlertPetani('Petani mitra baru berhasil didaftarkan.');
  }

  resetFormPetani();
  renderPetani();
});

function editPetani(id) {
  const p = daftarPetani.find(x => x.id === id);
  if (!p) return;
  document.getElementById('petani_id').value = p.id;
  document.getElementById('kode_petani').value = p.kode;
  document.getElementById('nama_petani').value = p.nama;
  document.getElementById('poktan_petani').value = p.poktan;
  document.getElementById('dusun_petani').value = p.dusun;
  document.getElementById('luas_lahan').value = p.luas;
  document.getElementById('status_petani').value = p.status;
  document.getElementById('no_hp_petani').value = p.hp;
  document.getElementById('petani-form-title').innerText = 'Ubah Data Petani';
  document.getElementById('btn-submit-petani').innerText = 'Simpan Perubahan';
  document.getElementById('btn-batal-petani').hidden = false;
}

function hapusPetani(id) {
  if (!confirm('Hapus data petani ini dari daftar mitra lumbung?')) return;
  daftarPetani = daftarPetani.filter(x => x.id !== id);
  tampilAlertPetani('Data petani berhasil dihapus.');
  renderPetani();
}

function resetFormPetani() {
  document.getElementById('form-petani').reset();
  document.getElementById('petani_id').value = '';
  document.getElementById('petani-form-title').innerText = 'Daftarkan Petani Baru';
  document.getElementById('btn-submit-petani').innerText = 'Simpan Data Petani';
  document.getElementById('btn-batal-petani').hidden = true;
}

function tampilAlertPetani(msg) {
  document.getElementById('alert-petani').innerHTML = `<div class="p-3.5 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-md">${msg}</div>`;
}

renderPetani();
</script>
@endpush
