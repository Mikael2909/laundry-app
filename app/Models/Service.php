<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'nama_layanan',
        'jenis',
        'harga_per_unit',
        'estimasi_durasi_jam',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_unit' => 'decimal:2',
            'estimasi_durasi_jam' => 'integer',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeKiloan($query)
    {
        return $query->where('jenis', 'kiloan');
    }

    public function scopeSatuan($query)
    {
        return $query->where('jenis', 'satuan');
    }
}
