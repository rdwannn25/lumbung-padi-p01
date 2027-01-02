<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisBeras;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class JenisBerasController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = Validator::make([
            'search' => $request->query('search', $request->query('q')),
            'mutu' => $request->query('mutu', $request->query('kualitas')),
        ], [
            'search' => ['nullable', 'string', 'max:100'],
            'mutu' => ['nullable', 'string', Rule::in(JenisBeras::MUTU)],
        ], [
            'mutu.in' => 'Kategori mutu tidak tersedia.',
            'search.max' => 'Pencarian maksimal 100 karakter.',
        ]);
        if ($filters->fails()) {
            return $this->failure('Filter tidak valid.', $filters->errors()->toArray());
        }

        $params = $filters->validated();
        $query = JenisBeras::query();
        if (filled($params['search'])) {
            $pattern = '%'.$params['search'].'%';
            $query->where(function ($names) use ($pattern) {
                $names->where('kode_jenis', 'like', $pattern)
                    ->orWhere('nama_jenis', 'like', $pattern);
            });
        }
        if (filled($params['mutu'])) {
            $query->where('kualitas', $params['mutu']);
        }

        return $this->success('Daftar varietas beras.', $query->orderBy('kode_jenis')->get());
    }

    public function show(string $id): JsonResponse
    {
        $item = $this->findVariety($id);

        return $item ? $this->success('Detail varietas beras.', $item) : $this->missing();
    }

    public function store(Request $request): JsonResponse
    {
        return $this->saveVariety($request, new JenisBeras);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = $this->findVariety($id);

        return $item ? $this->saveVariety($request, $item) : $this->missing();
    }

    private function saveVariety(Request $request, JenisBeras $item): JsonResponse
    {
        $create = ! $item->exists;
        $unique = Rule::unique('jenis_beras', 'kode_jenis');
        if (! $create) {
            $unique->ignore($item);
        }
        $duplicate = 'Kode varietas sudah digunakan.';
        $validator = Validator::make($request->all(), [
            'kode_jenis' => ['bail', 'required', 'string', 'max:20', $unique],
            'nama_jenis' => ['required', 'string', 'max:100'],
            'kualitas' => ['required', 'string', Rule::in(JenisBeras::MUTU)],
            'default_yield_rate' => ['bail', 'required', 'numeric', 'between:0.1,1', 'decimal:0,4'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'kode_jenis.unique' => $duplicate,
            'kualitas.in' => 'Pilih mutu yang tersedia.',
            'default_yield_rate.numeric' => 'Rendemen harus berupa angka.',
            'default_yield_rate.between' => 'Rendemen harus antara 10% dan 100%.',
            'default_yield_rate.decimal' => 'Rendemen dalam persen maksimal dua angka desimal.',
        ], [
            'kode_jenis' => 'Kode varietas', 'nama_jenis' => 'Nama varietas',
            'kualitas' => 'Mutu', 'default_yield_rate' => 'Rendemen', 'keterangan' => 'Keterangan',
        ]);
        if ($validator->fails()) {
            return $this->failure('Periksa data varietas.', $validator->errors()->toArray());
        }

        try {
            $item->fill($validator->validated())->save();
        } catch (UniqueConstraintViolationException) {
            return $this->failure($duplicate, ['kode_jenis' => [$duplicate]]);
        }

        return $this->success($create ? 'Varietas ditambahkan.' : 'Varietas diperbarui.', $item->refresh(), $create ? 201 : 200);
    }

    public function destroy(string $id): JsonResponse
    {
        return DB::transaction(function () use ($id) {
            $item = $this->findVariety($id, true);
            if (! $item) {
                return $this->missing();
            }

            if ($item->transaksis()->withoutGlobalScope('lumbung')->exists() || $item->grainDeposits()->withoutGlobalScope('lumbung')->exists()
                || $item->withdrawals()->withoutGlobalScope('lumbung')->exists()
                || (Schema::hasTable('pengajuan_simpanans')
                    && DB::table('pengajuan_simpanans')->where('jenis_beras_id', $item->id)->exists())) {
                $message = 'Varietas masih dipakai dalam transaksi atau pengajuan dan tidak dapat dihapus.';

                return $this->failure($message, ['jenis_beras_id' => [$message]]);
            }
            $item->delete();

            return $this->success('Varietas dihapus.', null);
        });
    }

    private function findVariety(string $id, bool $lock = false): ?JenisBeras
    {
        if (! ctype_digit($id) || strlen($id) > 19) {
            return null;
        }

        return JenisBeras::query()->when($lock, fn ($query) => $query->lockForUpdate())->find($id);
    }

    private function missing(): JsonResponse
    {
        return $this->failure('Varietas tidak ditemukan.', ['id' => ['ID varietas tidak ditemukan.']], 404);
    }

    private function failure(string $message, array $errors, int $status = 422): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message, 'errors' => $errors], $status);
    }

    private function success(string $message, mixed $data, int $status = 200): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data], $status);
    }
}
