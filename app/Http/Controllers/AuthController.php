<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'no_hp' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt(['no_hp' => $credentials['no_hp'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $user = Auth::user();

            if (! $user->aktif) {
                Auth::logout();

                return back()->withErrors([
                    'no_hp' => 'Akun Anda dinonaktifkan. Silakan hubungi pengurus RT.',
                ]);
            }

            $request->session()->regenerate();

            ActivityLog::create([
                'user_id' => $user->id,
                'aksi' => 'Login',
                'objek' => 'User #'.$user->id,
                'keterangan' => 'User berhasil login dari IP '.$request->ip(),
                'waktu' => Carbon::now(),
            ]);

            if ($user->wajib_ganti_password) {
                return redirect()->route('password.change.form')
                    ->with('warning', 'Selamat datang! Karena ini login pertama atau password direset, Anda wajib mengganti password sementara.');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'no_hp' => 'Nomor HP atau password salah.',
        ])->onlyInput('no_hp');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            ActivityLog::create([
                'user_id' => $user->id,
                'aksi' => 'Logout',
                'objek' => 'User #'.$user->id,
                'keterangan' => 'User logout',
                'waktu' => Carbon::now(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    public function showChangePassword(): View
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini tidak cocok.',
            ]);
        }

        $user->forceFill([
            'password' => Hash::make($request->password),
            'wajib_ganti_password' => false,
        ])->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'aksi' => 'Ganti Password',
            'objek' => 'User #'.$user->id,
            'keterangan' => 'User berhasil mengubah password',
            'waktu' => Carbon::now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Password Anda berhasil diperbarui.');
    }
}
