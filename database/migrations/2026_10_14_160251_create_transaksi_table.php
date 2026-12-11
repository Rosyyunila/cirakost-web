<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');

            $table->unsignedBigInteger('id_penghuni')->nullable();
            $table->unsignedBigInteger('id_kamar')->nullable();

            $table->string('jenis_transaksi', 50);
            $table->decimal('jumlah', 12, 2);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->string('status', 20);

            $table->foreign('id_penghuni')
                ->references('id_penghuni')
                ->on('penghuni')
                ->nullOnDelete();

            $table->foreign('id_kamar')
                ->references('id_kamar')
                ->on('kamar')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
