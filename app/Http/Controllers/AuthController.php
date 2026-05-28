<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman splash screen (awal)
    public function index()
    {
        return view('auth.login'); // Tambahkan 'auth.' di depannya bro
    }

    // Memproses data login
    public function authenticate(Request $request)
    {
        // Validasi input wajib diisi
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // Cek kecocokan di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Jika berhasil, arahkan ke dashboard
            return redirect()->intended('dashboard');
        }

        // Jika gagal, kembalikan ke halaman login dengan pesan error
        return back()->with('error', 'Username/Password salah, silakan isi data dengan benar')->withInput($request->except('password'));
    }

    // Proses logout (persiapan ke depan)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
