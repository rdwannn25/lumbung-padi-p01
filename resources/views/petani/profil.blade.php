
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<style>
    .profile-container {
        max-width: 900px;
        margin: 20px auto;
    }

    .profile-header {
        background: linear-gradient(135deg, #166534, #22c55e);
        color: dark green;
        padding: 30px;
        border-radius: 15px 15px 0 0;
    }

    .profile-card {
        background: dark green ;
        padding: 30px;
        border-radius: 0 0 15px 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .profile-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 25px;
    }

    .info-box {
        background: #194e09;
        padding: 18px;
        border-radius: 10px;
        border-left: 4px solid #16a34a;
    }

    .info-box small {
        color: #64748b;
        display: block;
        margin-bottom: 8px;
    }

    .info-box strong {
        color: #1e293b;
        font-size: 15px;
    }

    .profile-avatar {
        width: 75px;
        height: 75px;
        background: white;
        color: #085c27;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    @media(max-width: 600px) {
        .profile-info {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="profile-container">

    <div class="profile-header">
        <div class="profile-avatar">
            {{ strtoupper(substr($petani->name, 0, 1)) }}
        </div>

        <h2>Profil Saya</h2>
        <p>Informasi biodata anggota petani yang terdaftar di e-Leuit Lumbung.</p>
    </div>

    <div class="profile-card">

        <h3>Informasi Biodata Petani</h3>
        <p style="color: #64748b;">
            Berikut merupakan informasi data diri Anda.
        </p>

        <div class="profile-info">

            <div class="info-box">
                <small>Nama Lengkap</small>
                <strong>{{ $petani->name }}</strong>
            </div>

            <div class="info-box">
                <small>Email</small>
                <strong>{{ $petani->email }}</strong>
            </div>

            <div class="info-box">
                <small>Kelompok Tani</small>
                <strong>{{ $petani->kelompok_tani ?? '-' }}</strong>
            </div>

            <div class="info-box">
                <small>Dusun</small>
                <strong>{{ $petani->dusun ?? '-' }}</strong>
            </div>

            <div class="info-box">
                <small>Role Pengguna</small>
                <strong>{{ ucfirst($petani->role) }}</strong>
            </div>

        </div>

    </div>
</div>

@endsection
