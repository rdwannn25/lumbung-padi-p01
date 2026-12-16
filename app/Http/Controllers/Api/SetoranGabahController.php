<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GrainDeposit;
use App\Models\Gudang;
use App\Models\JenisBeras;
use App\Models\TransaksiBeras;
use App\Models\User;
use App\Services\LumbungStateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SetoranGabahController extends Controller
{
    public function __construct(private readonly LumbungStateService $stateService) {}

    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        $statusFilter = $request->query('status');

        $query = GrainDeposit::query()
            ->with(['farmer:id,name,email,kelompok_tani,dusun', 'warehouse:id,kode_gudang,nama_gudang', 'jenisBeras:id,kode_jenis,nama_jenis,kualitas,default_yield_rate'])
            ->when($user && $user->role === 'petani', function ($q) use ($user): void {
                $q->where('farmer_id', $user->id);
            })
            ->when($statusFilter, function ($q) use ($statusFilter): void {
                $q->where('status', $statusFilter);
            })
            ->orderByRaw("CASE WHEN status = 'Menunggu Verifikasi' THEN 0 ELSE 1 END")
            ->orderByDesc('deposit_date')
            ->orderByDesc('id');

        $deposits = $query->get();

        $payload = [
            'status' => 'success',
            'data' => $deposits,
            'varieties' => JenisBeras::query()->orderBy('kode_jenis')->get(),
        ];

        if ($user && $user->role === 'petani') {
            $payload['farmer_metrics'] = $this->stateService->getFarmerMetrics($user);
            $payload['farmer_chart_series'] = $deposits
                ->sortBy('deposit_date')
                ->values()
                ->map(fn (GrainDeposit $d): array => [
                    'code' => $d->deposit_code,
                    'date' => $d->deposit_date?->format('Y-m-d') ?? (string) $d->deposit_date,
                    'variety' => $d->jenisBeras?->nama_jenis ?? '-',
                    'gabah_kg' => $d->status === 'Selesai Digiling' && $d->actual_gabah_kg !== null ? $d->actual_gabah_kg : $d->estimated_gabah_kg,
                    'beras_kg' => $d->status === 'Selesai Digiling' && $d->rice_yield_kg !== null ? $d->rice_yield_kg : 0,
                    'status' => $d->status,
                ]);
        }

        return response()->json($payload);
    }

    public function show(int $id): JsonResponse
    {
        $user = Auth::user();
        $deposit = GrainDeposit::query()
            ->with(['farmer:id,name,email,kelompok_tani,dusun', 'warehouse:id,kode_gudang,nama_gudang,lokasi', 'jenisBeras:id,kode_jenis,nama_jenis,kualitas,default_yield_rate', 'transaction:id,kode_transaksi,tanggal_transaksi'])
            ->findOrFail($id);

        if ($user && $user->role === 'petani' && $deposit->farmer_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        return response()->json(['status' => 'success', 'data' => $deposit]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'deposit_date' => ['required', 'date'],
            'jenis_beras_id' => ['required', 'exists:jenis_beras,id'],
            'estimated_gabah_kg' => ['required', 'numeric', 'min:1'],
            'land_location_note' => ['nullable', 'string', 'max:200'],
            'farmer_id' => ['nullable', 'exists:users,id'],
        ]);

        $farmerId = ($user && $user->role === 'petani')
            ? $user->id
            : ($validated['farmer_id'] ?? $user?->id);

        $farmer = User::findOrFail($farmerId);

        $deposit = DB::transaction(function () use ($validated, $farmer): GrainDeposit {
            $sequence = GrainDeposit::count() + 1;
            $code = 'STR-'.date('Ymd', strtotime($validated['deposit_date'])).'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            while (GrainDeposit::where('deposit_code', $code)->exists()) {
                $sequence++;
                $code = 'STR-'.date('Ymd', strtotime($validated['deposit_date'])).'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            }

            return GrainDeposit::create([
                'deposit_code' => $code,
                'farmer_id' => $farmer->id,
                'jenis_beras_id' => $validated['jenis_beras_id'],
                'deposit_date' => $validated['deposit_date'],
                'land_location_note' => $validated['land_location_note'] ?? null,
                'estimated_gabah_kg' => (float) $validated['estimated_gabah_kg'],
                'status' => 'Menunggu Verifikasi',
            ]);
        });

        $deposit->load(['farmer:id,name,email,kelompok_tani,dusun', 'jenisBeras:id,kode_jenis,nama_jenis,kualitas,default_yield_rate']);

        return response()->json([
            'status' => 'success',
            'message' => "Jadwal setoran {$deposit->estimated_gabah_kg} Kg berhasil diajukan dan masuk antrean verifikasi Pengurus Lumbung.",
            'data' => $deposit,
            'farmer_metrics' => $this->stateService->getFarmerMetrics($farmer),
        ], 201);
    }

    public function process(Request $request, int $id): JsonResponse
    {
        $action = $request->input('action', 'approve');

        if ($action === 'reject') {
            $validated = $request->validate([
                'notes' => ['nullable', 'string', 'max:500'],
            ]);

            return DB::transaction(function () use ($id, $validated): JsonResponse {
                $deposit = GrainDeposit::lockForUpdate()->with('farmer')->findOrFail($id);

                if ($deposit->status !== 'Menunggu Verifikasi') {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Setoran ini sudah diproses sebelumnya.',
                    ], 422);
                }

                $deposit->update([
                    'status' => 'Ditolak',
                    'verified_by' => Auth::id(),
                    'verified_at' => now(),
                    'notes' => $validated['notes'] ?? 'Ditolak oleh pengurus lumbung.',
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => "Setoran {$deposit->deposit_code} telah ditolak.",
                    'data' => $deposit->fresh(['farmer', 'warehouse', 'jenisBeras']),
                    'farmer_metrics' => $this->stateService->getFarmerMetrics($deposit->farmer),
                ]);
            });
        }

        $validated = $request->validate([
            'warehouse_id' => ['required', 'exists:gudangs,id'],
            'actual_gabah_kg' => ['required', 'numeric', 'min:1'],
            'rice_yield_kg' => ['required', 'numeric', 'min:0.1'],
            'processed_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        return DB::transaction(function () use ($id, $validated): JsonResponse {
            $deposit = GrainDeposit::lockForUpdate()->with(['farmer', 'jenisBeras'])->findOrFail($id);

            if ($deposit->status !== 'Menunggu Verifikasi') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Setoran ini sudah diproses sebelumnya.',
                ], 422);
            }

            $gudang = Gudang::lockForUpdate()->findOrFail($validated['warehouse_id']);
            $actualGabahKg = round((float) $validated['actual_gabah_kg'], 2);
            $riceYieldKg = round((float) $validated['rice_yield_kg'], 2);
            $txDate = $validated['processed_date'] ?? now()->toDateString();

            $deposit->update([
                'warehouse_id' => $gudang->id,
                'actual_gabah_kg' => $actualGabahKg,
                'rice_yield_kg' => $riceYieldKg,
                'status' => 'Selesai Digiling',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'notes' => $validated['notes'] ?? null,
            ]);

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
                'jenis_beras_id' => $deposit->jenis_beras_id,
                'user_id' => Auth::id(),
                'farmer_id' => $deposit->farmer_id,
                'grain_deposit_id' => $deposit->id,
                'jenis_transaksi' => 'masuk',
                'transaction_type' => TransaksiBeras::TYPE_IN_MILLING,
                'jumlah_kg' => $riceYieldKg,
                'affects_warehouse_stock' => true,
                'pihak_terkait' => $deposit->farmer->name,
                'keterangan' => "Hasil giling setoran {$deposit->deposit_code} ({$actualGabahKg} Kg gabah)",
                'status' => 'Selesai Digiling',
            ]);

            $gudang = $this->stateService->recalculateWarehouseStock($gudang);

            return response()->json([
                'status' => 'success',
                'message' => "Setoran {$deposit->deposit_code} berhasil diverifikasi & digiling: +{$riceYieldKg} Kg masuk ke {$gudang->nama_gudang}.",
                'data' => $deposit->fresh(['farmer', 'warehouse', 'jenisBeras']),
                'transaction' => $transaksi->load(['gudang', 'jenisBeras', 'farmer']),
                'warehouse' => $gudang,
                'farmer_metrics' => $this->stateService->getFarmerMetrics($deposit->farmer),
            ]);
        });
    }
}
