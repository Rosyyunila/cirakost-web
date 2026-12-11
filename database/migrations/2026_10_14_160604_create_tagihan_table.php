<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id('id_tagihan');

            $table->unsignedBigInteger('id_penghuni')->nullable();
            $table->unsignedBigInteger('id_transaksi')->nullable();

            $table->string('periode', 20);
            $table->decimal('jumlah_tagihan', 12, 2);
            $table->date('tanggal_jatuh_tempo');
            $table->string('status', 20);

            $table->foreign('id_penghuni')
                ->references('id_penghuni')
                ->on('penghuni')
                ->nullOnDelete();

            $table->foreign('id_transaksi')
                ->references('id_transaksi')
                ->on('transaksi')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
