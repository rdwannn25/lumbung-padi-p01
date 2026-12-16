@extends('layouts.app')
@section('title', 'Rekap Stok Desa')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Laporan Audit &amp; Rekap Stok Lumbung Desa</h1>
    <p class="font-body text-body-md text-on-surface-variant">Evaluasi menyeluruh cadangan beras fisik di setiap gudang unit desa</p>
  </div>
  <button onclick="window.print()" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-DEFAULT bg-tertiary text-on-tertiary hover:opacity-90 font-label text-label-md">
    <span class="material-symbols-outlined text-title-sm">print</span>
    <span>Cetak Berita Acara Stok</span>
  </button>
</header>

<section class="bg-surface border border-outline-variant rounded-md overflow-hidden">
  <div class="p-5 border-b border-outline-variant flex items-center justify-between">
    <h2 class="font-title text-title-lg text-on-surface">Rincian Persediaan Beras Per Unit Gudang</h2>
    <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Periode Desember 2026</span>
  </div>
  <div class="w-full overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-surface-container-low border-b border-outline-variant">
        <tr>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Kode Gudang</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Nama Unit Gudang</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Varietas Utama</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Stok Fisik</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md text-right">Batas Minimum</th>
          <th class="px-6 py-3.5 text-on-surface-variant font-label text-label-md">Status Audit</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-outline-variant">
        <tr class="hover:bg-surface-container-low">
          <td class="px-6 py-4 font-mono text-mono-md font-semibold">GDG-01</td>
          <td class="px-6 py-4 font-body text-body-md font-medium">Lumbung Desa Melati (Utama)</td>
          <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">Beras Medium IR64 &amp; Inpari 32</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums">100 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums">50 Kg</td>
          <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Sesuai &amp; Aman</span></td>
        </tr>
        <tr class="hover:bg-surface-container-low">
          <td class="px-6 py-4 font-mono text-mono-md font-semibold">GDG-02</td>
          <td class="px-6 py-4 font-body text-body-md font-medium">Lumbung Desa Mawar (Timur)</td>
          <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">Beras Medium IR64</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md font-bold tabular-nums">200 Kg</td>
          <td class="px-6 py-4 text-right font-mono text-mono-md text-on-surface-variant tabular-nums">50 Kg</td>
          <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Sesuai &amp; Aman</span></td>
        </tr>
      </tbody>
    </table>
  </div>
</section>
@endsection
