<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sewa', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_pelanggan')
                ->constrained('pelanggan')
                ->cascadeOnDelete();

            $table->foreignId('id_admin')
                ->nullable()
                ->constrained('admin')
                ->nullOnDelete();

            $table->dateTime('tgl_pesan')->useCurrent();
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');

            $table->decimal('total_biaya', 12, 2)->default(0);

            $table->string('status')->default('menunggu_pembayaran');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sewa');
    }
};