@extends('layouts.app')

@section('title', 'Daftar Petani')

@section('content')

<style>
    .petani-container {
        padding: 20px;
    }

    .petani-header {
        background: linear-gradient(135deg, #166534, #22c55e);
        color: white;
        padding: 25px;
        border-radius: 14px;
        margin-bottom: 25px;
    }

    .petani-card {
        background: white;
        padding: 22px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,.06);
        overflow-x: auto;
    }

    .petani-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .petani-table th {
        background: #f0fdf4;
        color: #166534;
        padding: 14px;
        text-align: left;
    }

    .petani-table td {
        padding: 14px;
        border-bottom: 1px solid #e5e7eb;
    }

    .petani-table tr:hover {
        background: #f8fafc;
    }

    .status-petani {
        background: #dcfce7;
        color: #166534;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
    }
</style>

<div class="petani-container">

    <div class="petani-header">
        <h2>Daftar Petani</h2>
        <p>Informasi seluruh petani yang terdaftar dalam sistem e-Leuit Lumbung.</p>
    </div>

    <div class="petani-card">

        <h3>Data Petani Terdaftar</h3>

        <p>Total Petani: <strong>{{ $petani->count() }}</strong></p>

        <table class="petani-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Kelompok Tani</th>
                    <th>Dusun</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($petani as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data->name }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->kelompok_tani ?? '-' }}</td>
                        <td>{{ $data->dusun ?? '-' }}</td>
                        <td>
                            <span class="status-petani">
                                Petani
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Belum ada data petani.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection