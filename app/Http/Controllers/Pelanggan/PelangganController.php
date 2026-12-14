<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function katalog()
    {
        $barang = Barang::with('kategori')
            ->latest()
            ->get();

        $kategori = Kategori::all();

        return view('pelanggan.katalog', compact(
            'barang',
            'kategori'
        ));
    }

    public function detail($id)
    {
        $barang = Barang::with('kategori')
            ->findOrFail($id);

        return view('pelanggan.detail-barang', compact('barang'));
    }

    // Menampilkan profil pelanggan
    public function profil()
    {
        $pelanggan = Pelanggan::findOrFail(
            session('pelanggan_id')
        );

        return view('pelanggan.profil', compact('pelanggan'));
    }

    // Memperbarui profil pelanggan
    public function updateProfil(Request $request)
    {
        $pelanggan = Pelanggan::findOrFail(
            session('pelanggan_id')
        );

        $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('pelanggan', 'email')
                    ->ignore($pelanggan->id),
            ],
            'alamat' => 'nullable|string',
        ]);

        $pelanggan->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'alamat' => $request->alamat,
        ]);

        // Memperbarui nama di session
        session([
            'pelanggan_nama' => $pelanggan->nama
        ]);

        return redirect()
            ->route('pelanggan.profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
