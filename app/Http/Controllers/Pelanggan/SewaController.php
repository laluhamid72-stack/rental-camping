<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Sewa;
use App\Models\DetailSewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SewaController extends Controller
{
    // Menampilkan form penyewaan
    public function create($id)
    {
        $barang = Barang::findOrFail($id);

        return view('pelanggan.form-sewa', compact('barang'));
    }

    // Menyimpan pesanan penyewaan
    public function store(Request $request, $id)
    {
        $request->validate([
            'tgl_mulai' => 'required|date|after_or_equal:today',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'jumlah' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {

                // Mengunci data barang selama proses pemesanan
                $barang = Barang::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $mulai = Carbon::parse($request->tgl_mulai);
                $selesai = Carbon::parse($request->tgl_selesai);

                // Minimal penyewaan dihitung 1 hari
                $lamaSewa = max(1, (int) $mulai->diffInDays($selesai));

                // Menghitung barang yang sudah dipesan
                // pada rentang tanggal yang bertabrakan
                $jumlahTerpesan = DetailSewa::where('id_barang', $barang->id)
                    ->whereHas('sewa', function ($query) use ($request) {
                        $query->where('tgl_mulai', '<=', $request->tgl_selesai)
                            ->where('tgl_selesai', '>=', $request->tgl_mulai)
                            ->whereNotIn('status', [
                                'dibatalkan',
                                'ditolak',
                                'dikembalikan'
                            ]);
                    })
                    ->sum('jumlah');

                $stokTersedia = $barang->stok_total - $jumlahTerpesan;

                if ($request->jumlah > $stokTersedia) {
                    throw new \Exception(
                        'Stok tidak mencukupi. Stok tersedia pada tanggal tersebut: '
                        . max(0, $stokTersedia) . ' unit.'
                    );
                }

                // Menghitung total biaya
                $subtotal = $barang->harga_sewa_per_hari
                    * $request->jumlah
                    * $lamaSewa;

                // Menyimpan data penyewaan
                $sewa = Sewa::create([
                    'id_pelanggan' => session('pelanggan_id'),
                    'tgl_pesan' => now(),
                    'tgl_mulai' => $request->tgl_mulai,
                    'tgl_selesai' => $request->tgl_selesai,
                    'total_biaya' => $subtotal,
                    'status' => 'menunggu_pembayaran',
                ]);

                // Menyimpan detail barang yang disewa
                DetailSewa::create([
                    'id_sewa' => $sewa->id,
                    'id_barang' => $barang->id,
                    'jumlah' => $request->jumlah,
                    'subtotal' => $subtotal,
                ]);
            });

            return redirect()
                ->route('pelanggan.dashboard')
                ->with('success', 'Penyewaan berhasil diajukan!');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
