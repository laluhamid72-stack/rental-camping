<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'id_sewa',
        'tgl_kembali',
        'kondisi_barang',
        'hari_terlambat',
        'denda',
    ];

    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class, 'id_sewa');
    }
}