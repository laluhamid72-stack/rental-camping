<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_sewa')
                ->constrained('sewa')
                ->cascadeOnDelete();

            $table->dateTime('tgl_bayar')->nullable();
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('bukti_bayar')->nullable();

            $table->string('status_verifikasi')->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};