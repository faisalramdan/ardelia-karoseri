<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Menu utama
        $menus = [
            [
                'name' => 'Dashboard',
                'icon' => 'solar:widget-5-bold',
                'url' => 'dashboard',
                'sort' => 1,
                'children' => [],
            ],
            [
                'name' => 'Master Data',
                'icon' => 'solar:database-bold',
                'url' => null,
                'sort' => 2,
                'children' => [
                    ['name' => 'Master Barang', 'icon' => 'solar:box-bold', 'url' => 'items.index', 'sort' => 1],
                    ['name' => 'Master Kriteria', 'icon' => 'solar:tag-bold', 'url' => 'criterias.index', 'sort' => 2],
                    ['name' => 'Master Satuan', 'icon' => 'solar:ruler-bold', 'url' => 'units.index', 'sort' => 3],
                ],
            ],
            [
                'name' => 'Gudang',
                'icon' => 'solar:box-bold',
                'url' => null,
                'sort' => 3,
                'children' => [],
            ],
            [
                'name' => 'Pembelian',
                'icon' => 'solar:cart-large-2-bold',
                'url' => null,
                'sort' => 4,
                'children' => [],
            ],
            [
                'name' => 'Penjualan',
                'icon' => 'solar:shop-2-bold',
                'url' => null,
                'sort' => 5,
                'children' => [],
            ],
            [
                'name' => 'Finance',
                'icon' => 'solar:wallet-money-bold',
                'url' => null,
                'sort' => 6,
                'children' => [],
            ],
            [
                'name' => 'Pengaturan',
                'icon' => 'solar:settings-bold',
                'url' => null,
                'sort' => 7,
                'children' => [
                    ['name' => 'Users', 'icon' => 'solar:users-group-rounded-bold', 'url' => 'users.index', 'sort' => 1],
                    ['name' => 'Roles', 'icon' => 'solar:shield-user-bold', 'url' => 'roles.index', 'sort' => 2],
                    ['name' => 'Permissions', 'icon' => 'solar:lock-keyhole-bold', 'url' => 'permissions.index', 'sort' => 3],
                    ['name' => 'Login Logs', 'icon' => 'solar:login-2-bold', 'url' => 'login-logs.index', 'sort' => 4],
                    ['name' => 'Activity Logs', 'icon' => 'solar:clipboard-list-bold', 'url' => 'activity-logs.index', 'sort' => 5],
                ],
            ],
        ];

        foreach ($menus as $menu) {
            $children = $menu['children'];

            // Simpan menu utama
            $parentId = DB::table('menus')
                ->where('name', $menu['name'])
                ->whereNull('parent_id')
                ->value('id');

            if (!$parentId) {
                $parentId = DB::table('menus')->insertGetId([
                    'name' => $menu['name'],
                    'icon' => $menu['icon'],
                    'url' => $menu['url'],
                    'sort' => $menu['sort'],
                    'parent_id' => null,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Simpan submenu
            foreach ($children as $child) {
                $exists = DB::table('menus')
                    ->where('name', $child['name'])
                    ->where('parent_id', $parentId)
                    ->exists();

                if (!$exists) {
                    DB::table('menus')->insert([
                        'name' => $child['name'],
                        'icon' => $child['icon'],
                        'url' => $child['url'],
                        'sort' => $child['sort'],
                        'parent_id' => $parentId,
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}