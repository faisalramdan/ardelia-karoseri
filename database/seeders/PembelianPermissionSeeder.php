<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PembelianPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            'permintaan-pembelian' => ['view', 'create', 'detail', 'edit', 'print', 'approval'],
            'purchase-orders' => ['view', 'create', 'detail', 'edit', 'print', 'approval', 'cancel'],
        ];

        foreach ($menus as $menu => $actions) {
            foreach ($actions as $action) {
                Permission::findOrCreate("$menu.$action", 'web');
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}