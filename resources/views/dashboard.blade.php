@extends('layouts.app')
@section('title', 'Rekap Persediaan Beras')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Rekap Persediaan Beras Lumbung Desa</h4>
    <div class="d-flex gap-2">
        <input type="date" id="tanggal_awal" class="form-control form-control-sm">
        <input type="date" id="tanggal_akhir" class="form-control form-control-sm">
        <button class="btn btn-sm btn-success" onclick="muatRekap()">Filter Periode</button>
        <button class="btn btn-sm btn-outline-secondary" onclick="resetFilter()">Reset</button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body">
                <small class="text-muted">Total Sisa Stok Seluruh Gudang</small>
                <h3 class="fw-bold text-success mb-0" id="ind-total-stok">0 kg</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body">
                <small class="text-muted">Gudang Di Bawah Batas Minimum</small>
                <h3 class="fw-bold text-danger mb-0" id="ind-gudang-kritis">0 Gudang</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body">
                <small class="text-muted">Total Penerimaan (Periode)</small>
                <h3 class="fw-bold text-primary mb-0" id="ind-masuk">0 kg</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body">
                <small class="text-muted">Total Penyaluran (Periode)</small>
                <h3 class="fw-bold text-warning mb-0" id="ind-keluar">0 kg</h3>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Rincian Stok & Status Peringatan Per Gudang</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Gudang</th>
                    <th>Stok Awal</th>
                    <th>Masuk (Periode)</th>
                    <th>Keluar (Periode)</th>
                    <th>Sisa Stok</th>
                    <th>Batas Minimum</th>
                    <th>Status Indikator</th>
                </tr>
            </thead>
            <tbody id="tabel-rekap"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
function muatRekap() {
    const tglAwal = document.getElementById('tanggal_awal').value;
    const tglAkhir = document.getElementById('tanggal_akhir').value;

    axios.get('/api/rekap', { params: { tanggal_awal: tglAwal, tanggal_akhir: tglAkhir } })
        .then(res => {
            const ind = res.data.indikator;
            document.getElementById('ind-total-stok').innerText = ind.total_sisa_stok_kg + ' kg';
            document.getElementById('ind-gudang-kritis').innerText = ind.jumlah_gudang_kritis + ' dari ' + ind.total_gudang + ' Gudang';
            document.getElementById('ind-masuk').innerText = ind.total_penerimaan_kg + ' kg';
            document.getElementById('ind-keluar').innerText = ind.total_penyaluran_kg + ' kg';

            const tbody = document.getElementById('tabel-rekap');
            tbody.innerHTML = '';
            res.data.rekap_gudang.forEach(g => {
                const badge = g.di_bawah_minimum
                    ? `<span class="badge bg-danger">PERINGATAN: Di Bawah Batas Minimum</span>`
                    : `<span class="badge bg-success">Aman</span>`;
                const rowClass = g.di_bawah_minimum ? 'table-danger' : '';

                tbody.innerHTML += `
                    <tr class="${rowClass}">
                        <td class="fw-bold">${g.kode_gudang}</td>
                        <td>${g.nama_gudang}<br><small class="text-muted">${g.lokasi}</small></td>
                        <td>${g.stok_awal} kg</td>
                        <td class="text-primary">+${g.total_masuk_periode} kg</td>
                        <td class="text-warning">-${g.total_keluar_periode} kg</td>
                        <td class="fw-bold">${g.sisa_stok} kg</td>
                        <td>${g.batas_minimum} kg</td>
                        <td>${badge}</td>
                    </tr>
                `;
            });
        });
}

function resetFilter() {
    document.getElementById('tanggal_awal').value = '';
    document.getElementById('tanggal_akhir').value = '';
    muatRekap();
}

document.addEventListener('DOMContentLoaded', muatRekap);
</script>
@endpush
