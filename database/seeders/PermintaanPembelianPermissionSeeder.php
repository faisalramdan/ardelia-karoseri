<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermintaanPembelianPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $super = Role::where('name', 'Super Admin')->where('guard_name', 'web')->first();

        foreach (['view', 'detail', 'create', 'edit', 'approval', 'print'] as $aksi) {
            $p = Permission::firstOrCreate(['name' => "permintaan-pembelian.$aksi", 'guard_name' => 'web']);
            $super?->givePermissionTo($p);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
