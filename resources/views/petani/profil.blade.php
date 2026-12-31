
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container">
    <h2>Profil Saya</h2>
    <p>Informasi data diri petani yang terdaftar.</p>

    <div class="card p-4">
        <h4>Data Pribadi</h4>

        <p><strong>Nama Lengkap:</strong>
            {{ $petani->name }}
        </p>

        <p><strong>Email:</strong>
            {{ $petani->email }}
        </p>

        <p><strong>Kelompok Tani:</strong>
            {{ $petani->kelompok_tani ?? '-' }}
        </p>

        <p><strong>Dusun:</strong>
            {{ $petani->dusun ?? '-' }}
        </p>

        <p><strong>Role:</strong>
            {{ $petani->role }}
        </p>
    </div>
</div>
@endsection
