<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateTagihanTahunan extends Command
{
    protected $signature = 'tagihan:generate {tahun?}';

    protected $description = 'Membuat tagihan tahunan penghuni secara otomatis';

    public function handle()
    {
        $tahun = $this->argument('tahun') ?? now()->year;

        $penghuni = DB::table('penghuni')
            ->join('kamar', 'penghuni.id_kamar', '=', 'kamar.id_kamar')
            ->select(
                'penghuni.id_penghuni',
                'penghuni.nama',
                'kamar.harga'
            )
            ->whereNotNull('penghuni.id_kamar')
            ->get();

        $jumlahDibuat = 0;

        foreach ($penghuni as $data) {

            $periode = 'Oktober ' . $tahun;

            // Cek apakah tagihan tahun tersebut sudah ada
            $sudahAda = DB::table('tagihan')
                ->where('id_penghuni', $data->id_penghuni)
                ->where('periode', $periode)
                ->exists();

            if ($sudahAda) {
                $this->line(
                    $data->nama . ' - tagihan ' . $periode . ' sudah ada.'
                );

                continue;
            }

            // Buat tagihan baru
            DB::table('tagihan')->insert([
                'id_penghuni' => $data->id_penghuni,
                'id_transaksi' => null,
                'periode' => $periode,
                'jumlah_tagihan' => $data->harga,
                'tanggal_jatuh_tempo' => $tahun . '-10-31',
                'status' => 'Belum Bayar',
            ]);

            $this->info(
                $data->nama . ' - tagihan ' . $periode . ' berhasil dibuat.'
            );

            $jumlahDibuat++;
        }

        $this->info(
            'Selesai. ' . $jumlahDibuat . ' tagihan baru dibuat.'
        );

        return Command::SUCCESS;
    }
}