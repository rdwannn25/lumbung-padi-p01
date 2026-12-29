@extends('layouts.app')
@section('title', 'Riwayat Simpanan Petani')

@section('content')
<!-- Header khusus cetak -->
<div class="hidden print:block border-b-2 border-on-surface pb-4 mb-4">
  <h1 class="font-headline text-headline-md text-on-surface">BUKU SIMPANAN PANGAN DIGITAL — e-Leuit</h1>
  <p class="font-body text-body-md text-on-surface-variant">Lumbung Padi Desa Sukamaju</p>
  <div class="mt-2 grid grid-cols-2 gap-2 text-body-sm">
    <div>Nama Petani: <strong id="print-farmer-name">{{ auth()->user()->name }}</strong></div>
    <div>Poktan / Dusun: <strong id="print-farmer-meta">{{ auth()->user()->kelompok_tani ?? 'Poktan Tani Makmur' }} • {{ auth()->user()->dusun ?? '-' }}</strong></div>
    <div>Periode Filter: <strong id="print-period">Semua Periode</strong></div>
    <div>Dicetak pada: <strong id="print-date">{{ date('Y-m-d') }}</strong></div>
  </div>
</div>

<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Riwayat simpanan</h1>
    <p class="font-body text-body-md text-on-surface-variant">Lihat perubahan saldo dari hasil giling dan penarikan beras.</p>
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <button onclick="eksporCsv()" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-DEFAULT border border-outline-variant bg-surface text-on-surface hover:bg-surface-container font-label text-label-md transition-colors">
      <svg aria-hidden="true" class="local-icon" viewBox="0 0 24 24"><path d="M12 3v12m-5-5 5 5 5-5M4 15v6h16v-6"/></svg>
      <span>Ekspor CSV</span>
    </button>
    <button onclick="window.print()" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md transition-colors">
      <svg aria-hidden="true" class="local-icon" viewBox="0 0 24 24"><path d="M6 8V3h12v5M6 17H2V8h20v9h-4M6 13h12v8H6Z"/></svg>
      <span>Cetak Buku Simpanan</span>
    </button>
  </div>
</header>

<section aria-label="Ringkasan Buku Simpanan" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
  <div class="bg-surface border border-outline-variant rounded-md p-4">
    <p class="font-body text-body-sm text-on-surface-variant">Saldo Akhir Hak Beras</p>
    <p id="kpi-riwayat-saldo" class="font-headline text-headline-sm text-primary tabular-nums mt-1">-</p>
  </div>
  <div class="bg-surface border border-outline-variant rounded-md p-4">
    <p class="font-body text-body-sm text-on-surface-variant">Total Beras Masuk (+)</p>
    <p id="kpi-riwayat-masuk" class="font-headline text-headline-sm text-on-surface tabular-nums mt-1">-</p>
  </div>
  <div class="bg-surface border border-outline-variant rounded-md p-4">
    <p class="font-body text-body-sm text-on-surface-variant">Total Penarikan Keluar (-)</p>
    <p id="kpi-riwayat-keluar" class="font-headline text-headline-sm text-secondary tabular-nums mt-1">-</p>
  </div>
  <div class="bg-surface border border-outline-variant rounded-md p-4">
    <p class="font-body text-body-sm text-on-surface-variant">Rata-Rata Rendemen Giling</p>
    <p id="kpi-riwayat-rendemen" class="font-headline text-headline-sm text-tertiary tabular-nums mt-1">-</p>
  </div>
</section>

<div id="alert-riwayat" class="print:hidden"></div>

<!-- Filter bar -->
<section class="bg-surface border border-outline-variant rounded-md p-4 print:hidden">
  <form id="form-filter-riwayat" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-on-surface-variant">Jenis Mutasi</span>
      <select id="filter-jenis" class="px-3 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm bg-surface">
        <option value="semua">Semua Mutasi</option>
        <option value="setoran">Setoran Gabah (+)</option>
        <option value="penarikan">Penarikan Beras (-)</option>
      </select>
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-on-surface-variant">Dari Tanggal</span>
      <input type="date" id="filter-awal" class="px-3 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm bg-surface">
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-on-surface-variant">Sampai Tanggal</span>
      <input type="date" id="filter-akhir" class="px-3 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm bg-surface">
    </label>
    <button type="submit" class="px-4 py-2 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md">Terapkan Filter</button>
    <button type="button" onclick="resetFilterRiwayat()" class="px-4 py-2 rounded-DEFAULT border border-outline-variant text-on-surface hover:bg-surface-container font-label text-label-md">Reset Filter</button>
  </form>
</section>

<section class="bg-surface border border-outline-variant rounded-md overflow-hidden">
  <div class="p-5 border-b border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-2">
    <div>
      <h2 class="font-title text-title-lg text-on-surface">Mutasi Simpanan Pangan — <span id="riwayat-nama-petani">{{ auth()->user()->name }}</span></h2>
      <p id="riwayat-pending-info" class="font-body text-body-sm text-on-surface-variant">Memuat status antrean...</p>
    </div>
    <span id="badge-saldo-akhir" class="self-start sm:self-auto px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm tabular-nums">Saldo Akhir: -</span>
  </div>
  <div class="w-full overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-surface-container-low border-b border-outline-variant">
        <tr>
          <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md">No. Struk</th>
          <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md">Tanggal</th>
          <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md">Jenis Mutasi</th>
          <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md">Keterangan</th>
          <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md text-right">Perubahan Beras</th>
          <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md text-right">Saldo Hak Beras</th>
          <th class="px-5 py-3.5 text-on-surface-variant font-label text-label-md text-right print:hidden">Detail</th>
        </tr>
      </thead>
      <tbody id="tbody-riwayat" class="divide-y divide-outline-variant">
        <tr>
          <td colspan="7" class="px-6 py-8 text-center font-body text-body-md text-on-surface-variant">Memuat buku riwayat simpanan...</td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

<!-- Modal Detail Struk -->
<div id="modal-struk-riwayat" hidden class="fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4 print:hidden">
  <div class="bg-surface border border-outline-variant rounded-lg max-w-md w-full p-6 flex flex-col gap-4 shadow-xl">
    <div class="flex items-start justify-between border-b border-outline-variant pb-3">
      <div>
        <h3 id="modal-riwayat-title" class="font-headline text-title-lg text-on-surface">Detail Struk Mutasi</h3>
        <p class="font-body text-body-sm text-on-surface-variant">e-Leuit Lumbung Padi Desa</p>
      </div>
      <button type="button" onclick="tutupModalRiwayat()" class="text-on-surface-variant hover:text-on-surface" aria-label="Tutup">
        <svg aria-hidden="true" class="local-icon" viewBox="0 0 24 24"><path d="M5 5l14 14M5 19 19 5"/></svg>
      </button>
    </div>
    <div id="modal-riwayat-body" class="flex flex-col gap-2 text-body-md"></div>
    <div class="flex items-center justify-end gap-2 pt-3 border-t border-outline-variant">
      <button type="button" onclick="tutupModalRiwayat()" class="px-4 py-2 rounded-DEFAULT border border-outline-variant font-label text-label-md text-on-surface hover:bg-surface-container">Tutup</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let dataRiwayat = [];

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

function extractApiError(err, fallback = 'Gagal memuat riwayat simpanan.') {
  if (err?.response?.status === 401) {
    return 'Sesi token API tidak valid atau kedaluwarsa. Silakan keluar dan masuk kembali.';
  }
  return err?.response?.data?.message || fallback;
}

function muatRiwayat() {
  const jenis = document.getElementById('filter-jenis').value;
  const awal = document.getElementById('filter-awal').value;
  const akhir = document.getElementById('filter-akhir').value;

  const params = {};
  if (jenis && jenis !== 'semua') params.jenis = jenis;
  if (awal) params.tanggal_awal = awal;
  if (akhir) params.tanggal_akhir = akhir;

  document.getElementById('print-period').innerText = (awal || akhir)
    ? `${awal || 'Awal'} s/d ${akhir || 'Sekarang'}`
    : 'Semua Periode';

  axios.get('/api/riwayat-simpanan', { params })
    .then(res => {
      dataRiwayat = res.data.data || [];
      const farmer = res.data.farmer;
      const m = res.data.farmer_metrics;
      const pending = res.data.pending_summary || { deposits: 0, withdrawals: 0 };

      if (farmer) {
        document.getElementById('riwayat-nama-petani').innerText = farmer.name;
        document.getElementById('print-farmer-name').innerText = farmer.name;
        document.getElementById('print-farmer-meta').innerText = `${farmer.kelompok_tani} • ${farmer.dusun}`;
      }

      if (m) {
        document.getElementById('kpi-riwayat-saldo').innerText = formatKg(m.rice_balance_kg);
        document.getElementById('kpi-riwayat-masuk').innerText = '+' + formatKg(m.total_rice_earned_kg);
        document.getElementById('kpi-riwayat-keluar').innerText = '-' + formatKg(m.total_rice_withdrawn_kg);
        document.getElementById('kpi-riwayat-rendemen').innerText = `${Number(m.average_yield_pct || 0).toFixed(1)}%`;
        document.getElementById('badge-saldo-akhir').innerText = `Saldo Akhir: ${formatKg(m.rice_balance_kg)} Beras`;
      }

      document.getElementById('riwayat-pending-info').innerText =
        (pending.deposits > 0 || pending.withdrawals > 0)
          ? `Antrean berjalan (belum memotong/menambah buku): ${pending.deposits} setoran gabah, ${pending.withdrawals} penarikan beras`
          : 'Tidak ada pengajuan menunggu verifikasi saat ini.';

      renderRiwayat();
    })
    .catch(err => {
      document.getElementById('alert-riwayat').innerHTML = `
        <div class="p-3.5 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-md">${esc(extractApiError(err))}</div>`;
      document.getElementById('tbody-riwayat').innerHTML = `
        <tr><td colspan="7" class="px-6 py-8 text-center font-body text-body-md text-error">${esc(extractApiError(err))}</td></tr>`;
    });
}

function renderRiwayat() {
  const tbody = document.getElementById('tbody-riwayat');
  if (!dataRiwayat.length) {
    tbody.innerHTML = `
      <tr>
        <td colspan="7" class="px-6 py-10 text-center font-body text-body-md text-on-surface-variant">
          Belum ada mutasi simpanan pada filter yang dipilih.
        </td>
      </tr>`;
    return;
  }

  tbody.innerHTML = dataRiwayat.map(row => {
    const isSetoran = row.jenis_mutasi === 'setoran';
    const badge = isSetoran
      ? '<span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm whitespace-nowrap">Setoran Gabah</span>'
      : '<span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm whitespace-nowrap">Penarikan Beras</span>';
    const deltaSign = row.delta_beras_kg >= 0 ? '+' : '';
    const deltaClass = isSetoran ? 'text-primary' : 'text-secondary';

    return `
      <tr class="hover:bg-surface-container-low">
        <td class="px-5 py-4 font-mono text-mono-md whitespace-nowrap">${esc(row.kode)}</td>
        <td class="px-5 py-4 font-mono text-mono-md whitespace-nowrap">${esc(row.tanggal)}</td>
        <td class="px-5 py-4">${badge}</td>
        <td class="px-5 py-4">
          <div class="font-body text-body-md text-on-surface">${esc(row.keterangan)}</div>
          <div class="font-body text-body-sm text-on-surface-variant">${esc(row.gudang)}</div>
        </td>
        <td class="px-5 py-4 text-right font-mono text-mono-md ${deltaClass} font-semibold tabular-nums whitespace-nowrap">${deltaSign}${formatKg(row.delta_beras_kg)}</td>
        <td class="px-5 py-4 text-right font-mono text-mono-md font-bold tabular-nums whitespace-nowrap">${formatKg(row.saldo_berjalan_kg)}</td>
        <td class="px-5 py-4 text-right print:hidden">
          <button type="button" onclick="lihatDetailMutasi('${esc(row.source_type)}', ${row.source_id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-on-surface">Struk</button>
        </td>
      </tr>`;
  }).join('');
}

function lihatDetailMutasi(sourceType, sourceId) {
  const url = sourceType === 'deposit' ? `/api/setoran-gabah/${sourceId}` : `/api/transaksi/${sourceId}`;
  axios.get(url)
    .then(res => {
      const d = res.data.data;
      let rows = [];
      if (sourceType === 'deposit') {
        document.getElementById('modal-riwayat-title').innerText = 'Struk Setoran Gabah';
        rows = [
          ['No. Struk', `<span class="font-mono font-semibold">${esc(d.deposit_code)}</span>`],
          ['Tanggal', `<span class="font-mono">${esc(d.deposit_date)}</span>`],
          ['Varietas', esc(d.jenis_beras?.nama_jenis || '-')],
          ['Gudang', esc(d.warehouse?.nama_gudang || '-')],
          ['Gabah Aktual', `<span class="font-mono">${formatKg(d.actual_gabah_kg ?? d.estimated_gabah_kg)}</span>`],
          ['Hasil Beras', `<span class="font-mono font-bold text-primary">+${formatKg(d.rice_yield_kg)}</span>`],
          ['Status', esc(d.status)],
          ['Catatan', esc(d.notes || d.land_location_note || '-')],
        ];
      } else {
        document.getElementById('modal-riwayat-title').innerText = 'Struk Penarikan Beras';
        rows = [
          ['No. Struk', `<span class="font-mono font-semibold">${esc(d.kode_transaksi)}</span>`],
          ['Tanggal', `<span class="font-mono">${esc(d.tanggal_transaksi)}</span>`],
          ['Jenis Beras', esc(d.jenis_beras?.nama_jenis || '-')],
          ['Gudang', esc(d.gudang?.nama_gudang || '-')],
          ['Jumlah Diambil', `<span class="font-mono font-bold text-secondary">-${formatKg(d.jumlah_kg)}</span>`],
          ['Pihak Terkait', esc(d.pihak_terkait || '-')],
          ['Keterangan', esc(d.keterangan || '-')],
        ];
      }
      document.getElementById('modal-riwayat-body').innerHTML = rows.map(([k, v]) => `
        <div class="flex items-start justify-between gap-4 py-1.5 border-b border-outline-variant/60 last:border-0">
          <span class="font-label text-label-md text-on-surface-variant">${k}</span>
          <span class="font-body text-body-md text-on-surface text-right">${v}</span>
        </div>`).join('');
      document.getElementById('modal-struk-riwayat').hidden = false;
    })
    .catch(err => {
      document.getElementById('alert-riwayat').innerHTML = `
        <div class="p-3.5 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-md">${esc(extractApiError(err, 'Gagal memuat detail struk.'))}</div>`;
    });
}

function tutupModalRiwayat() {
  document.getElementById('modal-struk-riwayat').hidden = true;
}

function eksporCsv() {
  if (!dataRiwayat.length) {
    alert('Tidak ada data mutasi untuk diekspor.');
    return;
  }
  const csvEscape = v => `"${String(v ?? '').replaceAll('"', '""')}"`;
  const header = ['No Struk', 'Tanggal', 'Jenis Mutasi', 'Gudang', 'Varietas', 'Keterangan', 'Perubahan Beras (Kg)', 'Saldo Berjalan (Kg)'];
  const lines = [header.map(csvEscape).join(',')];
  dataRiwayat.forEach(r => {
    lines.push([
      r.kode, r.tanggal, r.label_mutasi, r.gudang, r.varietas, r.keterangan, r.delta_beras_kg, r.saldo_berjalan_kg
    ].map(csvEscape).join(','));
  });
  const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = `buku-simpanan-petani-${new Date().toISOString().slice(0, 10)}.csv`;
  link.click();
  URL.revokeObjectURL(link.href);
}

document.getElementById('form-filter-riwayat').addEventListener('submit', function(e) {
  e.preventDefault();
  muatRiwayat();
});

function resetFilterRiwayat() {
  document.getElementById('filter-jenis').value = 'semua';
  document.getElementById('filter-awal').value = '';
  document.getElementById('filter-akhir').value = '';
  muatRiwayat();
}

document.addEventListener('DOMContentLoaded', muatRiwayat);
</script>
@endpush
