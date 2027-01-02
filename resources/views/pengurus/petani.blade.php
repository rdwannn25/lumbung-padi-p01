@extends('layouts.app')

@section('title', 'Petani Terdaftar')

@section('content')

@php
    abort_unless(in_array(auth()->user()->role, [
        'pengurus_lumbung', 'petugas'
    ], true), 403);

    $search = request('search');

    $petanis = \App\Models\User::where('role', 'petani')
        ->when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        })
        ->orderBy('name')
        ->get();
@endphp

<header class="flex flex-col gap-2">
    <h1 class="font-headline text-headline-md text-on-surface">
        Petani Terdaftar
    </h1>
    <p class="text-on-surface-variant">
        Petani yang terdaftar di {{ auth()->user()->gudang->nama_gudang }}.
    </p>
</header>

<section class="bg-surface border border-outline-variant rounded-md p-6">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <h2 class="text-title-lg font-semibold">
            Daftar Petani ({{ $petanis->count() }})
        </h2>

        <form method="GET" class="flex flex-wrap gap-2">
            <input type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama petani..."
                class="border border-outline-variant rounded-DEFAULT px-4 py-2">

            <button type="submit"
                class="bg-primary text-on-primary rounded-DEFAULT px-4 py-2">
                Cari
            </button>

            <a href="{{ route('pengurus.petani.index') }}"
                class="border border-outline-variant rounded-DEFAULT px-4 py-2">
                Reset
            </a>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container-low border-b">
                <tr>
                    <th>No</th>
                    <th>Nama Petani</th>
                    <th>Kelompok Tani</th>
                    <th>Dusun</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-outline-variant">
                @forelse($petanis as $petani)
                    <tr class="hover:bg-surface-container-low">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $petani->name }}</td>
                        <td>{{ $petani->kelompok_tani ?? '-' }}</td>
                        <td>{{ $petani->dusun ?? '-' }}</td>
                        <td>
                            @if(($petani->status_petani ?? 'Aktif') === 'Aktif')
                                <span class="bg-primary-container text-on-primary-container rounded-full px-3 py-1">
                                    Aktif
                                </span>
                            @else
                                <span class="bg-error-container text-on-error-container rounded-full px-3 py-1">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center p-6">
                            Data petani tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>

@endsection