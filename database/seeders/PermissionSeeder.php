<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $modules = [
            'dashboard',
            'items',
            'criterias',
            'customers',
            'suppliers',
            'units',
            'users',
            'roles',
            'permissions',
            'login-logs',
            'activity-logs',
            'website-settings',
            'pics',
            'projects',
        ];

        $actions = [
            'view',
            'detail',
            'create',
            'edit',
            'delete',
            'approval',
        ];

        foreach ($modules as $module) {
            foreach ($actions as $action) {

                // Dashboard hanya membutuhkan view
                if ($module === 'dashboard' && $action !== 'view') {
                    continue;
                }

                // Login Logs dan Activity Logs hanya view dan detail
                if (
                    in_array($module, ['login-logs', 'activity-logs'])
                    && !in_array($action, ['view', 'detail'])
                ) {
                    continue;
                }

                // Website Setting hanya membutuhkan view dan edit
                if (
                    $module === 'website-settings'
                    && !in_array($action, ['view', 'edit'])
                ) {
                    continue;
                }
                // Customer tidak membutuhkan approval
                if (
                    $module === 'customers'
                    && $action === 'approval'
                ) {
                    continue;
                }

                // Supplier tidak membutuhkan approval
                if (
                    $module === 'suppliers'
                    && $action === 'approval'
                ) {
                    continue;
                }
                // PIC tidak membutuhkan approval
                if (
                    $module === 'pics'
                    && $action === 'approval'
                ) {
                    continue;
                }
                // Project tidak membutuhkan approval
                if (
                    $module === 'projects'
                    && $action === 'approval'
                ) {
                    continue;
                }

                Permission::firstOrCreate([
                    'name' => $module . '.' . $action,
                    'guard_name' => 'web',
                ]);
            }
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
