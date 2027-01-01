
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<style>
    .profile-container {
        max-width: 900px;
        margin: 20px auto;
        color: white;
    }

    .profile-header {
        background: transparent;
        color: white;
        padding: 20px 0;
    }

    .profile-card {
        background: transparent;
        padding: 20px 0;
        box-shadow: none;
    }

    .profile-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-top: 25px;
    }

    .info-box {
        background: transparent;
        padding: 10px 0;
        border: none;
        border-radius: 0;
    }

    .info-box small {
        color: #d1fae5;
        display: block;
        margin-bottom: 8px;
    }

    .info-box strong {
        color: white;
        font-size: 16px;
    }

    .profile-avatar {
        width: 75px;
        height: 75px;
        background: transparent;
        color: white;
        border: 2px solid white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .profile-card p {
        color: #d1fae5 !important;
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
