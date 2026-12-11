<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenghuniController;


// ====================
// PUBLIC
// ====================

Route::get('/', function () {
    return view('welcome');
})->name('home');


// ====================
// LOGIN
// ====================

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


// ====================
// REGISTER
// ====================

Route::get('/register', [RegisterController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');


// ====================
// KATEGORI KOS
// ====================

Route::get('/kategori-kos/{tipe}', function ($tipe) {

    $kamar = DB::table('kamar')
        ->where('tipe_kamar', $tipe)
        ->where('status', 'tersedia')
        ->get();

    $namaKategori = ucfirst($tipe);

    return view(
        'kamar-kategori',
        compact('kamar', 'tipe', 'namaKategori')
    );

})->name('kamar.kategori');


// ====================
// DETAIL KAMAR
// ====================

Route::get('/kamar/{id}', function ($id) {

    $kamar = DB::table('kamar')
        ->where('id_kamar', $id)
        ->first();

    abort_if(!$kamar, 404);

    return view(
        'detail-kamar',
        compact('kamar')
    );

})->name('kamar.detail');


// ====================
// TENTANG KAMI
// ====================

Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang.kami');


// ====================
// AUTH
// ====================

Route::middleware(['auth'])->group(function () {


    // ====================
    // ADMIN DASHBOARD
    // ====================

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');


    // ====================
    // ADMIN KAMAR
    // ====================

    Route::get('/admin/kamar', function () {

        $kamar = DB::table('kamar')
            ->leftJoin(
                'lokasi',
                'kamar.id_lokasi',
                '=',
                'lokasi.id_lokasi'
            )
            ->select(
                'kamar.*',
                'lokasi.nama_lokasi'
            )
            ->orderBy('kamar.no_kamar')
            ->get();

        return view(
            'admin.kamar.index',
            compact('kamar')
        );

    })->name('admin.kamar');


    Route::get('/admin/kamar/create', function () {

        $lokasi = DB::table('lokasi')
            ->orderBy('nama_lokasi')
            ->get();

        return view(
            'admin.kamar.create',
            compact('lokasi')
        );

    })->name('admin.kamar.create');


    Route::post('/admin/kamar', function (\Illuminate\Http\Request $request) {

        $request->validate([
            'id_lokasi' => 'required|exists:lokasi,id_lokasi',
            'no_kamar' => 'required',
            'tipe_kamar' => 'required',
            'harga' => 'required|numeric',
            'status' => 'required',
            'deskripsi' => 'nullable',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')
                ->store('kamar', 'public');
        }

        DB::table('kamar')->insert([
            'id_lokasi' => $request->id_lokasi,
            'no_kamar' => $request->no_kamar,
            'tipe_kamar' => $request->tipe_kamar,
            'harga' => $request->harga,
            'status' => $request->status,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
        ]);

        return redirect()
            ->route('admin.kamar')
            ->with('success', 'Data kamar berhasil ditambahkan.');

    })->name('admin.kamar.store');

    // ====================
// ADMIN PENGHUNI
// ====================

    Route::get('/admin/penghuni', [
        PenghuniController::class,
        'index'
    ])->name('admin.penghuni');

    Route::post('/admin/penghuni/{id}/verifikasi', [
        PenghuniController::class,
        'verifikasi'
    ])->name('admin.penghuni.verifikasi');

    Route::post('/admin/penghuni/{id}/tolak', [
        PenghuniController::class,
        'tolak'
    ])->name('admin.penghuni.tolak');

    Route::delete('/admin/penghuni/{id}', [
        PenghuniController::class,
        'destroy'
    ])->name('admin.penghuni.destroy');

    // ====================
    // ADMIN TAGIHAN
    // ====================

    Route::get('/admin/tagihan', function () {

        $tagihan = DB::table('tagihan')
            ->leftJoin(
                'penghuni',
                'tagihan.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->leftJoin(
                'kamar',
                'penghuni.id_kamar',
                '=',
                'kamar.id_kamar'
            )
            ->select(
                'tagihan.*',
                'penghuni.nama',
                'kamar.no_kamar',
                'kamar.tipe_kamar'
            )
            ->orderByDesc('tagihan.id_tagihan')
            ->get();

        return view(
            'admin.tagihan.index',
            compact('tagihan')
        );

    })->name('admin.tagihan');


    // ====================
    // ADMIN PEMBAYARAN
    // ====================

    Route::get('/admin/pembayaran', function () {

        $pembayaran = DB::table('pembayaran')
            ->join(
                'transaksi',
                'pembayaran.id_transaksi',
                '=',
                'transaksi.id_transaksi'
            )
            ->leftJoin(
                'penghuni',
                'transaksi.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->leftJoin(
                'kamar',
                'transaksi.id_kamar',
                '=',
                'kamar.id_kamar'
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
                'kamar.no_kamar',
                'tagihan.periode',
                'transaksi.jenis_transaksi',
                'transaksi.keterangan'
            )
            ->orderByDesc('pembayaran.id_pembayaran')
            ->get();

        return view(
            'admin.pembayaran.index',
            compact('pembayaran')
        );

    })->name('admin.pembayaran.index');

    // ====================
// ADMIN PEMILIK
// ====================

    Route::get('/admin/pemilik', function () {

        $pemilik = DB::table('pemilik')
            ->select(
                'nama',
                'email',
                'no_hp',
                'alamat'
            )
            ->get();

        return view(
            'admin.pemilik.index',
            compact('pemilik')
        );

    })->name('admin.pemilik');

    // ====================
// ADMIN LAPORAN
// ====================

    Route::get('/admin/laporan', function () {

        $totalKamar = DB::table('kamar')->count();

        $totalPenghuni = DB::table('penghuni')->count();

        $totalPembayaran = DB::table('pembayaran')->count();

        $totalPendapatan = DB::table('pembayaran')
            ->sum('jumlah_bayar');

        $kamarTersedia = DB::table('kamar')
            ->where('status', 'tersedia')
            ->count();

        $kamarTerisi = DB::table('kamar')
            ->where('status', 'terisi')
            ->count();

        $pembayaran = DB::table('pembayaran')
            ->join(
                'transaksi',
                'pembayaran.id_transaksi',
                '=',
                'transaksi.id_transaksi'
            )
            ->leftJoin(
                'penghuni',
                'transaksi.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->leftJoin(
                'kamar',
                'transaksi.id_kamar',
                '=',
                'kamar.id_kamar'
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
                'kamar.no_kamar',
                'tagihan.periode',
                'transaksi.jenis_transaksi',
                'transaksi.keterangan'
            )
            ->orderByDesc('pembayaran.id_pembayaran')
            ->get();

        return view(
            'admin.laporan.index',
            compact(
                'totalKamar',
                'totalPenghuni',
                'totalPembayaran',
                'totalPendapatan',
                'kamarTersedia',
                'kamarTerisi',
                'pembayaran'
            )
        );

    })->name('admin.laporan');

    // ====================
    // PEMILIK DASHBOARD
    // ====================

    Route::get('/pemilik/dashboard', function () {
        return view('pemilik.dashboard');
    })->name('pemilik.dashboard');


    // ====================
    // PEMILIK KAMAR
    // ====================

    Route::get('/pemilik/kamar', function () {

        $kamar = DB::table('kamar')
            ->orderBy('no_kamar')
            ->get();

        return view(
            'pemilik.kamar',
            compact('kamar')
        );

    })->name('pemilik.kamar');


    // ====================
    // PEMILIK PENGHUNI
    // ====================

    Route::get('/pemilik/penghuni', function () {

        $penghuni = DB::table('penghuni')
            ->leftJoin(
                'kamar',
                'penghuni.id_kamar',
                '=',
                'kamar.id_kamar'
            )
            ->select(
                'penghuni.*',
                'kamar.no_kamar',
                'kamar.tipe_kamar'
            )
            ->orderBy('penghuni.nama')
            ->get();

        return view(
            'pemilik.penghuni',
            compact('penghuni')
        );

    })->name('pemilik.penghuni');


    // ====================
    // PEMILIK TAGIHAN
    // ====================

    Route::get('/pemilik/tagihan', function () {

        $tagihan = DB::table('tagihan')
            ->leftJoin(
                'penghuni',
                'tagihan.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->leftJoin(
                'kamar',
                'penghuni.id_kamar',
                '=',
                'kamar.id_kamar'
            )
            ->select(
                'tagihan.*',
                'penghuni.nama',
                'kamar.no_kamar',
                'kamar.tipe_kamar'
            )
            ->orderByDesc('tagihan.id_tagihan')
            ->get();

        return view(
            'pemilik.tagihan',
            compact('tagihan')
        );

    })->name('pemilik.tagihan');


    // ====================
    // PEMBAYARAN PEMILIK
    // ====================

    Route::get('/pemilik/pembayaran', function () {

        $pembayaran = DB::table('pembayaran')
            ->join(
                'transaksi',
                'pembayaran.id_transaksi',
                '=',
                'transaksi.id_transaksi'
            )
            ->leftJoin(
                'penghuni',
                'transaksi.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->leftJoin(
                'kamar',
                'transaksi.id_kamar',
                '=',
                'kamar.id_kamar'
            )
            ->select(
                'pembayaran.*',
                'penghuni.nama',
                'kamar.no_kamar',
                'transaksi.jenis_transaksi',
                'transaksi.keterangan'
            )
            ->orderByDesc('pembayaran.id_pembayaran')
            ->get();

        return view(
            'pemilik.pembayaran',
            compact('pembayaran')
        );

    })->name('pemilik.pembayaran');


    // ====================
    // RIWAYAT PEMBAYARAN PEMILIK
    // ====================

    Route::get('/pemilik/riwayat-pembayaran', function () {

        $riwayat = DB::table('pembayaran')
            ->join(
                'transaksi',
                'pembayaran.id_transaksi',
                '=',
                'transaksi.id_transaksi'
            )
            ->leftJoin(
                'penghuni',
                'transaksi.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->leftJoin(
                'kamar',
                'transaksi.id_kamar',
                '=',
                'kamar.id_kamar'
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
                'kamar.no_kamar',
                'tagihan.periode',
                'transaksi.jenis_transaksi'
            )
            ->orderByDesc('pembayaran.id_pembayaran')
            ->get();

        return view(
            'pemilik.riwayat-pembayaran',
            compact('riwayat')
        );

    })->name('pemilik.riwayat');


    // ====================
    // LAPORAN PEMILIK
    // ====================

    Route::get('/pemilik/laporan', function () {

        $laporan = DB::table('pembayaran')
            ->join(
                'transaksi',
                'pembayaran.id_transaksi',
                '=',
                'transaksi.id_transaksi'
            )
            ->leftJoin(
                'penghuni',
                'transaksi.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->leftJoin(
                'kamar',
                'transaksi.id_kamar',
                '=',
                'kamar.id_kamar'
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
                'kamar.no_kamar',
                'tagihan.periode',
                'transaksi.jenis_transaksi'
            )
            ->orderByDesc('pembayaran.id_pembayaran')
            ->get();

        return view(
            'pemilik.laporan',
            compact('laporan')
        );

    })->name('pemilik.laporan');


    // ====================
    // PEMBAYARAN PENGHUNI
    // ====================

    Route::get(
        '/penghuni/pembayaran/{idTagihan}',
        [PembayaranController::class, 'create']
    )->name('pembayaran.create');


    Route::post(
        '/penghuni/pembayaran/{idTagihan}',
        [PembayaranController::class, 'store']
    )->name('pembayaran.store');


    // ====================
    // DASHBOARD PENGHUNI
    // ====================

    Route::get('/penghuni/dashboard', function () {

        $user = Auth::user();

        $penghuni = DB::table('penghuni')
            ->leftJoin(
                'kamar',
                'penghuni.id_kamar',
                '=',
                'kamar.id_kamar'
            )
            ->leftJoin(
                'lokasi',
                'kamar.id_lokasi',
                '=',
                'lokasi.id_lokasi'
            )
            ->select(
                'penghuni.*',
                'kamar.no_kamar',
                'kamar.tipe_kamar',
                'kamar.harga',
                'kamar.status as status_kamar',
                'kamar.deskripsi',
                'lokasi.nama_lokasi',
                'lokasi.alamat as alamat_lokasi'
            )
            ->where('penghuni.email', $user->email)
            ->first();

        $tagihan = DB::table('tagihan')
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->orderByDesc('id_tagihan')
            ->get();

        $riwayat = DB::table('pembayaran')
            ->join(
                'transaksi',
                'pembayaran.id_transaksi',
                '=',
                'transaksi.id_transaksi'
            )
            ->where(
                'transaksi.id_penghuni',
                $penghuni->id_penghuni
            )
            ->orderByDesc('pembayaran.id_pembayaran')
            ->get();

        return view(
            'penghuni.dashboard',
            compact(
                'penghuni',
                'tagihan',
                'riwayat'
            )
        );

    })->name('penghuni.dashboard');

});