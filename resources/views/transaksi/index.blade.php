@extends('layouts.app')
@section('title', 'Transaksi Beras')

@php
  $role = $role ?? auth()->user()->role;
  $canManage = $role === 'pengurus_lumbung' || $role === 'petugas';
  $isAdminAudit = $role === 'admin_desa';
  $isPetaniReadOnly = $role === 'petani';
@endphp

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div class="flex flex-col gap-1">
    <h1 class="font-headline text-headline-md text-on-surface">
      @if($isPetaniReadOnly)
        Riwayat Transaksi Beras Saya
      @elseif($isAdminAudit)
        Audit Transaksi Beras Lumbung
      @else
        Transaksi Penerimaan &amp; Penyaluran Beras
      @endif
    </h1>
    <p class="font-body text-body-md text-on-surface-variant">
      @if($isPetaniReadOnly)
        Pantau seluruh riwayat beras masuk dan penarikan yang tercatat atas akun Anda (read-only).
      @elseif($isAdminAudit)
        Audit seluruh arus keluar-masuk stok beras gudang desa secara transparan (read-only).
      @else
        Catat, koreksi, dan kelola beras masuk serta beras keluar dengan validasi stok otomatis per gudang.
      @endif
    </p>
  </div>

  <div class="flex items-center gap-2 shrink-0">
    @if($canManage)
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit_note</span>
        <span>CRUD Pengurus</span>
      </span>
    @elseif($isAdminAudit)
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tertiary-container text-on-tertiary-container font-label text-label-sm">
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">visibility</span>
        <span>Mode Audit (Read-Only)</span>
      </span>
    @else
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">person</span>
        <span>Riwayat Pribadi (Read-Only)</span>
      </span>
    @endif
  </div>
</header>

<div id="alert-trx" role="alert" aria-live="polite"></div>

<!-- Ringkasan KPI -->
<section aria-label="Ringkasan transaksi" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
  <div class="bg-surface border border-outline-variant rounded-md p-5 flex items-center justify-between gap-4">
    <div class="flex flex-col gap-1 min-w-0">
      <span class="font-label text-label-md text-on-surface-variant">Total Transaksi</span>
      <span id="kpi-total-trx" class="font-mono text-headline-md text-on-surface tabular-nums">0</span>
    </div>
    <span class="inline-flex items-center justify-center w-11 h-11 rounded-DEFAULT bg-surface-container text-on-surface shrink-0" aria-hidden="true">
      <span class="material-symbols-outlined text-headline-sm">receipt_long</span>
    </span>
  </div>

  <div class="bg-surface border border-outline-variant rounded-md p-5 flex items-center justify-between gap-4">
    <div class="flex flex-col gap-1 min-w-0">
      <span class="font-label text-label-md text-on-surface-variant">Total Beras Masuk</span>
      <span id="kpi-total-masuk" class="font-mono text-headline-md text-primary tabular-nums">0 Kg</span>
    </div>
    <span class="inline-flex items-center justify-center w-11 h-11 rounded-DEFAULT bg-primary-container text-on-primary-container shrink-0" aria-hidden="true">
      <span class="material-symbols-outlined text-headline-sm">south_west</span>
    </span>
  </div>

  <div class="bg-surface border border-outline-variant rounded-md p-5 flex items-center justify-between gap-4">
    <div class="flex flex-col gap-1 min-w-0">
      <span class="font-label text-label-md text-on-surface-variant">Total Beras Keluar</span>
      <span id="kpi-total-keluar" class="font-mono text-headline-md text-secondary tabular-nums">0 Kg</span>
    </div>
    <span class="inline-flex items-center justify-center w-11 h-11 rounded-DEFAULT bg-secondary-container text-on-secondary-container shrink-0" aria-hidden="true">
      <span class="material-symbols-outlined text-headline-sm">north_east</span>
    </span>
  </div>
</section>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  @if($role === 'pengurus_lumbung' || $role === 'petugas')
    <!-- Form Create & Update Transaksi (Khusus Pengurus Lumbung) -->
    <div id="panel-form-trx" class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4" style="min-width: 0;">
      <div class="flex items-center justify-between gap-2">
        <h2 id="trx-form-title" class="font-title text-title-lg text-on-surface">Catat Transaksi Baru</h2>
        <button type="button" id="btn-batal-trx" onclick="resetFormTrx()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
      </div>

      <form id="form-trx" class="flex flex-col gap-3.5" novalidate>
        <input type="hidden" id="trx_id">

        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Tanggal Transaksi</span>
          <input type="date" id="trx_tanggal" name="tanggal_transaksi" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <span data-error-for="tanggal_transaksi" class="hidden font-body text-body-sm text-error"></span>
        </label>

        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Jenis Transaksi</span>
          <select id="trx_jenis" name="jenis_transaksi" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="masuk">Penerimaan Beras (Masuk)</option>
            <option value="keluar">Penyaluran / Penarikan (Keluar)</option>
          </select>
          <span data-error-for="jenis_transaksi" class="hidden font-body text-body-sm text-error"></span>
        </label>

        <label id="wrap_transaction_type" class="flex flex-col gap-1" hidden>
          <span class="font-label text-label-md text-on-surface">Kategori Keluar</span>
          <select id="trx_transaction_type" name="transaction_type" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="OUT_CITIZEN_DISTRIBUTION">Penyaluran Warga (Dusun)</option>
            <option value="OUT_FARMER_WITHDRAWAL">Penarikan Hak Beras Petani</option>
          </select>
          <span data-error-for="transaction_type" class="hidden font-body text-body-sm text-error"></span>
        </label>

        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Gudang</span>
          <select id="trx_gudang_id" name="gudang_id" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="">Memuat daftar gudang...</option>
          </select>
          <span id="hint-stok-gudang" class="font-body text-body-sm text-on-surface-variant"></span>
          <span data-error-for="gudang_id" class="hidden font-body text-body-sm text-error"></span>
        </label>

        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Jenis / Varietas Beras</span>
          <select id="trx_jenis_beras_id" name="jenis_beras_id" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="">Memuat daftar varietas...</option>
          </select>
          <span data-error-for="jenis_beras_id" class="hidden font-body text-body-sm text-error"></span>
        </label>

        <label id="wrap_farmer_id" class="flex flex-col gap-1">
          <span id="label_farmer_id" class="font-label text-label-md text-on-surface">Petani Mitra (Opsional)</span>
          <select id="trx_farmer_id" name="farmer_id" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="">-- Pilih Petani Mitra --</option>
          </select>
          <span data-error-for="farmer_id" class="hidden font-body text-body-sm text-error"></span>
        </label>

        <label id="wrap_dusun_id" class="flex flex-col gap-1" hidden>
          <span class="font-label text-label-md text-on-surface">Dusun Tujuan (Opsional)</span>
          <select id="trx_dusun_id" name="dusun_id" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="">-- Pilih Dusun Tujuan --</option>
          </select>
          <span data-error-for="dusun_id" class="hidden font-body text-body-sm text-error"></span>
        </label>

        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Jumlah Berat Bersih (Kg)</span>
          <input type="number" id="trx_jumlah_kg" name="jumlah_kg" min="0.1" step="0.01" placeholder="Contoh: 150" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
          <span data-error-for="jumlah_kg" class="hidden font-body text-body-sm text-error"></span>
        </label>

        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Pihak Terkait / Pemasok / Penerima</span>
          <input type="text" id="trx_pihak_terkait" name="pihak_terkait" maxlength="120" placeholder="Otomatis dari petani/dusun jika kosong" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <span data-error-for="pihak_terkait" class="hidden font-body text-body-sm text-error"></span>
        </label>

        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Keterangan / Catatan</span>
          <textarea id="trx_keterangan" name="keterangan" rows="2" maxlength="1000" placeholder="Contoh: Hasil giling gabah panen musim rendeng" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md"></textarea>
          <span data-error-for="keterangan" class="hidden font-body text-body-sm text-error"></span>
        </label>

        <button type="submit" id="btn-submit-trx" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover disabled:opacity-60 disabled:cursor-not-allowed font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-sm" aria-hidden="true">save</span>
          <span id="btn-submit-trx-label">Simpan Transaksi</span>
        </button>
      </form>
    </div>
  @endif

  <!-- Tabel Riwayat Transaksi Beras -->
  <div class="{{ $canManage ? 'lg:col-span-8' : 'lg:col-span-12' }} bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col" style="min-width: 0;">
    <div class="p-5 border-b border-outline-variant flex flex-col gap-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <h2 class="font-title text-title-lg text-on-surface">Riwayat Transaksi Gudang</h2>
        <div class="flex items-center gap-2">
          <button type="button" onclick="muatUlangSemua()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-on-surface transition-colors">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">refresh</span>
            <span>Muat Ulang</span>
          </button>
        </div>
      </div>

      <!-- Filter Query API -->
      <form id="form-filter-trx" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <label class="lg:col-span-3 flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface-variant">Tanggal</span>
          <input type="date" id="filter_tanggal" class="w-full px-3 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm">
        </label>

        <label class="lg:col-span-2 flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface-variant">Jenis</span>
          <select id="filter_jenis" class="w-full px-3 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm">
            <option value="">Semua Jenis</option>
            <option value="masuk">Masuk</option>
            <option value="keluar">Keluar</option>
          </select>
        </label>

        <label class="lg:col-span-3 flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface-variant">Gudang</span>
          <select id="filter_gudang_id" class="w-full px-3 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm">
            <option value="">Semua Gudang</option>
          </select>
        </label>

        <label class="lg:col-span-2 flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface-variant">Cari</span>
          <input type="text" id="filter_search" placeholder="Kode / pihak" class="w-full px-3 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm">
        </label>

        <div class="lg:col-span-2 flex items-center gap-2">
          <button type="submit" class="flex-1 px-3 py-2 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-sm transition-colors">
            Filter
          </button>
          <button type="button" onclick="resetFilterTrx()" class="px-3 py-2 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-on-surface-variant transition-colors" title="Reset Filter">
            Reset
          </button>
        </div>
      </form>
    </div>

    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Kode &amp; Tanggal</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Jenis</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Gudang &amp; Varietas</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Pihak &amp; Keterangan</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Jumlah</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-trx" class="divide-y divide-outline-variant">
          <tr>
            <td colspan="6" class="px-5 py-10 text-center font-body text-body-md text-on-surface-variant">
              Memuat data transaksi beras...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Modal Detail Transaksi -->
<div id="modal-detail-trx" hidden role="dialog" aria-modal="true" aria-labelledby="modal-detail-trx-title" class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
  <div class="bg-surface border border-outline-variant rounded-md w-full max-w-lg p-6 flex flex-col gap-4 max-h-[90vh] overflow-y-auto">
    <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-3">
      <h3 id="modal-detail-trx-title" class="font-title text-title-lg text-on-surface">Detail Transaksi Beras</h3>
      <button type="button" onclick="tutupModalDetailTrx()" aria-label="Tutup detail" class="inline-flex items-center justify-center w-8 h-8 rounded-DEFAULT border border-outline-variant text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors">
        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">close</span>
      </button>
    </div>
    <div id="modal-detail-trx-body" class="flex flex-col gap-2"></div>
    <div class="flex justify-end pt-2 border-t border-outline-variant">
      <button type="button" onclick="tutupModalDetailTrx()" class="px-4 py-2 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-md text-on-surface transition-colors">
        Tutup
      </button>
    </div>
  </div>
</div>

@if(in_array($role, ['pengurus_lumbung', 'petugas', 'admin_desa'], true))
  {{-- Panel Verifikasi Pengajuan Petani (Khusus Pengurus & Pantauan Admin Desa) --}}
  <div class="w-full flex flex-col gap-6" style="min-width: 0;">
    @include('pengurus.partials.verifikasi-pengajuan')
  </div>
@endif
@endsection

@push('scripts')
<script>
const CAN_MANAGE = @json($canManage);
const API_TRX_BASE = '/api/transaksi-beras';

let daftarTransaksi = [];
let daftarGudang = [];
let daftarVarietas = [];
let daftarPetani = [];
let daftarDusun = [];

function esc(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function formatKg(value) {
  const num = Number(value ?? 0);
  return Number.isFinite(num)
    ? num.toLocaleString('id-ID', { maximumFractionDigits: 2 })
    : '0';
}

function extractApiError(err, fallback) {
  const data = err?.response?.data;
  if (data?.errors && typeof data.errors === 'object') {
    const msgs = Object.values(data.errors).flat().filter(Boolean);
    if (msgs.length) return msgs.join(' ');
  }
  if (data?.message) return data.message;
  if (err?.response?.status) return `${fallback} (HTTP ${err.response.status}).`;
  return fallback;
}

function showAlert(message, type = 'success') {
  const el = document.getElementById('alert-trx');
  if (!el) return;

  const classes = type === 'error'
    ? 'bg-error-container text-on-error-container border border-error/40'
    : (type === 'warning'
      ? 'bg-secondary-container text-on-secondary-container border border-secondary/40'
      : 'bg-primary-container text-on-primary-container border border-primary/30');

  el.innerHTML = `
    <div class="p-3.5 rounded-DEFAULT ${classes} font-body text-body-md flex items-start justify-between gap-3">
      <span>${esc(message)}</span>
      <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup pesan" class="shrink-0 font-label text-label-sm hover:underline">Tutup</button>
    </div>`;
}

function clearAlert() {
  const el = document.getElementById('alert-trx');
  if (el) el.innerHTML = '';
}

function clearFieldErrors() {
  document.querySelectorAll('[data-error-for]').forEach(el => {
    el.textContent = '';
    el.classList.add('hidden');
  });
}

function showFieldErrors(errors) {
  if (!errors || typeof errors !== 'object') return;
  Object.entries(errors).forEach(([field, messages]) => {
    const el = document.querySelector(`[data-error-for="${field}"]`);
    if (el) {
      el.textContent = Array.isArray(messages) ? messages.join(' ') : String(messages);
      el.classList.remove('hidden');
    }
  });
}

function renderDropdownGudang() {
  const filterSel = document.getElementById('filter_gudang_id');
  if (filterSel) {
    const current = filterSel.value;
    filterSel.innerHTML = ['<option value="">Semua Gudang</option>']
      .concat(daftarGudang.map(g => `<option value="${esc(g.id)}">${esc(g.kode_gudang)} — ${esc(g.nama_gudang)}</option>`))
      .join('');
    filterSel.value = current;
  }

  const formSel = document.getElementById('trx_gudang_id');
  if (formSel) {
    const current = formSel.value;
    if (!daftarGudang.length) {
      formSel.innerHTML = '<option value="">Belum ada gudang tersedia</option>';
    } else {
      formSel.innerHTML = ['<option value="">-- Pilih Gudang --</option>']
        .concat(daftarGudang.map(g => `<option value="${esc(g.id)}">${esc(g.kode_gudang)} — ${esc(g.nama_gudang)} (Stok: ${formatKg(g.stok_saat_ini)} Kg)</option>`))
        .join('');
    }
    if (current) formSel.value = current;
    updateGudangHint();
  }
}

function renderDropdownVarietas() {
  const formSel = document.getElementById('trx_jenis_beras_id');
  if (!formSel) return;
  const current = formSel.value;
  if (!daftarVarietas.length) {
    formSel.innerHTML = '<option value="">Belum ada varietas beras</option>';
  } else {
    formSel.innerHTML = ['<option value="">-- Pilih Jenis Beras --</option>']
      .concat(daftarVarietas.map(v => `<option value="${esc(v.id)}">${esc(v.kode_jenis)} — ${esc(v.nama_jenis)} (${esc(v.kualitas)})</option>`))
      .join('');
  }
  if (current) formSel.value = current;
}

function renderDropdownRelasiTambahan() {
  const farmerSel = document.getElementById('trx_farmer_id');
  if (farmerSel) {
    const current = farmerSel.value;
    farmerSel.innerHTML = ['<option value="">-- Pilih Petani Mitra --</option>']
      .concat(daftarPetani.map(f => `<option value="${esc(f.farmer_id)}">${esc(f.name)} — Saldo: ${formatKg(f.rice_balance_kg)} Kg</option>`))
      .join('');
    if (current) farmerSel.value = current;
  }

  const dusunSel = document.getElementById('trx_dusun_id');
  if (dusunSel) {
    const current = dusunSel.value;
    dusunSel.innerHTML = ['<option value="">-- Pilih Dusun Tujuan --</option>']
      .concat(daftarDusun.map(d => `<option value="${esc(d.id)}">${esc(d.dusun_name)} (${esc(d.kk_count)} KK)</option>`))
      .join('');
    if (current) dusunSel.value = current;
  }
}

function updateGudangHint() {
  const hint = document.getElementById('hint-stok-gudang');
  const formSel = document.getElementById('trx_gudang_id');
  if (!hint || !formSel) return;

  const selected = daftarGudang.find(g => String(g.id) === String(formSel.value));
  if (!selected) {
    hint.textContent = '';
    return;
  }

  const isLow = Number(selected.stok_saat_ini) < Number(selected.batas_minimum);
  hint.textContent = `Sisa stok saat ini: ${formatKg(selected.stok_saat_ini)} Kg • Batas minimum: ${formatKg(selected.batas_minimum)} Kg${isLow ? ' (Perlu Perhatian)' : ''}`;
  hint.className = `font-body text-body-sm ${isLow ? 'text-secondary' : 'text-on-surface-variant'}`;
}

function syncFormVisibility() {
  if (!CAN_MANAGE) return;
  const jenis = document.getElementById('trx_jenis')?.value || 'masuk';
  const wrapTxType = document.getElementById('wrap_transaction_type');
  const txTypeSel = document.getElementById('trx_transaction_type');
  const wrapFarmer = document.getElementById('wrap_farmer_id');
  const labelFarmer = document.getElementById('label_farmer_id');
  const wrapDusun = document.getElementById('wrap_dusun_id');

  if (jenis === 'masuk') {
    wrapTxType.hidden = true;
    wrapDusun.hidden = true;
    wrapFarmer.hidden = false;
    labelFarmer.textContent = 'Petani Mitra (Opsional)';
  } else {
    wrapTxType.hidden = false;
    const isWithdrawal = txTypeSel.value === 'OUT_FARMER_WITHDRAWAL';
    wrapFarmer.hidden = !isWithdrawal;
    wrapDusun.hidden = isWithdrawal;
    labelFarmer.textContent = 'Petani Mitra (Wajib untuk Penarikan)';
  }
}

async function muatMasterDropdown() {
  const [gudangResult, berasResult] = await Promise.allSettled([
    axios.get('/api/gudang'),
    axios.get('/api/jenis-beras'),
  ]);

  if (gudangResult.status === 'fulfilled') {
    const payload = gudangResult.value.data;
    daftarGudang = Array.isArray(payload) ? payload : (Array.isArray(payload?.data) ? payload.data : []);
    renderDropdownGudang();
  } else {
    showAlert(extractApiError(gudangResult.reason, 'Gagal memuat daftar gudang dari API.'), 'error');
  }

  if (berasResult.status === 'fulfilled') {
    const payload = berasResult.value.data;
    daftarVarietas = Array.isArray(payload) ? payload : (Array.isArray(payload?.data) ? payload.data : []);
    renderDropdownVarietas();
  } else {
    showAlert(extractApiError(berasResult.reason, 'Gagal memuat daftar jenis beras dari API.'), 'error');
  }
}

function updateSummaryKpi(summary) {
  const totalTrx = summary?.total_transaksi ?? daftarTransaksi.length;
  const totalMasuk = summary?.total_masuk_kg ?? daftarTransaksi.filter(t => t.jenis_transaksi === 'masuk').reduce((s, t) => s + Number(t.jumlah_kg || 0), 0);
  const totalKeluar = summary?.total_keluar_kg ?? daftarTransaksi.filter(t => t.jenis_transaksi === 'keluar').reduce((s, t) => s + Number(t.jumlah_kg || 0), 0);

  document.getElementById('kpi-total-trx').textContent = String(totalTrx);
  document.getElementById('kpi-total-masuk').textContent = `${formatKg(totalMasuk)} Kg`;
  document.getElementById('kpi-total-keluar').textContent = `${formatKg(totalKeluar)} Kg`;
}

function renderLoadingState() {
  document.getElementById('tbody-trx').innerHTML = `
    <tr>
      <td colspan="6" class="px-5 py-10 text-center font-body text-body-md text-on-surface-variant">
        Memuat data transaksi beras...
      </td>
    </tr>`;
}

function renderErrorState(message) {
  document.getElementById('tbody-trx').innerHTML = `
    <tr>
      <td colspan="6" class="px-5 py-10 text-center">
        <div class="flex flex-col items-center gap-3">
          <p class="font-body text-body-md text-error">${esc(message)}</p>
          <button type="button" onclick="muatTransaksi()" class="px-4 py-2 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-md text-on-surface transition-colors">
            Coba Lagi
          </button>
        </div>
      </td>
    </tr>`;
}

function renderTrx() {
  const tbody = document.getElementById('tbody-trx');
  if (!daftarTransaksi.length) {
    tbody.innerHTML = `
      <tr>
        <td colspan="6" class="px-5 py-10 text-center">
          <div class="flex flex-col items-center gap-2">
            <p class="font-body text-body-md text-on-surface-variant">Tidak ada transaksi beras yang cocok dengan filter saat ini.</p>
            <button type="button" onclick="resetFilterTrx()" class="px-3.5 py-1.5 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-on-surface transition-colors">
              Tampilkan Semua
            </button>
          </div>
        </td>
      </tr>`;
    return;
  }

  tbody.innerHTML = daftarTransaksi.map(t => {
    const isMasuk = t.jenis_transaksi === 'masuk';
    const badgeClass = isMasuk
      ? 'bg-primary-container text-on-primary-container'
      : 'bg-secondary-container text-on-secondary-container';
    const labelJenis = isMasuk ? 'Masuk' : 'Keluar';
    const namaGudang = t.gudang?.nama_gudang || `Gudang #${t.gudang_id}`;
    const namaVarietas = t.jenis_beras?.nama_jenis || `Varietas #${t.jenis_beras_id}`;
    const pihak = t.pihak_terkait || t.farmer?.name || t.dusun?.dusun_name || '-';
    const ket = t.keterangan || '-';
    const historicalNote = t.affects_warehouse_stock === false
      ? '<span class="ml-1 px-1.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label text-label-sm">Historis</span>'
      : '';

    const manageButtons = CAN_MANAGE
      ? `<button type="button" onclick="editTrx(${Number(t.id)})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary transition-colors">Edit</button>
         <button type="button" onclick="hapusTrx(${Number(t.id)})" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error transition-colors">Hapus</button>`
      : '';

    return `
      <tr class="hover:bg-surface-container-low transition-colors">
        <td class="px-4 py-4 whitespace-nowrap">
          <div class="font-mono text-mono-md font-semibold text-on-surface">${esc(t.kode_transaksi)}</div>
          <div class="font-mono text-body-sm text-on-surface-variant">${esc(t.tanggal_transaksi)}</div>
        </td>
        <td class="px-4 py-4 whitespace-nowrap">
          <span class="px-2.5 py-1 rounded-full ${badgeClass} font-label text-label-sm">${labelJenis}</span>${historicalNote}
        </td>
        <td class="px-4 py-4">
          <div class="font-body text-body-md font-medium text-on-surface">${esc(namaGudang)}</div>
          <div class="font-body text-body-sm text-on-surface-variant">${esc(namaVarietas)}</div>
        </td>
        <td class="px-4 py-4">
          <div class="font-body text-body-md text-on-surface">${esc(pihak)}</div>
          <div class="font-body text-body-sm text-on-surface-variant">${esc(ket)}</div>
        </td>
        <td class="px-4 py-4 text-right font-mono text-mono-md font-semibold ${isMasuk ? 'text-primary' : 'text-secondary'} tabular-nums whitespace-nowrap">
          ${isMasuk ? '+' : '-'}${formatKg(t.jumlah_kg)} Kg
        </td>
        <td class="px-4 py-4 text-right whitespace-nowrap space-x-1.5">
          <button type="button" onclick="lihatDetailTrx(${Number(t.id)})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-on-surface transition-colors">Detail</button>
          ${manageButtons}
        </td>
      </tr>`;
  }).join('');
}

async function muatTransaksi() {
  const token = document.querySelector('meta[name="api-token"]')?.getAttribute('content')?.trim();
  if (!token) {
    renderErrorState('Token API tidak ditemukan pada akun aktif. Silakan keluar dan masuk kembali.');
    return;
  }

  renderLoadingState();

  const params = {};
  const tanggal = document.getElementById('filter_tanggal')?.value;
  const jenis = document.getElementById('filter_jenis')?.value;
  const gudangId = document.getElementById('filter_gudang_id')?.value;
  const search = document.getElementById('filter_search')?.value?.trim();

  if (tanggal) params.tanggal = tanggal;
  if (jenis) params.jenis = jenis;
  if (gudangId) params.gudang_id = gudangId;
  if (search) params.search = search;

  try {
    const res = await axios.get(API_TRX_BASE, { params });
    daftarTransaksi = Array.isArray(res.data?.data) ? res.data.data : [];
    if (Array.isArray(res.data?.farmers)) daftarPetani = res.data.farmers;
    if (Array.isArray(res.data?.dusuns)) daftarDusun = res.data.dusuns;

    renderDropdownRelasiTambahan();
    updateSummaryKpi(res.data?.summary);
    renderTrx();
  } catch (err) {
    const msg = extractApiError(err, 'Gagal memuat riwayat transaksi beras.');
    renderErrorState(msg);
    showAlert(msg, 'error');
  }
}

async function muatUlangSemua() {
  clearAlert();
  await Promise.all([muatMasterDropdown(), muatTransaksi()]);
}

function resetFilterTrx() {
  document.getElementById('form-filter-trx').reset();
  muatTransaksi();
}

async function lihatDetailTrx(id) {
  try {
    const res = await axios.get(`${API_TRX_BASE}/${id}`);
    const d = res.data?.data;
    if (!d) {
      showAlert('Data detail transaksi kosong.', 'error');
      return;
    }

    const typeMap = {
      IN_MILLING: 'Penerimaan Beras (Hasil Giling / Masuk)',
      OUT_FARMER_WITHDRAWAL: 'Penarikan Hak Beras Petani',
      OUT_CITIZEN_DISTRIBUTION: 'Penyaluran Pangan Warga',
    };

    const rows = [
      ['Kode Transaksi', `<span class="font-mono font-semibold">${esc(d.kode_transaksi)}</span>`],
      ['Tanggal', `<span class="font-mono">${esc(d.tanggal_transaksi)}</span>`],
      ['Jenis / Tipe', esc(typeMap[d.transaction_type] || d.jenis_transaksi)],
      ['Gudang', esc(d.gudang ? `${d.gudang.kode_gudang} — ${d.gudang.nama_gudang}` : `#${d.gudang_id}`)],
      ['Varietas Beras', esc(d.jenis_beras ? `${d.jenis_beras.kode_jenis} — ${d.jenis_beras.nama_jenis} (${d.jenis_beras.kualitas})` : `#${d.jenis_beras_id}`)],
      ['Jumlah', `<span class="font-mono font-bold ${d.jenis_transaksi === 'masuk' ? 'text-primary' : 'text-secondary'}">${d.jenis_transaksi === 'masuk' ? '+' : '-'}${formatKg(d.jumlah_kg)} Kg</span>`],
      ['Pihak Terkait', esc(d.pihak_terkait || '-')],
      ['Petani Mitra', esc(d.farmer?.name || '-')],
      ['Dusun Tujuan', esc(d.dusun?.dusun_name || '-')],
      ['Dicatat Oleh', esc(d.user?.name || '-')],
      ['Status', esc(d.status || 'Selesai')],
      ['Pengaruh Stok', esc(d.affects_warehouse_stock === false ? 'Historis (tidak mengubah stok periode berjalan)' : 'Aktif mengubah stok gudang')],
      ['Keterangan', esc(d.keterangan || '-')],
    ];

    document.getElementById('modal-detail-trx-body').innerHTML = rows.map(([label, val]) => `
      <div class="flex items-start justify-between gap-4 py-1.5 border-b border-outline-variant/60 last:border-0">
        <span class="font-label text-label-md text-on-surface-variant shrink-0">${label}</span>
        <span class="font-body text-body-md text-on-surface text-right break-words">${val}</span>
      </div>`).join('');

    document.getElementById('modal-detail-trx').hidden = false;
  } catch (err) {
    showAlert(extractApiError(err, 'Gagal memuat detail transaksi.'), 'error');
  }
}

function tutupModalDetailTrx() {
  document.getElementById('modal-detail-trx').hidden = true;
}

@if($canManage)
  window.editTrx = function (id) {
    const t = daftarTransaksi.find(x => Number(x.id) === Number(id));
    if (!t) return;

    clearFieldErrors();
    document.getElementById('trx_id').value = t.id;
    document.getElementById('trx_tanggal').value = t.tanggal_transaksi;
    document.getElementById('trx_jenis').value = t.jenis_transaksi;
    document.getElementById('trx_transaction_type').value =
      t.transaction_type === 'OUT_FARMER_WITHDRAWAL' ? 'OUT_FARMER_WITHDRAWAL' : 'OUT_CITIZEN_DISTRIBUTION';
    syncFormVisibility();

    document.getElementById('trx_gudang_id').value = String(t.gudang_id ?? '');
    document.getElementById('trx_jenis_beras_id').value = String(t.jenis_beras_id ?? '');
    document.getElementById('trx_farmer_id').value = t.farmer_id ? String(t.farmer_id) : '';
    document.getElementById('trx_dusun_id').value = t.dusun_id ? String(t.dusun_id) : '';
    document.getElementById('trx_jumlah_kg').value = t.jumlah_kg;
    document.getElementById('trx_pihak_terkait').value = t.pihak_terkait || '';
    document.getElementById('trx_keterangan').value = t.keterangan || '';

    document.getElementById('trx-form-title').textContent = `Ubah ${t.kode_transaksi}`;
    document.getElementById('btn-submit-trx-label').textContent = 'Simpan Perubahan';
    document.getElementById('btn-batal-trx').hidden = false;
    updateGudangHint();

    document.getElementById('panel-form-trx')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  window.hapusTrx = async function (id) {
    const t = daftarTransaksi.find(x => Number(x.id) === Number(id));
    const label = t ? `${t.kode_transaksi} (${formatKg(t.jumlah_kg)} Kg)` : `#${id}`;
    if (!confirm(`Hapus transaksi ${label}? Stok gudang akan disesuaikan otomatis.`)) return;

    clearAlert();
    try {
      const res = await axios.delete(`${API_TRX_BASE}/${id}`);
      showAlert(res.data?.message || 'Transaksi beras berhasil dihapus.', 'success');
      if (String(document.getElementById('trx_id').value) === String(id)) {
        window.resetFormTrx();
      }
      await Promise.all([muatMasterDropdown(), muatTransaksi()]);
    } catch (err) {
      showAlert(extractApiError(err, 'Gagal menghapus transaksi beras.'), 'error');
    }
  };

  window.resetFormTrx = function () {
    clearFieldErrors();
    document.getElementById('form-trx').reset();
    document.getElementById('trx_id').value = '';
    document.getElementById('trx_tanggal').value = new Date().toISOString().slice(0, 10);
    document.getElementById('trx_jenis').value = 'masuk';
    document.getElementById('trx_transaction_type').value = 'OUT_CITIZEN_DISTRIBUTION';
    document.getElementById('trx-form-title').textContent = 'Catat Transaksi Baru';
    document.getElementById('btn-submit-trx-label').textContent = 'Simpan Transaksi';
    document.getElementById('btn-batal-trx').hidden = true;
    syncFormVisibility();
    updateGudangHint();
  };

  document.getElementById('trx_jenis')?.addEventListener('change', syncFormVisibility);
  document.getElementById('trx_transaction_type')?.addEventListener('change', syncFormVisibility);
  document.getElementById('trx_gudang_id')?.addEventListener('change', updateGudangHint);

  document.getElementById('form-trx')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    clearAlert();
    clearFieldErrors();

    const id = document.getElementById('trx_id').value;
    const jenis = document.getElementById('trx_jenis').value;
    const transactionType = jenis === 'masuk'
      ? 'IN_MILLING'
      : document.getElementById('trx_transaction_type').value;

    const farmerRaw = document.getElementById('trx_farmer_id').value;
    const dusunRaw = document.getElementById('trx_dusun_id').value;
    const jumlahRaw = document.getElementById('trx_jumlah_kg').value;

    const payload = {
      tanggal_transaksi: document.getElementById('trx_tanggal').value,
      jenis_transaksi: jenis,
      transaction_type: transactionType,
      gudang_id: document.getElementById('trx_gudang_id').value ? Number(document.getElementById('trx_gudang_id').value) : null,
      jenis_beras_id: document.getElementById('trx_jenis_beras_id').value ? Number(document.getElementById('trx_jenis_beras_id').value) : null,
      farmer_id: (transactionType !== 'OUT_CITIZEN_DISTRIBUTION' && farmerRaw) ? Number(farmerRaw) : null,
      dusun_id: (transactionType === 'OUT_CITIZEN_DISTRIBUTION' && dusunRaw) ? Number(dusunRaw) : null,
      jumlah_kg: jumlahRaw === '' ? null : Number(jumlahRaw),
      pihak_terkait: document.getElementById('trx_pihak_terkait').value.trim() || null,
      keterangan: document.getElementById('trx_keterangan').value.trim() || null,
    };

    const btn = document.getElementById('btn-submit-trx');
    const btnLabel = document.getElementById('btn-submit-trx-label');
    const prevLabel = btnLabel.textContent;
    btn.disabled = true;
    btnLabel.textContent = 'Menyimpan...';

    try {
      const res = id
        ? await axios.put(`${API_TRX_BASE}/${id}`, payload)
        : await axios.post(API_TRX_BASE, payload);

      showAlert(
        res.data?.message || 'Transaksi beras berhasil disimpan.',
        res.data?.peringatan_minimum ? 'warning' : 'success'
      );
      window.resetFormTrx();
      await Promise.all([muatMasterDropdown(), muatTransaksi()]);
    } catch (err) {
      showFieldErrors(err?.response?.data?.errors);
      showAlert(extractApiError(err, 'Gagal menyimpan transaksi beras.'), 'error');
    } finally {
      btn.disabled = false;
      btnLabel.textContent = prevLabel;
    }
  });
@endif

document.getElementById('form-filter-trx')?.addEventListener('submit', function (e) {
  e.preventDefault();
  muatTransaksi();
});

document.getElementById('modal-detail-trx')?.addEventListener('click', function (e) {
  if (e.target === this) tutupModalDetailTrx();
});

document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape' && !document.getElementById('modal-detail-trx').hidden) {
    tutupModalDetailTrx();
  }
});

document.addEventListener('DOMContentLoaded', function () {
  syncFormVisibility();
  muatUlangSemua();
});
</script>
@endpush
