<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Pelanggan;
use App\Models\Sewa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

class KeamananPembayaranTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_tidak_bisa_membayar_pesanan_milik_pelanggan_lain(): void
    {
        // Membuat pemilik pesanan
        $pemilik = Pelanggan::create([
            'nama' => 'Pelanggan Pertama',
            'no_hp' => '081234567890',
            'email' => 'pertama@example.com',
            'alamat' => 'Jakarta',
            'password' => Hash::make('password123'),
        ]);

        // Membuat pelanggan lain
        $pelangganLain = Pelanggan::create([
            'nama' => 'Pelanggan Kedua',
            'no_hp' => '081234567891',
            'email' => 'kedua@example.com',
            'alamat' => 'Jakarta',
            'password' => Hash::make('password123'),
        ]);

        // Membuat pesanan milik pelanggan pertama
        $pesanan = Sewa::create([
            'id_pelanggan' => $pemilik->id,
            'tgl_pesan' => now(),
            'tgl_mulai' => now()->addDay()->toDateString(),
            'tgl_selesai' => now()->addDays(3)->toDateString(),
            'total_biaya' => 220000,
            'status' => 'menunggu_pembayaran',
        ]);

        // Login sebagai pelanggan kedua
        $response = $this
            ->withSession([
                'pelanggan_id' => $pelangganLain->id,
                'pelanggan_nama' => $pelangganLain->nama,
            ])
            ->post(route('pelanggan.pembayaran.store', $pesanan->id), [
                'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg'),
            ]);

        // Pastikan akses ditolak
        $response->assertNotFound();
    }
}
