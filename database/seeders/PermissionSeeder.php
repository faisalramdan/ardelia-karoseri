<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset permission cache
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        // ==========================================
        // DEFAULT ACTIONS
        // ==========================================

        $defaultActions = [
            'view',
            'detail',
            'create',
            'edit',
            'delete',
            'approval',
        ];

        // ==========================================
        // MODULES & PERMISSIONS
        // ==========================================

        $modules = [

            // DASHBOARD
            'dashboard' => [
                'view',
            ],

            // MASTER DATA
            'items' => $defaultActions,

            'criterias' => $defaultActions,

            'units' => $defaultActions,

            'customers' => [
                'view',
                'detail',
                'create',
                'edit',
                'delete',
            ],

            'suppliers' => [
                'view',
                'detail',
                'create',
                'edit',
                'delete',
            ],

            'pics' => [
                'view',
                'detail',
                'create',
                'edit',
                'delete',
            ],

            'projects' => [
                'view',
                'detail',
                'create',
                'edit',
                'delete',
            ],

            // JOB ORDER
            'job-orders' => [
                'view',
                'detail',
                'create',
                'edit',
                'complete',
                'cancel',
                'print',
                'view-price',
                'edit-price',
            ],

            'permintaan-pembelian' => [
                'view',
                'detail',
                'create',
                'edit',
                'delete',
                'approval',
                'reject',
                'cancel',
            ],

            // USER & ROLE MANAGEMENT
            'users' => $defaultActions,

            'roles' => $defaultActions,

            'permissions' => $defaultActions,

            // SYSTEM LOGS
            'login-logs' => [
                'view',
                'detail',
            ],

            'activity-logs' => [
                'view',
                'detail',
            ],

            // WEBSITE SETTINGS
            'website-settings' => [
                'view',
                'edit',
            ],

        ];

        // ==========================================
        // CREATE PERMISSIONS
        // ==========================================

        foreach ($modules as $module => $actions) {

            foreach ($actions as $action) {

                Permission::firstOrCreate([
                    'name' => $module . '.' . $action,
                    'guard_name' => 'web',
                ]);

            }

        }

        // ==========================================
        // RESET PERMISSION CACHE
        // ==========================================

        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();
    }
}
