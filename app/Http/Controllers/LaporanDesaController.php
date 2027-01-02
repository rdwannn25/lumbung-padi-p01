<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\LumbungStateService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanDesaController extends Controller
{
    public function __construct(private readonly LumbungStateService $stateService) {}

    public function index(Request $request): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin_desa', 'pimpinan', 'pengurus_lumbung', 'petugas'], true), 403);

        $startDate = $request->query('start_date') ?: $request->query('tanggal_awal');
        $endDate = $request->query('end_date') ?: $request->query('tanggal_akhir');

        $rekap = $this->stateService->getRekapPayload($startDate, $endDate);

        $pengurus = $request->attributes->has('lumbung') ? $request->user() : User::query()
            ->whereIn('role', ['pengurus_lumbung', 'petugas'])
            ->orderBy('id')
            ->first();

        $admin = User::query()
            ->whereIn('role', ['admin_desa', 'pimpinan'])
            ->orderBy('id')
            ->first();

        return view('laporan.desa', [
            'rekap' => $rekap,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'printedAt' => now()->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB',
            'pengurusName' => $pengurus?->name ?? 'Siti Aminah',
            'adminName' => $admin?->name ?? 'H. Ahmad Fauzi',
        ]);
    }
}
