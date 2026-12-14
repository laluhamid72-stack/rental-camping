<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sewa;

class SewaController extends Controller
{
    public function index()
    {
        $sewa = Sewa::with('pelanggan')->latest()->get();

        return view('admin.sewa.index', compact('sewa'));
    }
}