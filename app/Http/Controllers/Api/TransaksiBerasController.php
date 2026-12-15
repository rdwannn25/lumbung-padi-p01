<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gudang;
use App\Models\TransaksiBeras;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiBerasController extends Controller
{
    public function index()
    {
        $data = TransaksiBeras::with(['gudang', 'jenisBeras', 'user'])
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->get();

        return response()->json(['status' => 'success', 'data' => $data]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'gudang_id' => 'required|exists:gudangs,id',
            'jenis_beras_id' => 'required|exists:jenis_beras,id',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah_kg' => 'required|numeric|min:0.1',
            'pihak_terkait' => 'required|string|max:120',
            'keterangan' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $gudang = Gudang::lockForUpdate()->findOrFail($validated['gudang_id']);
            $jumlah = (float) $validated['jumlah_kg'];

            if ($validated['jenis_transaksi'] === 'keluar' && $jumlah > $gudang->stok_saat_ini) {
                return response()->json([
                    'status' => 'rejected',
                    'message' => "Transaksi DITOLAK: Jumlah penyaluran ({$jumlah} kg) melebihi sisa stok di {$gudang->nama_gudang} ({$gudang->stok_saat_ini} kg). Data stok tetap tidak berubah.",
                    'stok_saat_ini' => $gudang->stok_saat_ini,
                ], 422);
            }

            $stokBaru = $validated['jenis_transaksi'] === 'masuk'
                ? $gudang->stok_saat_ini + $jumlah
                : $gudang->stok_saat_ini - $jumlah;

            $gudang->update(['stok_saat_ini' => $stokBaru]);

            $kode = 'TRX-' . date('Ymd') . '-' . str_pad(TransaksiBeras::count() + 1, 4, '0', STR_PAD_LEFT);

            $transaksi = TransaksiBeras::create([
                'kode_transaksi' => $kode,
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'gudang_id' => $gudang->id,
                'jenis_beras_id' => $validated['jenis_beras_id'],
                'user_id' => Auth::id(),
                'jenis_transaksi' => $validated['jenis_transaksi'],
                'jumlah_kg' => $jumlah,
                'pihak_terkait' => $validated['pihak_terkait'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $peringatan = $stokBaru < $gudang->batas_minimum;

            return response()->json([
                'status' => 'success',
                'message' => $peringatan
                    ? "Transaksi berhasil disimpan. PERINGATAN: Sisa stok {$gudang->nama_gudang} kini {$stokBaru} kg (di bawah batas minimum {$gudang->batas_minimum} kg)!"
                    : "Transaksi berhasil disimpan. Sisa stok {$gudang->nama_gudang} kini {$stokBaru} kg.",
                'peringatan_minimum' => $peringatan,
                'data' => $transaksi->load(['gudang', 'jenisBeras']),
            ], 201);
        });
    }
}
