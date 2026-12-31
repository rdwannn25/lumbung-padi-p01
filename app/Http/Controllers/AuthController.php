<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if (empty($user->api_token)) {
                $user->api_token = Str::random(60);
                $user->save();
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function switchDemoRole(Request $request): RedirectResponse
    {
        abort_unless(app()->environment('local'), 403);

        $validated = $request->validate([
            'role' => ['required', 'in:petani,pengurus_lumbung,admin_desa'],
        ]);

        $emailMap = [
            'petani' => 'petani@lumbung.desa.id',
            'pengurus_lumbung' => 'pengurus@lumbung.desa.id',
            'admin_desa' => 'admin@lumbung.desa.id',
        ];

        $user = User::where('email', $emailMap[$validated['role']])
            ->where('role', $validated['role'])
            ->firstOrFail();

        if (empty($user->api_token)) {
            $user->api_token = Str::random(60);
            $user->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
