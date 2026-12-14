<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sewa;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;

        $query = Sewa::with([
            'pelanggan',
            'detailSewa.barang',
            'pengembalian'
        ]);

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereDate('tgl_pesan', '>=', $tanggalMulai)
                  ->whereDate('tgl_pesan', '<=', $tanggalSelesai);
        }

        $sewa = $query->latest()->get();

        $totalTransaksi = $sewa->count();

        $totalPendapatan = $sewa
            ->whereIn('status', ['dibayar', 'dikembalikan'])
            ->sum('total_biaya');

        $totalMenunggu = $sewa
            ->where('status', 'menunggu_pembayaran')
            ->count();

        $totalDibayar = $sewa
            ->where('status', 'dibayar')
            ->count();

        $totalDikembalikan = $sewa
            ->where('status', 'dikembalikan')
            ->count();

        // Menghitung total denda dari pesanan yang sudah dikembalikan
        $totalDenda = $sewa
            ->where('status', 'dikembalikan')
            ->sum(function ($item) {
                return $item->pengembalian->denda ?? 0;
            });

        // Pendapatan penyewaan ditambah total denda
        $totalPendapatanKeseluruhan = $totalPendapatan + $totalDenda;

        return view('admin.laporan.index', compact(
            'sewa',
            'totalTransaksi',
            'totalPendapatan',
            'totalMenunggu',
            'totalDibayar',
            'totalDikembalikan',
            'totalDenda',
            'totalPendapatanKeseluruhan',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }
}
