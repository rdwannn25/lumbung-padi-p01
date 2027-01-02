@php
    $roleDemo = session('demo_role', auth()->user()->role ?? 'pengurus_lumbung');
    $isAdminPantau = in_array($roleDemo, ['admin_desa', 'admin']);
@endphp

<div id="panel-verifikasi-anggota5" class="space-y-6 mt-4">
    @if($isAdminPantau)
        <div class="bg-primary-container border border-outline-variant rounded-xl px-4 py-3 text-xs text-primary">
            Mode <strong>Admin Desa (Pantau)</strong>: Anda dapat memantau seluruh pengajuan setoran gabah &amp; penarikan beras beserta status verifikasinya.
        </div>
    @endif

    {{-- Verifikasi setoran gabah --}}
    <div class="bg-surface border border-outline-variant rounded-xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-on-surface">Verifikasi setoran gabah</h2>
                <p class="text-sm text-on-surface-variant">Verifikasi berat gabah aktual, gudang tujuan, dan hasil giling beras</p>
            </div>
            <div class="flex items-center gap-2">
                <span id="badge-setoran-count" class="px-3 py-1 text-xs font-medium rounded-full bg-secondary-container text-secondary border border-outline-variant">
                    Memuat...
                </span>
                <button type="button" onclick="muatUlangVerifikasi()" class="px-3 py-1 text-xs rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container">
                    Muat ulang
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-on-surface-variant">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-3 px-2">Kode &amp; Tanggal</th>
                        <th class="py-3 px-2">Petani &amp; Varietas</th>
                        <th class="py-3 px-2">Gabah / Beras</th>
                        <th class="py-3 px-2">Status</th>
                        <th class="py-3 px-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-verifikasi-setoran" class="divide-y divide-outline-variant">
                    <tr>
                        <td colspan="5" class="py-6 text-center text-on-surface-variant">Memuat data pengajuan setoran...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Verifikasi penarikan beras --}}
    <div class="bg-surface border border-outline-variant rounded-xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-on-surface">Verifikasi penarikan beras</h2>
                <p class="text-sm text-on-surface-variant">Setujui atau tolak pengajuan penarikan saldo hak beras petani</p>
            </div>
            <div class="flex items-center gap-2">
                <span id="badge-penarikan-count" class="px-3 py-1 text-xs font-medium rounded-full bg-secondary-container text-secondary border border-outline-variant w-fit">
                    Memuat...
                </span>
                <button type="button" onclick="muatUlangVerifikasi()" class="px-3 py-1 text-xs rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container">
                    Muat ulang
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-on-surface-variant">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-3 px-2">Kode &amp; Tanggal</th>
                        <th class="py-3 px-2">Petani</th>
                        <th class="py-3 px-2">Jumlah Diminta</th>
                        <th class="py-3 px-2">Status</th>
                        <th class="py-3 px-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-verifikasi-penarikan" class="divide-y divide-outline-variant">
                    <tr>
                        <td colspan="5" class="py-6 text-center text-on-surface-variant">Memuat data pengajuan penarikan...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Proses Setoran Gabah --}}
<div id="modal-proses-setoran" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4">
    <div class="bg-surface border border-outline-variant rounded-xl w-full max-w-md p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-on-surface">Proses Verifikasi Setoran</h3>
            <button type="button" onclick="tutupModalSetoran()" class="text-on-surface-variant hover:text-on-surface text-sm">Tutup</button>
        </div>
        <div id="modal-setoran-info" class="text-xs text-on-surface-variant bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2"></div>
        <form id="form-proses-setoran" class="space-y-3">
            <input type="hidden" id="setoran-id">
            <div>
                <label class="block text-xs text-on-surface-variant mb-1">Aksi</label>
                <select id="setoran-aksi" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface">
                    <option value="approve">Verifikasi &amp; Selesai Digiling</option>
                    <option value="reject">Tolak Pengajuan</option>
                </select>
            </div>
            <div id="fields-setoran-aktual" class="space-y-3">
                <div>
                    <label class="block text-xs text-on-surface-variant mb-1">Gudang Tujuan</label>
                    <select id="setoran-gudang-id" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface">
                        <option value="">-- Pilih Gudang Tujuan --</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-on-surface-variant mb-1">Berat Gabah Aktual (Kg)</label>
                    <input type="number" step="0.01" min="1" id="setoran-gabah-aktual" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface">
                </div>
                <div>
                    <label class="block text-xs text-on-surface-variant mb-1">Hasil Beras (Kg)</label>
                    <input type="number" step="0.01" min="0.1" id="setoran-hasil-beras" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface">
                </div>
                <div>
                    <label class="block text-xs text-on-surface-variant mb-1">Tanggal Diproses</label>
                    <input type="date" id="setoran-tanggal-proses" value="{{ date('Y-m-d') }}" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface">
                </div>
            </div>
            <div>
                <label class="block text-xs text-on-surface-variant mb-1">Catatan Pengurus</label>
                <textarea id="setoran-catatan" rows="2" maxlength="500" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModalSetoran()" class="px-4 py-2 text-sm rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container">Batal</button>
                <button type="submit" id="btn-submit-setoran" class="px-4 py-2 text-sm font-medium rounded-lg bg-primary text-on-primary hover:bg-primary-hover">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Proses Penarikan Beras --}}
<div id="modal-proses-penarikan" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4">
    <div class="bg-surface border border-outline-variant rounded-xl w-full max-w-md p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-on-surface">Proses Penarikan Beras</h3>
            <button type="button" onclick="tutupModalPenarikan()" class="text-on-surface-variant hover:text-on-surface text-sm">Tutup</button>
        </div>
        <div id="modal-penarikan-info" class="text-xs text-on-surface-variant bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2"></div>
        <form id="form-proses-penarikan" class="space-y-3">
            <input type="hidden" id="penarikan-id">
            <div>
                <label class="block text-xs text-on-surface-variant mb-1">Aksi</label>
                <select id="penarikan-aksi" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface">
                    <option value="approve">Setujui &amp; Serahkan Beras</option>
                    <option value="reject">Tolak Pengajuan</option>
                </select>
            </div>
            <div id="fields-penarikan-approve" class="space-y-3">
                <div>
                    <label class="block text-xs text-on-surface-variant mb-1">Gudang Sumber</label>
                    <select id="penarikan-gudang-id" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface">
                        <option value="">-- Pilih Gudang Sumber --</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-on-surface-variant mb-1">Jenis Beras</label>
                    <select id="penarikan-jenis-beras-id" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface">
                        <option value="">-- Pilih Jenis Beras --</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs text-on-surface-variant mb-1">Catatan Keputusan</label>
                <textarea id="penarikan-catatan" rows="2" maxlength="500" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModalPenarikan()" class="px-4 py-2 text-sm rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container">Batal</button>
                <button type="submit" id="btn-submit-penarikan" class="px-4 py-2 text-sm font-medium rounded-lg bg-primary text-on-primary hover:bg-primary-hover">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
const IS_ADMIN_PANTAU = @json($isAdminPantau);
let daftarSetoranCache = [];
let daftarPenarikanCache = [];
let daftarGudangCache = [];
let daftarVarietasCache = [];
let activeSetoranYieldRate = 0.64;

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

function formatTanggal(value) {
    return value ? String(value).slice(0, 10) : '-';
}

function getApiToken() {
    return document.querySelector('meta[name="api-token"]')?.getAttribute('content')?.trim() || '';
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')?.trim() || '';
}

function apiHeaders(includeJson = false) {
    const h = {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };
    const token = getApiToken();
    if (token) h['Authorization'] = `Bearer ${token}`;
    if (includeJson) h['Content-Type'] = 'application/json';
    const csrf = getCsrfToken();
    if (csrf) h['X-CSRF-TOKEN'] = csrf;
    return h;
}

function isPendingStatus(status) {
    const s = String(status || '').trim().toLowerCase();
    return [
        'menunggu verifikasi',
        'menunggu_verifikasi',
        'menunggu persetujuan',
        'menunggu_persetujuan',
        'pending',
    ].includes(s);
}

function statusBadgeClass(status) {
    const s = String(status || '').trim().toLowerCase();
    if (isPendingStatus(s)) {
        return 'bg-secondary-container text-secondary border border-outline-variant';
    }
    if (s.includes('selesai') || s.includes('disetujui') || s.includes('diverifikasi')) {
        return 'bg-primary-container text-primary border border-outline-variant';
    }
    if (s.includes('tolak') || s.includes('batal')) {
        return 'bg-error-container text-error border border-outline-variant';
    }
    return 'bg-surface-container text-on-surface-variant border border-outline-variant';
}

function formatApiError(data, fallback) {
    if (data?.errors && typeof data.errors === 'object') {
        const list = Object.values(data.errors).flat();
        if (list.length) return list.join('\n');
    }
    return data?.message || fallback;
}

async function fetchJson(url, options = {}) {
    const res = await fetch(url, {
        credentials: 'same-origin',
        ...options,
    });
    const json = await res.json().catch(() => null);
    return { res, json };
}

function renderSelectOptions(selectId, items, placeholder, selectedId, labelFn) {
    const select = document.getElementById(selectId);
    if (!select) return;
    const options = [`<option value="">${esc(placeholder)}</option>`];
    items.forEach(item => {
        const selected = String(item.id) === String(selectedId ?? '') ? 'selected' : '';
        options.push(`<option value="${esc(item.id)}" ${selected}>${esc(labelFn(item))}</option>`);
    });
    select.innerHTML = options.join('');
}

function labelGudang(w) {
    const kode = w.kode_gudang ? `${w.kode_gudang} - ` : '';
    const stok = w.stok_saat_ini !== undefined && w.stok_saat_ini !== null
        ? ` (Stok: ${formatKg(w.stok_saat_ini)} Kg)`
        : '';
    return kode + (w.nama_gudang || `Gudang #${w.id}`) + stok;
}

function labelVarietas(v) {
    const kode = v.kode_jenis ? `${v.kode_jenis} - ` : '';
    const kualitas = v.kualitas ? ` (${v.kualitas})` : '';
    return kode + (v.nama_jenis || `Varietas #${v.id}`) + kualitas;
}

async function ensureMasterDataLoaded() {
    if (!daftarGudangCache.length) {
        try {
            const { res, json } = await fetchJson('/api/gudang', { headers: apiHeaders(false) });
            if (res.ok) {
                daftarGudangCache = Array.isArray(json) ? json : (Array.isArray(json?.data) ? json.data : []);
            }
        } catch (err) { /* biarkan kosong agar user bisa refresh */ }
    }
    if (!daftarVarietasCache.length) {
        try {
            const { res, json } = await fetchJson('/api/jenis-beras', { headers: apiHeaders(false) });
            if (res.ok) {
                daftarVarietasCache = Array.isArray(json) ? json : (Array.isArray(json?.data) ? json.data : []);
            }
        } catch (err) { /* biarkan kosong agar user bisa refresh */ }
    }
}

function muatUlangVerifikasi() {
    muatAntreanSetoran();
    muatAntreanPenarikan();
}

document.addEventListener('DOMContentLoaded', () => {
    muatUlangVerifikasi();

    document.getElementById('setoran-aksi')?.addEventListener('change', function () {
        document.getElementById('fields-setoran-aktual').style.display =
            this.value === 'approve' ? 'block' : 'none';
    });

    document.getElementById('penarikan-aksi')?.addEventListener('change', function () {
        document.getElementById('fields-penarikan-approve').style.display =
            this.value === 'approve' ? 'block' : 'none';
    });

    document.getElementById('setoran-gabah-aktual')?.addEventListener('input', function () {
        const val = Number(this.value);
        if (Number.isFinite(val) && val > 0) {
            document.getElementById('setoran-hasil-beras').value = (val * activeSetoranYieldRate).toFixed(2);
        }
    });

    document.getElementById('form-proses-setoran')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-setoran');
        const id = document.getElementById('setoran-id').value;
        const action = document.getElementById('setoran-aksi').value;
        const notes = document.getElementById('setoran-catatan').value.trim() || null;

        let payload = { action, notes };

        if (action === 'approve') {
            const warehouseId = document.getElementById('setoran-gudang-id').value;
            const actualGabahKg = Number(document.getElementById('setoran-gabah-aktual').value);
            const riceYieldKg = Number(document.getElementById('setoran-hasil-beras').value);
            const processedDate = document.getElementById('setoran-tanggal-proses').value || null;

            if (!warehouseId) {
                alert('Pilih gudang tujuan terlebih dahulu.');
                return;
            }
            if (!Number.isFinite(actualGabahKg) || actualGabahKg < 1) {
                alert('Berat gabah aktual minimal 1 Kg.');
                return;
            }
            if (!Number.isFinite(riceYieldKg) || riceYieldKg < 0.1) {
                alert('Hasil beras minimal 0,1 Kg.');
                return;
            }

            payload = {
                action,
                warehouse_id: Number(warehouseId),
                actual_gabah_kg: actualGabahKg,
                rice_yield_kg: riceYieldKg,
                processed_date: processedDate,
                notes,
            };
        }

        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
        try {
            const { res, json } = await fetchJson(`/api/setoran-gabah/${id}/proses`, {
                method: 'POST',
                headers: apiHeaders(true),
                body: JSON.stringify(payload),
            });
            if (!res.ok) {
                alert(formatApiError(json, `Gagal memproses setoran (HTTP ${res.status}).`));
                return;
            }
            alert(json?.message || 'Setoran berhasil diproses.');
            tutupModalSetoran();
            muatUlangVerifikasi();
        } catch (err) {
            alert('Terjadi kesalahan jaringan saat memproses setoran.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Simpan';
        }
    });

    document.getElementById('form-proses-penarikan')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-penarikan');
        const id = document.getElementById('penarikan-id').value;
        const action = document.getElementById('penarikan-aksi').value;
        const decisionNotes = document.getElementById('penarikan-catatan').value.trim() || null;

        let payload = { action, decision_notes: decisionNotes };

        if (action === 'approve') {
            const warehouseId = document.getElementById('penarikan-gudang-id').value;
            const jenisBerasId = document.getElementById('penarikan-jenis-beras-id').value;

            if (!warehouseId) {
                alert('Pilih gudang sumber terlebih dahulu.');
                return;
            }
            if (!jenisBerasId) {
                alert('Pilih jenis beras terlebih dahulu.');
                return;
            }

            payload = {
                action,
                warehouse_id: Number(warehouseId),
                jenis_beras_id: Number(jenisBerasId),
                decision_notes: decisionNotes,
            };
        }

        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
        try {
            const { res, json } = await fetchJson(`/api/penarikan-beras/${id}/proses`, {
                method: 'POST',
                headers: apiHeaders(true),
                body: JSON.stringify(payload),
            });
            if (!res.ok) {
                alert(formatApiError(json, `Gagal memproses penarikan (HTTP ${res.status}).`));
                return;
            }
            alert(json?.message || 'Penarikan berhasil diproses.');
            tutupModalPenarikan();
            muatUlangVerifikasi();
        } catch (err) {
            alert('Terjadi kesalahan jaringan saat memproses penarikan.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Simpan';
        }
    });
});

async function muatAntreanSetoran() {
    const tbody = document.getElementById('tbody-verifikasi-setoran');
    const badge = document.getElementById('badge-setoran-count');

    if (!getApiToken()) {
        badge.textContent = 'Error 401';
        tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-error">Token API tidak ditemukan pada akun aktif. Silakan keluar dan masuk kembali.</td></tr>`;
        return;
    }

    try {
        const { res, json } = await fetchJson('/api/setoran-gabah', {
            headers: apiHeaders(false),
        });

        if (!res.ok) {
            const msg = formatApiError(json, res.statusText || 'Akses API ditolak');
            badge.textContent = `Error ${res.status}`;
            tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-error">Gagal memuat setoran (HTTP ${res.status}): ${esc(msg)}</td></tr>`;
            return;
        }

        const rows = Array.isArray(json) ? json : (Array.isArray(json?.data) ? json.data : []);
        daftarSetoranCache = rows;
        if (Array.isArray(json?.warehouses) && json.warehouses.length) {
            daftarGudangCache = json.warehouses;
        }
        if (Array.isArray(json?.varieties) && json.varieties.length) {
            daftarVarietasCache = json.varieties;
        }

        const pending = rows.filter(r => isPendingStatus(r.status));
        badge.textContent = `${pending.length} Menunggu`;

        if (!rows.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-on-surface-variant">Belum ada pengajuan setoran gabah.</td></tr>`;
            return;
        }

        tbody.innerHTML = rows.map(item => {
            const kode = item.deposit_code ?? ('STR-' + item.id);
            const tanggal = formatTanggal(item.deposit_date ?? item.created_at);
            const namaPetani = item.farmer?.name ?? 'Petani';
            const varietas = item.jenis_beras?.nama_jenis ?? item.jenisBeras?.nama_jenis ?? '-';
            const gudang = item.warehouse?.nama_gudang ?? 'Gudang menunggu penentuan';
            const perkiraan = item.estimated_gabah_kg ?? 0;
            const aktual = item.actual_gabah_kg !== null && item.actual_gabah_kg !== undefined
                ? `<div class="text-xs text-on-surface-variant">Aktual: ${formatKg(item.actual_gabah_kg)} Kg</div>`
                : '';
            const hasilBeras = item.rice_yield_kg !== null && item.rice_yield_kg !== undefined
                ? `<div class="text-xs text-primary">Beras: ${formatKg(item.rice_yield_kg)} Kg</div>`
                : '';

            const pendingRow = isPendingStatus(item.status);
            const aksiHtml = IS_ADMIN_PANTAU
                ? `<span class="text-xs text-on-surface-variant">Pantau saja</span>`
                : (pendingRow
                    ? `<button type="button" onclick="bukaModalSetoran(${Number(item.id)})" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-primary text-on-primary hover:bg-primary-hover">Proses</button>`
                    : `<span class="text-xs text-on-surface-variant">Selesai</span>`);

            return `
                <tr class="hover:bg-surface-container-low">
                    <td class="py-3 px-2 whitespace-nowrap">
                        <div class="font-mono text-on-surface font-medium">${esc(kode)}</div>
                        <div class="text-xs text-on-surface-variant">${esc(tanggal)}</div>
                    </td>
                    <td class="py-3 px-2">
                        <div class="text-on-surface">${esc(namaPetani)}</div>
                        <div class="text-xs text-on-surface-variant">${esc(varietas)} &bull; ${esc(gudang)}</div>
                    </td>
                    <td class="py-3 px-2 text-on-surface whitespace-nowrap">
                        <div>${formatKg(perkiraan)} Kg</div>
                        ${aktual}
                        ${hasilBeras}
                    </td>
                    <td class="py-3 px-2 whitespace-nowrap">
                        <span class="px-2.5 py-1 text-xs rounded-full ${statusBadgeClass(item.status)}">${esc(item.status)}</span>
                    </td>
                    <td class="py-3 px-2 text-right whitespace-nowrap">${aksiHtml}</td>
                </tr>
            `;
        }).join('');
    } catch (err) {
        badge.textContent = 'Error';
        tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-error">Gagal memuat data setoran (kesalahan jaringan/format JSON).</td></tr>`;
    }
}

async function muatAntreanPenarikan() {
    const tbody = document.getElementById('tbody-verifikasi-penarikan');
    const badge = document.getElementById('badge-penarikan-count');

    if (!getApiToken()) {
        badge.textContent = 'Error 401';
        tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-error">Token API tidak ditemukan pada akun aktif. Silakan keluar dan masuk kembali.</td></tr>`;
        return;
    }

    try {
        const { res, json } = await fetchJson('/api/penarikan-beras', {
            headers: apiHeaders(false),
        });

        if (!res.ok) {
            const msg = formatApiError(json, res.statusText || 'Akses API ditolak');
            badge.textContent = `Error ${res.status}`;
            tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-error">Gagal memuat penarikan (HTTP ${res.status}): ${esc(msg)}</td></tr>`;
            return;
        }

        const rows = Array.isArray(json) ? json : (Array.isArray(json?.data) ? json.data : []);
        daftarPenarikanCache = rows;
        if (Array.isArray(json?.warehouses) && json.warehouses.length) {
            daftarGudangCache = json.warehouses;
        }
        if (Array.isArray(json?.varieties) && json.varieties.length) {
            daftarVarietasCache = json.varieties;
        }

        const pending = rows.filter(r => isPendingStatus(r.status));
        badge.textContent = `${pending.length} Menunggu`;

        if (!rows.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-on-surface-variant">Belum ada pengajuan penarikan beras.</td></tr>`;
            return;
        }

        tbody.innerHTML = rows.map(item => {
            const kode = item.request_code ?? ('PNR-' + item.id);
            const tanggal = formatTanggal(item.request_date ?? item.created_at);
            const namaPetani = item.farmer?.name ?? 'Petani';
            const jumlah = item.requested_kg ?? 0;

            const pendingRow = isPendingStatus(item.status);
            const aksiHtml = IS_ADMIN_PANTAU
                ? `<span class="text-xs text-on-surface-variant">Pantau saja</span>`
                : (pendingRow
                    ? `<button type="button" onclick="bukaModalPenarikan(${Number(item.id)}, 'approve')" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-primary text-on-primary hover:bg-primary-hover">Setujui</button>
                       <button type="button" onclick="bukaModalPenarikan(${Number(item.id)}, 'reject')" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-outline-variant text-error hover:bg-error-container">Tolak</button>`
                    : `<span class="text-xs text-on-surface-variant">Selesai</span>`);

            return `
                <tr class="hover:bg-surface-container-low">
                    <td class="py-3 px-2 whitespace-nowrap">
                        <div class="font-mono text-on-surface font-medium">${esc(kode)}</div>
                        <div class="text-xs text-on-surface-variant">${esc(tanggal)}</div>
                    </td>
                    <td class="py-3 px-2 text-on-surface">${esc(namaPetani)}</td>
                    <td class="py-3 px-2 text-on-surface whitespace-nowrap">${formatKg(jumlah)} Kg</td>
                    <td class="py-3 px-2 whitespace-nowrap">
                        <span class="px-2.5 py-1 text-xs rounded-full ${statusBadgeClass(item.status)}">${esc(item.status)}</span>
                    </td>
                    <td class="py-3 px-2 text-right whitespace-nowrap space-x-1">${aksiHtml}</td>
                </tr>
            `;
        }).join('');
    } catch (err) {
        badge.textContent = 'Error';
        tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-error">Gagal memuat data penarikan (kesalahan jaringan/format JSON).</td></tr>`;
    }
}

async function bukaModalSetoran(id) {
    const item = daftarSetoranCache.find(r => Number(r.id) === Number(id));
    if (!item) return;

    await ensureMasterDataLoaded();

    const kode = item.deposit_code ?? ('STR-' + item.id);
    const namaPetani = item.farmer?.name ?? 'Petani';
    const varietas = item.jenis_beras?.nama_jenis ?? item.jenisBeras?.nama_jenis ?? '-';
    const perkiraan = Number(item.estimated_gabah_kg ?? 0);
    const rawRate = Number(item.jenis_beras?.default_yield_rate ?? item.jenisBeras?.default_yield_rate ?? 0.64);
    activeSetoranYieldRate = rawRate > 0 ? (rawRate > 1 ? rawRate / 100 : rawRate) : 0.64;

    document.getElementById('setoran-id').value = item.id;
    document.getElementById('setoran-aksi').value = 'approve';
    document.getElementById('fields-setoran-aktual').style.display = 'block';
    document.getElementById('modal-setoran-info').textContent =
        `${kode} • ${namaPetani} • ${varietas} (Perkiraan ${formatKg(perkiraan)} Kg, rendemen acuan ${(activeSetoranYieldRate * 100).toFixed(1)}%)`;

    renderSelectOptions('setoran-gudang-id', daftarGudangCache, '-- Pilih Gudang Tujuan --', item.warehouse_id ?? daftarGudangCache[0]?.id ?? '', labelGudang);
    document.getElementById('setoran-gabah-aktual').value = perkiraan;
    document.getElementById('setoran-hasil-beras').value = (perkiraan * activeSetoranYieldRate).toFixed(2);
    document.getElementById('setoran-tanggal-proses').value = new Date().toISOString().slice(0, 10);
    document.getElementById('setoran-catatan').value = '';

    const modal = document.getElementById('modal-proses-setoran');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function tutupModalSetoran() {
    const modal = document.getElementById('modal-proses-setoran');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

async function bukaModalPenarikan(id, defaultAction = 'approve') {
    const item = daftarPenarikanCache.find(r => Number(r.id) === Number(id));
    if (!item) return;

    await ensureMasterDataLoaded();

    const kode = item.request_code ?? ('PNR-' + item.id);
    const namaPetani = item.farmer?.name ?? 'Petani';
    const jumlah = Number(item.requested_kg ?? 0);

    document.getElementById('penarikan-id').value = item.id;
    document.getElementById('penarikan-aksi').value = defaultAction;
    document.getElementById('fields-penarikan-approve').style.display =
        defaultAction === 'approve' ? 'block' : 'none';
    document.getElementById('modal-penarikan-info').textContent =
        `${kode} • ${namaPetani} • Diminta ${formatKg(jumlah)} Kg` + (item.notes ? ` • Catatan: ${item.notes}` : '');

    renderSelectOptions('penarikan-gudang-id', daftarGudangCache, '-- Pilih Gudang Sumber --', item.warehouse_id ?? daftarGudangCache[0]?.id ?? '', labelGudang);
    renderSelectOptions('penarikan-jenis-beras-id', daftarVarietasCache, '-- Pilih Jenis Beras --', item.jenis_beras_id ?? '', labelVarietas);
    document.getElementById('penarikan-catatan').value = '';

    const modal = document.getElementById('modal-proses-penarikan');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function tutupModalPenarikan() {
    const modal = document.getElementById('modal-proses-penarikan');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
