<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $role = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        // Berikan seluruh permission kepada Super Admin
        $role->syncPermissions(
            Permission::where('guard_name', 'web')->get()
        );

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}