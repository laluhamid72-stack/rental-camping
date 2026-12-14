<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_sewa')
                ->unique()
                ->constrained('sewa')
                ->cascadeOnDelete();

            $table->date('tgl_kembali');
            $table->text('kondisi_barang')->nullable();
            $table->integer('hari_terlambat')->default(0);
            $table->decimal('denda', 12, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};