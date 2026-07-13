<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Order extends Model
{
    use LogsActivity;

    protected $fillable = [
        'customer_id',
        'service_id',
        'jenis_layanan',
        'berat_input',
        'berat_aktual',
        'jumlah',
        'catatan',
        'subtotal',
        'diskon',
        'total',
        'status',
        'status_pembayaran',
        'estimasi_selesai',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'berat_input' => 'decimal:2',
            'berat_aktual' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'diskon' => 'decimal:2',
            'total' => 'decimal:2',
            'estimasi_selesai' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['berat_aktual', 'status', 'total', 'status_pembayaran'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeOverdue($query)
    {
        return $query->where('estimasi_selesai', '<', now())
            ->whereNot('status', 'selesai');
    }
}
