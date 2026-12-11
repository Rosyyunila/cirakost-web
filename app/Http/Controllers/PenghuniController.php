<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PenghuniController extends Controller
{
    public function index()
    {
        // Data penghuni yang sudah diverifikasi
        $penghuni = DB::table('penghuni')
            ->leftJoin(
                'kamar',
                'penghuni.id_kamar',
                '=',
                'kamar.id_kamar'
            )
            ->leftJoin(
                'users',
                'penghuni.email',
                '=',
                'users.email'
            )
            ->select(
                'penghuni.*',
                'kamar.no_kamar',
                'kamar.tipe_kamar',
                'users.created_at as tanggal_daftar'
            )
            ->orderBy('penghuni.nama')
            ->get();

        // Data calon penghuni yang menunggu verifikasi
        $calon = DB::table('users')
            ->where('role', 'penghuni')
            ->where('status_verifikasi', 'menunggu')
            ->orderBy('name')
            ->get();

        return view(
            'admin.penghuni.index',
            compact('penghuni', 'calon')
        );
    }

    public function verifikasi($id)
    {
        DB::transaction(function () use ($id) {

            // Ambil data calon penghuni
            $calon = DB::table('users')
                ->where('id', $id)
                ->where('role', 'penghuni')
                ->where('status_verifikasi', 'menunggu')
                ->first();

            if (!$calon) {
                abort(404);
            }

            // Pastikan kamar masih tersedia
            $kamar = DB::table('kamar')
                ->where('id_kamar', $calon->id_kamar)
                ->where('status', 'tersedia')
                ->first();

            if (!$kamar) {
                return;
            }

            // Buat data penghuni
            $idPenghuni = DB::table('penghuni')->insertGetId([
                'nama' => $calon->name,
                'email' => $calon->email,
                'no_hp' => $calon->no_hp,
                'alamat' => $calon->alamat,
                'instansi' => $calon->instansi,
                'id_kamar' => $calon->id_kamar,
                'foto_ktp' => $calon->foto_ktp,
            ]);

            // Buat tagihan pertama
            DB::table('tagihan')->insert([
                'id_penghuni' => $idPenghuni,
                'id_transaksi' => null,
                'periode' => now()->format('Y'),
                'jumlah_tagihan' => $kamar->harga,
                'tanggal_jatuh_tempo' => now()->addDays(30)->toDateString(),
                'status' => 'Belum Bayar',
            ]);

            // Kamar menjadi terisi
            DB::table('kamar')
                ->where('id_kamar', $calon->id_kamar)
                ->update([
                    'status' => 'terisi',
                ]);

            // Akun disetujui
            DB::table('users')
                ->where('id', $id)
                ->update([
                    'status_verifikasi' => 'disetujui',
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('admin.penghuni')
            ->with(
                'success',
                'Calon penghuni berhasil diverifikasi.'
            );
    }

    public function tolak($id)
    {
        DB::table('users')
            ->where('id', $id)
            ->where('role', 'penghuni')
            ->where('status_verifikasi', 'menunggu')
            ->update([
                'status_verifikasi' => 'ditolak',
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.penghuni')
            ->with(
                'success',
                'Pendaftaran calon penghuni ditolak.'
            );
    }

    public function destroy($id)
    {
        $fotoKtp = null;

        DB::transaction(function () use ($id, &$fotoKtp) {

            // Cari data penghuni
            $penghuni = DB::table('penghuni')
                ->where('id_penghuni', $id)
                ->first();

            if (!$penghuni) {
                abort(404);
            }

            // Simpan foto KTP
            $fotoKtp = $penghuni->foto_ktp;

            // Simpan email untuk menghapus akun users
            $email = $penghuni->email;

            // Ambil semua transaksi milik penghuni
            $transaksi = DB::table('transaksi')
                ->where('id_penghuni', $id)
                ->pluck('id_transaksi');

            // Hapus semua pembayaran yang berkaitan
            if ($transaksi->count() > 0) {
                DB::table('pembayaran')
                    ->whereIn('id_transaksi', $transaksi)
                    ->delete();
            }

            // Hapus semua transaksi
            DB::table('transaksi')
                ->where('id_penghuni', $id)
                ->delete();

            // Hapus semua tagihan penghuni
            DB::table('tagihan')
                ->where('id_penghuni', $id)
                ->delete();

            // Kembalikan kamar menjadi tersedia
            if ($penghuni->id_kamar) {
                DB::table('kamar')
                    ->where('id_kamar', $penghuni->id_kamar)
                    ->update([
                        'status' => 'tersedia'
                    ]);
            }

            // Hapus data penghuni
            DB::table('penghuni')
                ->where('id_penghuni', $id)
                ->delete();

            // Hapus akun users
            DB::table('users')
                ->where('email', $email)
                ->where('role', 'penghuni')
                ->delete();
        });

        // Hapus foto KTP setelah database berhasil dihapus
        if ($fotoKtp) {
            Storage::disk('public')->delete($fotoKtp);
        }

        return redirect()
            ->route('admin.penghuni')
            ->with(
                'success',
                'Penghuni dan seluruh data terkait berhasil dihapus. Kamar kembali tersedia.'
            );
    }
}