@extends('layouts.app')
@section('title', 'Data Master Jenis Beras')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold" id="form-title">Tambah Jenis Beras</div>
            <div class="card-body">
                <div id="alert-box"></div>
                <form id="form-beras">
                    <input type="hidden" id="beras_id">
                    <div class="mb-2">
                        <label class="form-label">Kode Jenis</label>
                        <input type="text" id="kode_jenis" class="form-control" placeholder="BRS-03" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Jenis Beras</label>
                        <input type="text" id="nama_jenis" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kualitas</label>
                        <select id="kualitas" class="form-select" required>
                            <option value="Medium">Medium</option>
                            <option value="Premium">Premium</option>
                            <option value="Cadangan Pemerintah">Cadangan Pemerintah</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea id="keterangan" class="form-control" rows="2"></textarea>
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
                <span class="fw-bold">Daftar Jenis Beras</span>
                <input type="text" id="cari-beras" class="form-control form-control-sm w-50" placeholder="Cari kode, nama, kualitas..." onkeyup="muatBeras()">
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Jenis Beras</th>
                            <th>Kualitas</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-beras"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function muatBeras() {
    const q = document.getElementById('cari-beras').value;
    axios.get('/api/jenis-beras', { params: { q } }).then(res => {
        const tbody = document.getElementById('tabel-beras');
        tbody.innerHTML = '';
        res.data.data.forEach(b => {
            tbody.innerHTML += `
                <tr>
                    <td class="fw-bold">${b.kode_jenis}</td>
                    <td>${b.nama_jenis}</td>
                    <td><span class="badge bg-info text-dark">${b.kualitas}</span></td>
                    <td>${b.keterangan || '-'}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick='editBeras(${JSON.stringify(b)})'>Ubah</button>
                        <button class="btn btn-sm btn-danger" onclick="hapusBeras(${b.id})">Hapus</button>
                    </td>
                </tr>
            `;
        });
    });
}

document.getElementById('form-beras').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('beras_id').value;
    const payload = {
        kode_jenis: document.getElementById('kode_jenis').value,
        nama_jenis: document.getElementById('nama_jenis').value,
        kualitas: document.getElementById('kualitas').value,
        keterangan: document.getElementById('keterangan').value,
    };

    const req = id ? axios.put(`/api/jenis-beras/${id}`, payload) : axios.post('/api/jenis-beras', payload);
    req.then(res => {
        document.getElementById('alert-box').innerHTML = `<div class="alert alert-success py-2">${res.data.message}</div>`;
        resetForm();
        muatBeras();
    }).catch(err => {
        document.getElementById('alert-box').innerHTML = `<div class="alert alert-danger py-2">${err.response?.data?.message || 'Gagal menyimpan.'}</div>`;
    });
});

function editBeras(b) {
    document.getElementById('form-title').innerText = 'Ubah Jenis Beras';
    document.getElementById('beras_id').value = b.id;
    document.getElementById('kode_jenis').value = b.kode_jenis;
    document.getElementById('nama_jenis').value = b.nama_jenis;
    document.getElementById('kualitas').value = b.kualitas;
    document.getElementById('keterangan').value = b.keterangan || '';
}

function hapusBeras(id) {
    if (!confirm('Yakin menghapus jenis beras ini?')) return;
    axios.delete(`/api/jenis-beras/${id}`).then(res => {
        document.getElementById('alert-box').innerHTML = `<div class="alert alert-success py-2">${res.data.message}</div>`;
        muatBeras();
    }).catch(err => {
        document.getElementById('alert-box').innerHTML = `<div class="alert alert-danger py-2">${err.response?.data?.message || 'Gagal menghapus.'}</div>`;
    });
}

function resetForm() {
    document.getElementById('form-title').innerText = 'Tambah Jenis Beras';
    document.getElementById('form-beras').reset();
    document.getElementById('beras_id').value = '';
}

document.addEventListener('DOMContentLoaded', muatBeras);
</script>
@endpush
