<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PembayaranAdminController extends Controller
{
    public function index()
    {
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

        return view(
            'admin.pembayaran.index',
            compact('pembayaran')
        );
    }
}