<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|string',
            'password' => 'required'
        ]);

        if (Auth::attempt([
            'email'    => $data['email'],
            'password' => $data['password']
        ])) {
            $request->session()->regenerate();

            $peran = Auth::user()->peran;

            if ($peran === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($peran === 'penguji') {
                return redirect()->route('penguji.dashboard');
            }

            return redirect()->route('mahasiswa.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ])->onlyInput('email');
    }

    public function formRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama'          => 'required|string|max:100',
            'nim'           => 'required|string|max:20|unique:pengguna,nim',
            'email'         => 'required|email|max:100|unique:pengguna,email',
            'program_studi' => 'required|string|max:100',
            'password'      => 'required|string|min:8|confirmed',
        ]);

        $user = Pengguna::create([
            'nama'          => $data['nama'],
            'nim'           => $data['nim'],
            'email'         => $data['email'],
            'program_studi' => $data['program_studi'],
            'password'      => Hash::make($data['password']),
            'peran'         => 'mahasiswa',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Akun berhasil dibuat! Silakan lengkapi formulir pendaftaran.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}