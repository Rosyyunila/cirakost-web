<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function create($idTagihan)
    {
        $user = Auth::user();

        $tagihan = DB::table('tagihan')
            ->join(
                'penghuni',
                'tagihan.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->where('tagihan.id_tagihan', $idTagihan)
            ->where('penghuni.email', $user->email)
            ->select(
                'tagihan.*',
                'penghuni.nama'
            )
            ->first();

        abort_if(!$tagihan, 404);

        return view('penghuni.pembayaran', compact('tagihan'));
    }

    public function store(Request $request, $idTagihan)
    {
        $request->validate([
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $user = Auth::user();

        $tagihan = DB::table('tagihan')
            ->join(
                'penghuni',
                'tagihan.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->where('tagihan.id_tagihan', $idTagihan)
            ->where('penghuni.email', $user->email)
            ->select(
                'tagihan.*',
                'penghuni.id_penghuni',
                'penghuni.id_kamar'
            )
            ->first();

        abort_if(!$tagihan, 404);

        // Pastikan tagihan masih belum dibayar
        $statusTagihan = strtolower(trim((string) $tagihan->status));

        if ($statusTagihan !== 'belum bayar') {
            return back()->with(
                'error',
                'Tagihan ini sudah diproses.'
            );
        }

        // Simpan bukti pembayaran
        $bukti = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran');

        try {

            DB::transaction(function () use ($tagihan, $request, $bukti) {

                // 1. Buat transaksi baru
                $idTransaksi = DB::table('transaksi')->insertGetId([
                    'id_penghuni' => $tagihan->id_penghuni,
                    'id_kamar' => $tagihan->id_kamar,
                    'jenis_transaksi' => 'Pembayaran Tagihan',
                    'jumlah' => $tagihan->jumlah_tagihan,
                    'tanggal' => now()->toDateString(),
                    'keterangan' => 'Pembayaran tagihan periode ' . $tagihan->periode,
                    'status' => 'Selesai',
                ]);

                // 2. Hubungkan tagihan dengan transaksi
                DB::table('tagihan')
                    ->where('id_tagihan', $tagihan->id_tagihan)
                    ->update([
                        'id_transaksi' => $idTransaksi,
                        'status' => 'sudah dibayar',
                    ]);

                // 3. Simpan pembayaran
                DB::table('pembayaran')->insert([
                    'id_transaksi' => $idTransaksi,
                    'tanggal_bayar' => now()->toDateString(),
                    'jumlah_bayar' => $tagihan->jumlah_tagihan,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'status' => 'Berhasil',
                    'bukti_pembayaran' => $bukti,
                ]);
            });

        } catch (\Throwable $e) {

            // Hapus bukti jika penyimpanan database gagal
            Storage::delete($bukti);

            throw $e;
        }

        return redirect()
            ->route('penghuni.dashboard')
            ->with(
                'success',
                'Pembayaran berhasil disimpan.'
            );
    }
}