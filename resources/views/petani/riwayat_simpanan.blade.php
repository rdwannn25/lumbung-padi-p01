@extends('layouts.app')
@section('title', 'Riwayat Simpanan Petani')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Buku Digital Riwayat Simpanan</h1>
    <p class="font-body text-body-md text-on-surface-variant">Catatan lengkap mutasi setoran gabah, rendemen penggilingan, dan penarikan beras</p>
  </div>
  <button onclick="window.print()" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md">
    <span class="material-symbols-outlined text-title-sm">print</span>
    <span>Cetak Buku Simpanan</span>
  </button>
</header>

<section class="bg-surface border border-outline-variant rounded-md overflow-hidden">
  <div class="p-5 border-b border-outline-variant flex items-center justify-between">
    <h2 class="font-title text-title-lg text-on-surface">Mutasi Simpanan Pangan — {{ auth()->user()->name }}</h2>
    <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Saldo Akhir: 640 Kg Beras</span>
  </div>
  <div class="w-full overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-surface-container-low border-b border-outline-variant">
        <tr>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">No. Struk</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Tanggal</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Jenis Mutasi</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Keterangan</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Perubahan Beras</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Saldo Hak Beras</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-outline-variant">
        <tr class="hover:bg-surface-container-low">
          <td class="px-6 py-4 font-mono text-mono-md">STR-2026-014</td>
          <td class="px-6 py-4 font-mono text-mono-md">2026-12-08</td>
          <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Setoran Gabah</span></td>
          <td class="px-6 py-4 font-body text-body-md">500 Kg Inpari 32 (Rendemen 65%)</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">+325 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums">640 Kg</td>
        </tr>
        <tr class="hover:bg-surface-container-low">
          <td class="px-6 py-4 font-mono text-mono-md">TRK-2026-009</td>
          <td class="px-6 py-4 font-mono text-mono-md">2026-11-25</td>
          <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Penarikan Beras</span></td>
          <td class="px-6 py-4 font-body text-body-md">Pengambilan beras konsumsi keluarga</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-secondary font-semibold tabular-nums">-160 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums">315 Kg</td>
        </tr>
        <tr class="hover:bg-surface-container-low">
          <td class="px-6 py-4 font-mono text-mono-md">STR-2026-008</td>
          <td class="px-6 py-4 font-mono text-mono-md">2026-11-19</td>
          <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Setoran Gabah</span></td>
          <td class="px-6 py-4 font-body text-body-md">450 Kg Ciherang GKP (Rendemen 63.3%)</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-primary font-semibold tabular-nums">+285 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums">475 Kg</td>
        </tr>
      </tbody>
    </table>
  </div>
</section>
@endsection
