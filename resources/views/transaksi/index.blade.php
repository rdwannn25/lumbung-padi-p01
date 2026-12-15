@extends('layouts.app')
@section('title', 'Transaksi Penerimaan & Penyaluran Beras')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Catat Mutasi Beras</div>
            <div class="card-body">
                <div id="alert-transaksi"></div>
                <form id="form-transaksi">
                    <div class="mb-2">
                        <label class="form-label">Tanggal Transaksi</label>
                        <input type="date" id="tanggal_transaksi" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Gudang Lumbung</label>
                        <select id="gudang_id" class="form-select" required></select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jenis Beras</label>
                        <select id="jenis_beras_id" class="form-select" required></select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jenis Transaksi</label>
                        <select id="jenis_transaksi" class="form-select" required>
                            <option value="masuk">Penerimaan Beras (Masuk)</option>
                            <option value="keluar">Penyaluran Beras (Keluar)</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jumlah (kg)</label>
                        <input type="number" step="0.01" id="jumlah_kg" class="form-control" placeholder="Contoh: 40 atau 110" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Asal Pemasok / Tujuan Penerima</label>
                        <input type="text" id="pihak_terkait" class="form-control" placeholder="Poktan Tani Makmur / Warga RW 01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" id="keterangan" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success w-100">Proses Transaksi</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Status Stok Gudang Saat Ini (Real-Time)</div>
            <div class="card-body py-2" id="ringkasan-stok"></div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Riwayat Transaksi Penerimaan & Penyaluran</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode & Tanggal</th>
                            <th>Gudang</th>
                            <th>Jenis Beras</th>
                            <th>Mutasi</th>
                            <th>Jumlah</th>
                            <th>Pihak Terkait</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-transaksi"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function muatDropdownDanStok() {
    axios.get('/api/gudang').then(res => {
        const select = document.getElementById('gudang_id');
        const box = document.getElementById('ringkasan-stok');
        select.innerHTML = '';
        box.innerHTML = '';
        res.data.data.forEach(g => {
            select.innerHTML += `<option value="${g.id}">${g.kode_gudang} - ${g.nama_gudang} (Sisa: ${g.stok_saat_ini} kg)</option>`;
            const badge = g.stok_saat_ini < g.batas_minimum
                ? `<span class="badge bg-danger">PERINGATAN (&lt; ${g.batas_minimum} kg)</span>`
                : `<span class="badge bg-success">Aman</span>`;
            box.innerHTML += `<div class="d-flex justify-content-between border-bottom py-1">
                <span><strong>${g.nama_gudang}</strong></span>
                <span>Sisa: <strong>${g.stok_saat_ini} kg</strong> ${badge}</span>
            </div>`;
        });
    });

    axios.get('/api/jenis-beras').then(res => {
        const select = document.getElementById('jenis_beras_id');
        select.innerHTML = '';
        res.data.data.forEach(b => {
            select.innerHTML += `<option value="${b.id}">${b.kode_jenis} - ${b.nama_jenis}</option>`;
        });
    });
}

function muatTransaksi() {
    axios.get('/api/transaksi').then(res => {
        const tbody = document.getElementById('tabel-transaksi');
        tbody.innerHTML = '';
        res.data.data.forEach(t => {
            const badge = t.jenis_transaksi === 'masuk'
                ? '<span class="badge bg-primary">MASUK</span>'
                : '<span class="badge bg-warning text-dark">KELUAR</span>';
            tbody.innerHTML += `
                <tr>
                    <td><small class="fw-bold">${t.kode_transaksi}</small><br><small class="text-muted">${t.tanggal_transaksi}</small></td>
                    <td>${t.gudang.nama_gudang}</td>
                    <td>${t.jenis_beras.nama_jenis}</td>
                    <td>${badge}</td>
                    <td class="fw-bold">${t.jumlah_kg} kg</td>
                    <td>${t.pihak_terkait}</td>
                </tr>
            `;
        });
    });
}

document.getElementById('form-transaksi').addEventListener('submit', function(e) {
    e.preventDefault();
    const payload = {
        tanggal_transaksi: document.getElementById('tanggal_transaksi').value,
        gudang_id: document.getElementById('gudang_id').value,
        jenis_beras_id: document.getElementById('jenis_beras_id').value,
        jenis_transaksi: document.getElementById('jenis_transaksi').value,
        jumlah_kg: document.getElementById('jumlah_kg').value,
        pihak_terkait: document.getElementById('pihak_terkait').value,
        keterangan: document.getElementById('keterangan').value,
    };

    axios.post('/api/transaksi', payload)
        .then(res => {
            const tipeAlert = res.data.peringatan_minimum ? 'warning' : 'success';
            document.getElementById('alert-transaksi').innerHTML = `<div class="alert alert-${tipeAlert} py-2">${res.data.message}</div>`;
            document.getElementById('jumlah_kg').value = '';
            muatDropdownDanStok();
            muatTransaksi();
        })
        .catch(err => {
            const pesan = err.response?.data?.message || 'Transaksi gagal diproses.';
            document.getElementById('alert-transaksi').innerHTML = `<div class="alert alert-danger py-2 fw-bold">${pesan}</div>`;
        });
});

document.addEventListener('DOMContentLoaded', () => {
    muatDropdownDanStok();
    muatTransaksi();
});
</script>
@endpush
