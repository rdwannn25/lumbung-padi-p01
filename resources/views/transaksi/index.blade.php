@extends('layouts.app')
@section('title', 'Transaksi Penerimaan & Penyaluran Beras')

@section('content')
  <header class="flex flex-col gap-1">
    <h1 class="font-headline text-headline-md text-on-surface">Transaksi Penerimaan &amp; Penyaluran Beras</h1>
    <p class="font-body text-body-md text-on-surface-variant">Catat mutasi masuk/keluar beras dengan validasi stok otomatis</p>
  </header>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
      <h2 class="font-title text-title-lg text-on-surface">Catat Transaksi</h2>
      <div id="alert-transaksi"></div>
      <form id="form-transaksi" class="flex flex-col gap-3.5">
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Tanggal Transaksi</span>
          <input type="date" id="tanggal_transaksi" value="{{ date('Y-m-d') }}" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Gudang</span>
          <select id="gudang_id" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md"></select>
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Jenis Beras</span>
          <select id="jenis_beras_id" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md"></select>
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Jenis Transaksi</span>
          <select id="jenis_transaksi" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="masuk">Penerimaan Beras (Masuk)</option>
            <option value="keluar">Penyaluran Beras (Keluar)</option>
          </select>
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Jumlah (Kg)</span>
          <input type="number" step="0.01" id="jumlah_kg" placeholder="Contoh: 40 atau 110" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Asal Pemasok / Tujuan Penerima</span>
          <input type="text" id="pihak_terkait" placeholder="Poktan Tani Makmur / Warga RW 01" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Keterangan</span>
          <input type="text" id="keterangan" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        </label>
        <button type="submit" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors duration-state-change">Proses Transaksi</button>
      </form>
    </div>

    <div class="lg:col-span-8 flex flex-col gap-6">
      <div class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col gap-3">
        <h2 class="font-title text-title-md text-on-surface">Status Stok Gudang Saat Ini</h2>
        <div id="ringkasan-stok" class="flex flex-col gap-2"></div>
      </div>

      <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
        <div class="p-4 border-b border-outline-variant">
          <h2 class="font-title text-title-md text-on-surface">Riwayat Transaksi</h2>
        </div>
        <div class="w-full overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container-low border-b border-outline-variant">
              <tr>
                <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Kode &amp; Tanggal</th>
                <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Gudang</th>
                <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Jenis Beras</th>
                <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Mutasi</th>
                <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Jumlah</th>
                <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Pihak Terkait</th>
              </tr>
            </thead>
            <tbody id="tabel-transaksi" class="divide-y divide-outline-variant"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
function muatDropdownDanStok() {
  axios.get('/api/gudang').then(res => {
    const select = document.getElementById('gudang_id');
    const box = document.getElementById('ringkasan-stok');
    select.innerHTML = '';
    box.innerHTML = '';
    res.data.data.forEach(g => {
      select.innerHTML += `<option value="${g.id}">${g.kode_gudang} - ${g.nama_gudang} (Sisa: ${g.stok_saat_ini} Kg)</option>`;
      const badge = g.stok_saat_ini < g.batas_minimum
        ? `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm">PERINGATAN (&lt; ${g.batas_minimum} Kg)</span>`
        : `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Aman</span>`;
      box.innerHTML += `<div class="p-3 rounded-DEFAULT bg-surface-container-low border border-outline-variant flex items-center justify-between gap-2">
        <span class="font-title text-title-sm text-on-surface">${g.nama_gudang}</span>
        <span class="flex items-center gap-2 font-mono text-mono-md tabular-nums">Sisa: <strong>${g.stok_saat_ini} Kg</strong> ${badge}</span>
      </div>`;
    });
  });

  axios.get('/api/jenis-beras').then(res => {
    const select = document.getElementById('jenis_beras_id');
    select.innerHTML = '';
    res.data.data.forEach(b => {
      select.innerHTML += `<option value="${b.id}">${b.kode_jenis} - ${b.nama_jenis}</option>`;
    });
  });
}

function muatTransaksi() {
  axios.get('/api/transaksi').then(res => {
    const tbody = document.getElementById('tabel-transaksi');
    tbody.innerHTML = '';
    res.data.data.forEach(t => {
      const badge = t.jenis_transaksi === 'masuk'
        ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-info-container text-on-info-container font-label text-label-sm">MASUK</span>'
        : '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">KELUAR</span>';
      tbody.innerHTML += `
        <tr class="hover:bg-surface-container-low transition-colors duration-state-change">
          <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface whitespace-nowrap">${t.kode_transaksi}<br><span class="font-body text-body-sm text-on-surface-variant">${t.tanggal_transaksi}</span></td>
          <td class="px-4 py-3.5 font-body text-body-md text-on-surface">${t.gudang.nama_gudang}</td>
          <td class="px-4 py-3.5 font-body text-body-md text-on-surface">${t.jenis_beras.nama_jenis}</td>
          <td class="px-4 py-3.5">${badge}</td>
          <td class="px-4 py-3.5 text-right font-mono text-mono-md text-on-surface font-bold tabular-nums whitespace-nowrap">${t.jumlah_kg} Kg</td>
          <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">${t.pihak_terkait}</td>
        </tr>
      `;
    });
  });
}

document.getElementById('form-transaksi').addEventListener('submit', function(e) {
  e.preventDefault();
  const payload = {
    tanggal_transaksi: document.getElementById('tanggal_transaksi').value,
    gudang_id: document.getElementById('gudang_id').value,
    jenis_beras_id: document.getElementById('jenis_beras_id').value,
    jenis_transaksi: document.getElementById('jenis_transaksi').value,
    jumlah_kg: document.getElementById('jumlah_kg').value,
    pihak_terkait: document.getElementById('pihak_terkait').value,
    keterangan: document.getElementById('keterangan').value,
  };

  axios.post('/api/transaksi', payload)
    .then(res => {
      const boxClass = res.data.peringatan_minimum
        ? 'bg-secondary-container text-on-secondary-container'
        : 'bg-primary-container text-on-primary-container';
      document.getElementById('alert-transaksi').innerHTML = `<div class="p-3 rounded-DEFAULT ${boxClass} font-body text-body-sm">${res.data.message}</div>`;
      document.getElementById('jumlah_kg').value = '';
      muatDropdownDanStok();
      muatTransaksi();
    })
    .catch(err => {
      const pesan = err.response?.data?.message || 'Transaksi gagal diproses.';
      document.getElementById('alert-transaksi').innerHTML = `<div class="p-3 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-sm">${pesan}</div>`;
    });
});

document.addEventListener('DOMContentLoaded', () => {
  muatDropdownDanStok();
  muatTransaksi();
});
</script>
@endpush
