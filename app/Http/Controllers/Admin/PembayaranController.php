<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('sewa.pelanggan')
            ->latest()
            ->get();

        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    
    public function verifikasi(Request $request, $id)
{
    $request->validate([
        'status_verifikasi' => 'required|in:diterima,ditolak',
    ]);

    DB::transaction(function () use ($request, $id) {

        $pembayaran = Pembayaran::findOrFail($id);

        $pembayaran->update([
            'status_verifikasi' => $request->status_verifikasi,
        ]);

        // Jika pembayaran diterima, ubah status penyewaan
        if ($request->status_verifikasi === 'diterima') {
            $pembayaran->sewa()->update([
                'status' => 'dibayar',
            ]);
        }
    });

    return redirect()
        ->route('admin.pembayaran.index')
        ->with('success', 'Status pembayaran berhasil diperbarui.');
}

}
