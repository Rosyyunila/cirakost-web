<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Cek status verifikasi khusus calon/penghuni
            if ($user->role === 'penghuni') {

                if ($user->status_verifikasi === 'menunggu') {
                    Auth::logout();

                    return back()
                        ->withErrors([
                            'email' => 'Akun kamu masih menunggu verifikasi dari admin.'
                        ])
                        ->onlyInput('email');
                }

                if ($user->status_verifikasi === 'ditolak') {
                    Auth::logout();

                    return back()
                        ->withErrors([
                            'email' => 'Pendaftaran kamu ditolak oleh admin.'
                        ])
                        ->onlyInput('email');
                }

                if ($user->status_verifikasi !== 'disetujui') {
                    Auth::logout();

                    return back()
                        ->withErrors([
                            'email' => 'Akun kamu belum dapat digunakan.'
                        ])
                        ->onlyInput('email');
                }
            }

            // Admin
            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            }

            // Pemilik
            if ($user->role === 'pemilik') {
                return redirect('/pemilik/dashboard');
            }

            // Penghuni yang sudah disetujui
            return redirect('/penghuni/dashboard');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password tidak sesuai.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
