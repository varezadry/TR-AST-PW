<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(string $role = 'user'): View
    {
        abort_unless(in_array($role, ['admin', 'user'], true), 404);

        return view('auth.login', ['role' => $role]);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function login(Request $request, string $role = 'user'): RedirectResponse
    {
        abort_unless(in_array($role, ['admin', 'user'], true), 404);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return redirect()->route($role.'.login')
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        if (Auth::user()->role !== $role) {
            Auth::logout();

            return redirect()->route($role.'.login')
                ->withErrors(['email' => 'Gunakan halaman login yang sesuai dengan role akunmu.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route($role.'.dashboard'))
            ->with('status', 'Berhasil login.');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard')
            ->with('status', 'Akun berhasil dibuat. Selamat datang!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('status', 'Kamu berhasil keluar.');
    }
}