@extends('layouts.app')
@section('title', 'Data Master Gudang Lumbung')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4">
        <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
            <h2 class="font-bold text-base text-slate-900 mb-4" id="form-title">Tambah Gudang Baru</h2>
            <div id="alert-box"></div>
            <form id="form-gudang" class="space-y-3">
                <input type="hidden" id="gudang_id">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Gudang</label>
                    <input type="text" id="kode_gudang" placeholder="GDG-03" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Gudang</label>
                    <input type="text" id="nama_gudang" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi</label>
                    <input type="text" id="lokasi" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Penanggung Jawab</label>
                    <input type="text" id="penanggung_jawab" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Batas Minimum Stok (kg)</label>
                    <input type="number" step="0.01" id="batas_minimum" value="50" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
                <div id="group-stok-awal">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Stok Awal (kg)</label>
                    <input type="number" step="0.01" id="stok_awal" value="100" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-primary hover:bg-primary-hover text-on-primary text-xs font-bold transition">Simpan</button>
                    <button type="button" onclick="resetForm()" class="px-4 py-2.5 rounded-xl border border-stone-300 text-xs font-semibold text-slate-600">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-8">
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-200 flex flex-wrap items-center justify-between gap-3">
                <h3 class="font-bold text-sm text-slate-900">Daftar Gudang Lumbung Desa</h3>
                <input type="text" id="cari-gudang" onkeyup="muatGudang()" placeholder="Cari kode, nama, lokasi..."
                       class="px-3.5 py-2 rounded-xl border border-stone-300 text-xs w-64">
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-stone-50 text-slate-600 text-xs uppercase border-b border-stone-200">
                        <tr>
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Nama & Lokasi</th>
                            <th class="py-3 px-4">PJ</th>
                            <th class="py-3 px-4">Batas Min.</th>
                            <th class="py-3 px-4">Sisa Stok</th>
                            <th class="py-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-gudang" class="divide-y divide-stone-200"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function muatGudang() {
    const q = document.getElementById('cari-gudang').value;
    axios.get('/api/gudang', { params: { q } }).then(res => {
        const tbody = document.getElementById('tabel-gudang');
        tbody.innerHTML = '';
        res.data.data.forEach(g => {
            const stokClass = g.stok_saat_ini < g.batas_minimum ? 'text-error' : 'text-primary';
            tbody.innerHTML += `
                <tr class="hover:bg-stone-50">
                    <td class="py-3.5 px-4 font-bold">${g.kode_gudang}</td>
                    <td class="py-3.5 px-4">
                        <div class="font-semibold text-slate-900">${g.nama_gudang}</div>
                        <div class="text-xs text-slate-500">${g.lokasi}</div>
                    </td>
                    <td class="py-3.5 px-4">${g.penanggung_jawab}</td>
                    <td class="py-3.5 px-4">${g.batas_minimum} kg</td>
                    <td class="py-3.5 px-4 font-extrabold ${stokClass}">${g.stok_saat_ini} kg</td>
                    <td class="py-3.5 px-4 space-x-1">
                        <button onclick='editGudang(${JSON.stringify(g)})' class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold">Ubah</button>
                        <button onclick="hapusGudang(${g.id})" class="px-2.5 py-1 rounded-lg bg-red-100 text-red-700 text-xs font-bold">Hapus</button>
                    </td>
                </tr>
            `;
        });
    });
}

document.getElementById('form-gudang').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('gudang_id').value;
    const payload = {
        kode_gudang: document.getElementById('kode_gudang').value,
        nama_gudang: document.getElementById('nama_gudang').value,
        lokasi: document.getElementById('lokasi').value,
        penanggung_jawab: document.getElementById('penanggung_jawab').value,
        batas_minimum: document.getElementById('batas_minimum').value,
        stok_awal: document.getElementById('stok_awal').value,
    };

    const req = id ? axios.put(`/api/gudang/${id}`, payload) : axios.post('/api/gudang', payload);
    req.then(res => {
        tampilPesan('emerald', res.data.message);
        resetForm();
        muatGudang();
        if (window.eleuitNotifySync) {
            window.eleuitNotifySync('warehouses');
        }
    }).catch(err => {
        tampilPesan('red', err.response?.data?.message || 'Terjadi kesalahan validasi.');
    });
});

function editGudang(g) {
    document.getElementById('form-title').innerText = 'Ubah Data Gudang';
    document.getElementById('gudang_id').value = g.id;
    document.getElementById('kode_gudang').value = g.kode_gudang;
    document.getElementById('nama_gudang').value = g.nama_gudang;
    document.getElementById('lokasi').value = g.lokasi;
    document.getElementById('penanggung_jawab').value = g.penanggung_jawab;
    document.getElementById('batas_minimum').value = g.batas_minimum;
    document.getElementById('group-stok-awal').style.display = 'none';
}

function hapusGudang(id) {
    if (!confirm('Yakin menghapus gudang ini?')) return;
    axios.delete(`/api/gudang/${id}`).then(res => {
        tampilPesan('emerald', res.data.message);
        muatGudang();
        if (window.eleuitNotifySync) {
            window.eleuitNotifySync('warehouses');
        }
    }).catch(err => {
        tampilPesan('red', err.response?.data?.message || 'Gagal menghapus.');
    });
}

function resetForm() {
    document.getElementById('form-title').innerText = 'Tambah Gudang Baru';
    document.getElementById('form-gudang').reset();
    document.getElementById('gudang_id').value = '';
    document.getElementById('group-stok-awal').style.display = 'block';
}

function tampilPesan(color, msg) {
    document.getElementById('alert-box').innerHTML = `<div class="mb-3 p-3 rounded-xl bg-${color}-50 border border-${color}-200 text-${color}-800 text-xs font-semibold">${msg}</div>`;
}

document.addEventListener('DOMContentLoaded', muatGudang);
if (window.eleuitRegisterRefresh) {
    window.eleuitRegisterRefresh(muatGudang);
}
</script>
@endpush
