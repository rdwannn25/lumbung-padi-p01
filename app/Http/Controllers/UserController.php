<?php

namespace App\Http\Controllers;

use App\Models\TransaksiBeras;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin_desa', 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['petani', 'pengurus_lumbung', 'admin_desa'])],
            'gudang_id' => ['required_if:role,pengurus_lumbung', 'nullable', 'integer', 'exists:gudangs,id'],
            'poktan' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'password' => Hash::make('password123'),
            'role' => $data['role'],
            'gudang_id' => $data['role'] === 'pengurus_lumbung' ? (int) $data['gudang_id'] : null,
            'kelompok_tani' => isset($data['poktan']) && trim($data['poktan']) !== '' ? trim($data['poktan']) : null,
            'api_token' => Str::random(60),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengguna berhasil ditambahkan.',
                'data' => $user->only(['id', 'name', 'email', 'role', 'kelompok_tani', 'gudang_id']),
            ], 201);
        }

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin_desa', 403);

        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['petani', 'pengurus_lumbung', 'admin_desa'])],
            'gudang_id' => ['required_if:role,pengurus_lumbung', 'nullable', 'integer', 'exists:gudangs,id'],
            'poktan' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update([
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'role' => $data['role'],
            'gudang_id' => $data['role'] === 'pengurus_lumbung' ? (int) $data['gudang_id']
                : ($data['role'] === 'petani' && $user->role === 'petani' ? $user->gudang_id : null),
            'kelompok_tani' => isset($data['poktan']) && trim($data['poktan']) !== '' ? trim($data['poktan']) : null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengguna berhasil diperbarui.',
                'data' => $user->only(['id', 'name', 'email', 'role', 'kelompok_tani', 'gudang_id']),
            ]);
        }

        return back()->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin_desa', 403);

        $user = User::findOrFail($id);

        if ((int) $request->user()->id === (int) $user->id) {
            return $this->errorOrRedirect($request, 'Akun yang sedang digunakan tidak dapat dihapus.', 422);
        }

        $hasRelations = $user->grainDeposits()->exists()
            || $user->riceWithdrawalRequests()->exists()
            || $user->farmerTransactions()->exists()
            || TransaksiBeras::query()->where('user_id', $user->id)->exists();

        if ($hasRelations) {
            return $this->errorOrRedirect(
                $request,
                'Pengguna tidak dapat dihapus karena masih memiliki riwayat setoran, penarikan, atau transaksi.',
                422
            );
        }

        $user->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengguna berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    private function errorOrRedirect(Request $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'errors' => null,
            ], $status);
        }

        return back()->withErrors(['user' => $message]);
    }
}
