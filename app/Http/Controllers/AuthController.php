<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
{
    return view('auth.login'); // atau sesuaikan nama view-nya
}

    public function login(Request $request)
{
    // Validasi input login dan password
    $request->validate([
        'login' => 'required|string',
        'password' => 'required|string',
    ]);

    // Deteksi apakah login berupa email atau username
    $login_type = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    // Coba login
    if (Auth::attempt([
        $login_type => $request->login,
        'password' => $request->password
    ])) {
        $request->session()->regenerate();

        // Flash message untuk SweetAlert2 (ditempatkan setelah login sukses)
        session()->flash('login_success', 'Selamat datang, ' . Auth::user()->name . '!');

        return redirect()->intended('/dashboard');
    }

    // Jika gagal login
    return back()->withErrors([
        'login' => 'Email atau username dan password salah.',
    ])->withInput();
}


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
