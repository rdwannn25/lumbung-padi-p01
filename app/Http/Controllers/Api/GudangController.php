<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gudang;
use Illuminate\Http\Request;

class GudangController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $data = Gudang::when($q, function ($query) use ($q) {
            $query->where('kode_gudang', 'like', "%{$q}%")
                ->orWhere('nama_gudang', 'like', "%{$q}%")
                ->orWhere('lokasi', 'like', "%{$q}%")
                ->orWhere('penanggung_jawab', 'like', "%{$q}%");
        })->orderBy('kode_gudang')->get();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function show($id)
    {
        $gudang = Gudang::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $gudang
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_gudang' => 'required|string|max:20|unique:gudangs,kode_gudang',
            'nama_gudang' => 'required|string|max:100',
            'lokasi' => 'required|string|max:150',
            'penanggung_jawab' => 'required|string|max:100',
            'batas_minimum' => 'required|numeric|min:0',
            'stok_awal' => 'required|numeric|min:0',
        ]);

        $validated['stok_saat_ini'] = $validated['stok_awal'];

        $gudang = Gudang::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data gudang berhasil ditambahkan.',
            'data' => $gudang
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $gudang = Gudang::findOrFail($id);

        $validated = $request->validate([
            'kode_gudang' => 'required|string|max:20|unique:gudangs,kode_gudang,'.$gudang->id,
            'nama_gudang' => 'required|string|max:100',
            'lokasi' => 'required|string|max:150',
            'penanggung_jawab' => 'required|string|max:100',
            'batas_minimum' => 'required|numeric|min:0',
        ]);

        $gudang->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data gudang berhasil diperbarui.',
            'data' => $gudang
        ]);
    }

        public function destroy($id)
    {
        $gudang = Gudang::findOrFail($id);

        if ($gudang->transaksis()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gudang tidak dapat dihapus karena masih memiliki riwayat transaksi.'
            ], 422);
        }

        $gudang->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data gudang berhasil dihapus.'
        ]);
    }
}