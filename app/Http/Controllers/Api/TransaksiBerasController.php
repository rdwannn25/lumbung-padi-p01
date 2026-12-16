<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DusunDistribution;
use App\Models\Gudang;
use App\Models\TransaksiBeras;
use App\Models\User;
use App\Services\LumbungStateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiBerasController extends Controller
{
    public function __construct(private readonly LumbungStateService $stateService) {}

    public function index(): JsonResponse
    {
        $data = TransaksiBeras::with(['gudang', 'jenisBeras', 'user', 'farmer:id,name,kelompok_tani,dusun', 'dusun', 'grainDeposit'])
            ->where('affects_warehouse_stock', true)
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $data,
            'farmers' => $this->stateService->getFarmersWithBalances()->values(),
            'dusuns' => DusunDistribution::query()->orderBy('id')->get(),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $transaksi = TransaksiBeras::with(['gudang', 'jenisBeras', 'user:id,name', 'farmer:id,name,kelompok_tani,dusun', 'dusun', 'grainDeposit'])
            ->findOrFail($id);

        return response()->json(['status' => 'success', 'data' => $transaksi]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'gudang_id' => ['required', 'exists:gudangs,id'],
            'jenis_beras_id' => ['required', 'exists:jenis_beras,id'],
            'transaction_type' => ['nullable', 'in:IN_MILLING,OUT_FARMER_WITHDRAWAL,OUT_CITIZEN_DISTRIBUTION'],
            'jenis_transaksi' => ['nullable', 'in:masuk,keluar'],
            'farmer_id' => ['nullable', 'exists:users,id'],
            'dusun_id' => ['nullable', 'exists:dusun_distributions,id'],
            'jumlah_kg' => ['required', 'numeric', 'min:0.1'],
            'pihak_terkait' => ['nullable', 'string', 'max:120'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $transactionType = $validated['transaction_type']
            ?? (($validated['jenis_transaksi'] ?? 'masuk') === 'keluar'
                ? TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION
                : TransaksiBeras::TYPE_IN_MILLING);

        $jenisTransaksi = $transactionType === TransaksiBeras::TYPE_IN_MILLING ? 'masuk' : 'keluar';

        if ($transactionType === TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL && empty($validated['farmer_id'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pilih petani mitra untuk transaksi penarikan hak beras.',
            ], 422);
        }

        if ($transactionType === TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION && empty($validated['dusun_id']) && empty($validated['pihak_terkait'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pilih dusun tujuan untuk penyaluran beras warga.',
            ], 422);
        }

        if ($transactionType === TransaksiBeras::TYPE_IN_MILLING && empty($validated['pihak_terkait'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Asal pemasok / pihak terkait wajib diisi.',
            ], 422);
        }

        return DB::transaction(function () use ($validated, $transactionType, $jenisTransaksi): JsonResponse {
            $gudang = Gudang::lockForUpdate()->findOrFail($validated['gudang_id']);
            $gudang = $this->stateService->recalculateWarehouseStock($gudang);
            $jumlah = round((float) $validated['jumlah_kg'], 2);

            $farmer = null;
            $dusun = null;
            $pihakTerkait = $validated['pihak_terkait'] ?? '';

            if ($transactionType === TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL) {
                $farmer = User::lockForUpdate()->findOrFail($validated['farmer_id']);
                if ($farmer->role !== 'petani') {
                    return response()->json([
                        'status' => 'rejected',
                        'message' => 'Pengguna yang dipilih bukan akun Petani Mitra.',
                    ], 422);
                }

                $farmerMetrics = $this->stateService->getFarmerMetrics($farmer);
                if ($jumlah > $farmerMetrics['rice_balance_kg']) {
                    return response()->json([
                        'status' => 'rejected',
                        'message' => "Transaksi DITOLAK: Jumlah penarikan ({$jumlah} kg) melebihi saldo hak beras {$farmer->name} ({$farmerMetrics['rice_balance_kg']} kg).",
                    ], 422);
                }

                $pihakTerkait = $pihakTerkait !== '' ? $pihakTerkait : $farmer->name;
            }

            if ($transactionType === TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION && ! empty($validated['dusun_id'])) {
                $dusun = DusunDistribution::findOrFail($validated['dusun_id']);
                $pihakTerkait = $pihakTerkait !== '' ? $pihakTerkait : $dusun->dusun_name;
            }

            if ($jenisTransaksi === 'keluar' && $jumlah > (float) $gudang->stok_saat_ini) {
                return response()->json([
                    'status' => 'rejected',
                    'message' => "Transaksi DITOLAK: Jumlah penyaluran ({$jumlah} kg) melebihi sisa stok di {$gudang->nama_gudang} ({$gudang->stok_saat_ini} kg). Data stok tetap tidak berubah.",
                    'stok_saat_ini' => $gudang->stok_saat_ini,
                ], 422);
            }

            $seq = TransaksiBeras::count() + 1;
            $kode = 'TRX-'.date('Ymd', strtotime($validated['tanggal_transaksi'])).'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            while (TransaksiBeras::where('kode_transaksi', $kode)->exists()) {
                $seq++;
                $kode = 'TRX-'.date('Ymd', strtotime($validated['tanggal_transaksi'])).'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            }

            $transaksi = TransaksiBeras::create([
                'kode_transaksi' => $kode,
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'gudang_id' => $gudang->id,
                'jenis_beras_id' => $validated['jenis_beras_id'],
                'user_id' => Auth::id(),
                'farmer_id' => $farmer?->id,
                'dusun_id' => $dusun?->id,
                'jenis_transaksi' => $jenisTransaksi,
                'transaction_type' => $transactionType,
                'jumlah_kg' => $jumlah,
                'affects_warehouse_stock' => true,
                'pihak_terkait' => $pihakTerkait,
                'keterangan' => $validated['keterangan'] ?? null,
                'status' => 'Selesai',
            ]);

            $gudang = $this->stateService->recalculateWarehouseStock($gudang);
            $peringatan = (float) $gudang->stok_saat_ini < (float) $gudang->batas_minimum;

            return response()->json([
                'status' => 'success',
                'message' => $peringatan
                    ? "Transaksi berhasil disimpan. PERINGATAN: Sisa stok {$gudang->nama_gudang} kini {$gudang->stok_saat_ini} kg (di bawah batas minimum {$gudang->batas_minimum} kg)!"
                    : "Transaksi berhasil disimpan. Sisa stok {$gudang->nama_gudang} kini {$gudang->stok_saat_ini} kg.",
                'peringatan_minimum' => $peringatan,
                'data' => $transaksi->load(['gudang', 'jenisBeras', 'farmer', 'dusun']),
            ], 201);
        });
    }
}
