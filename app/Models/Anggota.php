<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    protected $table = 'anggota';

    protected $fillable = [
        'kode_anggota',
        'nama',
        'no_hp',
        'alamat',
        'status',
    ];

    /**
     * @return HasMany<TransaksiSimpanan, $this>
     */
    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiSimpanan::class, 'anggota_id');
    }
}
