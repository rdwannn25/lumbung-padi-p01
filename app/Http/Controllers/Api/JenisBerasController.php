<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisBeras;
use Illuminate\Http\Request;

class JenisBerasController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $data = JenisBeras::when($q, function ($query) use ($q) {
            $query->where('kode_jenis', 'like', "%{$q}%")
                ->orWhere('nama_jenis', 'like', "%{$q}%")
                ->orWhere('kualitas', 'like', "%{$q}%");
        })->orderBy('kode_jenis')->get();

        return response()->json(['status' => 'success', 'data' => $data]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_jenis' => 'required|string|max:20|unique:jenis_beras,kode_jenis',
            'nama_jenis' => 'required|string|max:100',
            'kualitas' => 'required|in:Medium,Premium,Cadangan Pemerintah',
            'default_yield_rate' => 'nullable|numeric|min:0.1|max:1',
            'keterangan' => 'nullable|string',
        ]);

        $validated['default_yield_rate'] = $validated['default_yield_rate'] ?? 0.64;

        $item = JenisBeras::create($validated);

        return response()->json(['status' => 'success', 'message' => 'Data jenis beras berhasil ditambahkan.', 'data' => $item], 201);
    }

    public function update(Request $request, $id)
    {
        $item = JenisBeras::findOrFail($id);
        $validated = $request->validate([
            'kode_jenis' => 'required|string|max:20|unique:jenis_beras,kode_jenis,'.$item->id,
            'nama_jenis' => 'required|string|max:100',
            'kualitas' => 'required|in:Medium,Premium,Cadangan Pemerintah',
            'default_yield_rate' => 'nullable|numeric|min:0.1|max:1',
            'keterangan' => 'nullable|string',
        ]);

        $validated['default_yield_rate'] = $validated['default_yield_rate'] ?? $item->default_yield_rate ?? 0.64;

        $item->update($validated);

        return response()->json(['status' => 'success', 'message' => 'Data jenis beras berhasil diperbarui.', 'data' => $item]);
    }

    public function destroy($id)
    {
        $item = JenisBeras::findOrFail($id);
        if ($item->transaksis()->exists() || $item->grainDeposits()->exists()) {
            return response()->json(['status' => 'error', 'message' => 'Jenis beras tidak dapat dihapus karena sedang digunakan pada transaksi atau setoran.'], 422);
        }
        $item->delete();

        return response()->json(['status' => 'success', 'message' => 'Data jenis beras berhasil dihapus.']);
    }
}
