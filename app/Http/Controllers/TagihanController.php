<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihan = DB::table('tagihan')
            ->join(
                'penghuni',
                'tagihan.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->select(
                'tagihan.*',
                'penghuni.nama'
            )
            ->orderByDesc('tagihan.id_tagihan')
            ->get();

        return view('admin.tagihan.index', compact('tagihan'));
    }
}