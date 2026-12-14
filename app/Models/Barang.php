<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'id_kategori',
        'nama_barang',
        'deskripsi',
        'harga_sewa_per_hari',
        'stok_total',
        'foto',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function detailSewa(): HasMany
    {
        return $this->hasMany(DetailSewa::class, 'id_barang');
    }
}