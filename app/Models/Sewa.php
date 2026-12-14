<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Pelanggan;

class Sewa extends Model
{
    protected $table = 'sewa';

    protected $fillable = [
        'id_pelanggan',
        'id_admin',
        'tgl_pesan',
        'tgl_mulai',
        'tgl_selesai',
        'total_biaya',
        'status',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }

    public function detailSewa(): HasMany
    {
        return $this->hasMany(DetailSewa::class, 'id_sewa');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_sewa');
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class, 'id_sewa');
    }
}