<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\Sewa;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Pelanggan::count();
        $totalKategori = Kategori::count();
        $totalBarang = Barang::count();
        $totalPenyewaan = Sewa::count();

        return view('admin.dashboard', compact(
            'totalPelanggan',
            'totalKategori',
            'totalBarang',
            'totalPenyewaan'
        ));
    }
}
