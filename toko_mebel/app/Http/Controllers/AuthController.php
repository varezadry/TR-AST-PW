<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $rateLimitKey = hash('sha256', Str::lower($credentials['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $waitSeconds = RateLimiter::availableIn($rateLimitKey);

            return redirect($this->loginReturnPath($request))
                ->withErrors(['email' => "Terlalu banyak percobaan login. Coba lagi dalam {$waitSeconds} detik."])
                ->with('error', "Terlalu banyak percobaan login. Coba lagi dalam {$waitSeconds} detik.")
                ->withInput(['email' => $credentials['email']]);
        }

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($rateLimitKey, 60);

            return redirect($this->loginReturnPath($request))
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->with('error', 'Email atau kata sandi tidak sesuai.')
                ->withInput(['email' => $credentials['email']]);
        }

        RateLimiter::clear($rateLimitKey);
        $role = Auth::user()->role;

        if (! in_array($role, ['admin', 'user'], true)) {
            Auth::logout();

            return redirect($this->loginReturnPath($request))
                ->withErrors(['email' => 'Role akun tidak valid. Hubungi administrator.'])
                ->with('error', 'Role akun tidak valid. Hubungi administrator.')
                ->withInput(['email' => $credentials['email']]);
        }

        $request->session()->regenerate();
        $dashboard = $role === 'admin' ? 'admin.dashboard' : 'user.dashboard';

        return redirect()->route($dashboard)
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

    private function loginReturnPath(Request $request): string
    {
        return match ($request->path()) {
            'admin/login' => '/admin/login',
            'user/login' => '/user/login',
            default => route('login'),
        };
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
