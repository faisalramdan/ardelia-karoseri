<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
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
                    [
                        'name' => 'Master Barang',
                        'icon' => 'solar:box-bold',
                        'url' => 'items.index',
                        'sort' => 1,
                    ],
                    [
                        'name' => 'Master Kriteria',
                        'icon' => 'solar:tag-bold',
                        'url' => 'criterias.index',
                        'sort' => 2,
                    ],
                    [
                        'name' => 'Master Satuan',
                        'icon' => 'solar:ruler-bold',
                        'url' => 'units.index',
                        'sort' => 3,
                    ],
                    [
                        'name' => 'Master Customer',
                        'icon' => null,
                        'url' => 'customers.index',
                        'sort' => 4,
                    ],
                    [
                        'name' => 'Master Supplier',
                        'icon' => null,
                        'url' => 'suppliers.index',
                        'sort' => 5,
                    ],
                    [
                        'name' => 'Master PIC',
                        'icon' => 'solar:user-id-bold',
                        'url' => 'pics.index',
                        'sort' => 6,
                    ],
                    [
                        'name' => 'Master Projects',
                        'icon' => null,
                        'url' => 'projects.index',
                        'sort' => 7,
                    ],
                ],
            ],
            [
                'name' => 'Job Order',
                'icon' => 'solar:clipboard-list-bold',
                'url' => 'job-orders.index',
                'sort' => 3,
                'children' => [],
            ],
            [
                'name' => 'Gudang',
                'icon' => 'solar:box-bold',
                'url' => null,
                'sort' => 4,
                'children' => [],
            ],
            [
                'name' => 'Pembelian',
                'icon' => 'solar:cart-large-2-bold',
                'url' => null,
                'sort' => 5,
                'children' => [],
            ],
            [
                'name' => 'Penjualan',
                'icon' => 'solar:shop-2-bold',
                'url' => null,
                'sort' => 6,
                'children' => [],
            ],
            [
                'name' => 'Finance',
                'icon' => 'solar:wallet-money-bold',
                'url' => null,
                'sort' => 7,
                'children' => [],
            ],
            [
                'name' => 'Pengaturan',
                'icon' => 'solar:settings-bold',
                'url' => null,
                'sort' => 8,
                'children' => [
                    [
                        'name' => 'Users',
                        'icon' => 'solar:users-group-rounded-bold',
                        'url' => 'users.index',
                        'sort' => 1,
                    ],
                    [
                        'name' => 'Roles',
                        'icon' => 'solar:shield-user-bold',
                        'url' => 'roles.index',
                        'sort' => 2,
                    ],
                    [
                        'name' => 'Permissions',
                        'icon' => 'solar:lock-keyhole-bold',
                        'url' => 'permissions.index',
                        'sort' => 3,
                    ],
                    [
                        'name' => 'Login Logs',
                        'icon' => 'solar:login-2-bold',
                        'url' => 'login-logs.index',
                        'sort' => 4,
                    ],
                    [
                        'name' => 'Activity Logs',
                        'icon' => 'solar:clipboard-list-bold',
                        'url' => 'activity-logs.index',
                        'sort' => 5,
                    ],
                    [
                        'name' => 'Website Setting',
                        'icon' => null,
                        'url' => 'website-settings.index',
                        'sort' => 6,
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($menus) {

            foreach ($menus as $menu) {

                // Simpan atau perbarui menu utama
                $parentId = $this->syncMenu($menu);

                // Simpan atau perbarui submenu
                foreach ($menu['children'] as $child) {
                    $this->syncMenu($child, $parentId);
                }
            }
        });
    }

    /**
     * Menambahkan atau memperbarui menu
     * tanpa mengubah ID menu yang sudah tersedia.
     */
    private function syncMenu(
        array $menu,
        ?int $parentId = null
    ): int {
        $query = DB::table('menus')
            ->where('name', $menu['name']);

        if (is_null($parentId)) {
            $query->whereNull('parent_id');
        } else {
            $query->where('parent_id', $parentId);
        }

        $existingMenu = $query->first();

        $data = [
            'name' => $menu['name'],
            'icon' => $menu['icon'],
            'url' => $menu['url'],
            'sort' => $menu['sort'],
            'parent_id' => $parentId,
        ];

        // Perbarui apabila menu sudah tersedia
        if ($existingMenu) {

            DB::table('menus')
                ->where('id', $existingMenu->id)
                ->update(array_merge($data, [
                    'updated_at' => now(),
                ]));

            return (int) $existingMenu->id;
        }

        // Tambahkan apabila menu belum tersedia
        return (int) DB::table('menus')->insertGetId(
            array_merge($data, [
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ])
        );
    }
}