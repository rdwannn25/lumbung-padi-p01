
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<style>
    body, main, .main-content, .content {
        background-color: #0a5c44 !important;
    }

    .profile-container {
        max-width: 900px !important;
        margin: 20px auto !important;
        background: transparent !important;
        padding: 20px !important;
        color: white !important;
    }

    .profile-container h1,
    .profile-container h2,
    .profile-container h3,
    .profile-container p {
        color: white !important;
    }

    .profile-header {
        background: transparent !important;
        color: white !important;
        padding: 0 !important;
        border-radius: 0 !important;
    }

    .profile-card {
        background: transparent !important;
        padding: 0 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
    }

    .profile-info {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 20px !important;
        margin-top: 25px !important;
    }

    .info-box {
        background: transparent !important;
        padding: 0 !important;
        border: none !important;
    }

    .info-box small {
        color: #bbf7d0 !important;
        display: block !important;
        margin-bottom: 8px !important;
    }

    .info-box strong {
        color: white !important;
        font-size: 15px !important;
    }

    .profile-avatar {
        width: 75px !important;
        height: 75px !important;
        background: white !important;
        color: #064e3b !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 30px !important;
        font-weight: bold !important;
        margin-bottom: 15px !important;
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
