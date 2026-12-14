<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Pengembalian;
use App\Models\Sewa;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index()
    {
        $sewa = Sewa::with(['pelanggan', 'pengembalian'])
            ->where('status', 'dibayar')
            ->latest()
            ->get();

        $pengembalian = Pengembalian::with('sewa.pelanggan')
            ->latest()
            ->get();

        return view('admin.pengembalian.index', compact(
            'sewa',
            'pengembalian'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_sewa' => 'required|exists:sewa,id',
            'tgl_kembali' => 'required|date',
            'kondisi_barang' => 'required|in:baik,rusak,hilang',
        ]);

        $pesanError = DB::transaction(function () use ($request) {

            $sewa = Sewa::with('detailSewa')
                ->lockForUpdate()
                ->findOrFail($request->id_sewa);

            if ($sewa->status !== 'dibayar') {
                return 'Pesanan ini tidak dapat diproses pengembaliannya.';
            }

            if ($sewa->pengembalian()->exists()) {
                return 'Pengembalian sudah dicatat.';
            }

            if ($sewa->detailSewa->isEmpty()) {
                return 'Detail barang penyewaan tidak ditemukan.';
            }

            $barangUntukDikurangi = [];

            // Periksa stok setiap barang terlebih dahulu.
            foreach ($sewa->detailSewa as $detail) {

                $barang = Barang::whereKey($detail->id_barang)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $request->kondisi_barang !== 'baik'
                    && $barang->stok_total < $detail->jumlah
                ) {
                    return 'Stok barang tidak mencukupi untuk penyesuaian.';
                }

                $barangUntukDikurangi[] = [
                    'barang' => $barang,
                    'jumlah' => $detail->jumlah,
                ];
            }

            // Barang rusak atau hilang mengurangi stok.
            if ($request->kondisi_barang !== 'baik') {
                foreach ($barangUntukDikurangi as $item) {
                    $item['barang']->decrement(
                        'stok_total',
                        $item['jumlah']
                    );
                }
            }

            $tanggalKembali = Carbon::parse($request->tgl_kembali);
            $tanggalSeharusnya = Carbon::parse($sewa->tgl_selesai);

            $hariTerlambat = max(
                0,
                (int) $tanggalSeharusnya->diffInDays(
                    $tanggalKembali,
                    false
                )
            );

            // Tarif denda sementara: Rp25.000 per hari.
            $dendaPerHari = 25000;
            $denda = $hariTerlambat * $dendaPerHari;

            Pengembalian::create([
                'id_sewa' => $sewa->id,
                'tgl_kembali' => $request->tgl_kembali,
                'kondisi_barang' => $request->kondisi_barang,
                'hari_terlambat' => $hariTerlambat,
                'denda' => $denda,
            ]);

            $sewa->update([
                'status' => 'dikembalikan',
            ]);

            return null;
        });

        if ($pesanError !== null) {
            return back()->with('error', $pesanError);
        }

        return redirect()
            ->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil disimpan.');
    }
}
