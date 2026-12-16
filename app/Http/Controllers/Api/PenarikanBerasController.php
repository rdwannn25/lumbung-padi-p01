<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gudang;
use App\Models\JenisBeras;
use App\Models\RiceWithdrawalRequest;
use App\Models\TransaksiBeras;
use App\Models\User;
use App\Services\LumbungStateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenarikanBerasController extends Controller
{
    public function __construct(private readonly LumbungStateService $stateService) {}

    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        $statusFilter = $request->query('status');

        $requests = RiceWithdrawalRequest::query()
            ->with([
                'farmer:id,name,email,kelompok_tani,dusun',
                'warehouse:id,kode_gudang,nama_gudang,stok_saat_ini',
                'jenisBeras:id,kode_jenis,nama_jenis',
                'transaction:id,kode_transaksi,tanggal_transaksi',
            ])
            ->when($user && $user->role === 'petani', function ($q) use ($user): void {
                $q->where('farmer_id', $user->id);
            })
            ->when($statusFilter, function ($q) use ($statusFilter): void {
                $q->where('status', $statusFilter);
            })
            ->orderByRaw("CASE WHEN status = 'Menunggu Persetujuan' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $farmersMap = $this->stateService->getFarmersWithBalances()->keyBy('farmer_id');
        $enriched = $requests->map(function (RiceWithdrawalRequest $item) use ($farmersMap): array {
            $arr = $item->toArray();
            $arr['farmer_balance_kg'] = $farmersMap->get($item->farmer_id)['rice_balance_kg'] ?? 0;

            return $arr;
        });

        $payload = [
            'status' => 'success',
            'data' => $enriched->values(),
            'warehouses' => Gudang::query()->orderBy('kode_gudang')->get(['id', 'kode_gudang', 'nama_gudang', 'stok_saat_ini']),
            'varieties' => JenisBeras::query()->orderBy('kode_jenis')->get(['id', 'kode_jenis', 'nama_jenis']),
        ];

        if ($user && $user->role === 'petani') {
            $payload['farmer_metrics'] = $this->stateService->getFarmerMetrics($user);
        }

        return response()->json($payload);
    }

    public function store(Request $request): JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'requested_kg' => ['required', 'numeric', 'gt:0'],
            'warehouse_id' => ['nullable', 'exists:gudangs,id'],
            'notes' => ['nullable', 'string', 'max:255'],
            'farmer_id' => ['nullable', 'exists:users,id'],
        ]);

        $farmerId = ($user && $user->role === 'petani')
            ? $user->id
            : ($validated['farmer_id'] ?? $user?->id);

        $farmer = User::findOrFail($farmerId);
        $metrics = $this->stateService->getFarmerMetrics($farmer);
        $requestedKg = round((float) $validated['requested_kg'], 2);

        $pendingReserved = (float) RiceWithdrawalRequest::query()
            ->where('farmer_id', $farmer->id)
            ->where('status', 'Menunggu Persetujuan')
            ->sum('requested_kg');

        $availableBalance = round(max(0, (float) $metrics['rice_balance_kg'] - $pendingReserved), 2);

        if ($requestedKg > $availableBalance) {
            return response()->json([
                'status' => 'rejected',
                'message' => "Pengajuan ditolak: Jumlah penarikan ({$requestedKg} Kg) melebihi saldo hak beras tersedia ({$availableBalance} Kg).",
            ], 422);
        }

        $withdrawalRequest = DB::transaction(function () use ($validated, $farmer, $requestedKg): RiceWithdrawalRequest {
            $seq = RiceWithdrawalRequest::count() + 1;
            $code = 'PNR-'.date('Ymd').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            while (RiceWithdrawalRequest::where('request_code', $code)->exists()) {
                $seq++;
                $code = 'PNR-'.date('Ymd').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            }

            return RiceWithdrawalRequest::create([
                'request_code' => $code,
                'farmer_id' => $farmer->id,
                'warehouse_id' => $validated['warehouse_id'] ?? null,
                'requested_kg' => $requestedKg,
                'notes' => $validated['notes'] ?? 'Kebutuhan konsumsi keluarga',
                'status' => 'Menunggu Persetujuan',
            ]);
        });

        $withdrawalRequest->load(['farmer:id,name,kelompok_tani,dusun', 'warehouse:id,kode_gudang,nama_gudang']);

        return response()->json([
            'status' => 'success',
            'message' => "Pengajuan penarikan {$requestedKg} Kg ({$withdrawalRequest->request_code}) berhasil dikirim dan menunggu persetujuan Pengurus Lumbung.",
            'data' => $withdrawalRequest,
            'farmer_metrics' => $this->stateService->getFarmerMetrics($farmer),
        ], 201);
    }

    public function process(Request $request, int $id): JsonResponse
    {
        $action = $request->input('action', 'approve');

        if ($action === 'reject') {
            $validated = $request->validate([
                'decision_notes' => ['nullable', 'string', 'max:500'],
            ]);

            return DB::transaction(function () use ($id, $validated): JsonResponse {
                $reqItem = RiceWithdrawalRequest::lockForUpdate()->with('farmer')->findOrFail($id);

                if ($reqItem->status !== 'Menunggu Persetujuan') {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Pengajuan penarikan ini sudah diproses sebelumnya.',
                    ], 422);
                }

                $reqItem->update([
                    'status' => 'Ditolak',
                    'processed_by' => Auth::id(),
                    'processed_at' => now(),
                    'decision_notes' => $validated['decision_notes'] ?? 'Ditolak oleh pengurus lumbung.',
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => "Pengajuan penarikan {$reqItem->request_code} telah ditolak.",
                    'data' => $reqItem->fresh(['farmer', 'warehouse', 'jenisBeras']),
                ]);
            });
        }

        $validated = $request->validate([
            'warehouse_id' => ['required', 'exists:gudangs,id'],
            'jenis_beras_id' => ['required', 'exists:jenis_beras,id'],
            'decision_notes' => ['nullable', 'string', 'max:500'],
        ]);

        return DB::transaction(function () use ($id, $validated): JsonResponse {
            $reqItem = RiceWithdrawalRequest::lockForUpdate()->with('farmer')->findOrFail($id);

            if ($reqItem->status !== 'Menunggu Persetujuan') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Pengajuan penarikan ini sudah diproses sebelumnya.',
                ], 422);
            }

            $gudang = Gudang::lockForUpdate()->findOrFail($validated['warehouse_id']);
            $gudang = $this->stateService->recalculateWarehouseStock($gudang);
            $farmer = User::lockForUpdate()->findOrFail($reqItem->farmer_id);

            $metrics = $this->stateService->getFarmerMetrics($farmer);
            $jumlah = round((float) $reqItem->requested_kg, 2);

            if ($jumlah > (float) $metrics['rice_balance_kg']) {
                return response()->json([
                    'status' => 'rejected',
                    'message' => "Penarikan ditolak: Jumlah ({$jumlah} Kg) melebihi saldo hak beras {$farmer->name} ({$metrics['rice_balance_kg']} Kg).",
                ], 422);
            }

            if ($jumlah > (float) $gudang->stok_saat_ini) {
                return response()->json([
                    'status' => 'rejected',
                    'message' => "Penarikan ditolak: Jumlah ({$jumlah} Kg) melebihi sisa stok di {$gudang->nama_gudang} ({$gudang->stok_saat_ini} Kg).",
                ], 422);
            }

            $txDate = now()->toDateString();
            $seq = TransaksiBeras::count() + 1;
            $txCode = 'TRX-'.date('Ymd', strtotime($txDate)).'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            while (TransaksiBeras::where('kode_transaksi', $txCode)->exists()) {
                $seq++;
                $txCode = 'TRX-'.date('Ymd', strtotime($txDate)).'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            }

            $transaksi = TransaksiBeras::create([
                'kode_transaksi' => $txCode,
                'tanggal_transaksi' => $txDate,
                'gudang_id' => $gudang->id,
                'jenis_beras_id' => $validated['jenis_beras_id'],
                'user_id' => Auth::id(),
                'farmer_id' => $farmer->id,
                'jenis_transaksi' => 'keluar',
                'transaction_type' => TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL,
                'jumlah_kg' => $jumlah,
                'affects_warehouse_stock' => true,
                'pihak_terkait' => $farmer->name,
                'keterangan' => $reqItem->notes ? "Penarikan petani ({$reqItem->request_code}): {$reqItem->notes}" : "Penarikan petani ({$reqItem->request_code})",
                'status' => 'Selesai',
            ]);

            $gudang = $this->stateService->recalculateWarehouseStock($gudang);

            $reqItem->update([
                'warehouse_id' => $gudang->id,
                'jenis_beras_id' => $validated['jenis_beras_id'],
                'status' => 'Disetujui',
                'transaction_id' => $transaksi->id,
                'processed_by' => Auth::id(),
                'processed_at' => now(),
                'decision_notes' => $validated['decision_notes'] ?? null,
            ]);

            $peringatan = (float) $gudang->stok_saat_ini < (float) $gudang->batas_minimum;

            return response()->json([
                'status' => 'success',
                'message' => $peringatan
                    ? "Penarikan {$reqItem->request_code} ({$jumlah} Kg) disetujui. PERINGATAN: Sisa stok {$gudang->nama_gudang} kini {$gudang->stok_saat_ini} Kg (< batas minimum)!"
                    : "Penarikan {$reqItem->request_code} ({$jumlah} Kg) disetujui & diserahkan dari {$gudang->nama_gudang}.",
                'peringatan_minimum' => $peringatan,
                'data' => $reqItem->fresh(['farmer', 'warehouse', 'jenisBeras', 'transaction']),
                'farmer_metrics' => $this->stateService->getFarmerMetrics($farmer),
            ]);
        });
    }
}
