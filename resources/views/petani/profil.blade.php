
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<style>
    .profile-container {
        max-width: 900px;
        margin: 20px auto;
        padding: 20px;
        color: #14532d;
    }

    .profile-header,
    .profile-card,
    .info-box {
        background: transparent;
        border: none;
        border-radius: 0;
        box-shadow: none;
        padding: 0;
    }

    .profile-header {
        color: #14532d;
    }

    .profile-header h2,
    .profile-card h3,
    .info-box strong {
        color: #14532d;
    }

    .profile-card {
        margin-top: 30px;
    }

    .profile-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 25px;
    }

    .info-box small {
        display: block;
        color: #475569;
        margin-bottom: 5px;
    }

    .profile-avatar {
        background: transparent;
        color: #14532d;
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    @media (max-width: 600px) {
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
