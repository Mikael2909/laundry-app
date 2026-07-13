<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $services = Service::all();
        $kasirId = 3;
        $statuses = ['baru', 'sedang_dicuci', 'siap', 'selesai'];
        $payments = ['belum', 'lunas'];
        $cats = [
            'Cepat ya, butuh besok',
            'Pakaian putih pisahkan',
            'Ada noda kopi di kemeja',
            'Jangan pakai pemutih',
            'Setrika rapi ya',
            null,
            'Pakaian batik hati-hati',
            null,
            'Jemur di dalam saja',
            null,
        ];

        $orders = [];

        $orderSeedData = [
            // Spread across 30 customers, different services, statuses, days
            ['customer_idx' => 0, 'service_idx' => 1, 'berat' => 3.5, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => 0, 'day_offset' => 0, 'status_idx' => 0, 'pay_idx' => 1],
            ['customer_idx' => 1, 'service_idx' => 0, 'berat' => 2.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => 1, 'day_offset' => 0, 'status_idx' => 1, 'pay_idx' => 0],
            ['customer_idx' => 2, 'service_idx' => 3, 'berat' => null, 'jenis' => 'satuan', 'jumlah' => 5, 'cat_idx' => 2, 'day_offset' => 0, 'status_idx' => 0, 'pay_idx' => 0],
            ['customer_idx' => 3, 'service_idx' => 1, 'berat' => 4.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => 3, 'day_offset' => 0, 'status_idx' => 0, 'pay_idx' => 0],
            ['customer_idx' => 4, 'service_idx' => 2, 'berat' => 2.5, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 1, 'status_idx' => 1, 'pay_idx' => 0],
            ['customer_idx' => 5, 'service_idx' => 0, 'berat' => 5.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => 4, 'day_offset' => 1, 'status_idx' => 2, 'pay_idx' => 1],
            ['customer_idx' => 6, 'service_idx' => 4, 'berat' => null, 'jenis' => 'satuan', 'jumlah' => 3, 'cat_idx' => null, 'day_offset' => 1, 'status_idx' => 1, 'pay_idx' => 0],
            ['customer_idx' => 7, 'service_idx' => 1, 'berat' => 3.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => 5, 'day_offset' => 1, 'status_idx' => 2, 'pay_idx' => 1],
            ['customer_idx' => 8, 'service_idx' => 5, 'berat' => null, 'jenis' => 'satuan', 'jumlah' => 2, 'cat_idx' => null, 'day_offset' => 2, 'status_idx' => 0, 'pay_idx' => 0],
            ['customer_idx' => 9, 'service_idx' => 2, 'berat' => 1.5, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => 6, 'day_offset' => 2, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 10, 'service_idx' => 0, 'berat' => 4.5, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 2, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 11, 'service_idx' => 1, 'berat' => 6.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => 7, 'day_offset' => 2, 'status_idx' => 1, 'pay_idx' => 0],
            ['customer_idx' => 12, 'service_idx' => 4, 'berat' => null, 'jenis' => 'satuan', 'jumlah' => 4, 'cat_idx' => null, 'day_offset' => 3, 'status_idx' => 0, 'pay_idx' => 0],
            ['customer_idx' => 13, 'service_idx' => 2, 'berat' => 2.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => 8, 'day_offset' => 3, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 14, 'service_idx' => 0, 'berat' => 3.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 3, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 15, 'service_idx' => 1, 'berat' => 7.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 3, 'status_idx' => 2, 'pay_idx' => 1],
            ['customer_idx' => 16, 'service_idx' => 3, 'berat' => null, 'jenis' => 'satuan', 'jumlah' => 6, 'cat_idx' => null, 'day_offset' => 4, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 17, 'service_idx' => 5, 'berat' => null, 'jenis' => 'satuan', 'jumlah' => 1, 'cat_idx' => null, 'day_offset' => 4, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 18, 'service_idx' => 0, 'berat' => 2.5, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => 9, 'day_offset' => 4, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 19, 'service_idx' => 2, 'berat' => 4.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 4, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 20, 'service_idx' => 1, 'berat' => 3.5, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 5, 'status_idx' => 3, 'pay_idx' => 0],
            ['customer_idx' => 21, 'service_idx' => 4, 'berat' => null, 'jenis' => 'satuan', 'jumlah' => 2, 'cat_idx' => null, 'day_offset' => 5, 'status_idx' => 3, 'pay_idx' => 0],
            ['customer_idx' => 22, 'service_idx' => 0, 'berat' => 5.5, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 5, 'status_idx' => 2, 'pay_idx' => 0],
            ['customer_idx' => 23, 'service_idx' => 1, 'berat' => 2.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 5, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 24, 'service_idx' => 3, 'berat' => null, 'jenis' => 'satuan', 'jumlah' => 8, 'cat_idx' => null, 'day_offset' => 6, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 25, 'service_idx' => 2, 'berat' => 3.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 6, 'status_idx' => 3, 'pay_idx' => 0],
            ['customer_idx' => 26, 'service_idx' => 0, 'berat' => 4.0, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 6, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 27, 'service_idx' => 5, 'berat' => null, 'jenis' => 'satuan', 'jumlah' => 3, 'cat_idx' => null, 'day_offset' => 7, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 28, 'service_idx' => 1, 'berat' => 6.5, 'jenis' => 'kiloan', 'jumlah' => null, 'cat_idx' => null, 'day_offset' => 7, 'status_idx' => 3, 'pay_idx' => 1],
            ['customer_idx' => 29, 'service_idx' => 4, 'berat' => null, 'jenis' => 'satuan', 'jumlah' => 5, 'cat_idx' => null, 'day_offset' => 7, 'status_idx' => 3, 'pay_idx' => 0],
        ];

        foreach ($orderSeedData as $data) {
            $customer = $customers[$data['customer_idx']];
            $service = $services[$data['service_idx']];
            $isKiloan = $data['jenis'] === 'kiloan';
            $berat = $data['berat'];
            $jumlah = $data['jumlah'];

            if ($isKiloan) {
                $subtotal = $berat * $service->harga_per_unit;
            } else {
                $subtotal = $jumlah * $service->harga_per_unit;
            }

            $diskon = $customer->status_member === 'member'
                ? $subtotal * ($customer->diskon_persen / 100)
                : 0;

            $total = $subtotal - $diskon;

            $createdAt = now()->subDays($data['day_offset'])->subHours(rand(1, 10));

            Order::create([
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'jenis_layanan' => $data['jenis'],
                'berat_input' => $isKiloan ? $berat : null,
                'berat_aktual' => $isKiloan ? $berat + round(rand(-50, 50) / 100, 2) : null,
                'jumlah' => $isKiloan ? null : $jumlah,
                'catatan' => $data['cat_idx'] !== null ? $cats[$data['cat_idx']] : null,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'total' => $total,
                'status' => $statuses[$data['status_idx']],
                'status_pembayaran' => $payments[$data['pay_idx']],
                'estimasi_selesai' => $createdAt->copy()->addHours($service->estimasi_durasi_jam),
                'created_by' => $kasirId,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $this->command->info('Seeded 30 dummy orders.');
    }
}
