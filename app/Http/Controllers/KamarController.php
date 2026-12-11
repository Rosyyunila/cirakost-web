<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KamarController extends Controller
{
    public function index()
    {
        $kamar = DB::table('kamar')
            ->join('lokasi', 'kamar.id_lokasi', '=', 'lokasi.id_lokasi')
            ->select(
                'kamar.*',
                'lokasi.nama_lokasi'
            )
            ->orderBy('kamar.no_kamar')
            ->get();

        return view('admin.kamar.index', compact('kamar'));
    }

    public function create()
    {
        $lokasi = DB::table('lokasi')
            ->orderBy('nama_lokasi')
            ->get();

        return view('admin.kamar.create', compact('lokasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_kamar' => ['required', 'string', 'max:20', 'unique:kamar,no_kamar'],
            'tipe_kamar' => ['required', 'string', 'max:50'],
            'id_lokasi' => ['required', 'integer', 'exists:lokasi,id_lokasi'],
            'harga' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $foto = $request->file('foto');

        $namaFoto = time() . '_' . $foto->getClientOriginalName();

        $foto->move(
            public_path('image/kamar'),
            $namaFoto
        );

        DB::table('kamar')->insert([
            'no_kamar' => $request->no_kamar,
            'tipe_kamar' => $request->tipe_kamar,
            'id_lokasi' => $request->id_lokasi,
            'harga' => $request->harga,
            'status' => 'tersedia',
            'deskripsi' => $request->deskripsi,
            'foto' => $namaFoto,
        ]);

        return redirect()
            ->route('admin.kamar')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }
}