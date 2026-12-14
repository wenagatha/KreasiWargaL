<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->isPanitia() ? 'panitia.dashboard' : 'beranda');
        }

        return view('auth.login', [
            'next' => is_string(request()->query('next')) ? request()->query('next') : '',
        ]);
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->isPanitia() ? 'panitia.dashboard' : 'beranda');
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => trim($data['name']),
            'email' => mb_strtolower(trim($data['email'])),
            'password' => $data['password'],
            'role' => User::ROLE_PESERTA,
        ]);

        ActivityLog::record($user, 'register', 'Membuat akun peserta.');
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('beranda')->with('success', 'Akun berhasil dibuat.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => mb_strtolower(trim($credentials['email'])),
            'password' => $credentials['password'],
        ], true)) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        $user = Auth::user();
        ActivityLog::record($user, 'login', 'Masuk ke aplikasi.');
        $request->session()->regenerate();

        return redirect()->route($user->isPanitia() ? 'panitia.dashboard' : 'beranda')
            ->with('success', 'Berhasil masuk.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Kamu berhasil keluar.');
    }
}
