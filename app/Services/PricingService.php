<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Service;

class PricingService
{
    public function calculateTotal(Service $service, Customer $customer, float|int $berat = null, int $jumlah = null): array
    {
        $hargaPerUnit = (float) $service->harga_per_unit;

        if ($service->jenis === 'kiloan') {
            $subtotal = $hargaPerUnit * ($berat ?? 0);
        } else {
            $subtotal = $hargaPerUnit * ($jumlah ?? 0);
        }

        $diskon = 0;
        if ($customer->status_member === 'member' && $customer->diskon_persen > 0) {
            $diskon = $subtotal * ((float) $customer->diskon_persen / 100);
        }

        $total = $subtotal - $diskon;

        return [
            'subtotal' => round($subtotal, 2),
            'diskon' => round($diskon, 2),
            'total' => round($total, 2),
        ];
    }
}
