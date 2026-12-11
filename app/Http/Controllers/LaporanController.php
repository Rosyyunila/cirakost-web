<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $totalKamar = DB::table('kamar')->count();

        $totalPenghuni = DB::table('penghuni')->count();

        $totalPembayaran = DB::table('pembayaran')->count();

        $totalPendapatan = DB::table('pembayaran')
            ->sum('jumlah_bayar');

        $pembayaran = DB::table('pembayaran')
            ->join(
                'transaksi',
                'pembayaran.id_transaksi',
                '=',
                'transaksi.id_transaksi'
            )
            ->join(
                'penghuni',
                'transaksi.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->leftJoin(
                'tagihan',
                'tagihan.id_transaksi',
                '=',
                'transaksi.id_transaksi'
            )
            ->select(
                'pembayaran.*',
                'penghuni.nama',
                'tagihan.periode'
            )
            ->orderByDesc('pembayaran.id_pembayaran')
            ->get();

        return view('admin.laporan.index', compact(
            'totalKamar',
            'totalPenghuni',
            'totalPembayaran',
            'totalPendapatan',
            'pembayaran'
        ));
    }
}