<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class InventoryItem extends Model
{
    use LogsActivity;

    protected $fillable = [
        'nama_barang',
        'satuan',
        'saldo_stok',
        'batas_minimum',
    ];

    protected function casts(): array
    {
        return [
            'saldo_stok' => 'decimal:2',
            'batas_minimum' => 'decimal:2',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['saldo_stok'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('saldo_stok', '<=', 'batas_minimum');
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->saldo_stok <= $this->batas_minimum;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->saldo_stok <= 0) return 'habis';
        if ($this->saldo_stok <= $this->batas_minimum) return 'rendah';
        return 'aman';
    }
}
