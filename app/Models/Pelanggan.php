<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'nama',
        'no_hp',
        'email',
        'alamat',
        'password',
    ];

    public function sewa(): HasMany
    {
        return $this->hasMany(Sewa::class, 'id_pelanggan');
    }
}