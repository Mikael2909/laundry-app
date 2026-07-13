<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'order.view',
            'order.create',
            'order.edit',
            'order.update-weight',
            'order.update-status',
            'order.print-receipt',
            'inventory.view',
            'inventory.stock-in',
            'inventory.stock-out',
            'inventory.manage-threshold',
            'customer.view',
            'customer.create',
            'customer.edit',
            'customer.manage-member',
            'settings.manage-users',
            'settings.manage-roles',
            'settings.manage-permissions',
            'settings.manage-services',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superadmin = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);
        $superadmin->syncPermissions(Permission::all());

        $owner = Role::firstOrCreate(['name' => 'owner', 'guard_name' => 'web']);
        $owner->syncPermissions(Permission::all());

        $kasir = Role::firstOrCreate(['name' => 'kasir', 'guard_name' => 'web']);
        $kasir->syncPermissions([
            'dashboard.view',
            'order.view',
            'order.create',
            'order.edit',
            'order.update-weight',
            'order.update-status',
            'order.print-receipt',
            'inventory.view',
            'customer.view',
            'customer.create',
            'customer.edit',
        ]);

        $stafProduksi = Role::firstOrCreate(['name' => 'staf_produksi', 'guard_name' => 'web']);
        $stafProduksi->syncPermissions([
            'dashboard.view',
            'order.view',
            'order.update-weight',
            'order.update-status',
            'inventory.stock-out',
            'customer.view',
        ]);
    }
}
