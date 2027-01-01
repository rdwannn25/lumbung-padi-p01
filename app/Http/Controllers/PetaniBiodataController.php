<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PetaniBiodataController extends Controller
{
    public function showProfil(Request $request): View
    {
        $user = $request->user();
        abort_unless($user !== null && $user->role === 'petani', 403);

        $petani = $user->load('gudang:id,kode_gudang,nama_gudang,lokasi,penanggung_jawab');

        return view('petani.profil', compact('petani'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->role === 'petani', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'kelompok_tani' => ['nullable', 'string', 'max:120'],
            'dusun' => ['nullable', 'string', 'max:120'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'luas_lahan' => ['nullable', 'numeric', 'gt:0', 'max:9999.99'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'luas_lahan.gt' => 'Luas lahan harus lebih dari 0 Ha.',
            'luas_lahan.numeric' => 'Luas lahan harus berupa angka.',
        ]);

        // Petani tidak boleh mengubah role, kode_petani, status_petani, maupun penempatan gudang_id sendiri.
        $user->update([
            'name' => trim($validated['name']),
            'no_hp' => $validated['no_hp'] !== null ? trim($validated['no_hp']) : null,
            'kelompok_tani' => $validated['kelompok_tani'] !== null ? trim($validated['kelompok_tani']) : null,
            'dusun' => $validated['dusun'] !== null ? trim($validated['dusun']) : null,
            'alamat' => $validated['alamat'] !== null ? trim($validated['alamat']) : null,
            'luas_lahan' => $validated['luas_lahan'] !== null ? round((float) $validated['luas_lahan'], 2) : null,
        ]);

        return redirect()
            ->route('petani.profil')
            ->with('success', 'Biodata petani berhasil diperbarui.');
    }

    public function adminIndex(Request $request): View
    {
        abort_unless($request->user()?->role === 'admin_desa', 403);

        $search = trim((string) $request->query('search', ''));
        $gudangFilter = (string) $request->query('gudang_id', '');
        $statusFilter = trim((string) $request->query('status', ''));

        $baseQuery = User::query()->where('role', 'petani');

        $summary = [
            'total' => (clone $baseQuery)->count(),
            'aktif' => (clone $baseQuery)->where(function ($query): void {
                $query->where('status_petani', 'Aktif')->orWhereNull('status_petani');
            })->count(),
            'ditempatkan' => (clone $baseQuery)->whereNotNull('gudang_id')->count(),
            'belum_ditempatkan' => (clone $baseQuery)->whereNull('gudang_id')->count(),
        ];

        $petani = User::query()
            ->with('gudang:id,kode_gudang,nama_gudang,lokasi,penanggung_jawab')
            ->where('role', 'petani')
            ->when($search !== '', function ($query) use ($search): void {
                $like = "%{$search}%";
                $query->where(function ($sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('kode_petani', 'like', $like)
                        ->orWhere('kelompok_tani', 'like', $like)
                        ->orWhere('dusun', 'like', $like)
                        ->orWhere('no_hp', 'like', $like);
                });
            })
            ->when($gudangFilter === 'belum', function ($query): void {
                $query->whereNull('gudang_id');
            })
            ->when($gudangFilter !== '' && $gudangFilter !== 'belum' && ctype_digit($gudangFilter), function ($query) use ($gudangFilter): void {
                $query->where('gudang_id', (int) $gudangFilter);
            })
            ->when(in_array($statusFilter, ['Aktif', 'Nonaktif'], true), function ($query) use ($statusFilter): void {
                $query->where('status_petani', $statusFilter);
            })
            ->orderBy('name')
            ->get();

        $gudangs = Gudang::query()
            ->withCount(['petanis'])
            ->orderBy('kode_gudang')
            ->get(['id', 'kode_gudang', 'nama_gudang', 'lokasi', 'penanggung_jawab']);

        return view('admin.petani', [
            'petani' => $petani,
            'gudangs' => $gudangs,
            'summary' => $summary,
            'filters' => [
                'search' => $search,
                'gudang_id' => $gudangFilter,
                'status' => $statusFilter,
            ],
        ]);
    }

    public function adminUpdate(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin_desa', 403);
        abort_unless($user->role === 'petani', 404);

        $validated = $request->validate([
            'kode_petani' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('users', 'kode_petani')->ignore($user->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'gudang_id' => ['nullable', 'integer', 'exists:gudangs,id'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'kelompok_tani' => ['nullable', 'string', 'max:120'],
            'dusun' => ['nullable', 'string', 'max:120'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'luas_lahan' => ['nullable', 'numeric', 'gt:0', 'max:9999.99'],
            'status_petani' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'name.required' => 'Nama lengkap petani wajib diisi.',
            'kode_petani.unique' => 'Kode petani sudah digunakan oleh petani lain.',
            'gudang_id.exists' => 'Lumbung/gudang yang dipilih tidak ditemukan.',
            'luas_lahan.gt' => 'Luas lahan harus lebih dari 0 Ha.',
            'status_petani.in' => 'Status petani harus Aktif atau Nonaktif.',
        ]);

        $user->update([
            'kode_petani' => $validated['kode_petani'] !== null ? trim($validated['kode_petani']) : null,
            'name' => trim($validated['name']),
            'gudang_id' => $validated['gudang_id'] !== null ? (int) $validated['gudang_id'] : null,
            'no_hp' => $validated['no_hp'] !== null ? trim($validated['no_hp']) : null,
            'kelompok_tani' => $validated['kelompok_tani'] !== null ? trim($validated['kelompok_tani']) : null,
            'dusun' => $validated['dusun'] !== null ? trim($validated['dusun']) : null,
            'alamat' => $validated['alamat'] !== null ? trim($validated['alamat']) : null,
            'luas_lahan' => $validated['luas_lahan'] !== null ? round((float) $validated['luas_lahan'], 2) : null,
            'status_petani' => $validated['status_petani'],
        ]);

        $user->load('gudang:id,nama_gudang');
        $placementNote = $user->gudang !== null
            ? "Ditempatkan di {$user->gudang->nama_gudang}."
            : 'Status penempatan: Belum ditempatkan.';

        return redirect()
            ->route('admin.petani.index')
            ->with('success', "Biodata & penempatan {$user->name} berhasil diperbarui. {$placementNote}");
    }
}
