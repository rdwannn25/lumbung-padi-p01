@php
    $roleDemo = session('demo_role', auth()->user()->role ?? 'pengurus_lumbung');
    $isAdminPantau = in_array($roleDemo, ['admin_desa', 'admin']);
@endphp

<div id="panel-verifikasi-anggota5" class="space-y-8 mt-8">
    @if($isAdminPantau)
        <div class="bg-emerald-950/40 border border-emerald-700/50 rounded-xl px-4 py-3 text-xs text-emerald-300">
            Mode <strong>Admin Desa (Pantau)</strong>: Anda dapat memantau seluruh pengajuan setoran gabah & penarikan beras beserta status verifikasinya.
        </div>
    @endif

    <!-- Antrean Verifikasi Setoran Gabah -->
    <div class="bg-[#111914] border border-gray-800 rounded-xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-white">Antrean Verifikasi Setoran Gabah</h2>
                <p class="text-sm text-gray-400">Verifikasi berat gabah aktual, gudang tujuan, dan hasil giling beras</p>
            </div>
            <div class="flex items-center gap-2">
                <span id="badge-setoran-count" class="px-3 py-1 text-xs font-medium rounded-full bg-amber-900/40 text-amber-400 border border-amber-700/50">
                    Memuat...
                </span>
                <button type="button" onclick="muatUlangVerifikasi()" class="px-3 py-1 text-xs rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-800">
                    Refresh
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-300">
                <thead class="text-xs uppercase text-gray-400 border-b border-gray-800">
                    <tr>
                        <th class="py-3 px-2">Kode & Tanggal</th>
                        <th class="py-3 px-2">Petani & Varietas</th>
                        <th class="py-3 px-2">Perkiraan Gabah</th>
                        <th class="py-3 px-2">Status</th>
                        <th class="py-3 px-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-verifikasi-setoran" class="divide-y divide-gray-800/70">
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-500">Memuat data pengajuan setoran...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Antrean Verifikasi Penarikan Beras -->
    <div class="bg-[#111914] border border-gray-800 rounded-xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-white">Antrean Verifikasi Penarikan Beras</h2>
                <p class="text-sm text-gray-400">Setujui atau tolak pengajuan penarikan saldo hak beras petani</p>
            </div>
            <span id="badge-penarikan-count" class="px-3 py-1 text-xs font-medium rounded-full bg-amber-900/40 text-amber-400 border border-amber-700/50 w-fit">
                Memuat...
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-300">
                <thead class="text-xs uppercase text-gray-400 border-b border-gray-800">
                    <tr>
                        <th class="py-3 px-2">Kode & Tanggal</th>
                        <th class="py-3 px-2">Petani</th>
                        <th class="py-3 px-2">Jumlah Diminta</th>
                        <th class="py-3 px-2">Status</th>
                        <th class="py-3 px-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-verifikasi-penarikan" class="divide-y divide-gray-800/70">
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-500">Memuat data pengajuan penarikan...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Proses Setoran Gabah -->
<div id="modal-proses-setoran" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4">
    <div class="bg-[#141e18] border border-gray-700 rounded-xl w-full max-w-md p-6 space-y-4">
        <h3 class="text-lg font-semibold text-white">Proses Verifikasi Setoran</h3>
        <form id="form-proses-setoran" class="space-y-3">
            <input type="hidden" id="setoran-id">
            <div>
                <label class="block text-xs text-gray-400 mb-1">Aksi</label>
                <select id="setoran-aksi" class="w-full bg-[#0d1410] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white">
                    <option value="verifikasi">Verifikasi & Selesai Digiling</option>
                    <option value="tolak">Tolak Pengajuan</option>
                </select>
            </div>
            <div id="fields-setoran-aktual" class="space-y-3">
                <div>
                    <label class="block text-xs text-gray-400 mb-1">ID Gudang Tujuan</label>
                    <input type="number" id="setoran-gudang-id" placeholder="Contoh: 1" class="w-full bg-[#0d1410] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Berat Gabah Aktual (Kg)</label>
                    <input type="number" step="0.1" id="setoran-gabah-aktual" class="w-full bg-[#0d1410] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Hasil Beras (Kg)</label>
                    <input type="number" step="0.1" id="setoran-hasil-beras" class="w-full bg-[#0d1410] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white">
                </div>
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1">Catatan Pengurus</label>
                <textarea id="setoran-catatan" rows="2" class="w-full bg-[#0d1410] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModalSetoran()" class="px-4 py-2 text-sm rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-800">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium rounded-lg bg-[#a3e635] text-black hover:bg-[#bef264]">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
const IS_ADMIN_PANTAU = @json($isAdminPantau);

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function apiHeaders() {
    const h = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
    const token = csrfToken();
    if (token) h['X-CSRF-TOKEN'] = token;
    return h;
}

function isPendingStatus(status) {
    const s = String(status || '').toLowerCase();
    return s === 'menunggu verifikasi' || s === 'menunggu_verifikasi' || s === 'pending';
}

function muatUlangVerifikasi() {
    muatAntreanSetoran();
    muatAntreanPenarikan();
}

document.addEventListener('DOMContentLoaded', () => {
    muatUlangVerifikasi();

    document.getElementById('setoran-aksi')?.addEventListener('change', function () {
        document.getElementById('fields-setoran-aktual').style.display =
            this.value === 'verifikasi' ? 'block' : 'none';
    });

    document.getElementById('form-proses-setoran')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('setoran-id').value;
        const payload = {
            aksi: document.getElementById('setoran-aksi').value,
            gudang_id: document.getElementById('setoran-gudang-id').value || null,
            berat_gabah_aktual: document.getElementById('setoran-gabah-aktual').value || null,
            hasil_beras: document.getElementById('setoran-hasil-beras').value || null,
            catatan: document.getElementById('setoran-catatan').value || null,
        };

        const res = await fetch(`/api/setoran-gabah/${id}/proses`, {
            method: 'POST',
            headers: apiHeaders(),
            body: JSON.stringify(payload)
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            alert(data.message || 'Gagal memproses setoran.');
            return;
        }
        alert('Setoran berhasil diproses.');
        tutupModalSetoran();
        muatAntreanSetoran();
    });
});

async function muatAntreanSetoran() {
    const tbody = document.getElementById('tbody-verifikasi-setoran');
    try {
        const res = await fetch('/api/setoran-gabah', { headers: { 'Accept': 'application/json' } });
        const json = await res.json();
        const rows = Array.isArray(json) ? json : (json.data || []);
        const pending = rows.filter(r => isPendingStatus(r.status));
        document.getElementById('badge-setoran-count').textContent = `${pending.length} Menunggu`;

        if (!rows.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-gray-500">Belum ada pengajuan setoran gabah.</td></tr>`;
            return;
        }

        tbody.innerHTML = rows.map(item => {
            const pendingRow = isPendingStatus(item.status);
            const aksiHtml = IS_ADMIN_PANTAU
                ? `<span class="text-xs text-gray-400">Pantau saja</span>`
                : (pendingRow
                    ? `<button type="button" onclick="bukaModalSetoran(${item.id}, ${Number(item.perkiraan_berat_gabah ?? item.berat_gabah ?? 0)})" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-[#a3e635] text-black hover:bg-[#bef264]">Proses</button>`
                    : `<span class="text-xs text-gray-500">Selesai</span>`);

            return `
                <tr class="hover:bg-white/[0.02]">
                    <td class="py-3 px-2">
                        <div class="font-mono text-white font-medium">${item.kode_setoran ?? ('STR-' + item.id)}</div>
                        <div class="text-xs text-gray-500">${item.tanggal_setor ?? (item.created_at ? String(item.created_at).slice(0, 10) : '-')}</div>
                    </td>
                    <td class="py-3 px-2">
                        <div class="text-white">${item.petani?.nama ?? item.nama_petani ?? 'Petani'}</div>
                        <div class="text-xs text-gray-500">${item.jenis_beras?.nama ?? item.varietas ?? '-'}</div>
                    </td>
                    <td class="py-3 px-2 text-white">${item.perkiraan_berat_gabah ?? item.berat_gabah ?? 0} Kg</td>
                    <td class="py-3 px-2">
                        <span class="px-2.5 py-1 text-xs rounded-full bg-amber-900/40 text-amber-400 border border-amber-700/40">${item.status}</span>
                    </td>
                    <td class="py-3 px-2 text-right">${aksiHtml}</td>
                </tr>
            `;
        }).join('');
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-red-400">Gagal memuat data setoran.</td></tr>`;
    }
}

async function muatAntreanPenarikan() {
    const tbody = document.getElementById('tbody-verifikasi-penarikan');
    try {
        const res = await fetch('/api/penarikan-beras', { headers: { 'Accept': 'application/json' } });
        const json = await res.json();
        const rows = Array.isArray(json) ? json : (json.data || []);
        const pending = rows.filter(r => isPendingStatus(r.status));
        document.getElementById('badge-penarikan-count').textContent = `${pending.length} Menunggu`;

        if (!rows.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-gray-500">Belum ada pengajuan penarikan beras.</td></tr>`;
            return;
        }

        tbody.innerHTML = rows.map(item => {
            const pendingRow = isPendingStatus(item.status);
            const aksiHtml = IS_ADMIN_PANTAU
                ? `<span class="text-xs text-gray-400">Pantau saja</span>`
                : (pendingRow
                    ? `<button type="button" onclick="prosesPenarikan(${item.id}, 'setujui')" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-[#a3e635] text-black hover:bg-[#bef264]">Setujui</button>
                       <button type="button" onclick="prosesPenarikan(${item.id}, 'tolak')" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-red-700 text-red-400 hover:bg-red-900/30">Tolak</button>`
                    : `<span class="text-xs text-gray-500">Selesai</span>`);

            return `
                <tr class="hover:bg-white/[0.02]">
                    <td class="py-3 px-2">
                        <div class="font-mono text-white font-medium">${item.kode_penarikan ?? ('PNR-' + item.id)}</div>
                        <div class="text-xs text-gray-500">${item.tanggal_penarikan ?? (item.created_at ? String(item.created_at).slice(0, 10) : '-')}</div>
                    </td>
                    <td class="py-3 px-2 text-white">${item.petani?.nama ?? item.nama_petani ?? 'Petani'}</td>
                    <td class="py-3 px-2 text-white">${item.jumlah_beras ?? 0} Kg</td>
                    <td class="py-3 px-2">
                        <span class="px-2.5 py-1 text-xs rounded-full bg-amber-900/40 text-amber-400 border border-amber-700/40">${item.status}</span>
                    </td>
                    <td class="py-3 px-2 text-right space-x-1">${aksiHtml}</td>
                </tr>
            `;
        }).join('');
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-red-400">Gagal memuat data penarikan.</td></tr>`;
    }
}

function bukaModalSetoran(id, perkiraan) {
    document.getElementById('setoran-id').value = id;
    document.getElementById('setoran-gabah-aktual').value = perkiraan;
    document.getElementById('setoran-hasil-beras').value = (perkiraan * 0.64).toFixed(1);
    const modal = document.getElementById('modal-proses-setoran');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function tutupModalSetoran() {
    const modal = document.getElementById('modal-proses-setoran');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

async function prosesPenarikan(id, aksi) {
    if (!confirm(`Yakin ingin ${aksi} penarikan ini?`)) return;
    const res = await fetch(`/api/penarikan-beras/${id}/proses`, {
        method: 'POST',
        headers: apiHeaders(),
        body: JSON.stringify({ aksi })
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        alert(data.message || 'Gagal memproses penarikan.');
        return;
    }
    alert(`Penarikan berhasil di-${aksi}.`);
    muatAntreanPenarikan();
}
</script>
