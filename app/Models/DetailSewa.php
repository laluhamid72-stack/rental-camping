<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailSewa extends Model
{
    protected $table = 'detail_sewa';

    protected $fillable = [
        'id_sewa',
        'id_barang',
        'jumlah',
        'subtotal',
    ];

    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class, 'id_sewa');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}