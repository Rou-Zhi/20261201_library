<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Fecades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman Login
    public function login()
    {
        return view('auth.login');
    }

    // Memproses Login
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            return redirect('/')->with('success', 'Login berhasil');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    // Memproses Registrasi
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'phone' => $validate['phone'] ?? null,
            'password' => $validate['password'],
            'role' => 'member',
        ]);

        return redirect('/login')->with(
            'success',
            'Registrasi  berhasil! Silakan login.'
        );
    }

    // Memproses Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect ('/login')->with(
            'success',
            'Kamu berhasil login.'
        );
    }
}
