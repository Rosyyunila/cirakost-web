<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{
    public function create(Request $request)
    {
        $idKamar = $request->query('id_kamar');

        return view('auth.register', compact('idKamar'));
    }

    public function store(Request $request)
    {
        // Ambil semua data dari form
        $idKamar = $request->input('id_kamar');
        $nama = $request->input('nama');
        $email = $request->input('email');
        $password = $request->input('password');
        $noHp = $request->input('no_hp');
        $alamat = $request->input('alamat');
        $instansi = $request->input('instansi');

        // Validasi sederhana
        if (
            empty($idKamar) ||
            empty($nama) ||
            empty($email) ||
            empty($password) ||
            empty($noHp) ||
            empty($alamat) ||
            empty($instansi)
        ) {
            return back()
                ->withErrors([
                    'register' => 'Semua data wajib diisi.'
                ])
                ->withInput();
        }

        // Password minimal 8 karakter
        if (strlen($password) < 8) {
            return back()
                ->withErrors([
                    'password' => 'Password minimal 8 karakter.'
                ])
                ->withInput();
        }

        // Cek konfirmasi password
        if ($password !== $request->input('password_confirmation')) {
            return back()
                ->withErrors([
                    'password' => 'Konfirmasi password tidak sama.'
                ])
                ->withInput();
        }

        // Cek email sudah digunakan di users
        $emailUser = DB::table('users')
            ->where('email', $email)
            ->exists();

        if ($emailUser) {
            return back()
                ->withErrors([
                    'email' => 'Email sudah terdaftar.'
                ])
                ->withInput();
        }

        // Cek email sudah digunakan di penghuni
        $emailPenghuni = DB::table('penghuni')
            ->where('email', $email)
            ->exists();

        if ($emailPenghuni) {
            return back()
                ->withErrors([
                    'email' => 'Email sudah terdaftar sebagai penghuni.'
                ])
                ->withInput();
        }

        // Cek kamar tersedia
        $kamar = DB::table('kamar')
            ->where('id_kamar', $idKamar)
            ->where('status', 'tersedia')
            ->first();

        if (!$kamar) {
            return back()
                ->withErrors([
                    'id_kamar' => 'Kamar sudah tidak tersedia. Silakan pilih kamar lain.'
                ])
                ->withInput();
        }

        // Cek foto KTP
        if (!$request->hasFile('foto_ktp')) {
            return back()
                ->withErrors([
                    'foto_ktp' => 'Foto KTP wajib diupload.'
                ])
                ->withInput();
        }

        $foto = $request->file('foto_ktp');

        if (!$foto->isValid()) {
            return back()
                ->withErrors([
                    'foto_ktp' => 'Foto KTP tidak valid.'
                ])
                ->withInput();
        }

        // Simpan foto KTP ke storage public
        $fotoKtp = $foto->store('ktp', 'public');

        try {

            DB::transaction(function () use ($idKamar, $nama, $email, $password, $noHp, $alamat, $instansi, $fotoKtp) {

                // Simpan calon penghuni ke users
                // dengan status menunggu verifikasi
                DB::table('users')->insert([
                    'name' => $nama,
                    'email' => $email,
                    'password' => Hash::make($password),
                    'role' => 'penghuni',
                    'status_verifikasi' => 'menunggu',
                    'no_hp' => $noHp,
                    'alamat' => $alamat,
                    'instansi' => $instansi,
                    'id_kamar' => $idKamar,
                    'foto_ktp' => $fotoKtp,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        } catch (\Throwable $e) {

            // Jika gagal, hapus foto KTP dari storage public
            Storage::disk('public')->delete($fotoKtp);

            throw $e;
        }

        return redirect('/login')->with(
            'success',
            'Pendaftaran berhasil! Silakan tunggu verifikasi dari admin.'
        );
    }
}
