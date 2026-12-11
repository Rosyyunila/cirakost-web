<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('riwayat_pembayaran', function (Blueprint $table) {
            $table->id('id_riwayat');

            $table->unsignedBigInteger('id_penghuni')->nullable();

            $table->date('tanggal_bayar');
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('metode_pembayaran', 50);
            $table->string('status', 20);

            $table->foreign('id_penghuni')
                ->references('id_penghuni')
                ->on('penghuni')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pembayaran');
    }
};
