<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_sewa', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_sewa')
                ->constrained('sewa')
                ->cascadeOnDelete();

            $table->foreignId('id_barang')
                ->constrained('barang')
                ->restrictOnDelete();

            $table->integer('jumlah');
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_sewa');
    }
};