<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            ServiceSeeder::class,
            CustomerSeeder::class,
            InventorySeeder::class,
            OrderSeeder::class,
        ]);

        $superadmin = User::factory()->create([
            'name' => 'Superadmin',
            'username' => 'superadmin',
            'email' => 'superadmin@laundry.test',
        ]);
        $superadmin->assignRole('superadmin');

        $owner = User::factory()->create([
            'name' => 'Owner',
            'username' => 'owner',
            'email' => 'owner@laundry.test',
        ]);
        $owner->assignRole('owner');

        $kasir = User::factory()->create([
            'name' => 'Kasir',
            'username' => 'kasir',
            'email' => 'kasir@laundry.test',
        ]);
        $kasir->assignRole('kasir');

        $staf = User::factory()->create([
            'name' => 'Staf Produksi',
            'username' => 'staf_produksi',
            'email' => 'staf@laundry.test',
        ]);
        $staf->assignRole('staf_produksi');
    }
}
