@extends('layouts.app')
@section('title', 'Penarikan Beras')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Pengajuan Penarikan Beras</h1>
    <p class="font-body text-body-md text-on-surface-variant">Kelola permohonan pengambilan saldo hak beras Anda dari lumbung desa</p>
  </div>
  <div class="px-4 py-2 rounded-DEFAULT bg-secondary-container text-on-secondary-container font-label text-label-md whitespace-nowrap">
    Saldo Tersedia: <strong id="badge-saldo-tersedia" class="font-mono tabular-nums">-</strong>
  </div>
</header>

<section aria-label="Ringkasan Saldo Hak Beras" class="grid grid-cols-1 sm:grid-cols-3 gap-4 print:hidden">
  <div class="bg-surface border border-outline-variant rounded-md p-4 flex items-center justify-between gap-3">
    <div>
      <p class="font-body text-body-sm text-on-surface-variant">Total Saldo Hak Beras</p>
      <p id="kpi-saldo-total" class="font-headline text-headline-sm text-on-surface tabular-nums">-</p>
    </div>
    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-primary-container text-primary">
      <span class="material-symbols-outlined text-title-lg">account_balance_wallet</span>
    </span>
  </div>
  <div class="bg-surface border border-outline-variant rounded-md p-4 flex items-center justify-between gap-3">
    <div>
      <p class="font-body text-body-sm text-on-surface-variant">Sedang Diajukan (Menunggu)</p>
      <p id="kpi-saldo-direservasi" class="font-headline text-headline-sm text-secondary tabular-nums">-</p>
    </div>
    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-secondary-container text-secondary">
      <span class="material-symbols-outlined text-title-lg">pending_actions</span>
    </span>
  </div>
  <div class="bg-surface border border-outline-variant rounded-md p-4 flex items-center justify-between gap-3">
    <div>
      <p class="font-body text-body-sm text-on-surface-variant">Bisa Diajukan Sekarang</p>
      <p id="kpi-saldo-tersedia" class="font-headline text-headline-sm text-primary tabular-nums">-</p>
    </div>
    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-tertiary-container text-tertiary">
      <span class="material-symbols-outlined text-title-lg">shopping_bag</span>
    </span>
  </div>
</section>

<div id="alert-tarik" class="print:hidden"></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start print:hidden">
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <div>
        <h2 id="tarik-title" class="font-title text-title-lg text-on-surface">Ajukan Penarikan Baru</h2>
        <p id="tarik-subtitle" class="font-body text-body-sm text-on-surface-variant">Tanggal pengajuan tercatat otomatis oleh sistem</p>
      </div>
      <button type="button" id="btn-batal-tarik" onclick="resetFormTarik()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-tarik" class="flex flex-col gap-3.5">
      <input type="hidden" id="tarik_edit_id">

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Gudang Pengambilan (Preferensi)</span>
        <select id="tarik_warehouse_id" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md bg-surface focus:border-secondary focus:ring-secondary">
          <option value="">Tentukan oleh Pengurus Lumbung</option>
        </select>
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Preferensi Jenis Beras (Opsional)</span>
        <select id="tarik_jenis_beras_id" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md bg-surface focus:border-secondary focus:ring-secondary">
          <option value="">Sesuai ketersediaan gudang</option>
        </select>
      </label>

      <label class="flex flex-col gap-1">
        <div class="flex items-center justify-between">
          <span class="font-label text-label-md text-on-surface">Jumlah Beras Diambil (Kg)</span>
          <span id="hint-max-tarik" class="font-label text-label-sm text-on-surface-variant">Maks: -</span>
        </div>
        <input type="number" id="tarik_requested_kg" min="0.5" step="0.5" placeholder="Contoh: 50" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md bg-surface focus:border-secondary focus:ring-secondary">
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Keperluan / Catatan</span>
        <input type="text" id="tarik_notes" maxlength="255" placeholder="Konsumsi rumah tangga" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md bg-surface focus:border-secondary focus:ring-secondary">
      </label>

      <button type="submit" id="btn-submit-tarik" class="w-full px-4 py-2.5 rounded-DEFAULT bg-secondary text-on-secondary hover:bg-secondary-hover font-label text-label-lg transition-colors disabled:opacity-60">
        Kirim Permohonan Penarikan
      </button>
    </form>
  </div>

  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-3">
      <div>
        <h2 class="font-title text-title-lg text-on-surface">Daftar Permohonan Penarikan Beras</h2>
        <p class="font-body text-body-sm text-on-surface-variant">Saldo otomatis direservasi selama menunggu persetujuan pengurus</p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <input type="search" id="search-tarik" placeholder="Cari kode / keperluan..." oninput="renderPenarikan()" class="px-3 py-1.5 rounded-DEFAULT border border-outline-variant font-body text-body-sm bg-surface w-44">
        <select id="filter-status-tarik" onchange="muatPenarikan()" class="px-3 py-1.5 rounded-DEFAULT border border-outline-variant font-body text-body-sm bg-surface">
          <option value="">Semua Status</option>
          <option value="Menunggu Persetujuan">Menunggu Persetujuan</option>
          <option value="Disetujui">Disetujui</option>
          <option value="Ditolak">Ditolak</option>
        </select>
      </div>
    </div>

    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Kode &amp; Tanggal</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Gudang &amp; Keperluan</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Jumlah</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Status</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-tarik" class="divide-y divide-outline-variant">
          <tr>
            <td colspan="5" class="px-5 py-8 text-center font-body text-body-md text-on-surface-variant">Memuat data permohonan penarikan...</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Modal Detail / Struk Penarikan -->
<div id="modal-struk-tarik" hidden class="fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
  <div class="bg-surface border border-outline-variant rounded-lg max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
    <div class="flex items-start justify-between border-b border-outline-variant pb-3">
      <div>
        <h3 class="font-headline text-title-lg text-on-surface">Struk Permohonan Penarikan</h3>
        <p class="font-body text-body-sm text-on-surface-variant">e-Leuit Lumbung Padi Desa</p>
      </div>
      <button type="button" onclick="tutupModalTarik()" class="text-on-surface-variant hover:text-on-surface print:hidden" aria-label="Tutup">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <div id="struk-tarik-body" class="flex flex-col gap-2 text-body-md"></div>
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-outline-variant print:hidden">
      <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md">
        <span class="material-symbols-outlined text-title-sm">print</span>
        <span>Cetak Struk</span>
      </button>
      <button type="button" onclick="tutupModalTarik()" class="px-4 py-2 rounded-DEFAULT border border-outline-variant font-label text-label-md text-on-surface hover:bg-surface-container">Tutup</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let dataPenarikan = [];
let daftarGudangTarik = [];
let daftarVarietasTarik = [];
let availableBalanceKg = 0;
let editingOriginalKg = 0;

function esc(val) {
  return String(val ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

function formatKg(val) {
  return Number(val || 0).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' Kg';
}

function formatDate(iso) {
  if (!iso) return '-';
  return String(iso).slice(0, 10);
}

function tampilAlertTarik(msg, type = 'success') {
  const classes = type === 'error'
    ? 'bg-error-container text-on-error-container border border-error/20'
    : 'bg-primary-container text-on-primary-container border border-primary/20';
  document.getElementById('alert-tarik').innerHTML = `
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

function badgeStatusTarik(status) {
  if (status === 'Disetujui') {
    return '<span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm whitespace-nowrap">Disetujui &amp; Diambil</span>';
  }
  if (status === 'Ditolak') {
    return '<span class="px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-label text-label-sm whitespace-nowrap">Ditolak</span>';
  }
  return '<span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm whitespace-nowrap">Menunggu Persetujuan</span>';
}

function updateMaxHint() {
  const effectiveMax = Math.max(0, availableBalanceKg + editingOriginalKg);
  document.getElementById('hint-max-tarik').innerText = `Maks: ${formatKg(effectiveMax)}`;
  document.getElementById('tarik_requested_kg').max = effectiveMax > 0 ? effectiveMax : '';
}

function renderDropdownsTarik() {
  const selGdg = document.getElementById('tarik_warehouse_id');
  const prevGdg = selGdg.value;
  selGdg.innerHTML = '<option value="">Tentukan oleh Pengurus Lumbung</option>' +
    daftarGudangTarik.map(g => `<option value="${g.id}">${esc(g.nama_gudang)} (Stok: ${formatKg(g.stok_saat_ini)})</option>`).join('');
  if (prevGdg && daftarGudangTarik.some(g => String(g.id) === String(prevGdg))) selGdg.value = prevGdg;

  const selVar = document.getElementById('tarik_jenis_beras_id');
  const prevVar = selVar.value;
  selVar.innerHTML = '<option value="">Sesuai ketersediaan gudang</option>' +
    daftarVarietasTarik.map(v => `<option value="${v.id}">${esc(v.nama_jenis)}</option>`).join('');
  if (prevVar && daftarVarietasTarik.some(v => String(v.id) === String(prevVar))) selVar.value = prevVar;
}

function updateSaldoUI(metrics, reservedKg, availKg) {
  const total = Number(metrics?.rice_balance_kg ?? 0);
  const reserved = Number(reservedKg ?? 0);
  availableBalanceKg = Number(availKg ?? Math.max(0, total - reserved));
  document.getElementById('kpi-saldo-total').innerText = formatKg(total);
  document.getElementById('kpi-saldo-direservasi').innerText = formatKg(reserved);
  document.getElementById('kpi-saldo-tersedia').innerText = formatKg(availableBalanceKg);
  document.getElementById('badge-saldo-tersedia').innerText = formatKg(availableBalanceKg);
  updateMaxHint();
}

function muatPenarikan() {
  const status = document.getElementById('filter-status-tarik').value;
  axios.get('/api/penarikan-beras', { params: status ? { status } : {} })
    .then(res => {
      dataPenarikan = res.data.data || [];
      if (Array.isArray(res.data.warehouses)) daftarGudangTarik = res.data.warehouses;
      if (Array.isArray(res.data.varieties)) daftarVarietasTarik = res.data.varieties;
      renderDropdownsTarik();
      updateSaldoUI(res.data.farmer_metrics, res.data.reserved_pending_kg, res.data.available_balance_kg);
      renderPenarikan();
    })
    .catch(err => {
      document.getElementById('tbody-tarik').innerHTML = `
        <tr><td colspan="5" class="px-5 py-8 text-center font-body text-body-md text-error">${esc(extractApiError(err, 'Gagal memuat data penarikan beras.'))}</td></tr>`;
    });
}

function renderPenarikan() {
  const tbody = document.getElementById('tbody-tarik');
  const q = (document.getElementById('search-tarik').value || '').trim().toLowerCase();

  const rows = dataPenarikan.filter(item => {
    if (!q) return true;
    return [
      item.request_code,
      item.warehouse?.nama_gudang,
      item.jenis_beras?.nama_jenis,
      item.notes,
      item.decision_notes,
    ].some(val => String(val || '').toLowerCase().includes(q));
  });

  if (!rows.length) {
    tbody.innerHTML = `
      <tr>
        <td colspan="5" class="px-5 py-10 text-center font-body text-body-md text-on-surface-variant">
          Belum ada permohonan penarikan beras yang sesuai filter.
        </td>
      </tr>`;
    return;
  }

  tbody.innerHTML = rows.map(item => {
    const isPending = item.status === 'Menunggu Persetujuan';
    const gudangLabel = item.warehouse?.nama_gudang || 'Menunggu penentuan pengurus';
    const varietasLabel = item.jenis_beras?.nama_jenis ? ` • ${item.jenis_beras.nama_jenis}` : '';
    const decisionLine = item.decision_notes
      ? `<div class="font-body text-body-sm ${item.status === 'Ditolak' ? 'text-error' : 'text-primary'}">Keputusan: ${esc(item.decision_notes)}</div>`
      : '';

    return `
      <tr class="hover:bg-surface-container-low">
        <td class="px-4 py-4 align-top whitespace-nowrap">
          <div class="font-mono text-label-md font-semibold text-on-surface">${esc(item.request_code)}</div>
          <div class="font-mono text-body-sm text-on-surface-variant">${formatDate(item.created_at)}</div>
        </td>
        <td class="px-4 py-4 align-top">
          <div class="font-body text-body-md font-medium text-on-surface">${esc(gudangLabel)}${esc(varietasLabel)}</div>
          <div class="font-body text-body-sm text-on-surface-variant">${esc(item.notes || '-')}</div>
          ${decisionLine}
        </td>
        <td class="px-4 py-4 align-top text-right font-mono text-mono-md font-semibold tabular-nums whitespace-nowrap">
          ${formatKg(item.requested_kg)}
        </td>
        <td class="px-4 py-4 align-top">${badgeStatusTarik(item.status)}</td>
        <td class="px-4 py-4 align-top text-right whitespace-nowrap">
          <div class="inline-flex items-center gap-1.5">
            <button type="button" onclick="lihatStrukTarik(${item.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-on-surface">Struk</button>
            ${isPending ? `
              <button type="button" onclick="editTarik(${item.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
              <button type="button" onclick="hapusTarik(${item.id}, '${esc(item.request_code)}')" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Batal</button>
            ` : ''}
          </div>
        </td>
      </tr>`;
  }).join('');
}

document.getElementById('form-tarik').addEventListener('submit', function(e) {
  e.preventDefault();
  const editId = document.getElementById('tarik_edit_id').value;
  const btn = document.getElementById('btn-submit-tarik');
  btn.disabled = true;

  const payload = {
    warehouse_id: document.getElementById('tarik_warehouse_id').value || null,
    jenis_beras_id: document.getElementById('tarik_jenis_beras_id').value || null,
    requested_kg: parseFloat(document.getElementById('tarik_requested_kg').value),
    notes: document.getElementById('tarik_notes').value.trim(),
  };

  const req = editId
    ? axios.put(`/api/penarikan-beras/${editId}`, payload)
    : axios.post('/api/penarikan-beras', payload);

  req.then(res => {
    tampilAlertTarik(res.data.message || 'Permohonan penarikan berhasil disimpan.', 'success');
    resetFormTarik();
    muatPenarikan();
  }).catch(err => {
    tampilAlertTarik(extractApiError(err, 'Gagal menyimpan permohonan penarikan.'), 'error');
  }).finally(() => {
    btn.disabled = false;
  });
});

function editTarik(id) {
  const item = dataPenarikan.find(x => x.id === id);
  if (!item) return;
  document.getElementById('tarik_edit_id').value = item.id;
  document.getElementById('tarik_warehouse_id').value = item.warehouse_id || '';
  document.getElementById('tarik_jenis_beras_id').value = item.jenis_beras_id || '';
  document.getElementById('tarik_requested_kg').value = item.requested_kg;
  document.getElementById('tarik_notes').value = item.notes || '';
  editingOriginalKg = Number(item.requested_kg || 0);
  document.getElementById('tarik-title').innerText = `Ubah ${item.request_code}`;
  document.getElementById('tarik-subtitle').innerText = 'Perbarui jumlah sebelum diproses pengurus';
  document.getElementById('btn-submit-tarik').innerText = 'Simpan Perubahan';
  document.getElementById('btn-batal-tarik').hidden = false;
  updateMaxHint();
  document.getElementById('form-tarik').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function hapusTarik(id, code) {
  if (!confirm(`Batalkan permohonan penarikan beras ${code}?`)) return;
  axios.delete(`/api/penarikan-beras/${id}`)
    .then(res => {
      tampilAlertTarik(res.data.message || 'Permohonan penarikan berhasil dibatalkan.', 'success');
      if (String(document.getElementById('tarik_edit_id').value) === String(id)) {
        resetFormTarik();
      }
      muatPenarikan();
    })
    .catch(err => {
      tampilAlertTarik(extractApiError(err, 'Gagal membatalkan permohonan penarikan.'), 'error');
    });
}

function lihatStrukTarik(id) {
  axios.get(`/api/penarikan-beras/${id}`)
    .then(res => {
      const d = res.data.data;
      const rows = [
        ['Kode Pengajuan', `<span class="font-mono font-semibold">${esc(d.request_code)}</span>`],
        ['Nama Petani', esc(d.farmer?.name || '-')],
        ['Poktan / Dusun', esc(`${d.farmer?.kelompok_tani || '-'} / ${d.farmer?.dusun || '-'}`)],
        ['Tanggal Pengajuan', `<span class="font-mono">${formatDate(d.created_at)}</span>`],
        ['Gudang', esc(d.warehouse?.nama_gudang || 'Menunggu penentuan pengurus')],
        ['Jenis Beras', esc(d.jenis_beras?.nama_jenis || 'Sesuai ketersediaan gudang')],
        ['Jumlah Diajukan', `<span class="font-mono font-bold text-secondary">${formatKg(d.requested_kg)}</span>`],
        ['Keperluan', esc(d.notes || '-')],
        ['Status', badgeStatusTarik(d.status)],
        ['No. Transaksi', esc(d.transaction?.kode_transaksi || '-')],
        ['Diproses Oleh', esc(d.processor?.name || '-')],
        ['Catatan Keputusan', esc(d.decision_notes || '-')],
      ];
      document.getElementById('struk-tarik-body').innerHTML = rows.map(([k, v]) => `
        <div class="flex items-start justify-between gap-4 py-1.5 border-b border-outline-variant/60 last:border-0">
          <span class="font-label text-label-md text-on-surface-variant">${k}</span>
          <span class="font-body text-body-md text-on-surface text-right">${v}</span>
        </div>`).join('');
      document.getElementById('modal-struk-tarik').hidden = false;
    })
    .catch(err => {
      tampilAlertTarik(extractApiError(err, 'Gagal memuat detail struk penarikan.'), 'error');
    });
}

function tutupModalTarik() {
  document.getElementById('modal-struk-tarik').hidden = true;
}

function resetFormTarik() {
  document.getElementById('form-tarik').reset();
  document.getElementById('tarik_edit_id').value = '';
  editingOriginalKg = 0;
  document.getElementById('tarik-title').innerText = 'Ajukan Penarikan Baru';
  document.getElementById('tarik-subtitle').innerText = 'Tanggal pengajuan tercatat otomatis oleh sistem';
  document.getElementById('btn-submit-tarik').innerText = 'Kirim Permohonan Penarikan';
  document.getElementById('btn-batal-tarik').hidden = true;
  updateMaxHint();
}

document.addEventListener('DOMContentLoaded', muatPenarikan);
</script>
@endpush
