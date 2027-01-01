
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<style>
        body, main, .main-content, .content {
        background-color: #0a5c44 !important;
    }
    .profile-container {
        max-width: 900px;
        margin: 20px auto;
        background: #064e3b;
        padding: 40px;
        border-radius: 15px;
        color: white;
    }

    .profile-header {
        background: transparent;
        color: white;
        padding: 0;
    }

    .profile-card {
        background: transparent;
        padding: 0;
        box-shadow: none;
    }

    .profile-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 25px;
    }

    .info-box {
        background: transparent;
        padding: 0;
        border: none;
    }

    .info-box small {
        color: #bbf7d0;
        display: block;
        margin-bottom: 8px;
    }

    .info-box strong {
        color: white;
        font-size: 15px;
    }

    .profile-avatar {
        width: 75px;
        height: 75px;
        background: white;
        color: #064e3b;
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
