<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'nama',
        'no_hp',
        'alamat',
        'status_member',
        'diskon_persen',
    ];

    protected function casts(): array
    {
        return [
            'diskon_persen' => 'decimal:2',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeMember($query)
    {
        return $query->where('status_member', 'member');
    }
}
