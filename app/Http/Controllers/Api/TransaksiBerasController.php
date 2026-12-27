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
use Illuminate\Support\Facades\Validator;

class TransaksiBerasController extends Controller
{
    /** @var list<string> */
    private const WRITE_ROLES = ['pengurus_lumbung', 'petugas'];

    /** @var list<string> */
    private const RELATIONS = [
        'gudang:id,kode_gudang,nama_gudang,lokasi,batas_minimum,stok_awal,stok_saat_ini',
        'jenisBeras:id,kode_jenis,nama_jenis,kualitas,default_yield_rate',
        'user:id,name,role',
        'farmer:id,name,kelompok_tani,dusun',
        'dusun:id,dusun_name,coordinator_name,kk_count,report_status',
        'grainDeposit:id,deposit_code,deposit_date,status',
    ];

    public function __construct(private readonly LumbungStateService $stateService) {}

    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'tanggal' => ['nullable', 'date'],
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date'],
            'jenis' => ['nullable', 'in:masuk,keluar'],
            'jenis_transaksi' => ['nullable', 'in:masuk,keluar'],
            'gudang_id' => ['nullable', 'integer', 'exists:gudangs,id'],
            'jenis_beras_id' => ['nullable', 'integer', 'exists:jenis_beras,id'],
            'search' => ['nullable', 'string', 'max:120'],
            'q' => ['nullable', 'string', 'max:120'],
            'include_historical' => ['nullable', 'boolean'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Parameter filter tidak valid.',
                422,
                $validator->errors()->toArray()
            );
        }

        $filters = $validator->validated();
        $user = Auth::user();
        $isPetani = $user !== null && $user->role === 'petani';
        $jenisFilter = $filters['jenis'] ?? $filters['jenis_transaksi'] ?? null;
        $search = trim((string) ($filters['search'] ?? $filters['q'] ?? ''));
        $includeHistorical = filter_var($filters['include_historical'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $query = TransaksiBeras::query()
            ->with(self::RELATIONS)
            ->when($isPetani, function ($q) use ($user): void {
                $q->where(function ($ownerQuery) use ($user): void {
                    $ownerQuery->where('farmer_id', $user->id)
                        ->orWhere(function ($fallbackQuery) use ($user): void {
                            $fallbackQuery->whereNull('farmer_id')
                                ->where('user_id', $user->id);
                        });
                });
            })
            ->when(! $isPetani && ! $includeHistorical, function ($q): void {
                $q->where('affects_warehouse_stock', true);
            })
            ->when(! empty($filters['tanggal']), function ($q) use ($filters): void {
                $q->whereDate('tanggal_transaksi', $filters['tanggal']);
            })
            ->when(! empty($filters['tanggal_awal']), function ($q) use ($filters): void {
                $q->whereDate('tanggal_transaksi', '>=', $filters['tanggal_awal']);
            })
            ->when(! empty($filters['tanggal_akhir']), function ($q) use ($filters): void {
                $q->whereDate('tanggal_transaksi', '<=', $filters['tanggal_akhir']);
            })
            ->when($jenisFilter !== null, function ($q) use ($jenisFilter): void {
                $q->where('jenis_transaksi', $jenisFilter);
            })
            ->when(! empty($filters['gudang_id']), function ($q) use ($filters): void {
                $q->where('gudang_id', (int) $filters['gudang_id']);
            })
            ->when(! empty($filters['jenis_beras_id']), function ($q) use ($filters): void {
                $q->where('jenis_beras_id', (int) $filters['jenis_beras_id']);
            })
            ->when($search !== '', function ($q) use ($search): void {
                $like = "%{$search}%";
                $q->where(function ($searchQuery) use ($like): void {
                    $searchQuery->where('kode_transaksi', 'like', $like)
                        ->orWhere('pihak_terkait', 'like', $like)
                        ->orWhere('keterangan', 'like', $like);
                });
            })
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id');

        $data = $query->get();

        $totalMasuk = round((float) $data->where('jenis_transaksi', 'masuk')->sum('jumlah_kg'), 2);
        $totalKeluar = round((float) $data->where('jenis_transaksi', 'keluar')->sum('jumlah_kg'), 2);

        return $this->successResponse(
            'Daftar transaksi beras berhasil diambil.',
            $data,
            200,
            [
                // Hindari membocorkan daftar & saldo petani lain kepada akun petani.
                'farmers' => $isPetani ? [] : $this->stateService->getFarmersWithBalances()->values(),
                'dusuns' => DusunDistribution::query()->orderBy('id')->get(),
                'summary' => [
                    'total_transaksi' => $data->count(),
                    'total_masuk_kg' => $totalMasuk,
                    'total_keluar_kg' => $totalKeluar,
                ],
            ]
        );
    }

    public function show(string $id): JsonResponse
    {
        if (! ctype_digit($id)) {
            return $this->errorResponse('Transaksi beras tidak ditemukan.', 404);
        }

        $transaksi = TransaksiBeras::query()
            ->with(self::RELATIONS)
            ->find((int) $id);

        if (! $transaksi) {
            return $this->errorResponse('Transaksi beras tidak ditemukan.', 404);
        }

        $user = Auth::user();
        if ($user !== null && $user->role === 'petani' && ! $this->isOwnedByFarmer($transaksi, $user)) {
            return $this->errorResponse(
                'Akses ditolak: Anda hanya dapat melihat riwayat transaksi milik sendiri.',
                403
            );
        }

        return $this->successResponse('Detail transaksi beras berhasil diambil.', $transaksi);
    }

    public function store(Request $request): JsonResponse
    {
        if ($denied = $this->ensureCanWrite()) {
            return $denied;
        }

        $validator = Validator::make($request->all(), [
            'tanggal_transaksi' => ['required', 'date'],
            'gudang_id' => ['required', 'integer', 'exists:gudangs,id'],
            'jenis_beras_id' => ['required', 'integer', 'exists:jenis_beras,id'],
            'transaction_type' => ['nullable', 'in:IN_MILLING,OUT_FARMER_WITHDRAWAL,OUT_CITIZEN_DISTRIBUTION'],
            'jenis_transaksi' => ['nullable', 'in:masuk,keluar'],
            'jenis' => ['nullable', 'in:masuk,keluar'],
            'farmer_id' => ['nullable', 'integer', 'exists:users,id'],
            'dusun_id' => ['nullable', 'integer', 'exists:dusun_distributions,id'],
            'jumlah_kg' => ['required', 'numeric', 'gt:0'],
            'pihak_terkait' => ['nullable', 'string', 'max:120'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Validasi data transaksi gagal.',
                422,
                $validator->errors()->toArray()
            );
        }

        $validated = $validator->validated();
        $resolved = $this->resolveTransactionType($validated);
        if ($resolved instanceof JsonResponse) {
            return $resolved;
        }

        [$transactionType, $jenisTransaksi] = $resolved;

        if ($transactionType === TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL && empty($validated['farmer_id'])) {
            return $this->errorResponse(
                'Pilih petani mitra untuk transaksi penarikan hak beras.',
                422,
                ['farmer_id' => ['Petani mitra wajib dipilih untuk penarikan hak beras.']]
            );
        }

        return DB::transaction(function () use ($validated, $transactionType, $jenisTransaksi): JsonResponse {
            $gudang = Gudang::query()->lockForUpdate()->find((int) $validated['gudang_id']);
            if (! $gudang) {
                return $this->errorResponse('Gudang tidak ditemukan.', 404);
            }

            $currentStock = $this->calculateWarehouseStockFromLedger($gudang);
            $jumlah = round((float) $validated['jumlah_kg'], 2);

            $farmer = null;
            $dusun = null;
            $pihakTerkait = trim((string) ($validated['pihak_terkait'] ?? ''));

            if (! empty($validated['farmer_id']) && $transactionType !== TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION) {
                $farmer = User::query()->lockForUpdate()->find((int) $validated['farmer_id']);
                if (! $farmer || $farmer->role !== 'petani') {
                    return $this->errorResponse(
                        'Pengguna yang dipilih bukan akun Petani Mitra.',
                        422,
                        ['farmer_id' => ['Pengguna yang dipilih harus berperan sebagai petani.']],
                        'rejected'
                    );
                }

                if ($transactionType === TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL) {
                    $farmerMetrics = $this->stateService->getFarmerMetrics($farmer);
                    if ($jumlah > (float) $farmerMetrics['rice_balance_kg']) {
                        return $this->errorResponse(
                            "Transaksi DITOLAK: Jumlah penarikan ({$jumlah} kg) melebihi saldo hak beras {$farmer->name} ({$farmerMetrics['rice_balance_kg']} kg).",
                            422,
                            ['jumlah_kg' => ["Melebihi saldo hak beras {$farmer->name} ({$farmerMetrics['rice_balance_kg']} kg)."]],
                            'rejected'
                        );
                    }
                }

                if ($pihakTerkait === '') {
                    $pihakTerkait = $farmer->name;
                }
            }

            if ($transactionType === TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION && ! empty($validated['dusun_id'])) {
                $dusun = DusunDistribution::query()->find((int) $validated['dusun_id']);
                if ($pihakTerkait === '' && $dusun !== null) {
                    $pihakTerkait = $dusun->dusun_name;
                }
            }

            if ($pihakTerkait === '') {
                $pihakTerkait = $jenisTransaksi === 'masuk' ? 'Penerimaan Lumbung' : 'Penyaluran Warga';
            }

            if ($jenisTransaksi === 'keluar' && $jumlah > $currentStock) {
                return $this->errorResponse(
                    "Transaksi DITOLAK: Jumlah keluar ({$jumlah} kg) melebihi sisa stok di {$gudang->nama_gudang} ({$currentStock} kg). Data stok tetap tidak berubah.",
                    422,
                    ['jumlah_kg' => ["Jumlah keluar melebihi sisa stok gudang ({$currentStock} kg)."]],
                    'rejected',
                    ['stok_saat_ini' => $currentStock]
                );
            }

            $kode = $this->generateTransactionCode($validated['tanggal_transaksi']);

            $transaksi = TransaksiBeras::create([
                'kode_transaksi' => $kode,
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'gudang_id' => $gudang->id,
                'jenis_beras_id' => (int) $validated['jenis_beras_id'],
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

            return $this->successResponse(
                $peringatan
                    ? "Transaksi berhasil disimpan. PERINGATAN: Sisa stok {$gudang->nama_gudang} kini {$gudang->stok_saat_ini} kg (di bawah batas minimum {$gudang->batas_minimum} kg)!"
                    : "Transaksi berhasil disimpan. Sisa stok {$gudang->nama_gudang} kini {$gudang->stok_saat_ini} kg.",
                $transaksi->load(self::RELATIONS),
                201,
                ['peringatan_minimum' => $peringatan]
            );
        });
    }

    public function update(Request $request, string $id): JsonResponse
    {
        if ($denied = $this->ensureCanWrite()) {
            return $denied;
        }

        if (! ctype_digit($id)) {
            return $this->errorResponse('Transaksi beras tidak ditemukan.', 404);
        }

        $validator = Validator::make($request->all(), [
            'tanggal_transaksi' => ['sometimes', 'required', 'date'],
            'gudang_id' => ['sometimes', 'required', 'integer', 'exists:gudangs,id'],
            'jenis_beras_id' => ['sometimes', 'required', 'integer', 'exists:jenis_beras,id'],
            'transaction_type' => ['nullable', 'in:IN_MILLING,OUT_FARMER_WITHDRAWAL,OUT_CITIZEN_DISTRIBUTION'],
            'jenis_transaksi' => ['nullable', 'in:masuk,keluar'],
            'jenis' => ['nullable', 'in:masuk,keluar'],
            'farmer_id' => ['nullable', 'integer', 'exists:users,id'],
            'dusun_id' => ['nullable', 'integer', 'exists:dusun_distributions,id'],
            'jumlah_kg' => ['sometimes', 'required', 'numeric', 'gt:0'],
            'pihak_terkait' => ['nullable', 'string', 'max:120'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'required', 'string', 'max:30'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Validasi perubahan transaksi gagal.',
                422,
                $validator->errors()->toArray()
            );
        }

        $validated = $validator->validated();

        return DB::transaction(function () use ($id, $validated): JsonResponse {
            $transaksi = TransaksiBeras::query()->lockForUpdate()->find((int) $id);
            if (! $transaksi) {
                return $this->errorResponse('Transaksi beras tidak ditemukan.', 404);
            }

            $oldGudangId = (int) $transaksi->gudang_id;
            $newGudangId = (int) ($validated['gudang_id'] ?? $oldGudangId);

            // Kunci gudang berurutan berdasarkan ID untuk mencegah deadlock saat pindah gudang.
            $warehouseIds = collect([$oldGudangId, $newGudangId])->unique()->sort()->values();
            $lockedWarehouses = Gudang::query()
                ->whereIn('id', $warehouseIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldGudang = $lockedWarehouses->get($oldGudangId);
            $newGudang = $lockedWarehouses->get($newGudangId);
            if (! $oldGudang || ! $newGudang) {
                return $this->errorResponse('Gudang tidak ditemukan.', 404);
            }

            $hasExplicitType = array_key_exists('transaction_type', $validated)
                || array_key_exists('jenis_transaksi', $validated)
                || array_key_exists('jenis', $validated);

            if ($hasExplicitType) {
                $resolved = $this->resolveTransactionType($validated, $transaksi->farmer_id);
                if ($resolved instanceof JsonResponse) {
                    return $resolved;
                }
                [$newTransactionType, $newJenisTransaksi] = $resolved;
            } else {
                $newTransactionType = $transaksi->transaction_type;
                $newJenisTransaksi = $transaksi->jenis_transaksi;
            }

            if ($transaksi->grain_deposit_id !== null && $newTransactionType !== TransaksiBeras::TYPE_IN_MILLING) {
                return $this->errorResponse(
                    'Transaksi hasil giling setoran gabah tidak dapat diubah menjadi transaksi keluar.',
                    422,
                    ['jenis_transaksi' => ['Tipe transaksi hasil giling harus tetap masuk.']],
                    'rejected'
                );
            }

            $newFarmerId = array_key_exists('farmer_id', $validated)
                ? $validated['farmer_id']
                : ($newTransactionType === TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION ? null : $transaksi->farmer_id);

            $newDusunId = array_key_exists('dusun_id', $validated)
                ? $validated['dusun_id']
                : ($newTransactionType === TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION ? $transaksi->dusun_id : null);

            if ($newTransactionType !== TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION) {
                $newDusunId = null;
            }

            if ($newTransactionType === TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION) {
                $newFarmerId = null;
            }

            if ($newTransactionType === TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL && empty($newFarmerId)) {
                return $this->errorResponse(
                    'Pilih petani mitra untuk transaksi penarikan hak beras.',
                    422,
                    ['farmer_id' => ['Petani mitra wajib dipilih untuk penarikan hak beras.']]
                );
            }

            $oldJumlah = round((float) $transaksi->jumlah_kg, 2);
            $newJumlah = round((float) ($validated['jumlah_kg'] ?? $oldJumlah), 2);
            $affectsStock = (bool) $transaksi->affects_warehouse_stock;

            $farmer = null;
            if (! empty($newFarmerId)) {
                $farmer = User::query()->lockForUpdate()->find((int) $newFarmerId);
                if (! $farmer || $farmer->role !== 'petani') {
                    return $this->errorResponse(
                        'Pengguna yang dipilih bukan akun Petani Mitra.',
                        422,
                        ['farmer_id' => ['Pengguna yang dipilih harus berperan sebagai petani.']],
                        'rejected'
                    );
                }

                if ($newTransactionType === TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL) {
                    $farmerMetrics = $this->stateService->getFarmerMetrics($farmer);
                    $availableFarmerBalance = (float) $farmerMetrics['rice_balance_kg'];

                    // Rollback efek penarikan lama milik petani yang sama sebelum validasi nominal baru.
                    if ($transaksi->transaction_type === TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL && (int) $transaksi->farmer_id === (int) $farmer->id) {
                        $availableFarmerBalance = round($availableFarmerBalance + $oldJumlah, 2);
                    }

                    if ($newJumlah > $availableFarmerBalance) {
                        return $this->errorResponse(
                            "Koreksi DITOLAK: Jumlah penarikan ({$newJumlah} kg) melebihi saldo hak beras tersedia {$farmer->name} ({$availableFarmerBalance} kg).",
                            422,
                            ['jumlah_kg' => ["Melebihi saldo hak beras tersedia {$farmer->name} ({$availableFarmerBalance} kg)."]],
                            'rejected'
                        );
                    }
                }
            }

            $dusun = null;
            if (! empty($newDusunId)) {
                $dusun = DusunDistribution::query()->find((int) $newDusunId);
            }

            if ($affectsStock) {
                $oldDelta = $transaksi->jenis_transaksi === 'masuk' ? $oldJumlah : -$oldJumlah;
                $newDelta = $newJenisTransaksi === 'masuk' ? $newJumlah : -$newJumlah;
                $oldBaseStock = $this->calculateWarehouseStockFromLedger($oldGudang);

                if ($oldGudang->id === $newGudang->id) {
                    $projectedNewStock = round($oldBaseStock - $oldDelta + $newDelta, 2);
                    if ($projectedNewStock < 0) {
                        return $this->errorResponse(
                            "Koreksi DITOLAK: Setelah menghitung ulang transaksi lama, sisa stok {$newGudang->nama_gudang} menjadi negatif ({$projectedNewStock} kg).",
                            422,
                            ['jumlah_kg' => ["Perubahan menyebabkan stok {$newGudang->nama_gudang} negatif ({$projectedNewStock} kg)."]],
                            'rejected',
                            ['stok_saat_ini' => $oldBaseStock]
                        );
                    }
                } else {
                    $projectedOldStock = round($oldBaseStock - $oldDelta, 2);
                    if ($projectedOldStock < 0) {
                        return $this->errorResponse(
                            "Koreksi DITOLAK: Memindahkan transaksi dari {$oldGudang->nama_gudang} akan membuat sisa stok menjadi negatif ({$projectedOldStock} kg).",
                            422,
                            ['gudang_id' => ["Stok {$oldGudang->nama_gudang} tidak cukup untuk rollback transaksi lama ({$projectedOldStock} kg)."]],
                            'rejected',
                            ['stok_saat_ini' => $oldBaseStock]
                        );
                    }

                    $newBaseStock = $this->calculateWarehouseStockFromLedger($newGudang);
                    $projectedNewStock = round($newBaseStock + $newDelta, 2);
                    if ($projectedNewStock < 0) {
                        return $this->errorResponse(
                            "Koreksi DITOLAK: Sisa stok di {$newGudang->nama_gudang} tidak mencukupi ({$newBaseStock} kg).",
                            422,
                            ['jumlah_kg' => ["Stok {$newGudang->nama_gudang} tidak mencukupi ({$newBaseStock} kg)."]],
                            'rejected',
                            ['stok_saat_ini' => $newBaseStock]
                        );
                    }
                }
            }

            $pihakTerkait = array_key_exists('pihak_terkait', $validated)
                ? trim((string) $validated['pihak_terkait'])
                : $transaksi->pihak_terkait;

            if ($pihakTerkait === '') {
                $pihakTerkait = $farmer?->name
                    ?? $dusun?->dusun_name
                    ?? ($newJenisTransaksi === 'masuk' ? 'Penerimaan Lumbung' : 'Penyaluran Warga');
            }

            $transaksi->update([
                'tanggal_transaksi' => $validated['tanggal_transaksi'] ?? $transaksi->tanggal_transaksi?->format('Y-m-d'),
                'gudang_id' => $newGudang->id,
                'jenis_beras_id' => (int) ($validated['jenis_beras_id'] ?? $transaksi->jenis_beras_id),
                'farmer_id' => $farmer?->id,
                'dusun_id' => $dusun?->id,
                'jenis_transaksi' => $newJenisTransaksi,
                'transaction_type' => $newTransactionType,
                'jumlah_kg' => $newJumlah,
                'pihak_terkait' => $pihakTerkait,
                'keterangan' => array_key_exists('keterangan', $validated) ? $validated['keterangan'] : $transaksi->keterangan,
                'status' => $validated['status'] ?? $transaksi->status,
            ]);

            if ($affectsStock) {
                $oldGudang = $this->stateService->recalculateWarehouseStock($oldGudang);
                if ($oldGudang->id !== $newGudang->id) {
                    $newGudang = $this->stateService->recalculateWarehouseStock($newGudang);
                } else {
                    $newGudang = $oldGudang;
                }
            }

            $peringatan = (float) $newGudang->stok_saat_ini < (float) $newGudang->batas_minimum;

            return $this->successResponse(
                $peringatan
                    ? "Transaksi berhasil diperbarui. PERINGATAN: Sisa stok {$newGudang->nama_gudang} kini {$newGudang->stok_saat_ini} kg (di bawah batas minimum {$newGudang->batas_minimum} kg)!"
                    : "Transaksi berhasil diperbarui. Sisa stok {$newGudang->nama_gudang} kini {$newGudang->stok_saat_ini} kg.",
                $transaksi->fresh(self::RELATIONS),
                200,
                ['peringatan_minimum' => $peringatan]
            );
        });
    }

    public function destroy(string $id): JsonResponse
    {
        if ($denied = $this->ensureCanWrite()) {
            return $denied;
        }

        if (! ctype_digit($id)) {
            return $this->errorResponse('Transaksi beras tidak ditemukan.', 404);
        }

        return DB::transaction(function () use ($id): JsonResponse {
            $transaksi = TransaksiBeras::query()->lockForUpdate()->find((int) $id);
            if (! $transaksi) {
                return $this->errorResponse('Transaksi beras tidak ditemukan.', 404);
            }

            $gudang = Gudang::query()->lockForUpdate()->findOrFail((int) $transaksi->gudang_id);
            $affectsStock = (bool) $transaksi->affects_warehouse_stock;

            if ($affectsStock) {
                $currentStock = $this->calculateWarehouseStockFromLedger($gudang);
                $oldDelta = $transaksi->jenis_transaksi === 'masuk'
                    ? round((float) $transaksi->jumlah_kg, 2)
                    : -round((float) $transaksi->jumlah_kg, 2);
                $projectedStock = round($currentStock - $oldDelta, 2);

                if ($projectedStock < 0) {
                    return $this->errorResponse(
                        "Transaksi DITOLAK untuk dihapus: Mengurangi pemasukan ({$transaksi->jumlah_kg} kg) akan membuat sisa stok {$gudang->nama_gudang} menjadi negatif ({$projectedStock} kg).",
                        422,
                        ['id' => ["Penghapusan menyebabkan stok {$gudang->nama_gudang} menjadi negatif ({$projectedStock} kg)."]],
                        'rejected',
                        ['stok_saat_ini' => $currentStock]
                    );
                }
            }

            $deletedMeta = [
                'deleted_id' => $transaksi->id,
                'kode_transaksi' => $transaksi->kode_transaksi,
                'gudang_id' => $gudang->id,
            ];

            $transaksi->delete();

            if ($affectsStock) {
                $gudang = $this->stateService->recalculateWarehouseStock($gudang);
            }

            $deletedMeta['stok_saat_ini'] = (float) $gudang->stok_saat_ini;

            return $this->successResponse(
                "Transaksi {$deletedMeta['kode_transaksi']} berhasil dihapus. Sisa stok {$gudang->nama_gudang} kini {$gudang->stok_saat_ini} kg.",
                $deletedMeta
            );
        });
    }

    private function ensureCanWrite(): ?JsonResponse
    {
        $user = Auth::user();
        if ($user === null || ! in_array($user->role, self::WRITE_ROLES, true)) {
            $role = $user?->role ?? 'guest';

            return $this->errorResponse(
                "Akses ditolak: Peran '{$role}' tidak diizinkan mengubah data transaksi beras.",
                403
            );
        }

        return null;
    }

    private function isOwnedByFarmer(TransaksiBeras $transaksi, User $user): bool
    {
        if ($transaksi->farmer_id !== null) {
            return (int) $transaksi->farmer_id === (int) $user->id;
        }

        return (int) $transaksi->user_id === (int) $user->id;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{0: string, 1: string}|JsonResponse
     */
    private function resolveTransactionType(array $validated, ?int $fallbackFarmerId = null): array|JsonResponse
    {
        $explicitTxType = $validated['transaction_type'] ?? null;
        $jenisInput = $validated['jenis_transaksi'] ?? $validated['jenis'] ?? null;

        if ($explicitTxType !== null) {
            $derivedJenis = $explicitTxType === TransaksiBeras::TYPE_IN_MILLING ? 'masuk' : 'keluar';
            if ($jenisInput !== null && $jenisInput !== $derivedJenis) {
                return $this->errorResponse(
                    'Kombinasi transaction_type dan jenis transaksi tidak sesuai.',
                    422,
                    ['jenis_transaksi' => ["Nilai harus '{$derivedJenis}' untuk {$explicitTxType}."]]
                );
            }

            return [$explicitTxType, $derivedJenis];
        }

        if ($jenisInput === 'keluar') {
            $hasFarmer = array_key_exists('farmer_id', $validated)
                ? ! empty($validated['farmer_id'])
                : ! empty($fallbackFarmerId);

            return [
                $hasFarmer ? TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL : TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION,
                'keluar',
            ];
        }

        return [TransaksiBeras::TYPE_IN_MILLING, 'masuk'];
    }

    private function calculateWarehouseStockFromLedger(Gudang $gudang): float
    {
        $totalIn = (float) TransaksiBeras::query()
            ->where('gudang_id', $gudang->id)
            ->where('affects_warehouse_stock', true)
            ->where('jenis_transaksi', 'masuk')
            ->sum('jumlah_kg');

        $totalOut = (float) TransaksiBeras::query()
            ->where('gudang_id', $gudang->id)
            ->where('affects_warehouse_stock', true)
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah_kg');

        return round((float) $gudang->stok_awal + $totalIn - $totalOut, 2);
    }

    private function generateTransactionCode(string $tanggal): string
    {
        $datePart = date('Ymd', strtotime($tanggal));
        $seq = TransaksiBeras::query()->count() + 1;
        $kode = 'TRX-'.$datePart.'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);

        while (TransaksiBeras::query()->where('kode_transaksi', $kode)->exists()) {
            $seq++;
            $kode = 'TRX-'.$datePart.'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        }

        return $kode;
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function successResponse(string $message, mixed $data = null, int $statusCode = 200, array $extra = []): JsonResponse
    {
        return response()->json([
            'success' => true,
            'status' => 'success',
            'message' => $message,
            'data' => $data,
            ...$extra,
        ], $statusCode);
    }

    /**
     * @param  array<string, list<string>>|null  $errors
     * @param  array<string, mixed>  $extra
     */
    private function errorResponse(
        string $message,
        int $statusCode,
        ?array $errors = null,
        string $status = 'error',
        array $extra = []
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'status' => $status,
            'message' => $message,
            'errors' => $errors,
            ...$extra,
        ], $statusCode);
    }
}
