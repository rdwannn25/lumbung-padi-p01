
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<style>
    .profile-container {
        max-width: 900px;
        margin: 20px auto;
        padding: 20px;
    }

    .profile-header {
        color: #ffffff !important;
        background: transparent !important;
        padding: 10px 0 25px 0;
        box-shadow: none !important;
    }

    .profile-card {
        background: transparent !important;
        padding: 0;
        border: none !important;
        box-shadow: none !important;
        border-radius: 0;
    }

    .profile-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 25px;
    }

    .info-box {
        background: transparent !important;
        padding: 15px 20px;
        border: none;
        border-left: 4px solid #16a34a;
        border-radius: 8px;
        box-shadow: none !important;
    }

    .info-box small {
        color: #a7b9b2 !important;
        display: block;
        margin-bottom: 8px;
    }

    .info-box strong {
        color: #ffffff !important;
        font-size: 15px;
    }


    .profile-avatar {
        width: 75px;
        height: 75px;
        background: #16a34a;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    /* Judul informasi */
    .profile-card h3,
    .profile-card h4,
    .profile-card h5,
    .profile-card p {
        color: #ffffff;
    }

    @media (max-width: 600px) {
        .profile-info {
            grid-template-columns: 1fr;
        }

        .profile-container {
            padding: 15px;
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
