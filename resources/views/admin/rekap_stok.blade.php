@extends('layouts.app')
@section('title', 'Rekap Stok Desa')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Rekap stok</h1>
    <p class="font-body text-body-md text-on-surface-variant">Bandingkan stok setiap gudang dengan batas minimumnya.</p>
  </div>
  <button onclick="window.print()" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-tertiary text-on-tertiary hover:opacity-90 font-label text-label-md">
    <svg aria-hidden="true" class="local-icon" viewBox="0 0 24 24"><path d="M6 8V3h12v5M6 17H2V8h20v9h-4M6 13h12v8H6Z"/></svg>
    <span>Cetak Berita Acara Stok</span>
  </button>
</header>

<section class="bg-surface border border-outline-variant rounded-md overflow-hidden">
  <div class="p-5 border-b border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-2">
    <h2 class="font-title text-title-lg text-on-surface">Rincian Persediaan Beras Per Unit Gudang</h2>
    <span id="rekap-total-badge" class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm w-fit">Memuat stok...</span>
  </div>
  <div class="w-full overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-surface-container-low border-b border-outline-variant">
        <tr>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Kode Gudang</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Nama Unit Gudang</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Stok Awal</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Masuk / Keluar</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Stok Fisik</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Batas Minimum</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Status Audit</th>
        </tr>
      </thead>
      <tbody id="tbody-rekap-stok" class="divide-y divide-outline-variant">
        <tr>
          <td colspan="7" class="px-6 py-6 text-center font-body text-body-md text-on-surface-variant">Memuat data stok gudang...</td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

@include('pengurus.partials.verifikasi-pengajuan')
@endsection

@push('scripts')
<script>
function rekapEsc(val) {
  return String(val ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

function rekapFmtKg(val) {
  return Number(val || 0).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' Kg';
}

function muatRekapStokDesa() {
  const tbody = document.getElementById('tbody-rekap-stok');
  const badgeTotal = document.getElementById('rekap-total-badge');

  axios.get('/api/rekap')
    .then(res => {
      const rows = res.data.rekap_gudang || [];
      const totalStok = res.data.indikator?.total_sisa_stok_kg ?? 0;
      badgeTotal.innerText = `Total Cadangan: ${rekapFmtKg(totalStok)}`;

      if (!rows.length) {
        tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada data gudang.</td></tr>';
        return;
      }

      tbody.innerHTML = rows.map(g => {
        const statusBadge = g.di_bawah_minimum
          ? '<span class="px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-label text-label-sm whitespace-nowrap">Perlu Perhatian</span>'
          : '<span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm whitespace-nowrap">Sesuai &amp; Aman</span>';

        return `
          <tr class="hover:bg-surface-container-low">
            <td class="px-6 py-4 font-mono text-mono-md font-semibold whitespace-nowrap">${rekapEsc(g.kode_gudang)}</td>
            <td class="px-6 py-4 font-body text-body-md font-medium">${rekapEsc(g.nama_gudang)}</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums whitespace-nowrap">${rekapFmtKg(g.stok_awal)}</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md tabular-nums whitespace-nowrap">
              <span class="text-primary">+${rekapFmtKg(g.total_masuk_periode)}</span> / <span class="text-secondary">-${rekapFmtKg(g.total_keluar_periode)}</span>
            </td>
            <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums whitespace-nowrap">${rekapFmtKg(g.sisa_stok)}</td>
            <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums whitespace-nowrap">${rekapFmtKg(g.batas_minimum)}</td>
            <td class="px-6 py-4">${statusBadge}</td>
          </tr>`;
      }).join('');
    })
    .catch(err => {
      const msg = err?.response?.status === 401
        ? 'Token API tidak valid. Silakan keluar lalu login ulang.'
        : (err?.response?.data?.message || 'Gagal memuat data stok gudang.');
      badgeTotal.innerText = 'Gagal memuat';
      tbody.innerHTML = `<tr><td colspan="7" class="px-6 py-6 text-center font-body text-body-md text-error">${rekapEsc(msg)}</td></tr>`;
    });
}

document.addEventListener('DOMContentLoaded', muatRekapStokDesa);
</script>
@endpush
