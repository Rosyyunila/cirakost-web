<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lokasi', function (Blueprint $table) {
            $table->id('id_lokasi');
            $table->string('nama_lokasi', 100);
            $table->text('alamat')->nullable();
            $table->text('keterangan')->nullable();
        });

        Schema::create('pemilik', function (Blueprint $table) {
            $table->id('id_pemilik');
            $table->string('nama', 100);
            $table->string('email', 100)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
        });

        Schema::create('penghuni', function (Blueprint $table) {
            $table->id('id_penghuni');
            $table->string('nama', 100);
            $table->string('email', 100)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('instansi', 100)->nullable();
            $table->string('foto_ktp', 255)->nullable();
        });

        Schema::create('kamar', function (Blueprint $table) {
            $table->id('id_kamar');
            $table->unsignedBigInteger('id_lokasi')->nullable();
            $table->string('no_kamar', 20);
            $table->string('tipe_kamar', 50);
            $table->decimal('harga', 12, 2);
            $table->string('status', 20);
            $table->text('deskripsi')->nullable();

            $table->foreign('id_lokasi')
                ->references('id_lokasi')
                ->on('lokasi')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
        Schema::dropIfExists('penghuni');
        Schema::dropIfExists('pemilik');
        Schema::dropIfExists('lokasi');
    }
};
