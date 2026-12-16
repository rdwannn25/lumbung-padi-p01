<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiRoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$requiredRoles): mixed
    {
        $token = $request->bearerToken();
        if (! $token) {
            return response()->json(['status' => 'error', 'message' => 'Token API tidak ditemukan.'], 401);
        }

        $user = User::where('api_token', $token)->first();
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Token API tidak valid.'], 401);
        }

        Auth::setUser($user);

        if ($requiredRoles !== [] && ! in_array($user->role, $requiredRoles, true)) {
            return response()->json([
                'status' => 'error',
                'message' => "Akses ditolak: Peran '{$user->role}' tidak diizinkan melakukan aksi ini.",
            ], 403);
        }

        return $next($request);
    }
}
