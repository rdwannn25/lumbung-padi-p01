@extends('layouts.app')

@section('title', 'Petani Terdaftar')

@section('content')
<style>
  .ap-detail-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 8px 0; border-bottom: 1px solid rgb(var(--c-outline) / 0.6); }
  .ap-detail-row:last-child { border-bottom: 0; }
  .ap-detail-row span { font-size: 13px; color: rgb(var(--c-on-variant)); flex-shrink: 0; }
  .ap-detail-row strong { font-size: 14px; color: rgb(var(--c-on-surface)); text-align: right; overflow-wrap: anywhere; }
  .ap-gudang-card { display: flex; flex-direction: column; gap: 6px; padding: 16px; border: 1px solid rgb(var(--c-outline)); border-radius: 9px; background: rgb(var(--c-surface)); min-width: 0; }
  .ap-gudang-card:hover { background: rgb(var(--c-surface-ctr)); }
  .ap-gudang-card[data-active="true"] { border-color: rgb(var(--c-primary)); }
  .ap-filter-grid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 12px; align-items: end; }
  .ap-col-search { grid-column: span 4; }
  .ap-col-gudang { grid-column: span 3; }
  .ap-col-status { grid-column: span 2; }
  .ap-col-actions { grid-column: span 3; display: flex; gap: 8px; }
  @media (max-width: 980px) {
    .ap-col-search, .ap-col-gudang, .ap-col-status, .ap-col-actions { grid-column: span 6; }
  }
  @media (max-width: 639px) {
    .ap-col-search, .ap-col-gudang, .ap-col-status, .ap-col-actions { grid-column: span 12; }
  }
</style>

<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Petani Terdaftar</h1>
    <p class="font-body text-body-md text-on-surface-variant">Pantau biodata lengkap petani mitra serta atur penempatan lumbung masing-masing petani.</p>
  </div>
  <a href="{{ route('admin.gudang.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:bg-surface-container">
    <span>Lihat Data Gudang</span>
  </a>
</header>

@if(session('success'))
  <div role="status" class="p-3.5 rounded-DEFAULT bg-primary-container text-on-primary-container border border-primary/30 font-body text-body-md">
    {{ session('success') }}
  </div>
@endif

@if($errors->any())
  <div role="alert" class="p-3.5 rounded-DEFAULT bg-error-container text-on-error-container border border-error/30 font-body text-body-md">
    <strong>Gagal memperbarui data petani:</strong>
    <ul class="mt-1 space-y-1" style="padding-left: 18px; list-style: disc;">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<!-- KPI Ringkasan -->
<section aria-label="Ringkasan petani terdaftar" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
  <article class="bg-surface border border-outline-variant border-t-4 border-t-primary rounded-md p-5 flex flex-col gap-1">
    <h2 class="font-label text-label-md text-on-surface-variant">Total Petani</h2>
    <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $summary['total'] }}</p>
  </article>
  <article class="bg-surface border border-outline-variant border-t-4 border-t-primary rounded-md p-5 flex flex-col gap-1">
    <h2 class="font-label text-label-md text-on-surface-variant">Status Aktif</h2>
    <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $summary['aktif'] }}</p>
  </article>
  <article class="bg-surface border border-outline-variant border-t-4 border-t-secondary rounded-md p-5 flex flex-col gap-1">
    <h2 class="font-label text-label-md text-on-surface-variant">Sudah Ditempatkan</h2>
    <p class="font-headline text-headline-lg text-secondary tabular-nums">{{ $summary['ditempatkan'] }}</p>
  </article>
  <article class="bg-surface border border-outline-variant border-t-4 border-t-error rounded-md p-5 flex flex-col gap-1">
    <h2 class="font-label text-label-md text-on-surface-variant">Belum Ditempatkan</h2>
    <p class="font-headline text-headline-lg text-error tabular-nums">{{ $summary['belum_ditempatkan'] }}</p>
  </article>
</section>

<!-- Sebaran Petani per Lumbung -->
@if($gudangs->isNotEmpty())
  <section aria-label="Sebaran petani per lumbung" class="flex flex-col gap-3">
    <h2 class="font-title text-title-lg text-on-surface">Sebaran Penempatan per Lumbung</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      @foreach($gudangs as $g)
        @php
          $isActiveFilter = $filters['gudang_id'] === (string) $g->id;
        @endphp
        <a href="{{ route('admin.petani.index', array_filter(['search' => $filters['search'], 'status' => $filters['status'], 'gudang_id' => $g->id])) }}"
           class="ap-gudang-card" data-active="{{ $isActiveFilter ? 'true' : 'false' }}">
          <div class="flex items-center justify-between gap-2">
            <span class="font-mono text-label-sm text-primary font-semibold">{{ $g->kode_gudang }}</span>
            <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm tabular-nums">
              {{ $g->petanis_count }} Petani
            </span>
          </div>
          <strong class="font-title text-title-sm text-on-surface">{{ $g->nama_gudang }}</strong>
          <span class="font-body text-body-sm text-on-surface-variant">{{ $g->lokasi }}</span>
        </a>
      @endforeach
    </div>
  </section>
@endif

<!-- Filter & Tabel Petani Terdaftar -->
<section class="bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col">
  <div class="p-5 border-b border-outline-variant flex flex-col gap-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="font-title text-title-lg text-on-surface">Biodata &amp; Penempatan Petani</h2>
        <p class="font-body text-body-sm text-on-surface-variant">Menampilkan {{ $petani->count() }} dari {{ $summary['total'] }} petani terdaftar.</p>
      </div>
    </div>

    <form method="GET" action="{{ route('admin.petani.index') }}" class="ap-filter-grid">
      <label class="ap-col-search flex flex-col gap-1">
        <span class="font-label text-label-sm text-on-surface-variant">Cari Petani</span>
        <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Nama, kode, email, poktan, dusun, HP..." class="w-full px-3 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm">
      </label>

      <label class="ap-col-gudang flex flex-col gap-1">
        <span class="font-label text-label-sm text-on-surface-variant">Lumbung Penempatan</span>
        <select name="gudang_id" class="w-full px-3 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm">
          <option value="">Semua Lumbung</option>
          @foreach($gudangs as $g)
            <option value="{{ $g->id }}" {{ $filters['gudang_id'] === (string) $g->id ? 'selected' : '' }}>
              {{ $g->kode_gudang }} — {{ $g->nama_gudang }}
            </option>
          @endforeach
          <option value="belum" {{ $filters['gudang_id'] === 'belum' ? 'selected' : '' }}>Belum Ditempatkan</option>
        </select>
      </label>

      <label class="ap-col-status flex flex-col gap-1">
        <span class="font-label text-label-sm text-on-surface-variant">Status</span>
        <select name="status" class="w-full px-3 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-sm">
          <option value="">Semua Status</option>
          <option value="Aktif" {{ $filters['status'] === 'Aktif' ? 'selected' : '' }}>Aktif</option>
          <option value="Nonaktif" {{ $filters['status'] === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
      </label>

      <div class="ap-col-actions">
        <button type="submit" class="flex-1 px-4 py-2 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-sm">
          Filter
        </button>
        <a href="{{ route('admin.petani.index') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-on-surface-variant">
          Reset
        </a>
      </div>
    </form>
  </div>

  <div class="w-full overflow-x-auto">
    <table class="w-full text-left border-collapse" style="font-size: 13px;">
      <thead class="bg-surface-container-low border-b border-outline-variant">
        <tr>
          <th style="padding: 12px 12px;" class="text-on-surface-variant font-label text-label-sm">Petani</th>
          <th style="padding: 12px 10px;" class="text-on-surface-variant font-label text-label-sm">Kontak</th>
          <th style="padding: 12px 10px;" class="text-on-surface-variant font-label text-label-sm">Poktan &amp; Dusun</th>
          <th style="padding: 12px 10px;" class="text-on-surface-variant font-label text-label-sm text-right">Lahan</th>
          <th style="padding: 12px 10px;" class="text-on-surface-variant font-label text-label-sm">Lumbung</th>
          <th style="padding: 12px 12px;" class="text-on-surface-variant font-label text-label-sm text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-outline-variant">
        @forelse($petani as $row)
          @php
            $status = $row->status_petani ?: 'Aktif';
            $isAktif = $status === 'Aktif';
            $luas = $row->luas_lahan !== null
              ? number_format((float) $row->luas_lahan, 2, ',', '.').' Ha'
              : '-';
            $payload = [
              'id' => $row->id,
              'name' => $row->name,
              'email' => $row->email,
              'kode_petani' => $row->kode_petani,
              'no_hp' => $row->no_hp,
              'kelompok_tani' => $row->kelompok_tani,
              'dusun' => $row->dusun,
              'alamat' => $row->alamat,
              'luas_lahan' => $row->luas_lahan,
              'luas_label' => $luas,
              'status_petani' => $status,
              'gudang_id' => $row->gudang_id,
              'gudang_kode' => $row->gudang?->kode_gudang,
              'gudang_nama' => $row->gudang?->nama_gudang,
              'gudang_lokasi' => $row->gudang?->lokasi,
              'gudang_pj' => $row->gudang?->penanggung_jawab,
              'update_url' => route('admin.petani.update', $row),
            ];
          @endphp
          <tr class="hover:bg-surface-container-low">
            <td style="padding: 12px 12px;">
              <div class="flex flex-wrap items-center gap-1.5">
                <span class="font-mono text-body-sm text-primary font-semibold">{{ $row->kode_petani ?? '-' }}</span>
                <span class="px-2 py-0.5 rounded-full font-label {{ $isAktif ? 'bg-primary-container text-on-primary-container' : 'bg-error-container text-on-error-container' }}" style="font-size: 11px;">
                  {{ $status }}
                </span>
              </div>
              <div class="font-body text-body-md font-medium text-on-surface">{{ $row->name }}</div>
              <div class="font-mono text-body-sm text-on-surface-variant break-words">{{ $row->email }}</div>
            </td>
            <td style="padding: 12px 10px;">
              <div class="font-mono text-body-sm text-on-surface">{{ $row->no_hp ?? '-' }}</div>
              <div class="font-body text-body-sm text-on-surface-variant break-words">{{ $row->alamat ?? '-' }}</div>
            </td>
            <td style="padding: 12px 10px;">
              <div class="font-body text-body-sm font-medium text-on-surface">{{ $row->kelompok_tani ?? '-' }}</div>
              <div class="font-body text-body-sm text-on-surface-variant">{{ $row->dusun ?? '-' }}</div>
            </td>
            <td style="padding: 12px 10px;" class="text-right font-mono text-body-sm tabular-nums whitespace-nowrap">{{ $luas }}</td>
            <td style="padding: 12px 10px;">
              @if($row->gudang)
                <div class="font-body text-body-sm font-medium text-on-surface">
                  <span class="font-mono text-primary">{{ $row->gudang->kode_gudang }}</span>
                  &bull; {{ $row->gudang->nama_gudang }}
                </div>
                <div class="font-body text-body-sm text-on-surface-variant">{{ $row->gudang->lokasi }}</div>
              @else
                <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-body-sm whitespace-nowrap">
                  Belum Ditempatkan
                </span>
              @endif
            </td>
            <td style="padding: 12px 12px;" class="text-right whitespace-nowrap">
              <div class="flex items-center justify-end gap-1.5">
                <button type="button" data-petani="{{ json_encode($payload) }}" onclick="bukaModalDetail(this)" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-body-sm text-on-surface">
                  Detail
                </button>
                <button type="button" data-petani="{{ json_encode($payload) }}" onclick="bukaModalEdit(this)" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-body-sm text-primary">
                  Atur
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-5 py-10 text-center">
              <div class="flex flex-col items-center gap-3">
                <p class="font-body text-body-md text-on-surface-variant">Tidak ada data petani yang sesuai dengan filter.</p>
                <a href="{{ route('admin.petani.index') }}" class="px-4 py-2 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-on-surface">
                  Tampilkan Semua
                </a>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>

<!-- Modal Detail Biodata & Penempatan -->
<div id="modal-detail-petani" hidden role="dialog" aria-modal="true" aria-labelledby="modal-detail-petani-title" class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
  <div class="bg-surface border border-outline-variant rounded-md w-full max-w-lg p-6 flex flex-col gap-4 max-h-[90vh] overflow-y-auto">
    <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-3">
      <h3 id="modal-detail-petani-title" class="font-title text-title-lg text-on-surface">Detail Biodata Petani</h3>
      <button type="button" onclick="tutupModalPetani('modal-detail-petani')" aria-label="Tutup" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant text-on-surface-variant hover:bg-surface-container">Tutup</button>
    </div>
    <div class="flex flex-col">
      <div class="ap-detail-row"><span>Kode Petani</span><strong id="det-kode" class="font-mono">-</strong></div>
      <div class="ap-detail-row"><span>Nama Lengkap</span><strong id="det-nama">-</strong></div>
      <div class="ap-detail-row"><span>Email Akun</span><strong id="det-email" class="font-mono">-</strong></div>
      <div class="ap-detail-row"><span>No. HP / WhatsApp</span><strong id="det-hp" class="font-mono">-</strong></div>
      <div class="ap-detail-row"><span>Kelompok Tani</span><strong id="det-poktan">-</strong></div>
      <div class="ap-detail-row"><span>Dusun</span><strong id="det-dusun">-</strong></div>
      <div class="ap-detail-row"><span>Alamat / Blok Sawah</span><strong id="det-alamat">-</strong></div>
      <div class="ap-detail-row"><span>Luas Lahan</span><strong id="det-luas" class="tabular-nums">-</strong></div>
      <div class="ap-detail-row"><span>Status Keanggotaan</span><strong id="det-status">-</strong></div>
      <div class="ap-detail-row"><span>Lumbung Penempatan</span><strong id="det-gudang">-</strong></div>
      <div class="ap-detail-row"><span>Lokasi Lumbung</span><strong id="det-gudang-lokasi">-</strong></div>
      <div class="ap-detail-row"><span>Penanggung Jawab</span><strong id="det-gudang-pj">-</strong></div>
    </div>
    <div class="flex justify-end pt-2 border-t border-outline-variant">
      <button type="button" onclick="tutupModalPetani('modal-detail-petani')" class="px-4 py-2 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-md text-on-surface">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- Modal Edit Biodata & Penempatan Lumbung -->
<div id="modal-edit-petani" hidden role="dialog" aria-modal="true" aria-labelledby="modal-edit-petani-title" class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
  <div class="bg-surface border border-outline-variant rounded-md w-full max-w-lg p-6 flex flex-col gap-4 max-h-[90vh] overflow-y-auto">
    <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-3">
      <h3 id="modal-edit-petani-title" class="font-title text-title-lg text-on-surface">Atur Biodata &amp; Penempatan</h3>
      <button type="button" onclick="tutupModalPetani('modal-edit-petani')" aria-label="Tutup" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant text-on-surface-variant hover:bg-surface-container">Tutup</button>
    </div>

    <form id="form-edit-petani" method="POST" action="" class="flex flex-col gap-3.5">
      @csrf
      @method('PUT')

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Kode Petani</span>
          <input type="text" id="edit-kode" name="kode_petani" maxlength="30" placeholder="PTN-001" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Status</span>
          <select id="edit-status" name="status_petani" required class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
          </select>
        </label>
      </div>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Nama Lengkap</span>
        <input type="text" id="edit-nama" name="name" required maxlength="255" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Penempatan Lumbung (Gudang)</span>
        <select id="edit-gudang" name="gudang_id" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="">-- Belum Ditempatkan --</option>
          @foreach($gudangs as $g)
            <option value="{{ $g->id }}">{{ $g->kode_gudang }} — {{ $g->nama_gudang }} ({{ $g->lokasi }})</option>
          @endforeach
        </select>
      </label>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">No. HP / WhatsApp</span>
          <input type="text" id="edit-hp" name="no_hp" maxlength="30" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Luas Lahan (Ha)</span>
          <input type="number" id="edit-luas" name="luas_lahan" min="0.01" max="9999.99" step="0.01" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
        </label>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Kelompok Tani</span>
          <input type="text" id="edit-poktan" name="kelompok_tani" maxlength="120" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-label text-label-md text-on-surface">Dusun</span>
          <input type="text" id="edit-dusun" name="dusun" maxlength="120" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        </label>
      </div>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Alamat / Blok Sawah</span>
        <input type="text" id="edit-alamat" name="alamat" maxlength="255" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>

      <div class="flex justify-end gap-2 pt-2 border-t border-outline-variant">
        <button type="button" onclick="tutupModalPetani('modal-edit-petani')" class="px-4 py-2 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-md text-on-surface">
          Batal
        </button>
        <button type="submit" class="px-4 py-2 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function setText(id, value) {
  const el = document.getElementById(id);
  if (el) el.textContent = (value !== null && value !== undefined && String(value).trim() !== '') ? String(value) : '-';
}

function bukaModalDetail(btn) {
  const data = JSON.parse(btn.getAttribute('data-petani') || '{}');
  setText('det-kode', data.kode_petani);
  setText('det-nama', data.name);
  setText('det-email', data.email);
  setText('det-hp', data.no_hp);
  setText('det-poktan', data.kelompok_tani);
  setText('det-dusun', data.dusun);
  setText('det-alamat', data.alamat);
  setText('det-luas', data.luas_label);
  setText('det-status', data.status_petani);
  setText('det-gudang', data.gudang_nama ? `${data.gudang_kode} — ${data.gudang_nama}` : 'Belum Ditempatkan');
  setText('det-gudang-lokasi', data.gudang_lokasi);
  setText('det-gudang-pj', data.gudang_pj);
  document.getElementById('modal-detail-petani').hidden = false;
}

function bukaModalEdit(btn) {
  const data = JSON.parse(btn.getAttribute('data-petani') || '{}');
  const form = document.getElementById('form-edit-petani');
  form.action = data.update_url || '';
  document.getElementById('edit-kode').value = data.kode_petani ?? '';
  document.getElementById('edit-status').value = data.status_petani || 'Aktif';
  document.getElementById('edit-nama').value = data.name ?? '';
  document.getElementById('edit-gudang').value = data.gudang_id ? String(data.gudang_id) : '';
  document.getElementById('edit-hp').value = data.no_hp ?? '';
  document.getElementById('edit-luas').value = data.luas_lahan ?? '';
  document.getElementById('edit-poktan').value = data.kelompok_tani ?? '';
  document.getElementById('edit-dusun').value = data.dusun ?? '';
  document.getElementById('edit-alamat').value = data.alamat ?? '';
  document.getElementById('modal-edit-petani-title').textContent = `Atur Biodata — ${data.name || 'Petani'}`;
  document.getElementById('modal-edit-petani').hidden = false;
}

function tutupModalPetani(id) {
  const el = document.getElementById(id);
  if (el) el.hidden = true;
}

['modal-detail-petani', 'modal-edit-petani'].forEach(id => {
  document.getElementById(id)?.addEventListener('click', function (e) {
    if (e.target === this) tutupModalPetani(id);
  });
});

document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') {
    tutupModalPetani('modal-detail-petani');
    tutupModalPetani('modal-edit-petani');
  }
});
</script>
@endpush
