<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Petugas;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('petugas.auth.login');
    }

    public function showRegister()
    {
        return view('petugas.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:petugas,username',
            'password' => 'required|confirmed',
        ]);

        $petugas = Petugas::create([
            'username' => $request->username,
            'password' => $request->password, // Tanpa hash seperti struktur awal
        ]);

        Auth::guard('petugas')->login($petugas);
        $request->session()->regenerate();

        return redirect()->route('petugas.dashboard');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $petugas = Petugas::where('username', $request->username)->first();

        // Cek secara plain text karena sistem di aplikasi awal menggunakan ini,
        // namun untuk best practice keamananan disarankan pakai Hash::check
        if ($petugas && $petugas->password === $request->password) {

            Auth::guard('petugas')->login($petugas);

            $request->session()->regenerate();
            return redirect()->route('petugas.dashboard');
        }

        return back()->withErrors([
            'username' => 'Identitas atau sandi Petugas salah',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('petugas')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('petugas.login');
    }
}
