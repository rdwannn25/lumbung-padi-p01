@extends('layouts.app')
@section('title', 'Data Master Gudang')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold" id="form-title">Tambah Gudang Baru</div>
            <div class="card-body">
                <div id="alert-box"></div>
                <form id="form-gudang">
                    <input type="hidden" id="gudang_id">
                    <div class="mb-2">
                        <label class="form-label">Kode Gudang</label>
                        <input type="text" id="kode_gudang" class="form-control" placeholder="GDG-03" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Gudang</label>
                        <input type="text" id="nama_gudang" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Lokasi</label>
                        <input type="text" id="lokasi" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Penanggung Jawab</label>
                        <input type="text" id="penanggung_jawab" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Batas Minimum Stok (kg)</label>
                        <input type="number" step="0.01" id="batas_minimum" class="form-control" value="50" required>
                    </div>
                    <div class="mb-3" id="group-stok-awal">
                        <label class="form-label">Stok Awal (kg)</label>
                        <input type="number" step="0.01" id="stok_awal" class="form-control" value="100" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success w-100">Simpan</button>
                        <button type="button" class="btn btn-secondary" onclick="resetForm()">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Daftar Gudang Lumbung Desa</span>
                <input type="text" id="cari-gudang" class="form-control form-control-sm w-50" placeholder="Cari kode, nama, lokasi..." onkeyup="muatGudang()">
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama & Lokasi</th>
                            <th>PJ</th>
                            <th>Batas Min.</th>
                            <th>Sisa Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-gudang"></tbody>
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
            tbody.innerHTML += `
                <tr>
                    <td class="fw-bold">${g.kode_gudang}</td>
                    <td>${g.nama_gudang}<br><small class="text-muted">${g.lokasi}</small></td>
                    <td>${g.penanggung_jawab}</td>
                    <td>${g.batas_minimum} kg</td>
                    <td class="fw-bold ${g.stok_saat_ini < g.batas_minimum ? 'text-danger' : 'text-success'}">${g.stok_saat_ini} kg</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick='editGudang(${JSON.stringify(g)})'>Ubah</button>
                        <button class="btn btn-sm btn-danger" onclick="hapusGudang(${g.id})">Hapus</button>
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
        tampilPesan('success', res.data.message);
        resetForm();
        muatGudang();
    }).catch(err => {
        tampilPesan('danger', err.response?.data?.message || 'Terjadi kesalahan validasi.');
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
        tampilPesan('success', res.data.message);
        muatGudang();
    }).catch(err => {
        tampilPesan('danger', err.response?.data?.message || 'Gagal menghapus.');
    });
}

function resetForm() {
    document.getElementById('form-title').innerText = 'Tambah Gudang Baru';
    document.getElementById('form-gudang').reset();
    document.getElementById('gudang_id').value = '';
    document.getElementById('group-stok-awal').style.display = 'block';
}

function tampilPesan(type, msg) {
    document.getElementById('alert-box').innerHTML = `<div class="alert alert-${type} py-2">${msg}</div>`;
}

document.addEventListener('DOMContentLoaded', muatGudang);
</script>
@endpush
