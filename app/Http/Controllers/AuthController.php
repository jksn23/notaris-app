<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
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
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Validasi Gagal: Kombinasi alamat surel dan kata sandi tidak valid. Silakan periksa kembali.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->with('reset_error',
                'Alamat surel tidak ditemukan dalam sistem. Pastikan surel yang Anda masukkan sudah benar.');
        }

        // Generate new temporary password
        // NOTE: User model uses 'hashed' cast, so plain-text assignment is auto-hashed.
        // Do NOT use Hash::make() here — it would cause double-hashing.
        $newPassword = Str::random(10);
        $user->password = $newPassword;
        $user->save();

        return back()->with('reset_success',
            'Kata sandi sementara baru telah dibuat: <strong>' . $newPassword . '</strong><br>'
            . 'Segera ganti kata sandi Anda setelah masuk ke sistem.');
    }
}
