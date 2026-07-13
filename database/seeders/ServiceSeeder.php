<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['nama_layanan' => 'Cuci Kering', 'jenis' => 'kiloan', 'harga_per_unit' => 5000, 'estimasi_durasi_jam' => 24],
            ['nama_layanan' => 'Cuci Setrika', 'jenis' => 'kiloan', 'harga_per_unit' => 7000, 'estimasi_durasi_jam' => 24],
            ['nama_layanan' => 'Setrika Saja', 'jenis' => 'kiloan', 'harga_per_unit' => 4000, 'estimasi_durasi_jam' => 12],
            ['nama_layanan' => 'Cuci Kering (Satuan)', 'jenis' => 'satuan', 'harga_per_unit' => 15000, 'estimasi_durasi_jam' => 24],
            ['nama_layanan' => 'Setrika Saja (Satuan)', 'jenis' => 'satuan', 'harga_per_unit' => 10000, 'estimasi_durasi_jam' => 12],
            ['nama_layanan' => 'Selimut Besar', 'jenis' => 'satuan', 'harga_per_unit' => 25000, 'estimasi_durasi_jam' => 48],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
