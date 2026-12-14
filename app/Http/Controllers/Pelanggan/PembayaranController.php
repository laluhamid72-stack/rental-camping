<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Sewa;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    // Menampilkan pesanan pelanggan
    public function index()
    {
        $sewa = Sewa::with(['detailSewa.barang', 'pembayaran'])
            ->where('id_pelanggan', session('pelanggan_id'))
            ->latest()
            ->get();

        return view('pelanggan.pesanan', compact('sewa'));
    }

    // Menyimpan bukti pembayaran
    public function store(Request $request, $id)
    {
        $request->validate([
        'bukti_bayar' => [
        'required',
        'file',
        'mimes:jpg,jpeg,png',
        'mimetypes:image/jpeg,image/png',
        'max:2048',
        ],
        ]);

        $sewa = Sewa::where('id', $id)
            ->where('id_pelanggan', session('pelanggan_id'))
            ->firstOrFail();

        if ($sewa->status !== 'menunggu_pembayaran') {
            return back()->with('error', 'Pesanan ini tidak dapat dibayar.');
        }

        $pembayaranAktif = Pembayaran::where('id_sewa', $sewa->id)
            ->whereIn('status_verifikasi', ['menunggu', 'diterima'])
            ->exists();

        if ($pembayaranAktif) {
            return back()->with('error', 'Bukti pembayaran sudah dikirim atau diverifikasi.');
        }

        $path = $request->file('bukti_bayar')
            ->store('pembayaran', 'public');

        Pembayaran::create([
            'id_sewa' => $sewa->id,
            'tgl_bayar' => now()->toDateString(),
            'jumlah_bayar' => $sewa->total_biaya,
            'bukti_bayar' => $path,
            'status_verifikasi' => 'menunggu',
        ]);

        return back()->with(
            'success',
            'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.'
        );
    }
}
