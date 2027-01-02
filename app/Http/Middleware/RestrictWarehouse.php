<?php

namespace App\Http\Middleware;

use App\Models\Gudang;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class RestrictWarehouse
{
    public const MANAGERS = ['pengurus_lumbung', 'petugas'];

    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();
        if (! $user || ! in_array($user->role, self::MANAGERS, true)) {
            return $next($request);
        }

        if ($request->routeIs('logout')) {
            return $next($request);
        }
        if ($request->is('/') || $request->routeIs('home')) {
            return redirect()->route('dashboard');
        }
        if ($request->routeIs('demo.switch_role', 'admin.users.*') || $request->is('demo/switch-role', 'admin/pengguna', 'admin/pengguna/*', 'api/dusun/*/status')) {
            return $this->deny($request);
        }

        $id = (int) $user->gudang_id;
        $warehouse = $id > 0 ? Gudang::find($id) : null;
        if (! $warehouse) {
            return $this->deny($request, 'Akun ini belum ditugaskan ke lumbung yang valid. Hubungi Admin Desa.');
        }

        $request->attributes->set('lumbung', $warehouse);

        foreach (['gudang_id', 'warehouse_id', 'lumbung_id'] as $key) {
            $value = $request->input($key);
            if ($value !== null && $value !== '' && (! is_scalar($value) || (string) $value !== (string) $id)) {
                return $this->deny($request);
            }
        }
        if ($request->isMethod('POST') && $request->is('api/setoran-gabah', 'api/penarikan-beras') && ! $request->filled('farmer_id')) {
            return $this->deny($request, 'Pilih petani dari lumbung Anda.');
        }
        if ($request->filled('farmer_id')) {
            $farmer = $request->input('farmer_id');
            if (! is_scalar($farmer) || ! ctype_digit((string) $farmer) || ! User::where('role', 'petani')->whereKey($farmer)->exists()) {
                return $this->deny($request);
            }
        }

        return $next($request);
    }

    private function deny(Request $request, string $message = 'Akses di luar lumbung Anda ditolak.'): mixed
    {
        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['success' => false, 'message' => $message, 'errors' => null], 403);
        }

        return response()->view('lumbung.akses-ditolak', compact('message'), 403);
    }
}
