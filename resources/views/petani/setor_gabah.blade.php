@extends('layouts.app')
@section('title', 'Setor Gabah Panen')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Kelola Setoran Gabah Panen</h1>
    <p class="font-body text-body-md text-on-surface-variant">Ajukan, ubah, atau batalkan jadwal penyetoran gabah hasil panen ke lumbung desa</p>
  </div>
  <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:bg-surface-container transition-colors">
    <span class="material-symbols-outlined text-title-sm">arrow_back</span>
    <span>Kembali ke Dashboard</span>
  </a>
</header>

<section aria-label="Ringkasan Setoran Petani" class="grid grid-cols-1 sm:grid-cols-3 gap-4 print:hidden">
  <div class="bg-surface border border-outline-variant rounded-md p-4 flex items-center justify-between gap-3">
    <div>
      <p class="font-body text-body-sm text-on-surface-variant">Total Gabah Terverifikasi</p>
      <p id="kpi-total-gabah" class="font-headline text-headline-sm text-on-surface tabular-nums">-</p>
    </div>
    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-primary-container text-primary">
      <span class="material-symbols-outlined text-title-lg">grass</span>
    </span>
  </div>
  <div class="bg-surface border border-outline-variant rounded-md p-4 flex items-center justify-between gap-3">
    <div>
      <p class="font-body text-body-sm text-on-surface-variant">Saldo Hak Beras Saat Ini</p>
      <p id="kpi-saldo-beras" class="font-headline text-headline-sm text-primary tabular-nums">-</p>
    </div>
    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-secondary-container text-secondary">
      <span class="material-symbols-outlined text-title-lg">rice_bowl</span>
    </span>
  </div>
  <div class="bg-surface border border-outline-variant rounded-md p-4 flex items-center justify-between gap-3">
    <div>
      <p class="font-body text-body-sm text-on-surface-variant">Antrean Menunggu Verifikasi</p>
      <p id="kpi-antrean-setor" class="font-headline text-headline-sm text-secondary tabular-nums">-</p>
    </div>
    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-tertiary-container text-tertiary">
      <span class="material-symbols-outlined text-title-lg">hourglass_top</span>
    </span>
  </div>
</section>

<div id="alert-box" class="print:hidden"></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start print:hidden">
  <!-- Form Create & Update -->
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <div>
        <h2 id="form-title" class="font-title text-title-lg text-on-surface">Ajukan Setoran Baru</h2>
        <p id="form-subtitle" class="font-body text-body-sm text-on-surface-variant">Data tersimpan ke database lumbung desa</p>
      </div>
      <button type="button" id="btn-batal-edit" onclick="resetFormSetoran()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-setor" class="flex flex-col gap-3.5">
      <input type="hidden" id="edit_id">

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Tanggal Panen / Setor</span>
        <input type="date" id="deposit_date" value="{{ date('Y-m-d') }}" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md bg-surface focus:border-primary focus:ring-primary">
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Gudang Tujuan (Preferensi)</span>
        <select id="warehouse_id" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md bg-surface focus:border-primary focus:ring-primary">
          <option value="">Tentukan oleh Pengurus Lumbung</option>
        </select>
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Varietas Padi</span>
        <select id="jenis_beras_id" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md bg-surface focus:border-primary focus:ring-primary">
          <option value="">Memuat varietas...</option>
        </select>
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Perkiraan Berat Gabah (Kg)</span>
        <input type="number" id="estimated_gabah_kg" min="1" step="0.1" placeholder="Contoh: 250" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md bg-surface focus:border-primary focus:ring-primary">
      </label>

      <div class="p-3 rounded-DEFAULT bg-background border border-outline-variant flex items-center justify-between gap-2">
        <div class="flex flex-col">
          <span class="font-label text-label-sm text-on-surface-variant">Estimasi Hasil Beras</span>
          <span id="estimasi-rendemen-label" class="font-body text-body-sm text-on-surface-variant">Rendemen acuan ~64%</span>
        </div>
        <span id="estimasi-beras-kg" class="font-mono text-title-md font-bold text-primary tabular-nums">0 Kg</span>
      </div>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Catatan Lokasi Lahan</span>
        <input type="text" id="land_location_note" maxlength="200" placeholder="Blok Sawah Timur RT 02" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md bg-surface focus:border-primary focus:ring-primary">
      </label>

      <button type="submit" id="btn-submit" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors disabled:opacity-60">
        Simpan Pengajuan Setoran
      </button>
    </form>
  </div>

  <!-- Tabel Read, Update, Delete -->
  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-3">
      <div>
        <h2 class="font-title text-title-lg text-on-surface">Daftar Pengajuan Setoran Gabah</h2>
        <p class="font-body text-body-sm text-on-surface-variant">Hanya pengajuan berstatus Menunggu Verifikasi yang dapat diubah atau dibatalkan</p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <input type="search" id="search-setor" placeholder="Cari kode / lokasi..." oninput="renderSetoran()" class="px-3 py-1.5 rounded-DEFAULT border border-outline-variant font-body text-body-sm bg-surface w-44">
        <select id="filter-status" onchange="muatSetoran()" class="px-3 py-1.5 rounded-DEFAULT border border-outline-variant font-body text-body-sm bg-surface">
          <option value="">Semua Status</option>
          <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
          <option value="Selesai Digiling">Selesai Digiling</option>
          <option value="Ditolak">Ditolak</option>
        </select>
      </div>
    </div>

    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Kode &amp; Tanggal</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Varietas &amp; Gudang</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Gabah / Beras</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Status</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-setor" class="divide-y divide-outline-variant">
          <tr>
            <td colspan="5" class="px-5 py-8 text-center font-body text-body-md text-on-surface-variant">Memuat data setoran gabah...</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Modal Struk Digital Setoran -->
<div id="modal-struk-setor" hidden class="fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
  <div class="bg-surface border border-outline-variant rounded-lg max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
    <div class="flex items-start justify-between border-b border-outline-variant pb-3">
      <div>
        <h3 class="font-headline text-title-lg text-on-surface">Struk Digital Setoran Gabah</h3>
        <p class="font-body text-body-sm text-on-surface-variant">e-Leuit Lumbung Padi Desa</p>
      </div>
      <button type="button" onclick="tutupModalStruk()" class="text-on-surface-variant hover:text-on-surface print:hidden" aria-label="Tutup">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <div id="struk-setor-body" class="flex flex-col gap-2 text-body-md"></div>
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-outline-variant print:hidden">
      <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md">
        <span class="material-symbols-outlined text-title-sm">print</span>
        <span>Cetak Struk</span>
      </button>
      <button type="button" onclick="tutupModalStruk()" class="px-4 py-2 rounded-DEFAULT border border-outline-variant font-label text-label-md text-on-surface hover:bg-surface-container">Tutup</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let dataSetoran = [];
let daftarVarietas = [];
let daftarGudang = [];

function esc(val) {
  return String(val ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

function formatKg(val) {
  const num = Number(val || 0);
  return num.toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' Kg';
}

function tampilAlert(msg, type = 'success') {
  const classes = type === 'error'
    ? 'bg-error-container text-on-error-container border border-error/20'
    : 'bg-primary-container text-on-primary-container border border-primary/20';
  document.getElementById('alert-box').innerHTML = `
    <div class="p-3.5 rounded-DEFAULT ${classes} font-body text-body-md flex items-center justify-between gap-3">
      <span>${esc(msg)}</span>
      <button type="button" onclick="this.parentElement.remove()" class="text-current font-label text-label-sm hover:underline">Tutup</button>
    </div>`;
}

function extractApiError(err, fallback = 'Terjadi kesalahan saat memproses data.') {
  if (err?.response?.status === 401) {
    return 'Sesi token API tidak valid atau kedaluwarsa. Silakan keluar dan masuk kembali.';
  }
  const data = err?.response?.data;
  if (data?.errors) {
    return Object.values(data.errors).flat().join(' ');
  }
  return data?.message || fallback;
}

function badgeStatus(status) {
  if (status === 'Selesai Digiling') {
    return '<span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm whitespace-nowrap">Selesai Digiling</span>';
  }
  if (status === 'Ditolak') {
    return '<span class="px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-label text-label-sm whitespace-nowrap">Ditolak</span>';
  }
  return '<span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm whitespace-nowrap">Menunggu Verifikasi</span>';
}

function updateEstimasiBeras() {
  const varietyId = document.getElementById('jenis_beras_id').value;
  const gabah = parseFloat(document.getElementById('estimated_gabah_kg').value) || 0;
  const variety = daftarVarietas.find(v => String(v.id) === String(varietyId));
  const rate = variety && variety.default_yield_rate ? Number(variety.default_yield_rate) : 0.64;
  const est = gabah * rate;
  document.getElementById('estimasi-rendemen-label').innerText = `Rendemen acuan ${(rate * 100).toFixed(1)}%`;
  document.getElementById('estimasi-beras-kg').innerText = formatKg(est);
}

function renderDropdowns() {
  const selectVar = document.getElementById('jenis_beras_id');
  const prevVar = selectVar.value;
  selectVar.innerHTML = daftarVarietas.length
    ? daftarVarietas.map(v => `<option value="${v.id}">${esc(v.nama_jenis)} (${esc(v.kualitas)})</option>`).join('')
    : '<option value="">Belum ada varietas</option>';
  if (prevVar && daftarVarietas.some(v => String(v.id) === String(prevVar))) {
    selectVar.value = prevVar;
  }

  const selectGdg = document.getElementById('warehouse_id');
  const prevGdg = selectGdg.value;
  selectGdg.innerHTML = '<option value="">Tentukan oleh Pengurus Lumbung</option>' +
    daftarGudang.map(g => `<option value="${g.id}">${esc(g.nama_gudang)}</option>`).join('');
  if (prevGdg && daftarGudang.some(g => String(g.id) === String(prevGdg))) {
    selectGdg.value = prevGdg;
  }

  updateEstimasiBeras();
}

function updateKpi(metrics, pendingCount = null) {
  if (metrics) {
    document.getElementById('kpi-total-gabah').innerText = formatKg(metrics.total_gabah_kg);
    document.getElementById('kpi-saldo-beras').innerText = formatKg(metrics.rice_balance_kg);
  }
  const antrean = pendingCount !== null
    ? pendingCount
    : dataSetoran.filter(x => x.status === 'Menunggu Verifikasi').length;
  document.getElementById('kpi-antrean-setor').innerText = `${antrean} Setoran`;
}

function muatSetoran() {
  const status = document.getElementById('filter-status').value;
  axios.get('/api/setoran-gabah', { params: status ? { status } : {} })
    .then(res => {
      dataSetoran = res.data.data || [];
      if (Array.isArray(res.data.varieties)) daftarVarietas = res.data.varieties;
      if (Array.isArray(res.data.warehouses)) daftarGudang = res.data.warehouses;
      renderDropdowns();
      updateKpi(res.data.farmer_metrics, res.data.pending_deposits_count ?? null);
      renderSetoran();
    })
    .catch(err => {
      document.getElementById('tbody-setor').innerHTML = `
        <tr><td colspan="5" class="px-5 py-8 text-center font-body text-body-md text-error">${esc(extractApiError(err, 'Gagal memuat data setoran gabah.'))}</td></tr>`;
    });
}

function renderSetoran() {
  const tbody = document.getElementById('tbody-setor');
  const q = (document.getElementById('search-setor').value || '').trim().toLowerCase();

  const rows = dataSetoran.filter(item => {
    if (!q) return true;
    return [
      item.deposit_code,
      item.jenis_beras?.nama_jenis,
      item.warehouse?.nama_gudang,
      item.land_location_note,
      item.notes
    ].some(val => String(val || '').toLowerCase().includes(q));
  });

  if (!rows.length) {
    tbody.innerHTML = `
      <tr>
        <td colspan="5" class="px-5 py-10 text-center font-body text-body-md text-on-surface-variant">
          Belum ada data pengajuan setoran gabah yang sesuai filter.
        </td>
      </tr>`;
    return;
  }

  tbody.innerHTML = rows.map(item => {
    const namaVarietas = item.jenis_beras?.nama_jenis || '-';
    const namaGudang = item.warehouse?.nama_gudang || 'Menunggu penentuan pengurus';
    const isPending = item.status === 'Menunggu Verifikasi';
    const gabahDisplay = item.status === 'Selesai Digiling' && item.actual_gabah_kg !== null
      ? item.actual_gabah_kg
      : item.estimated_gabah_kg;
    const berasInfo = item.status === 'Selesai Digiling' && item.rice_yield_kg !== null
      ? `<div class="font-mono text-body-sm text-primary font-semibold tabular-nums">→ ${formatKg(item.rice_yield_kg)} beras</div>`
      : `<div class="font-body text-body-sm text-on-surface-variant">Perkiraan awal</div>`;
    const noteLine = item.status === 'Ditolak' && item.notes
      ? `<div class="font-body text-body-sm text-error">Catatan: ${esc(item.notes)}</div>`
      : '';

    return `
      <tr class="hover:bg-surface-container-low">
        <td class="px-4 py-4 align-top whitespace-nowrap">
          <div class="font-mono text-label-md font-semibold text-on-surface">${esc(item.deposit_code)}</div>
          <div class="font-mono text-body-sm text-on-surface-variant">${esc(item.deposit_date)}</div>
        </td>
        <td class="px-4 py-4 align-top">
          <div class="font-body text-body-md font-medium text-on-surface">${esc(namaVarietas)}</div>
          <div class="font-body text-body-sm text-on-surface-variant">${esc(namaGudang)} • ${esc(item.land_location_note || '-')}</div>
          ${noteLine}
        </td>
        <td class="px-4 py-4 align-top text-right whitespace-nowrap">
          <div class="font-mono text-mono-md font-semibold tabular-nums">${formatKg(gabahDisplay)}</div>
          ${berasInfo}
        </td>
        <td class="px-4 py-4 align-top">${badgeStatus(item.status)}</td>
        <td class="px-4 py-4 align-top text-right whitespace-nowrap">
          <div class="inline-flex items-center gap-1.5">
            <button type="button" onclick="lihatStruk(${item.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-on-surface">Struk</button>
            ${isPending ? `
              <button type="button" onclick="editSetoran(${item.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
              <button type="button" onclick="hapusSetoran(${item.id}, '${esc(item.deposit_code)}')" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Batal</button>
            ` : ''}
          </div>
        </td>
      </tr>`;
  }).join('');
}

document.getElementById('jenis_beras_id').addEventListener('change', updateEstimasiBeras);
document.getElementById('estimated_gabah_kg').addEventListener('input', updateEstimasiBeras);

document.getElementById('form-setor').addEventListener('submit', function(e) {
  e.preventDefault();
  const editId = document.getElementById('edit_id').value;
  const btn = document.getElementById('btn-submit');
  btn.disabled = true;

  const payload = {
    deposit_date: document.getElementById('deposit_date').value,
    warehouse_id: document.getElementById('warehouse_id').value || null,
    jenis_beras_id: document.getElementById('jenis_beras_id').value,
    estimated_gabah_kg: parseFloat(document.getElementById('estimated_gabah_kg').value),
    land_location_note: document.getElementById('land_location_note').value.trim() || null,
  };

  const req = editId
    ? axios.put(`/api/setoran-gabah/${editId}`, payload)
    : axios.post('/api/setoran-gabah', payload);

  req.then(res => {
    tampilAlert(res.data.message || 'Data setoran berhasil disimpan.', 'success');
    resetFormSetoran();
    muatSetoran();
  }).catch(err => {
    tampilAlert(extractApiError(err, 'Gagal menyimpan pengajuan setoran.'), 'error');
  }).finally(() => {
    btn.disabled = false;
  });
});

function editSetoran(id) {
  const item = dataSetoran.find(x => x.id === id);
  if (!item) return;
  document.getElementById('edit_id').value = item.id;
  document.getElementById('deposit_date').value = item.deposit_date;
  document.getElementById('warehouse_id').value = item.warehouse_id || '';
  document.getElementById('jenis_beras_id').value = item.jenis_beras_id;
  document.getElementById('estimated_gabah_kg').value = item.estimated_gabah_kg;
  document.getElementById('land_location_note').value = item.land_location_note || '';
  document.getElementById('form-title').innerText = `Ubah ${item.deposit_code}`;
  document.getElementById('form-subtitle').innerText = 'Perbarui jadwal sebelum diverifikasi pengurus';
  document.getElementById('btn-submit').innerText = 'Simpan Perubahan';
  document.getElementById('btn-batal-edit').hidden = false;
  updateEstimasiBeras();
  document.getElementById('form-setor').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function hapusSetoran(id, code) {
  if (!confirm(`Batalkan dan hapus pengajuan setoran ${code}?`)) return;
  axios.delete(`/api/setoran-gabah/${id}`)
    .then(res => {
      tampilAlert(res.data.message || 'Pengajuan setoran berhasil dibatalkan.', 'success');
      if (String(document.getElementById('edit_id').value) === String(id)) {
        resetFormSetoran();
      }
      muatSetoran();
    })
    .catch(err => {
      tampilAlert(extractApiError(err, 'Gagal membatalkan pengajuan setoran.'), 'error');
    });
}

function lihatStruk(id) {
  axios.get(`/api/setoran-gabah/${id}`)
    .then(res => {
      const d = res.data.data;
      const rows = [
        ['Kode Setoran', `<span class="font-mono font-semibold">${esc(d.deposit_code)}</span>`],
        ['Nama Petani', esc(d.farmer?.name || '-')],
        ['Poktan / Dusun', esc(`${d.farmer?.kelompok_tani || '-'} / ${d.farmer?.dusun || '-'}`)],
        ['Tanggal Setor', `<span class="font-mono">${esc(d.deposit_date)}</span>`],
        ['Varietas Padi', esc(d.jenis_beras?.nama_jenis || '-')],
        ['Gudang Tujuan', esc(d.warehouse?.nama_gudang || 'Menunggu penentuan pengurus')],
        ['Lokasi Lahan', esc(d.land_location_note || '-')],
        ['Estimasi Gabah', `<span class="font-mono">${formatKg(d.estimated_gabah_kg)}</span>`],
        ['Gabah Aktual', d.actual_gabah_kg !== null ? `<span class="font-mono font-semibold">${formatKg(d.actual_gabah_kg)}</span>` : '-'],
        ['Hasil Beras', d.rice_yield_kg !== null ? `<span class="font-mono font-bold text-primary">${formatKg(d.rice_yield_kg)}</span>` : '-'],
        ['Status', badgeStatus(d.status)],
        ['Diverifikasi Oleh', esc(d.verifier?.name || '-')],
        ['Catatan', esc(d.notes || '-')],
      ];
      document.getElementById('struk-setor-body').innerHTML = rows.map(([k, v]) => `
        <div class="flex items-start justify-between gap-4 py-1.5 border-b border-outline-variant/60 last:border-0">
          <span class="font-label text-label-md text-on-surface-variant">${k}</span>
          <span class="font-body text-body-md text-on-surface text-right">${v}</span>
        </div>`).join('');
      document.getElementById('modal-struk-setor').hidden = false;
    })
    .catch(err => {
      tampilAlert(extractApiError(err, 'Gagal memuat detail struk setoran.'), 'error');
    });
}

function tutupModalStruk() {
  document.getElementById('modal-struk-setor').hidden = true;
}

function resetFormSetoran() {
  document.getElementById('form-setor').reset();
  document.getElementById('edit_id').value = '';
  document.getElementById('deposit_date').value = new Date().toISOString().split('T')[0];
  document.getElementById('form-title').innerText = 'Ajukan Setoran Baru';
  document.getElementById('form-subtitle').innerText = 'Data tersimpan ke database lumbung desa';
  document.getElementById('btn-submit').innerText = 'Simpan Pengajuan Setoran';
  document.getElementById('btn-batal-edit').hidden = true;
  if (daftarVarietas.length) document.getElementById('jenis_beras_id').value = daftarVarietas[0].id;
  updateEstimasiBeras();
}

document.addEventListener('DOMContentLoaded', muatSetoran);
</script>
@endpush
