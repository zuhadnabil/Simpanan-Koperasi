<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSimpanan extends Model
{
    protected $table = 'jenis_simpanan';

    protected $fillable = [
        'kode_jenis',
        'nama_jenis',
        'nominal_default',
        'bisa_ditarik',
    ];

    protected function casts(): array
    {
        return [
            'nominal_default' => 'decimal:2',
            'bisa_ditarik' => 'boolean',
        ];
    }

    /**
     * @return HasMany<TransaksiSimpanan, $this>
     */
    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiSimpanan::class, 'jenis_simpanan_id');
    }
}
