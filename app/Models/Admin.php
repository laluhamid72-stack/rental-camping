<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Admin extends Model
{
    protected $table = 'admin';

    protected $fillable = [
        'nama',
        'username',
        'password',
    ];

    public function sewa(): HasMany
    {
        return $this->hasMany(Sewa::class, 'id_admin');
    }
}