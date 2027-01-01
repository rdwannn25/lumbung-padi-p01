@extends('layouts.app')

@section('title', 'Biodata Petani')

@section('content')
<style>
  .bio-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
  .bio-field { padding: 12px 14px; border: 1px solid rgb(var(--c-outline)); border-radius: 6px; background: rgb(var(--c-surface-low)); min-width: 0; }
  .bio-field small { display: block; font-size: 12px; color: rgb(var(--c-on-variant)); margin-bottom: 4px; }
  .bio-field strong { display: block; font-size: 14px; color: rgb(var(--c-on-surface)); overflow-wrap: anywhere; }
  .bio-avatar { width: 52px; height: 52px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center; background: rgb(var(--c-primary-ctr)); color: rgb(var(--c-on-primary-ctr)); font-size: 22px; font-weight: 700; flex-shrink: 0; }
  .bio-field-err { font-size: 12px; color: rgb(var(--c-error)); }
  @media (max-width: 639px) {
    .bio-grid { grid-template-columns: minmax(0, 1fr); }
  }
</style>

@php
  $statusPetani = $petani->status_petani ?: 'Aktif';
  $isAktif = $statusPetani === 'Aktif';
  $luasLabel = $petani->luas_lahan !== null
    ? number_format((float) $petani->luas_lahan, 2, ',', '.').' Ha'
    : '-';
@endphp

<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Biodata Petani</h1>
    <p class="font-body text-body-md text-on-surface-variant">Data diri, informasi lahan, serta lokasi lumbung tempat Anda ditempatkan.</p>
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <span class="px-3 py-1 rounded-full font-label text-label-sm {{ $isAktif ? 'bg-primary-container text-on-primary-container' : 'bg-error-container text-on-error-container' }}">
      Status: {{ $statusPetani }}
    </span>
    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-DEFAULT border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:bg-surface-container">
      <span>Kembali ke dasbor</span>
    </a>
  </div>
</header>

@if(session('success'))
  <div role="status" class="p-3.5 rounded-DEFAULT bg-primary-container text-on-primary-container border border-primary/30 font-body text-body-md">
    {{ session('success') }}
  </div>
@endif

@if($errors->any())
  <div role="alert" class="p-3.5 rounded-DEFAULT bg-error-container text-on-error-container border border-error/30 font-body text-body-md">
    <strong>Gagal menyimpan biodata:</strong>
    <ul class="mt-1 space-y-1" style="padding-left: 18px; list-style: disc;">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <!-- Kolom Kiri: Ringkasan Biodata & Penempatan Lumbung -->
  <div class="lg:col-span-7 flex flex-col gap-6 min-w-0">
    <article class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-5">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-outline-variant pb-4">
        <div class="flex items-center gap-4 min-w-0">
          <span class="bio-avatar" aria-hidden="true">{{ strtoupper(substr($petani->name, 0, 1)) }}</span>
          <div class="min-w-0">
            <h2 class="font-title text-title-lg text-on-surface">{{ $petani->name }}</h2>
            <p class="font-mono text-body-sm text-on-surface-variant">
              {{ $petani->kode_petani ?: 'Kode belum ditetapkan' }} &bull; Petani Mitra
            </p>
          </div>
        </div>
        @if($petani->gudang)
          <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">
            {{ $petani->gudang->kode_gudang }}
          </span>
        @else
          <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label text-label-sm">
            Belum Ditempatkan
          </span>
        @endif
      </div>

      <div>
        <h3 class="font-title text-title-md text-on-surface mb-3">Informasi Biodata Petani</h3>
        <div class="bio-grid">
          <div class="bio-field">
            <small>Nama Lengkap</small>
            <strong>{{ $petani->name }}</strong>
          </div>
          <div class="bio-field">
            <small>Email Akun</small>
            <strong class="font-mono">{{ $petani->email }}</strong>
          </div>
          <div class="bio-field">
            <small>Kode Petani</small>
            <strong class="font-mono">{{ $petani->kode_petani ?? '-' }}</strong>
          </div>
          <div class="bio-field">
            <small>Nomor HP / WhatsApp</small>
            <strong class="font-mono">{{ $petani->no_hp ?? '-' }}</strong>
          </div>
          <div class="bio-field">
            <small>Kelompok Tani (Poktan)</small>
            <strong>{{ $petani->kelompok_tani ?? '-' }}</strong>
          </div>
          <div class="bio-field">
            <small>Dusun</small>
            <strong>{{ $petani->dusun ?? '-' }}</strong>
          </div>
          <div class="bio-field">
            <small>Alamat / Blok Sawah</small>
            <strong>{{ $petani->alamat ?? '-' }}</strong>
          </div>
          <div class="bio-field">
            <small>Luas Lahan Garapan</small>
            <strong class="tabular-nums">{{ $luasLabel }}</strong>
          </div>
        </div>
      </div>
    </article>

    <article class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
          <h3 class="font-title text-title-md text-on-surface">Penempatan Lumbung</h3>
          <p class="font-body text-body-sm text-on-surface-variant">Penempatan lumbung ditetapkan dan diperbarui oleh Admin Desa.</p>
        </div>
      </div>

      @if($petani->gudang)
        <div class="bio-grid">
          <div class="bio-field">
            <small>Kode Gudang</small>
            <strong class="font-mono">{{ $petani->gudang->kode_gudang }}</strong>
          </div>
          <div class="bio-field">
            <small>Nama Lumbung / Gudang</small>
            <strong>{{ $petani->gudang->nama_gudang }}</strong>
          </div>
          <div class="bio-field">
            <small>Lokasi Gudang</small>
            <strong>{{ $petani->gudang->lokasi }}</strong>
          </div>
          <div class="bio-field">
            <small>Penanggung Jawab</small>
            <strong>{{ $petani->gudang->penanggung_jawab }}</strong>
          </div>
        </div>
      @else
        <div class="p-4 rounded-DEFAULT bg-secondary-container text-on-secondary-container font-body text-body-md">
          Anda belum ditempatkan di lumbung mana pun. Hubungi Admin Desa untuk penempatan lumbung.
        </div>
      @endif
    </article>
  </div>

  <!-- Kolom Kanan: Form Perbarui Biodata di Halaman yang Sama -->
  <div class="lg:col-span-5 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4 min-w-0">
    <div>
      <h2 class="font-title text-title-lg text-on-surface">Perbarui Biodata</h2>
      <p class="font-body text-body-sm text-on-surface-variant">Perubahan langsung tersimpan ke database. Email, kode petani, status, dan lumbung hanya dikelola Admin Desa.</p>
    </div>

    <form action="{{ route('petani.profil.update') }}" method="POST" class="flex flex-col gap-3.5">
      @csrf
      @method('PUT')

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Nama Lengkap</span>
        <input type="text" name="name" value="{{ old('name', $petani->name) }}" required maxlength="255" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        @error('name')
          <span class="bio-field-err">{{ $message }}</span>
        @enderror
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Nomor HP / WhatsApp</span>
        <input type="text" name="no_hp" value="{{ old('no_hp', $petani->no_hp) }}" maxlength="30" placeholder="0812xxxxxxxx" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
        @error('no_hp')
          <span class="bio-field-err">{{ $message }}</span>
        @enderror
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Kelompok Tani (Poktan)</span>
        <input type="text" name="kelompok_tani" value="{{ old('kelompok_tani', $petani->kelompok_tani) }}" maxlength="120" placeholder="Poktan Tani Makmur" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        @error('kelompok_tani')
          <span class="bio-field-err">{{ $message }}</span>
        @enderror
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Dusun</span>
        <input type="text" name="dusun" value="{{ old('dusun', $petani->dusun) }}" maxlength="120" placeholder="Dusun Krajan RT 02" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        @error('dusun')
          <span class="bio-field-err">{{ $message }}</span>
        @enderror
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Alamat / Blok Sawah</span>
        <input type="text" name="alamat" value="{{ old('alamat', $petani->alamat) }}" maxlength="255" placeholder="Blok Sawah Krajan RT 02 / RW 01" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
        @error('alamat')
          <span class="bio-field-err">{{ $message }}</span>
        @enderror
      </label>

      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Luas Lahan (Ha)</span>
        <input type="number" name="luas_lahan" value="{{ old('luas_lahan', $petani->luas_lahan) }}" min="0.01" max="9999.99" step="0.01" placeholder="0.85" class="w-full px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-mono text-mono-md">
        @error('luas_lahan')
          <span class="bio-field-err">{{ $message }}</span>
        @enderror
      </label>

      <button type="submit" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg">
        Simpan Biodata
      </button>
    </form>
  </div>
</section>
@endsection
