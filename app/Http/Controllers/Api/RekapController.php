<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DusunDistribution;
use App\Services\LumbungStateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function __construct(private readonly LumbungStateService $stateService) {}

    public function index(Request $request): JsonResponse
    {
        $tanggalAwal = $request->query('tanggal_awal');
        $tanggalAkhir = $request->query('tanggal_akhir');

        return response()->json(
            $this->stateService->getRekapPayload($tanggalAwal, $tanggalAkhir)
        );
    }

    public function updateDusunStatus(Request $request, int $id): JsonResponse
    {
        $dusun = DusunDistribution::findOrFail($id);
        $validated = $request->validate([
            'report_status' => ['required', 'in:Proses Penyaluran,Terverifikasi'],
        ]);

        $dusun->update(['report_status' => $validated['report_status']]);

        return response()->json([
            'status' => 'success',
            'message' => "Status laporan {$dusun->dusun_name} diperbarui menjadi {$dusun->report_status}.",
            'data' => $dusun,
        ]);
    }
}
