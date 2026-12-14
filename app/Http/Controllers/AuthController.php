<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman registrasi pelanggan
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses registrasi pelanggan
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:pelanggan,email',
            'alamat' => 'nullable|string',
            'password' => 'required|min:8|confirmed',
        ]);

        Pelanggan::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Menampilkan halaman login pelanggan
    public function showLoginPelanggan()
    {
        return view('auth.login');
    }

    // Proses login pelanggan
    public function loginPelanggan(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $pelanggan = Pelanggan::where('email', $request->email)->first();

        if (!$pelanggan || !Hash::check($request->password, $pelanggan->password)) {
            return back()->with('error', 'Email atau password salah.');
        }

        $request->session()->forget('admin_id');
        $request->session()->regenerate();

        session([
            'pelanggan_id' => $pelanggan->id,
            'pelanggan_nama' => $pelanggan->nama,
        ]);

return redirect('/pelanggan/dashboard')
    ->with('success', 'Login berhasil! Selamat datang.');    }

    // Menampilkan halaman login admin
    public function showLoginAdmin()
    {
        return view('auth.login-admin');
    }

    // Proses login admin
    public function loginAdmin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->with('error', 'Username atau password salah.');
        }

        $request->session()->forget('pelanggan_id');
        $request->session()->regenerate();

        session([
            'admin_id' => $admin->id,
            'admin_nama' => $admin->nama,
        ]);

        return redirect('/admin/dashboard')
            ->with('success', 'Selamat datang, Admin!');
    }

    // Proses logout
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Anda berhasil logout.');
    }
}
