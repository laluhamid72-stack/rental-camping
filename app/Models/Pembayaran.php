<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'id_sewa',
        'tgl_bayar',
        'jumlah_bayar',
        'bukti_bayar',
        'status_verifikasi',
    ];

    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class, 'id_sewa');
    }
}