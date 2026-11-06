<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\ActivityLog;

class RoleController extends Controller
{
    /**
     * Menampilkan daftar Role.
     */
    public function index()
    {
        $roles = Role::with([
            'permissions',
            'creator',
            'updater',
        ])
            ->withCount('users')
            ->orderBy('name')
            ->paginate(10);

        return view('roles.index', compact('roles'));
    }

    /**
     * Form tambah Role.
     */
    public function create()
    {
        $groupedPermissions = $this->getGroupedPermissions();

        return view('roles.create', compact('groupedPermissions'));
    }

    /**
     * Menyimpan Role baru.
     */
    public function store(Request $request)
    {
        $allowedPermissions = $this->getAllowedPermissionNames();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'string',
                'exists:permissions,name',
                Rule::in($allowedPermissions),
            ],
        ], [
            'permissions.*.in' => 'Anda tidak memiliki hak untuk memberikan permission tersebut.',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        $newPermissions = $validated['permissions'] ?? [];

        $role->syncPermissions($newPermissions);

        $this->logPermissionChanges(
            $role,
            [],
            $newPermissions
        );

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail Role.
     */
    public function show(Role $role)
    {
        if (
            $role->name === 'Super Admin' &&
            !auth()->user()->hasRole('Super Admin')
        ) {
            abort(403, 'Anda tidak memiliki akses untuk melihat Role Super Admin.');
        }

        $role->load('permissions');

        return view('roles.show', compact('role'));
    }

    /**
     * Form edit Role dan Permission.
     */
    public function edit(Role $role)
    {
        // Hanya Super Admin yang boleh mengedit Role Super Admin
        if (
            $role->name === 'Super Admin' &&
            !auth()->user()->hasRole('Super Admin')
        ) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah Role Super Admin.');
        }

        $groupedPermissions = $this->getGroupedPermissions();

        $selectedPermissions = $role->permissions
            ->pluck('name')
            ->toArray();

        return view('roles.edit', compact(
            'role',
            'groupedPermissions',
            'selectedPermissions'
        ));
    }

    /**
     * Memperbarui Role dan Permission.
     */
    public function update(Request $request, Role $role)
    {
        if (
            $role->name === 'Super Admin' &&
            !auth()->user()->hasRole('Super Admin')
        ) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah Role Super Admin.');
        }

        $allowedPermissions = $this->getAllowedPermissionNames();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')->ignore($role->id),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'string',
                'exists:permissions,name',
                Rule::in($allowedPermissions),
            ],
        ], [
            'permissions.*.in' => 'Anda tidak memiliki hak untuk memberikan permission tersebut.',
        ]);

        // Ambil permission lama sebelum diperbarui
        $oldPermissions = $role->permissions
            ->pluck('name')
            ->toArray();

        // Ambil permission baru dari form
        $newPermissions = $validated['permissions'] ?? [];

        // Update nama Role
        $role->update([
            'name' => $validated['name'],
        ]);

        // Sinkronisasi Permission
        $role->syncPermissions($newPermissions);

        // Catat perubahan Permission
        $this->logPermissionChanges(
            $role,
            $oldPermissions,
            $newPermissions
        );

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Menghapus Role.
     */
    public function destroy(Role $role)
    {
        // Role Super Admin hanya boleh dikelola oleh Super Admin
        if (
            $role->name === 'Super Admin' &&
            !auth()->user()->hasRole('Super Admin')
        ) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus Role Super Admin.');
        }

        // Role Super Admin tidak boleh dihapus oleh siapa pun
        if ($role->name === 'Super Admin') {
            return redirect()
                ->route('roles.index')
                ->with('error', 'Role Super Admin tidak boleh dihapus.');
        }

        // Role yang masih digunakan user tidak boleh dihapus
        if ($role->users()->exists()) {
            return redirect()
                ->route('roles.index')
                ->with('error', 'Role masih digunakan oleh User.');
        }

        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }

    /**
     * Mengelompokkan Permission berdasarkan Menu.
     */
    private function getGroupedPermissions()
    {
        $user = auth()->user();

        // Super Admin dapat melihat seluruh permission
        if ($user->hasRole('Super Admin')) {
            $permissions = Permission::where('guard_name', 'web')
                ->orderBy('name')
                ->get();
        } else {
            // Role lain hanya melihat permission miliknya sendiri
            $permissions = $user->getAllPermissions()
                ->where('guard_name', 'web')
                ->sortBy('name');
        }

        $menus = Menu::whereNotNull('url')->get();
        $grouped = [];

        foreach ($permissions as $permission) {
            $parts = explode('.', $permission->name);
            $module = $parts[0];

            $menu = $menus->first(function ($menu) use ($module) {
                return explode('.', $menu->url)[0] === $module;
            });

            $menuName = $menu?->name ?? ucfirst($module);

            $grouped[$menuName][] = $permission;
        }

        $unusedPermissions = $this->getUnusedPermissionNames();

        foreach ($grouped as $menuName => $permissions) {
            $grouped[$menuName] = collect($permissions)
                ->reject(function ($permission) use ($unusedPermissions) {
                    return in_array($permission->name, $unusedPermissions);
                })
                ->values()
                ->all();
        }
        return $grouped;
    }

    private function getAllowedPermissionNames(): array
    {
        $user = auth()->user();

        $unusedPermissions = $this->getUnusedPermissionNames();

        // Super Admin boleh memberikan seluruh permission yang digunakan
        if ($user->hasRole('Super Admin')) {
            return Permission::where('guard_name', 'web')
                ->whereNotIn('name', $unusedPermissions)
                ->pluck('name')
                ->toArray();
        }

        // Role lain hanya boleh memberikan permission miliknya sendiri
        return $user->getAllPermissions()
            ->where('guard_name', 'web')
            ->whereNotIn('name', $unusedPermissions)
            ->pluck('name')
            ->toArray();
    }

    private function getUnusedPermissionNames(): array
    {
        return [
            // Master Barang
            'items.detail',
            'items.approval',

            // Master Kriteria
            'criterias.detail',
            'criterias.approval',

            // Master Satuan
            'units.detail',
            'units.approval',

            // Users
            'users.detail',
            'users.approval',

            // Roles
            'roles.approval',

            // Permissions - tidak dikelola melalui Role Management
            'permissions.view',
            'permissions.detail',
            'permissions.create',
            'permissions.edit',
            'permissions.delete',
            'permissions.approval',
        ];
    }
    /**
     * Mencatat perubahan Permission pada Role.
     */
    private function logPermissionChanges(
        Role $role,
        array $oldPermissions,
        array $newPermissions
    ): void {
        $assigned = array_diff($newPermissions, $oldPermissions);
        $revoked = array_diff($oldPermissions, $newPermissions);

        if (!empty($assigned)) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'log_name' => 'Role',
                'description' => 'Permission Assigned',
                'subject_type' => Role::class,
                'subject_id' => $role->id,
                'properties' => [
                    'role' => $role->name,
                    'permissions' => array_values($assigned),
                ],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }

        if (!empty($revoked)) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'log_name' => 'Role',
                'description' => 'Permission Revoked',
                'subject_type' => Role::class,
                'subject_id' => $role->id,
                'properties' => [
                    'role' => $role->name,
                    'permissions' => array_values($revoked),
                ],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
    }
}