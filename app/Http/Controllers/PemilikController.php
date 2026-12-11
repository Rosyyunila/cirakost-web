<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemilikController extends Controller
{
    public function index()
    {
        $pemilik = DB::table('pemilik')
            ->orderBy('nama')
            ->get();

        return view('admin.pemilik.index', compact('pemilik'));
    }
}