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
            'warehouses' => Gudang::query()
                ->when($user->role === 'petani', fn ($query) => $query->whereKey($user->gudang_id ?? 0))
                ->orderBy('kode_gudang')->get(['id', 'kode_gudang', 'nama_gudang', 'stok_saat_ini']),
            'varieties' => JenisBeras::query()->orderBy('kode_jenis')->get(['id', 'kode_jenis', 'nama_jenis']),
        ];

        if ($user && $user->role === 'petani') {
            $metrics = $this->stateService->getFarmerMetrics($user);
            $reservedPending = $this->getPendingReservedKg($user->id);
            $payload['farmer_metrics'] = $metrics;
            $payload['reserved_pending_kg'] = $reservedPending;
            $payload['available_balance_kg'] = round(max(0, (float) $metrics['rice_balance_kg'] - $reservedPending), 2);
        }

        return response()->json($payload);
    }

    public function show(int $id): JsonResponse
    {
        $user = Auth::user();
        $reqItem = RiceWithdrawalRequest::query()
            ->with([
                'farmer:id,name,email,kelompok_tani,dusun',
                'warehouse:id,kode_gudang,nama_gudang,lokasi,stok_saat_ini',
                'jenisBeras:id,kode_jenis,nama_jenis,kualitas',
                'processor:id,name',
                'transaction:id,kode_transaksi,tanggal_transaksi,jumlah_kg',
            ])
            ->findOrFail($id);

        if ($user && $user->role === 'petani' && $reqItem->farmer_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        return response()->json(['status' => 'success', 'data' => $reqItem]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'requested_kg' => ['required', 'numeric', 'gt:0'],
            'warehouse_id' => ['nullable', 'integer'],
            'jenis_beras_id' => ['nullable', 'exists:jenis_beras,id'],
            'notes' => ['nullable', 'string', 'max:255'],
            'farmer_id' => ['nullable', 'exists:users,id'],
        ]);

        $farmerId = ($user && $user->role === 'petani')
            ? $user->id
            : ($validated['farmer_id'] ?? $user?->id);

        $requestedKg = round((float) $validated['requested_kg'], 2);

        return DB::transaction(function () use ($validated, $farmerId, $requestedKg): JsonResponse {
            $farmer = User::lockForUpdate()->findOrFail($farmerId);
            $metrics = $this->stateService->getFarmerMetrics($farmer);
            $pendingReserved = $this->getPendingReservedKg($farmer->id);
            $availableBalance = round(max(0, (float) $metrics['rice_balance_kg'] - $pendingReserved), 2);

            if ($requestedKg > $availableBalance) {
                return response()->json([
                    'status' => 'rejected',
                    'message' => "Pengajuan ditolak: Jumlah penarikan ({$requestedKg} Kg) melebihi saldo hak beras tersedia ({$availableBalance} Kg).",
                ], 422);
            }

            $seq = RiceWithdrawalRequest::count() + 1;
            $code = 'PNR-'.date('Ymd').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            while (RiceWithdrawalRequest::where('request_code', $code)->exists()) {
                $seq++;
                $code = 'PNR-'.date('Ymd').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            }

            $withdrawalRequest = RiceWithdrawalRequest::create([
                'request_code' => $code,
                'farmer_id' => $farmer->id,
                'warehouse_id' => $farmer->submissionWarehouseId($validated['warehouse_id'] ?? null),
                'jenis_beras_id' => $validated['jenis_beras_id'] ?? null,
                'requested_kg' => $requestedKg,
                'notes' => $validated['notes'] ?? 'Kebutuhan konsumsi keluarga',
                'status' => 'Menunggu Persetujuan',
            ]);

            $withdrawalRequest->load([
                'farmer:id,name,kelompok_tani,dusun',
                'warehouse:id,kode_gudang,nama_gudang',
                'jenisBeras:id,kode_jenis,nama_jenis',
            ]);

            $newReserved = $this->getPendingReservedKg($farmer->id);

            return response()->json([
                'status' => 'success',
                'message' => "Pengajuan penarikan {$requestedKg} Kg ({$withdrawalRequest->request_code}) berhasil dikirim dan menunggu persetujuan Pengurus Lumbung.",
                'data' => $withdrawalRequest,
                'farmer_metrics' => $metrics,
                'reserved_pending_kg' => $newReserved,
                'available_balance_kg' => round(max(0, (float) $metrics['rice_balance_kg'] - $newReserved), 2),
            ], 201);
        });
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'requested_kg' => ['required', 'numeric', 'gt:0'],
            'warehouse_id' => ['nullable', 'integer'],
            'jenis_beras_id' => ['nullable', 'exists:jenis_beras,id'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $requestedKg = round((float) $validated['requested_kg'], 2);

        return DB::transaction(function () use ($id, $user, $validated, $requestedKg): JsonResponse {
            $reqItem = RiceWithdrawalRequest::lockForUpdate()->findOrFail($id);

            if ($user && $user->role === 'petani' && $reqItem->farmer_id !== $user->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak: Anda hanya dapat mengubah permohonan penarikan milik sendiri.',
                ], 403);
            }

            if ($reqItem->status !== 'Menunggu Persetujuan') {
                return response()->json([
                    'status' => 'error',
                    'message' => "Permohonan {$reqItem->request_code} tidak dapat diubah karena berstatus '{$reqItem->status}'.",
                ], 422);
            }

            $farmer = User::lockForUpdate()->findOrFail($reqItem->farmer_id);
            $metrics = $this->stateService->getFarmerMetrics($farmer);
            $otherPendingReserved = $this->getPendingReservedKg($farmer->id, $reqItem->id);
            $availableBalance = round(max(0, (float) $metrics['rice_balance_kg'] - $otherPendingReserved), 2);

            if ($requestedKg > $availableBalance) {
                return response()->json([
                    'status' => 'rejected',
                    'message' => "Perubahan ditolak: Jumlah penarikan ({$requestedKg} Kg) melebihi saldo tersedia untuk permohonan ini ({$availableBalance} Kg).",
                ], 422);
            }

            $reqItem->update([
                'requested_kg' => $requestedKg,
                'warehouse_id' => $farmer->submissionWarehouseId($validated['warehouse_id'] ?? null),
                'jenis_beras_id' => array_key_exists('jenis_beras_id', $validated) ? $validated['jenis_beras_id'] : $reqItem->jenis_beras_id,
                'notes' => $validated['notes'] ?? $reqItem->notes,
            ]);

            $reqItem->load([
                'farmer:id,name,kelompok_tani,dusun',
                'warehouse:id,kode_gudang,nama_gudang',
                'jenisBeras:id,kode_jenis,nama_jenis',
            ]);

            $newReserved = $this->getPendingReservedKg($farmer->id);

            return response()->json([
                'status' => 'success',
                'message' => "Permohonan penarikan {$reqItem->request_code} berhasil diperbarui menjadi {$requestedKg} Kg.",
                'data' => $reqItem,
                'farmer_metrics' => $metrics,
                'reserved_pending_kg' => $newReserved,
                'available_balance_kg' => round(max(0, (float) $metrics['rice_balance_kg'] - $newReserved), 2),
            ]);
        });
    }

    public function destroy(int $id): JsonResponse
    {
        $user = Auth::user();

        return DB::transaction(function () use ($id, $user): JsonResponse {
            $reqItem = RiceWithdrawalRequest::lockForUpdate()->with('farmer')->findOrFail($id);

            if ($user && $user->role === 'petani' && $reqItem->farmer_id !== $user->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak: Anda hanya dapat membatalkan permohonan penarikan milik sendiri.',
                ], 403);
            }

            if ($reqItem->status !== 'Menunggu Persetujuan') {
                return response()->json([
                    'status' => 'error',
                    'message' => "Permohonan {$reqItem->request_code} tidak dapat dibatalkan karena berstatus '{$reqItem->status}'.",
                ], 422);
            }

            $code = $reqItem->request_code;
            $farmer = $reqItem->farmer;
            $reqItem->delete();

            $metrics = $farmer ? $this->stateService->getFarmerMetrics($farmer) : null;
            $newReserved = $farmer ? $this->getPendingReservedKg($farmer->id) : 0.0;

            return response()->json([
                'status' => 'success',
                'message' => "Permohonan penarikan {$code} berhasil dibatalkan.",
                'farmer_metrics' => $metrics,
                'reserved_pending_kg' => $newReserved,
                'available_balance_kg' => $metrics ? round(max(0, (float) $metrics['rice_balance_kg'] - $newReserved), 2) : 0.0,
            ]);
        });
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

    private function getPendingReservedKg(int $farmerId, ?int $excludeRequestId = null): float
    {
        return round((float) RiceWithdrawalRequest::query()
            ->where('farmer_id', $farmerId)
            ->where('status', 'Menunggu Persetujuan')
            ->when($excludeRequestId !== null, fn ($q) => $q->where('id', '!=', $excludeRequestId))
            ->sum('requested_kg'), 2);
    }
}
