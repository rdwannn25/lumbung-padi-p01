@extends('layouts.app')
@section('title', 'Transaksi Penerimaan & Penyaluran Beras')

@section('content')
  <header class="flex flex-col gap-1">
    <h1 class="font-headline text-headline-md text-on-surface">Transaksi Penerimaan &amp; Penyaluran Beras</h1>
    <p class="font-body text-body-md text-on-surface-variant">Verifikasi setoran gabah petani, proses penggilingan, dan catat mutasi beras dengan validasi stok otomatis</p>
  </header>

  <!-- Antrean Verifikasi Setoran Gabah Masuk dari Petani Mitra -->
  <section id="antrean-setoran" class="bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2.5">
        <span class="inline-flex items-center justify-center w-8 h-8 rounded-DEFAULT bg-secondary-container text-on-secondary-container">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">pending_actions</span>
        </span>
        <div>
          <h2 class="font-title text-title-md text-on-surface">Antrean Verifikasi Setoran Gabah Masuk</h2>
          <p class="font-body text-body-sm text-on-surface-variant">Pengajuan jadwal setoran dari Petani Mitra yang menunggu penimbangan &amp; penggilingan</p>
        </div>
      </div>
      <span id="badge-antrean-count" class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">0 Menunggu</span>
    </div>

    <div id="alert-setoran" class="px-4 pt-3 empty:hidden"></div>

    <!-- Form Proses & Giling Setoran (Muncul saat tombol Verifikasi & Giling diklik) -->
    <div id="panel-proses-setoran" class="hidden p-4 bg-surface-container-low border-b border-outline-variant">
      <div class="flex items-center justify-between gap-2 mb-3">
        <h3 id="proses-setoran-title" class="font-title text-title-sm text-on-surface">Verifikasi &amp; Proses Penggilingan Setoran</h3>
        <button type="button" onclick="tutupProsesSetoran()" class="text-on-surface-variant hover:text-on-surface font-label text-label-md">Tutup</button>
      </div>
      <form id="form-proses-setoran" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
        <input type="hidden" id="proses_deposit_id">
        <input type="hidden" id="proses_yield_rate" value="0.64">
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface">Gudang Tujuan</span>
          <select id="proses_warehouse_id" required class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-body text-body-sm"></select>
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface">Berat Aktual Gabah (Kg)</span>
          <input type="number" step="0.01" min="1" id="proses_actual_gabah" required class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-mono text-mono-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface">Hasil Beras (Kg)</span>
          <input type="number" step="0.01" min="0.1" id="proses_rice_yield" required class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-mono text-mono-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface">Catatan Penggilingan</span>
          <input type="text" id="proses_notes" placeholder="Opsional" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-body text-body-sm">
        </label>
        <button type="submit" class="px-4 py-2 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md transition-colors duration-state-change">
          Simpan &amp; Selesai Digiling
        </button>
      </form>
    </div>

    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Kode &amp; Tanggal</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Identitas Petani</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Varietas &amp; Lahan</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Gabah (Kg)</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Hasil Beras</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Status / Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-antrean-setoran" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </section>

  <!-- Antrean Permintaan Penarikan Beras Petani -->
  <section id="antrean-penarikan" class="bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2.5">
        <span class="inline-flex items-center justify-center w-8 h-8 rounded-DEFAULT bg-primary-container text-primary">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">shopping_bag</span>
        </span>
        <div>
          <h2 class="font-title text-title-md text-on-surface">Permintaan Penarikan Beras Petani</h2>
          <p class="font-body text-body-sm text-on-surface-variant">Pengajuan penarikan hak beras keluarga dari Petani Mitra</p>
        </div>
      </div>
      <span id="badge-penarikan-count" class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">0 Menunggu</span>
    </div>

    <div id="alert-penarikan" class="px-4 pt-3 empty:hidden"></div>

    <!-- Form Setujui & Serahkan Penarikan -->
    <div id="panel-proses-penarikan" class="hidden p-4 bg-surface-container-low border-b border-outline-variant">
      <div class="flex items-center justify-between gap-2 mb-3">
        <h3 id="proses-penarikan-title" class="font-title text-title-sm text-on-surface">Setujui &amp; Serahkan Penarikan Beras</h3>
        <button type="button" onclick="tutupProsesPenarikan()" class="text-on-surface-variant hover:text-on-surface font-label text-label-md">Tutup</button>
      </div>
      <form id="form-proses-penarikan" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
        <input type="hidden" id="penarikan_req_id">
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface">Gudang Pengambilan</span>
          <select id="penarikan_proses_warehouse_id" required class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-body text-body-sm"></select>
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface">Jenis Beras Diserahkan</span>
          <select id="penarikan_proses_jenis_id" required class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-body text-body-sm"></select>
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-sm text-on-surface">Catatan Penyerahan</span>
          <input type="text" id="penarikan_proses_notes" placeholder="Opsional" class="px-3 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-body text-body-sm">
        </label>
        <button type="submit" class="px-4 py-2 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md transition-colors duration-state-change">
          Konfirmasi Serahkan Beras
        </button>
      </form>
    </div>

    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Kode &amp; Tanggal</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Petani Mitra</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Saldo Hak</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Diminta (Kg)</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Keperluan &amp; Gudang</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Status / Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-antrean-penarikan" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </section>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
      <h2 class="font-title text-title-lg text-on-surface">Catat Transaksi Beras</h2>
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
          <span class="font-label text-label-md text-on-surface">Tipe Transaksi</span>
          <select id="transaction_type" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="IN_MILLING">Penerimaan Beras / Giling (Masuk)</option>
            <option value="OUT_FARMER_WITHDRAWAL">Penarikan Hak Beras Petani (Keluar)</option>
            <option value="OUT_CITIZEN_DISTRIBUTION">Penyaluran Beras Warga Dusun (Keluar)</option>
          </select>
        </label>
        <label id="group-farmer-id" class="hidden flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Petani Mitra Penerima Hak</span>
          <select id="farmer_id" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md"></select>
        </label>
        <label id="group-dusun-id" class="hidden flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Dusun Tujuan Penyaluran</span>
          <select id="dusun_id" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md"></select>
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Jumlah (Kg)</span>
          <input type="number" step="0.01" min="0.1" id="jumlah_kg" placeholder="Contoh: 40 atau 110" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
        </label>
        <label id="group-pihak-terkait" class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Asal Pemasok / Pihak Terkait</span>
          <input type="text" id="pihak_terkait" placeholder="Poktan Tani Makmur / Pemasok Desa" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Keterangan</span>
          <input type="text" id="keterangan" placeholder="Catatan tambahan (opsional)" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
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
                <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Detail</th>
              </tr>
            </thead>
            <tbody id="tabel-transaksi" class="divide-y divide-outline-variant"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Struk Digital Transaksi & Setoran -->
  <div id="modal-struk-digital" class="hidden fixed inset-0 z-50 bg-on-surface/50 backdrop-blur-xs flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-struk-title">
    <div class="w-full max-w-lg bg-surface border border-outline-variant rounded-md shadow-xl overflow-hidden">
      <div class="bg-primary text-on-primary px-5 py-4 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">receipt_long</span>
          <h3 id="modal-struk-title" class="font-title text-title-md">Struk Digital Transaksi e-Leuit</h3>
        </div>
        <button type="button" onclick="tutupStrukDigital()" class="inline-flex items-center justify-center w-8 h-8 rounded-DEFAULT hover:bg-white/15" aria-label="Tutup struk">
          <span class="material-symbols-outlined text-title-md">close</span>
        </button>
      </div>
      <div id="modal-struk-body" class="p-5 flex flex-col gap-3 text-body-md"></div>
      <div class="px-5 py-3.5 bg-surface-container-low border-t border-outline-variant flex items-center justify-end">
        <button type="button" onclick="tutupStrukDigital()" class="px-4 py-2 rounded-DEFAULT bg-surface border border-outline-variant font-label text-label-md text-on-surface hover:bg-surface-container">Tutup</button>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
function formatKg(val) {
  return Number(val || 0).toLocaleString('id-ID') + ' Kg';
}

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text ?? '';
  return div.innerHTML;
}

function perbaruiTipeTransaksiUI() {
  const tipe = document.getElementById('transaction_type').value;
  const grpFarmer = document.getElementById('group-farmer-id');
  const grpDusun = document.getElementById('group-dusun-id');
  const grpPihak = document.getElementById('group-pihak-terkait');
  const inputPihak = document.getElementById('pihak_terkait');

  grpFarmer.classList.toggle('hidden', tipe !== 'OUT_FARMER_WITHDRAWAL');
  grpFarmer.classList.toggle('flex', tipe === 'OUT_FARMER_WITHDRAWAL');

  grpDusun.classList.toggle('hidden', tipe !== 'OUT_CITIZEN_DISTRIBUTION');
  grpDusun.classList.toggle('flex', tipe === 'OUT_CITIZEN_DISTRIBUTION');

  grpPihak.classList.toggle('hidden', tipe !== 'IN_MILLING');
  grpPihak.classList.toggle('flex', tipe === 'IN_MILLING');
  inputPihak.required = tipe === 'IN_MILLING';
}

function muatDropdownDanStok() {
  axios.get('/api/gudang').then(res => {
    const select = document.getElementById('gudang_id');
    const prosesSelect = document.getElementById('proses_warehouse_id');
    const penarikanWhSelect = document.getElementById('penarikan_proses_warehouse_id');
    const box = document.getElementById('ringkasan-stok');
    const prevGudang = select.value;
    const prevProses = prosesSelect.value;
    const prevPenarikanWh = penarikanWhSelect.value;

    select.innerHTML = '';
    prosesSelect.innerHTML = '';
    penarikanWhSelect.innerHTML = '';
    box.innerHTML = '';

    res.data.data.forEach(g => {
      const optionHtml = `<option value="${g.id}">${escapeHtml(g.kode_gudang)} - ${escapeHtml(g.nama_gudang)} (Sisa: ${formatKg(g.stok_saat_ini)})</option>`;
      select.innerHTML += optionHtml;
      prosesSelect.innerHTML += optionHtml;
      penarikanWhSelect.innerHTML += optionHtml;

      const badge = g.stok_saat_ini < g.batas_minimum
        ? `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm">Perlu Perhatian (&lt; ${formatKg(g.batas_minimum)})</span>`
        : `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Aman</span>`;

      box.innerHTML += `<div class="p-3 rounded-DEFAULT bg-surface-container-low border border-outline-variant flex items-center justify-between gap-2">
        <span class="font-title text-title-sm text-on-surface">${escapeHtml(g.nama_gudang)}</span>
        <span class="flex items-center gap-2 font-mono text-mono-md tabular-nums">Sisa: <strong>${formatKg(g.stok_saat_ini)}</strong> ${badge}</span>
      </div>`;
    });

    if (prevGudang && Array.from(select.options).some(o => o.value === prevGudang)) select.value = prevGudang;
    if (prevProses && Array.from(prosesSelect.options).some(o => o.value === prevProses)) prosesSelect.value = prevProses;
    if (prevPenarikanWh && Array.from(penarikanWhSelect.options).some(o => o.value === prevPenarikanWh)) penarikanWhSelect.value = prevPenarikanWh;
  });

  axios.get('/api/jenis-beras').then(res => {
    const select = document.getElementById('jenis_beras_id');
    const penarikanJenis = document.getElementById('penarikan_proses_jenis_id');
    const prev = select.value;
    const prevPJ = penarikanJenis.value;
    select.innerHTML = '';
    penarikanJenis.innerHTML = '';
    res.data.data.forEach(b => {
      const opt = `<option value="${b.id}">${escapeHtml(b.kode_jenis)} - ${escapeHtml(b.nama_jenis)}</option>`;
      select.innerHTML += opt;
      penarikanJenis.innerHTML += opt;
    });
    if (prev && Array.from(select.options).some(o => o.value === prev)) select.value = prev;
    if (prevPJ && Array.from(penarikanJenis.options).some(o => o.value === prevPJ)) penarikanJenis.value = prevPJ;
  });
}

function muatAntreanSetoran() {
  axios.get('/api/setoran-gabah').then(res => {
    const tbody = document.getElementById('tabel-antrean-setoran');
    const list = res.data.data || [];
    const pendingCount = list.filter(d => d.status === 'Menunggu Verifikasi').length;
    document.getElementById('badge-antrean-count').innerText = `${pendingCount} Menunggu`;

    tbody.innerHTML = '';
    if (list.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada pengajuan setoran gabah.</td></tr>';
      return;
    }

    list.forEach(d => {
      const gabahVal = d.status === 'Selesai Digiling' && d.actual_gabah_kg !== null ? d.actual_gabah_kg : d.estimated_gabah_kg;
      const berasVal = d.status === 'Selesai Digiling' && d.rice_yield_kg !== null ? formatKg(d.rice_yield_kg) : '-';
      const yieldRate = d.jenis_beras?.default_yield_rate || 0.64;

      let aksiHtml = '';
      if (d.status === 'Menunggu Verifikasi') {
        const depositPayload = JSON.stringify({
          id: d.id,
          code: d.deposit_code,
          farmer: d.farmer?.name || '',
          estimated: d.estimated_gabah_kg,
          yieldRate: yieldRate,
        }).replace(/'/g, '&#39;');

        aksiHtml = `
          <div class="flex flex-wrap items-center gap-1.5">
            <button type="button" onclick='bukaProsesSetoran(${depositPayload})' class="px-2.5 py-1 rounded-sm bg-primary text-on-primary hover:bg-primary-hover font-label text-label-sm">
              Verifikasi &amp; Giling
            </button>
            <button type="button" onclick="tolakSetoran(${d.id})" class="px-2.5 py-1 rounded-sm bg-error-container text-on-error-container font-label text-label-sm">
              Tolak
            </button>
          </div>
        `;
      } else if (d.status === 'Ditolak') {
        aksiHtml = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm">Ditolak</span>`;
      } else {
        aksiHtml = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Selesai Digiling</span>`;
      }

      tbody.innerHTML += `
        <tr onclick="bukaStrukSetoran(${d.id})" class="${d.status === 'Menunggu Verifikasi' ? 'bg-secondary-container/20' : ''} hover:bg-surface-container-low cursor-pointer transition-colors duration-state-change">
          <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface whitespace-nowrap">${escapeHtml(d.deposit_code)}<br><span class="font-body text-body-sm text-on-surface-variant">${escapeHtml(d.deposit_date)}</span></td>
          <td class="px-4 py-3.5 font-body text-body-md text-on-surface">
            <strong>${escapeHtml(d.farmer?.name || '-')}</strong><br>
            <span class="text-body-sm text-on-surface-variant">${escapeHtml(d.farmer?.kelompok_tani || '-')} • ${escapeHtml(d.farmer?.dusun || '-')}</span>
          </td>
          <td class="px-4 py-3.5 font-body text-body-md text-on-surface">
            ${escapeHtml(d.jenis_beras?.nama_jenis || '-')}<br>
            <span class="text-body-sm text-on-surface-variant">${escapeHtml(d.land_location_note || '-')}</span>
          </td>
          <td class="px-4 py-3.5 text-right font-mono text-mono-md tabular-nums whitespace-nowrap">${formatKg(gabahVal)}</td>
          <td class="px-4 py-3.5 text-right font-mono text-mono-md text-primary font-semibold tabular-nums whitespace-nowrap">${berasVal}</td>
          <td class="px-4 py-3.5 whitespace-nowrap" onclick="event.stopPropagation()">${aksiHtml}</td>
        </tr>
      `;
    });
  });
}

function bukaProsesSetoran(item) {
  document.getElementById('panel-proses-setoran').classList.remove('hidden');
  document.getElementById('proses-setoran-title').innerText = `Verifikasi & Giling: ${item.code} (${item.farmer})`;
  document.getElementById('proses_deposit_id').value = item.id;
  document.getElementById('proses_yield_rate').value = item.yieldRate || 0.64;
  document.getElementById('proses_actual_gabah').value = item.estimated;
  document.getElementById('proses_rice_yield').value = Math.round(Number(item.estimated) * Number(item.yieldRate || 0.64) * 100) / 100;
  document.getElementById('proses_notes').value = '';
}

function tutupProsesSetoran() {
  document.getElementById('panel-proses-setoran').classList.add('hidden');
}

document.getElementById('proses_actual_gabah').addEventListener('input', function() {
  const actual = parseFloat(this.value) || 0;
  const rate = parseFloat(document.getElementById('proses_yield_rate').value) || 0.64;
  document.getElementById('proses_rice_yield').value = Math.round(actual * rate * 100) / 100;
});

document.getElementById('form-proses-setoran').addEventListener('submit', function(e) {
  e.preventDefault();
  const id = document.getElementById('proses_deposit_id').value;
  const payload = {
    action: 'approve',
    warehouse_id: document.getElementById('proses_warehouse_id').value,
    actual_gabah_kg: document.getElementById('proses_actual_gabah').value,
    rice_yield_kg: document.getElementById('proses_rice_yield').value,
    notes: document.getElementById('proses_notes').value,
  };

  axios.post(`/api/setoran-gabah/${id}/proses`, payload)
    .then(res => {
      document.getElementById('alert-setoran').innerHTML = `<div class="p-3 rounded-DEFAULT bg-primary-container text-on-primary-container font-body text-body-sm">${escapeHtml(res.data.message)}</div>`;
      tutupProsesSetoran();
      muatSemuaDataTransaksi();
      if (window.eleuitNotifySync) {
        window.eleuitNotifySync('milling');
      }
    })
    .catch(err => {
      const msg = err.response?.data?.message || 'Gagal memproses penggilingan.';
      document.getElementById('alert-setoran').innerHTML = `<div class="p-3 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-sm">${escapeHtml(msg)}</div>`;
    });
});

function tolakSetoran(id) {
  const alasan = prompt('Masukkan alasan penolakan setoran (opsional):') || '';
  axios.post(`/api/setoran-gabah/${id}/proses`, { action: 'reject', notes: alasan })
    .then(res => {
      document.getElementById('alert-setoran').innerHTML = `<div class="p-3 rounded-DEFAULT bg-secondary-container text-on-secondary-container font-body text-body-sm">${escapeHtml(res.data.message)}</div>`;
      muatSemuaDataTransaksi();
      if (window.eleuitNotifySync) {
        window.eleuitNotifySync('milling');
      }
    });
}

function muatAntreanPenarikan() {
  axios.get('/api/penarikan-beras').then(res => {
    const tbody = document.getElementById('tabel-antrean-penarikan');
    const list = res.data.data || [];
    const pendingCount = list.filter(item => item.status === 'Menunggu Persetujuan').length;
    document.getElementById('badge-penarikan-count').innerText = `${pendingCount} Menunggu`;

    tbody.innerHTML = '';
    if (list.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada pengajuan penarikan beras petani.</td></tr>';
      return;
    }

    list.forEach(item => {
      const tgl = (item.created_at || '').slice(0, 10);
      let aksiHtml = '';
      if (item.status === 'Menunggu Persetujuan') {
        const reqPayload = JSON.stringify({
          id: item.id,
          code: item.request_code,
          farmer: item.farmer?.name || '',
          kg: item.requested_kg,
          warehouseId: item.warehouse_id || '',
        }).replace(/'/g, '&#39;');
        aksiHtml = `
          <div class="flex flex-wrap items-center gap-1.5">
            <button type="button" onclick='bukaProsesPenarikan(${reqPayload})' class="px-2.5 py-1 rounded-sm bg-primary text-on-primary hover:bg-primary-hover font-label text-label-sm">
              Setujui &amp; Serahkan
            </button>
            <button type="button" onclick="tolakPenarikan(${item.id})" class="px-2.5 py-1 rounded-sm bg-error-container text-on-error-container font-label text-label-sm">
              Tolak
            </button>
          </div>
        `;
      } else if (item.status === 'Ditolak') {
        aksiHtml = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm">Ditolak</span>';
      } else {
        aksiHtml = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Disetujui</span>';
      }

      tbody.innerHTML += `
        <tr class="${item.status === 'Menunggu Persetujuan' ? 'bg-primary-container/20' : ''} hover:bg-surface-container-low">
          <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface whitespace-nowrap">${escapeHtml(item.request_code)}<br><span class="font-body text-body-sm text-on-surface-variant">${escapeHtml(tgl)}</span></td>
          <td class="px-4 py-3.5 font-body text-body-md text-on-surface">
            <strong>${escapeHtml(item.farmer?.name || '-')}</strong><br>
            <span class="text-body-sm text-on-surface-variant">${escapeHtml(item.farmer?.kelompok_tani || '-')}</span>
          </td>
          <td class="px-4 py-3.5 text-right font-mono text-mono-md text-on-surface-variant tabular-nums whitespace-nowrap">${formatKg(item.farmer_balance_kg)}</td>
          <td class="px-4 py-3.5 text-right font-mono text-mono-md text-primary font-bold tabular-nums whitespace-nowrap">${formatKg(item.requested_kg)}</td>
          <td class="px-4 py-3.5 font-body text-body-sm text-on-surface-variant">
            ${escapeHtml(item.notes || '-')}<br>
            <span class="text-on-surface">${escapeHtml(item.warehouse?.nama_gudang || 'Bebas Gudang')}</span>
          </td>
          <td class="px-4 py-3.5 whitespace-nowrap">${aksiHtml}</td>
        </tr>
      `;
    });
  });
}

function bukaProsesPenarikan(item) {
  document.getElementById('panel-proses-penarikan').classList.remove('hidden');
  document.getElementById('proses-penarikan-title').innerText = `Setujui & Serahkan: ${item.code} (${item.farmer} — ${formatKg(item.kg)})`;
  document.getElementById('penarikan_req_id').value = item.id;
  if (item.warehouseId) {
    document.getElementById('penarikan_proses_warehouse_id').value = String(item.warehouseId);
  }
  document.getElementById('penarikan_proses_notes').value = '';
}

function tutupProsesPenarikan() {
  document.getElementById('panel-proses-penarikan').classList.add('hidden');
}

document.getElementById('form-proses-penarikan').addEventListener('submit', function(e) {
  e.preventDefault();
  const id = document.getElementById('penarikan_req_id').value;
  const payload = {
    action: 'approve',
    warehouse_id: document.getElementById('penarikan_proses_warehouse_id').value,
    jenis_beras_id: document.getElementById('penarikan_proses_jenis_id').value,
    decision_notes: document.getElementById('penarikan_proses_notes').value,
  };

  axios.post(`/api/penarikan-beras/${id}/proses`, payload)
    .then(res => {
      const cls = res.data.peringatan_minimum ? 'bg-secondary-container text-on-secondary-container' : 'bg-primary-container text-on-primary-container';
      document.getElementById('alert-penarikan').innerHTML = `<div class="p-3 rounded-DEFAULT ${cls} font-body text-body-sm">${escapeHtml(res.data.message)}</div>`;
      tutupProsesPenarikan();
      muatSemuaDataTransaksi();
      if (window.eleuitNotifySync) {
        window.eleuitNotifySync('withdrawals');
      }
    })
    .catch(err => {
      const msg = err.response?.data?.message || 'Gagal menyetujui penarikan.';
      document.getElementById('alert-penarikan').innerHTML = `<div class="p-3 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-sm">${escapeHtml(msg)}</div>`;
    });
});

function tolakPenarikan(id) {
  const alasan = prompt('Masukkan alasan penolakan penarikan (opsional):') || '';
  axios.post(`/api/penarikan-beras/${id}/proses`, { action: 'reject', decision_notes: alasan })
    .then(res => {
      document.getElementById('alert-penarikan').innerHTML = `<div class="p-3 rounded-DEFAULT bg-secondary-container text-on-secondary-container font-body text-body-sm">${escapeHtml(res.data.message)}</div>`;
      muatSemuaDataTransaksi();
      if (window.eleuitNotifySync) {
        window.eleuitNotifySync('withdrawals');
      }
    });
}

function bukaStrukSetoran(id) {
  axios.get(`/api/setoran-gabah/${id}`).then(res => {
    const d = res.data.data;
    const gabah = d.status === 'Selesai Digiling' && d.actual_gabah_kg !== null ? d.actual_gabah_kg : d.estimated_gabah_kg;
    const beras = d.status === 'Selesai Digiling' && d.rice_yield_kg !== null ? d.rice_yield_kg : null;
    const rendemen = (beras !== null && gabah > 0) ? ((beras / gabah) * 100).toFixed(1) + '%' : '-';

    document.getElementById('modal-struk-body').innerHTML = `
      <div class="flex items-center justify-between pb-3 border-b border-outline-variant">
        <div><p class="text-xs text-on-surface-variant">Kode Setoran</p><p class="font-mono font-bold text-on-surface">${escapeHtml(d.deposit_code)}</p></div>
        <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">${escapeHtml(d.status)}</span>
      </div>
      <div class="grid grid-cols-2 gap-3 text-sm">
        <div><span class="text-xs text-on-surface-variant block">Tanggal Setoran</span><strong>${escapeHtml(d.deposit_date)}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Petani &amp; Poktan</span><strong>${escapeHtml(d.farmer?.name || '-')}</strong><br><span class="text-xs text-on-surface-variant">${escapeHtml(d.farmer?.kelompok_tani || '-')}</span></div>
        <div><span class="text-xs text-on-surface-variant block">Varietas Padi</span><strong>${escapeHtml(d.jenis_beras?.nama_jenis || '-')}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Gudang Penyimpanan</span><strong>${escapeHtml(d.warehouse ? `${d.warehouse.kode_gudang} - ${d.warehouse.nama_gudang}` : '-')}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Gabah Masuk</span><strong class="font-mono">${formatKg(gabah)}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Hasil Beras (Rendemen)</span><strong class="font-mono text-primary">${beras !== null ? formatKg(beras) : '-'} (${rendemen})</strong></div>
      </div>
      <div class="p-3 rounded-DEFAULT bg-surface-container-low border border-outline-variant text-xs">
        <span class="text-on-surface-variant block">Catatan Lokasi Lahan:</span>
        <strong class="text-on-surface">${escapeHtml(d.land_location_note || '-')}</strong>
      </div>
    `;
    document.getElementById('modal-struk-digital').classList.remove('hidden');
  });
}

function bukaStrukTransaksi(id) {
  axios.get(`/api/transaksi/${id}`).then(res => {
    const t = res.data.data;
    const dep = t.grain_deposit;
    const gabah = dep ? (dep.actual_gabah_kg || dep.estimated_gabah_kg) : null;
    const rendemen = (gabah && gabah > 0) ? ((t.jumlah_kg / gabah) * 100).toFixed(1) + '%' : '-';
    const tujuanAtauPetani = t.farmer
      ? `${t.farmer.name} (${t.farmer.kelompok_tani || 'Petani Mitra'})`
      : (t.dusun ? `${t.dusun.dusun_name} (${t.dusun.kk_count} KK)` : t.pihak_terkait);

    document.getElementById('modal-struk-body').innerHTML = `
      <div class="flex items-center justify-between pb-3 border-b border-outline-variant">
        <div><p class="text-xs text-on-surface-variant">Kode Referensi</p><p class="font-mono font-bold text-on-surface">${escapeHtml(t.kode_transaksi)}</p></div>
        <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">${escapeHtml(t.status || 'Selesai')}</span>
      </div>
      <div class="grid grid-cols-2 gap-3 text-sm">
        <div><span class="text-xs text-on-surface-variant block">Tanggal Transaksi</span><strong>${escapeHtml(t.tanggal_transaksi)}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Petani / Tujuan</span><strong>${escapeHtml(tujuanAtauPetani)}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Jenis Beras</span><strong>${escapeHtml(t.jenis_beras?.nama_jenis || '-')}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Gudang Penyimpanan</span><strong>${escapeHtml(t.gudang ? `${t.gudang.kode_gudang} - ${t.gudang.nama_gudang}` : '-')}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Berat Beras (${t.jenis_transaksi.toUpperCase()})</span><strong class="font-mono text-primary">${formatKg(t.jumlah_kg)}</strong></div>
        <div><span class="text-xs text-on-surface-variant block">Gabah / Rendemen</span><strong class="font-mono">${gabah ? `${formatKg(gabah)} (${rendemen})` : '-'}</strong></div>
      </div>
      <div class="p-3 rounded-DEFAULT bg-surface-container-low border border-outline-variant text-xs">
        <span class="text-on-surface-variant block">Keterangan / Lokasi Lahan:</span>
        <strong class="text-on-surface">${escapeHtml(dep?.land_location_note || t.keterangan || '-')}</strong>
      </div>
    `;
    document.getElementById('modal-struk-digital').classList.remove('hidden');
  });
}

function tutupStrukDigital() {
  document.getElementById('modal-struk-digital').classList.add('hidden');
}

function muatTransaksi() {
  axios.get('/api/transaksi').then(res => {
    const farmerSelect = document.getElementById('farmer_id');
    const prevFarmer = farmerSelect.value;
    farmerSelect.innerHTML = '';
    (res.data.farmers || []).forEach(f => {
      farmerSelect.innerHTML += `<option value="${f.farmer_id}">${escapeHtml(f.name)} (Saldo: ${formatKg(f.rice_balance_kg)})</option>`;
    });
    if (prevFarmer && Array.from(farmerSelect.options).some(o => o.value === prevFarmer)) {
      farmerSelect.value = prevFarmer;
    }

    const dusunSelect = document.getElementById('dusun_id');
    const prevDusun = dusunSelect.value;
    dusunSelect.innerHTML = '';
    (res.data.dusuns || []).forEach(d => {
      dusunSelect.innerHTML += `<option value="${d.id}">${escapeHtml(d.dusun_name)} (${d.kk_count} KK)</option>`;
    });
    if (prevDusun && Array.from(dusunSelect.options).some(o => o.value === prevDusun)) {
      dusunSelect.value = prevDusun;
    }

    const tbody = document.getElementById('tabel-transaksi');
    tbody.innerHTML = '';
    if (res.data.data.length === 0) {
      tbody.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada mutasi stok beras pada periode berjalan.</td></tr>';
      return;
    }

    res.data.data.forEach(t => {
      let badge = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-info-container text-on-info-container font-label text-label-sm">MASUK</span>';
      if (t.transaction_type === 'OUT_FARMER_WITHDRAWAL') {
        badge = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">PENARIKAN PETANI</span>';
      } else if (t.jenis_transaksi === 'keluar') {
        badge = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-tertiary-container text-on-tertiary-container font-label text-label-sm">PENYALURAN WARGA</span>';
      }

      tbody.innerHTML += `
        <tr onclick="bukaStrukTransaksi(${t.id})" class="hover:bg-surface-container-low cursor-pointer transition-colors duration-state-change">
          <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface whitespace-nowrap">${escapeHtml(t.kode_transaksi)}<br><span class="font-body text-body-sm text-on-surface-variant">${escapeHtml(t.tanggal_transaksi)}</span></td>
          <td class="px-4 py-3.5 font-body text-body-md text-on-surface">${escapeHtml(t.gudang?.nama_gudang || '-')}</td>
          <td class="px-4 py-3.5 font-body text-body-md text-on-surface">${escapeHtml(t.jenis_beras?.nama_jenis || '-')}</td>
          <td class="px-4 py-3.5">${badge}</td>
          <td class="px-4 py-3.5 text-right font-mono text-mono-md text-on-surface font-bold tabular-nums whitespace-nowrap">${formatKg(t.jumlah_kg)}</td>
          <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">${escapeHtml(t.pihak_terkait)}</td>
          <td class="px-4 py-3.5 text-right" onclick="event.stopPropagation()">
            <button type="button" onclick="bukaStrukTransaksi(${t.id})" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-sm bg-surface-container hover:bg-primary-container hover:text-primary font-label text-label-sm">
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">receipt_long</span>
              <span>Struk</span>
            </button>
          </td>
        </tr>
      `;
    });
  });
}

function muatSemuaDataTransaksi() {
  muatDropdownDanStok();
  muatAntreanSetoran();
  muatAntreanPenarikan();
  muatTransaksi();
}

document.getElementById('transaction_type').addEventListener('change', perbaruiTipeTransaksiUI);

document.getElementById('form-transaksi').addEventListener('submit', function(e) {
  e.preventDefault();
  const tipe = document.getElementById('transaction_type').value;
  const payload = {
    tanggal_transaksi: document.getElementById('tanggal_transaksi').value,
    gudang_id: document.getElementById('gudang_id').value,
    jenis_beras_id: document.getElementById('jenis_beras_id').value,
    transaction_type: tipe,
    farmer_id: tipe === 'OUT_FARMER_WITHDRAWAL' ? document.getElementById('farmer_id').value : null,
    dusun_id: tipe === 'OUT_CITIZEN_DISTRIBUTION' ? document.getElementById('dusun_id').value : null,
    jumlah_kg: document.getElementById('jumlah_kg').value,
    pihak_terkait: tipe === 'IN_MILLING' ? document.getElementById('pihak_terkait').value : null,
    keterangan: document.getElementById('keterangan').value,
  };

  axios.post('/api/transaksi', payload)
    .then(res => {
      const boxClass = res.data.peringatan_minimum
        ? 'bg-secondary-container text-on-secondary-container'
        : 'bg-primary-container text-on-primary-container';
      document.getElementById('alert-transaksi').innerHTML = `<div class="p-3 rounded-DEFAULT ${boxClass} font-body text-body-sm">${escapeHtml(res.data.message)}</div>`;
      document.getElementById('jumlah_kg').value = '';
      document.getElementById('keterangan').value = '';
      muatSemuaDataTransaksi();
      if (window.eleuitNotifySync) {
        window.eleuitNotifySync('transactions');
      }
    })
    .catch(err => {
      const pesan = err.response?.data?.message || 'Transaksi gagal diproses.';
      document.getElementById('alert-transaksi').innerHTML = `<div class="p-3 rounded-DEFAULT bg-error-container text-on-error-container font-body text-body-sm">${escapeHtml(pesan)}</div>`;
    });
});

document.addEventListener('DOMContentLoaded', () => {
  perbaruiTipeTransaksiUI();
  muatSemuaDataTransaksi();
});

if (window.eleuitRegisterRefresh) {
  window.eleuitRegisterRefresh(muatSemuaDataTransaksi);
}
</script>
@endpush
