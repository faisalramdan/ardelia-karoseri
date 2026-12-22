<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Role;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    private const SUPER_ADMIN = 'Super Admin';

    private const GUARD_NAME = 'web';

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
            ->where('guard_name', self::GUARD_NAME)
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

        return view('roles.create', compact(
            'groupedPermissions'
        ));
    }

    /**
     * Menyimpan Role baru.
     */
    public function store(Request $request)
    {
        $allowedPermissions = $this->getAllowedPermissionNames();

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name'),
            ],

            'permissions' => [
                'nullable',
                'array',
            ],

            'permissions.*' => [
                'string',
                'distinct',
                Rule::exists('permissions', 'name')
                    ->where('guard_name', self::GUARD_NAME),
                Rule::in($allowedPermissions),
            ],

        ], [

            'name.required' =>
                'Nama Role wajib diisi.',

            'name.unique' =>
                'Nama Role sudah digunakan.',

            'permissions.*.in' =>
                'Anda tidak memiliki hak untuk memberikan permission tersebut.',

            'permissions.*.exists' =>
                'Permission tidak ditemukan atau tidak valid.',

        ]);

        // Proteksi nama Super Admin

        $this->ensureRoleNameAllowed(
            $validated['name']
        );

        DB::transaction(function () use ($validated) {

            // Membuat Role

            $role = Role::create([

                'name' => $validated['name'],

                'guard_name' => self::GUARD_NAME,

            ]);

            // Ambil permission baru

            $newPermissions = array_values(
                array_unique(
                    $validated['permissions'] ?? []
                )
            );

            // Sinkronisasi permission

            $role->syncPermissions($newPermissions);

            // Catat perubahan permission

            $this->logPermissionChanges(
                $role,
                [],
                $newPermissions
            );

        });

        $this->resetPermissionCache();

        return redirect()
            ->route('roles.index')
            ->with(
                'success',
                'Role berhasil ditambahkan.'
            );
    }

    /**
     * Menampilkan detail Role.
     */
    public function show(Role $role)
    {
        $this->ensureValidGuard($role);

        // Hanya Super Admin yang dapat melihat
        // detail Role Super Admin

        if (
            $this->isSuperAdminRole($role) &&
            !$this->isSuperAdminUser()
        ) {

            abort(
                403,
                'Anda tidak memiliki akses untuk melihat Role Super Admin.'
            );

        }

        $role->load([
            'permissions',
            'creator',
            'updater',
        ]);

        return view('roles.show', compact('role'));
    }

    /**
     * Form edit Role dan Permission.
     */
    public function edit(Role $role)
    {
        // Proteksi pengelolaan Role

        $this->ensureCanManageRole($role);

        $groupedPermissions = $this->getGroupedPermissions();

        $selectedPermissions = $role->permissions
            ->pluck('name')
            ->toArray();

        // Informasi proteksi Super Admin
        // Dapat digunakan pada Blade Edit

        $isProtectedRole = $this->isSuperAdminRole($role);

        return view('roles.edit', compact(

            'role',

            'groupedPermissions',

            'selectedPermissions',

            'isProtectedRole',

        ));
    }

    /**
     * Memperbarui Role dan Permission.
     */
    public function update(Request $request, Role $role)
    {
        // Proteksi pengelolaan Role

        $this->ensureCanManageRole($role);

        $allowedPermissions = $this->getAllowedPermissionNames();

        $validated = $request->validate([

            'name' => [

                'required',

                'string',

                'max:255',

                Rule::unique('roles', 'name')
                    ->ignore($role->id),

            ],

            'permissions' => [
                'nullable',
                'array',
            ],

            'permissions.*' => [

                'string',

                'distinct',

                Rule::exists('permissions', 'name')
                    ->where('guard_name', self::GUARD_NAME),

                Rule::in($allowedPermissions),

            ],

        ], [

            'name.required' =>
                'Nama Role wajib diisi.',

            'name.unique' =>
                'Nama Role sudah digunakan.',

            'permissions.*.in' =>
                'Anda tidak memiliki hak untuk memberikan permission tersebut.',

            'permissions.*.exists' =>
                'Permission tidak ditemukan atau tidak valid.',

        ]);

        DB::transaction(function () use ($role, $validated) {

            // ==========================================
            // LOCK ROLE
            // ==========================================

            $role = Role::query()
                ->lockForUpdate()
                ->findOrFail($role->id);

            // Pemeriksaan ulang setelah lock

            $this->ensureCanManageRole($role);

            // ==========================================
            // PERMISSION LAMA
            // ==========================================

            $oldPermissions = $role->permissions()
                ->pluck('name')
                ->toArray();

            // ==========================================
            // PROTEKSI SUPER ADMIN
            // ==========================================

            if ($this->isSuperAdminRole($role)) {

                // Nama Super Admin tidak dapat diubah

                if (
                    $validated['name'] !== self::SUPER_ADMIN
                ) {

                    throw ValidationException::withMessages([

                        'name' =>
                            'Nama Role Super Admin tidak dapat diubah.',

                    ]);

                }

                // Super Admin selalu memiliki
                // seluruh permission guard web

                $newPermissions = Permission::query()
                    ->where(
                        'guard_name',
                        self::GUARD_NAME
                    )
                    ->pluck('name')
                    ->toArray();

            } else {

                // Role lain tidak boleh menggunakan
                // nama Super Admin

                $this->ensureRoleNameAllowed(
                    $validated['name']
                );

                // ==========================================
                // PERMISSION YANG BOLEH DIKELOLA
                // ==========================================

                $allowedPermissions = $this
                    ->getAllowedPermissionNames();

                $submittedPermissions = array_values(
                    array_unique(
                        $validated['permissions'] ?? []
                    )
                );

                // Pemeriksaan ulang permission
                // yang dikirim melalui form

                $unauthorizedPermissions = array_diff(

                    $submittedPermissions,

                    $allowedPermissions

                );

                if (!empty($unauthorizedPermissions)) {

                    throw ValidationException::withMessages([

                        'permissions' =>
                            'Terdapat permission yang tidak boleh Anda kelola.',

                    ]);

                }

                // ==========================================
                // PERTAHANKAN PERMISSION TERLINDUNGI
                // ==========================================

                $protectedPermissions = array_diff(

                    $oldPermissions,

                    $allowedPermissions

                );

                // Gabungkan permission terlindungi
                // dengan permission baru dari form

                $newPermissions = array_values(

                    array_unique(

                        array_merge(

                            $protectedPermissions,

                            $submittedPermissions

                        )

                    )

                );

            }

            // ==========================================
            // UPDATE ROLE
            // ==========================================

            $role->fill([

                'name' => $validated['name'],

            ]);

            if ($role->isDirty()) {

                $role->save();

            }

            // ==========================================
            // SINKRONISASI PERMISSION
            // ==========================================

            $role->syncPermissions($newPermissions);

            // Update tracking ketika hanya permission
            // yang mengalami perubahan

            $assigned = array_diff(
                $newPermissions,
                $oldPermissions
            );

            $revoked = array_diff(
                $oldPermissions,
                $newPermissions
            );

            if (
                !empty($assigned) ||
                !empty($revoked)
            ) {

                $role->updated_by = auth()->id();

                $role->save();

                $role->touch();

            }

            // ==========================================
            // ACTIVITY LOG PERMISSION
            // ==========================================

            $this->logPermissionChanges(

                $role,

                $oldPermissions,

                $newPermissions

            );

        });

        $this->resetPermissionCache();

        return redirect()
            ->route('roles.index')
            ->with(
                'success',
                'Role berhasil diperbarui.'
            );
    }

    /**
     * Menghapus Role.
     */
    public function destroy(Role $role)
    {
        // Proteksi pengelolaan Role

        $this->ensureCanManageRole($role);

        // Super Admin tidak dapat dihapus

        if ($this->isSuperAdminRole($role)) {

            return redirect()
                ->route('roles.index')
                ->with(
                    'error',
                    'Role Super Admin tidak boleh dihapus.'
                );

        }

        DB::transaction(function () use ($role) {

            // Lock Role

            $role = Role::query()
                ->lockForUpdate()
                ->findOrFail($role->id);

            // Pemeriksaan ulang setelah lock

            $this->ensureCanManageRole($role);

            // Proteksi Super Admin

            if ($this->isSuperAdminRole($role)) {

                throw ValidationException::withMessages([

                    'role' =>
                        'Role Super Admin tidak boleh dihapus.',

                ]);

            }

            // Role yang masih digunakan User
            // tidak dapat dihapus

            if ($role->users()->exists()) {

                throw ValidationException::withMessages([

                    'role' =>
                        'Role masih digunakan oleh User dan tidak dapat dihapus.',

                ]);

            }

            // Hapus Role

            $role->delete();

        });

        $this->resetPermissionCache();

        return redirect()
            ->route('roles.index')
            ->with(
                'success',
                'Role berhasil dihapus.'
            );
    }

    /**
     * Mengelompokkan Permission berdasarkan Menu.
     */
    private function getGroupedPermissions(): array
    {
        $allowedPermissions = $this
            ->getAllowedPermissionNames();

        // Ambil permission yang boleh dikelola

        $permissions = Permission::query()

            ->where(
                'guard_name',
                self::GUARD_NAME
            )

            ->whereIn(
                'name',
                $allowedPermissions
            )

            ->orderBy('name')

            ->get();

        // Ambil menu dari database

        $menus = Menu::query()
            ->whereNotNull('url')
            ->orderBy('sort')
            ->get();

        // Mapping nama modul jika menu
        // belum tersedia pada database

        $moduleLabels = [

            'dashboard' => 'Dashboard',

            'items' => 'Master Barang',

            'criterias' => 'Master Kriteria',

            'units' => 'Master Satuan',

            'customers' => 'Master Customer',

            'suppliers' => 'Master Supplier',

            'pics' => 'Master PIC',

            'projects' => 'Master Project',

            'job-orders' => 'Job Order',

            'users' => 'Data User',

            'roles' => 'Role Management',

            'login-logs' => 'Login Logs',

            'activity-logs' => 'Activity Logs',

            'website-settings' => 'Website Setting',

        ];

        $grouped = [];

        foreach ($permissions as $permission) {

            $parts = explode(
                '.',
                $permission->name,
                2
            );

            $module = $parts[0];

            // Cari menu berdasarkan prefix route

            $menu = $menus->first(
                function ($menu) use ($module) {

                    return explode(
                        '.',
                        $menu->url
                    )[0] === $module;

                }
            );

            // Prioritas nama dari database menu

            $menuName = $menu?->name

                ?? $moduleLabels[$module]

                ?? ucwords(
                    str_replace('-', ' ', $module)
                );

            $grouped[$menuName][] = $permission;

        }

        // ==========================================
        // URUTAN ACTION PERMISSION
        // ==========================================

        $actionOrder = [

            'view' => 1,

            'detail' => 2,

            'create' => 3,

            'edit' => 4,

            'delete' => 5,

            'approval' => 6,

            'complete' => 7,

            'cancel' => 8,

            'print' => 9,

            'view-price' => 10,

            'edit-price' => 11,

        ];

        // Urutkan permission pada setiap grup

        foreach ($grouped as $menuName => $permissions) {

            $grouped[$menuName] = collect($permissions)

                ->sortBy(function ($permission) use ($actionOrder) {

                    $parts = explode(
                        '.',
                        $permission->name,
                        2
                    );

                    $action = $parts[1] ?? '';

                    return $actionOrder[$action] ?? 999;

                })

                ->values()

                ->all();

        }

        return $grouped;
    }

    /**
     * Mendapatkan daftar permission yang boleh dikelola.
     */
    private function getAllowedPermissionNames(): array
    {
        $user = auth()->user();

        $unusedPermissions = $this
            ->getUnusedPermissionNames();

        // Super Admin boleh memberikan seluruh
        // permission yang digunakan

        if ($this->isSuperAdminUser()) {

            return Permission::query()

                ->where(
                    'guard_name',
                    self::GUARD_NAME
                )

                ->whereNotIn(
                    'name',
                    $unusedPermissions
                )

                ->pluck('name')

                ->toArray();

        }

        // User lain hanya dapat memberikan
        // permission yang dimilikinya sendiri

        return $user->getAllPermissions()

            ->where(
                'guard_name',
                self::GUARD_NAME
            )

            ->whereNotIn(
                'name',
                $unusedPermissions
            )

            ->pluck('name')

            ->toArray();
    }

    /**
     * Daftar permission yang tidak digunakan
     * pada halaman Role Management.
     */
    private function getUnusedPermissionNames(): array
    {
        return [

            // MASTER BARANG

            'items.detail',

            'items.approval',

            // MASTER KRITERIA

            'criterias.detail',

            'criterias.approval',

            // MASTER SATUAN

            'units.detail',

            'units.approval',

            // USERS

            'users.detail',

            'users.approval',

            // ROLES

            'roles.approval',

            // PERMISSIONS
            // Tidak dikelola melalui Role Management

            'permissions.view',

            'permissions.detail',

            'permissions.create',

            'permissions.edit',

            'permissions.delete',

            'permissions.approval',

            // MASTER PIC
            'pics.approval',

            // MASTER PROJECT
            'projects.approval',

        ];
    }

    /**
     * Memeriksa apakah user adalah Super Admin.
     */
    private function isSuperAdminUser(): bool
    {
        return auth()->user()?->hasRole(

            self::SUPER_ADMIN,

            self::GUARD_NAME

        ) ?? false;
    }

    /**
     * Memeriksa apakah Role adalah Super Admin.
     */
    private function isSuperAdminRole(Role $role): bool
    {
        return $role->name === self::SUPER_ADMIN

            && $role->guard_name === self::GUARD_NAME;
    }

    /**
     * Memastikan Role menggunakan guard yang sesuai.
     */
    private function ensureValidGuard(Role $role): void
    {
        abort_unless(

            $role->guard_name === self::GUARD_NAME,

            404

        );
    }

    /**
     * Proteksi penggunaan nama Super Admin.
     */
    private function ensureRoleNameAllowed(
        string $name
    ): void {

        if (
            strcasecmp(
                trim($name),
                self::SUPER_ADMIN
            ) === 0
        ) {

            throw ValidationException::withMessages([

                'name' =>
                    'Nama Super Admin merupakan nama Role yang dilindungi sistem.',

            ]);

        }
    }

    /**
     * Memastikan user memiliki hak untuk mengelola Role.
     */
    private function ensureCanManageRole(Role $role): void
    {
        $this->ensureValidGuard($role);

        // Super Admin boleh mengelola seluruh Role

        if ($this->isSuperAdminUser()) {

            return;

        }

        // User lain tidak boleh mengelola Super Admin

        abort_if(

            $this->isSuperAdminRole($role),

            403,

            'Anda tidak memiliki akses untuk mengelola Role Super Admin.'

        );

        // ==========================================
        // PERMISSION USER SAAT INI
        // ==========================================

        $userPermissions = auth()->user()

            ->getAllPermissions()

            ->where(
                'guard_name',
                self::GUARD_NAME
            )

            ->pluck('name')

            ->toArray();

        // ==========================================
        // PERMISSION ROLE YANG AKAN DIKELOLA
        // ==========================================

        $rolePermissions = $role->permissions()

            ->where(
                'guard_name',
                self::GUARD_NAME
            )

            ->pluck('name')

            ->toArray();

        // Cari permission Role yang tidak dimiliki user

        $higherPermissions = array_diff(

            $rolePermissions,

            $userPermissions

        );

        // User tidak boleh mengelola Role
        // yang memiliki permission di luar hak aksesnya

        abort_if(

            !empty($higherPermissions),

            403,

            'Anda tidak memiliki akses untuk mengelola Role yang memiliki permission di luar hak akses Anda.'

        );
    }

    /**
     * Membersihkan cache permission Spatie.
     */
    private function resetPermissionCache(): void
    {
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }

    /**
     * Mencatat perubahan Permission pada Role.
     */
    private function logPermissionChanges(
        Role $role,
        array $oldPermissions,
        array $newPermissions
    ): void {

        $assigned = array_diff(

            $newPermissions,

            $oldPermissions

        );

        $revoked = array_diff(

            $oldPermissions,

            $newPermissions

        );

        // ==========================================
        // PERMISSION ASSIGNED
        // ==========================================

        if (!empty($assigned)) {

            ActivityLog::create([

                'user_id' => auth()->id(),

                'log_name' => 'Role',

                'description' => 'Permission Assigned',

                'subject_type' => Role::class,

                'subject_id' => $role->id,

                'properties' => [

                    'role' => $role->name,

                    'permissions' => array_values(
                        $assigned
                    ),

                ],

                'ip_address' => request()->ip(),

                'user_agent' => request()->userAgent(),

            ]);

        }

        // ==========================================
        // PERMISSION REVOKED
        // ==========================================

        if (!empty($revoked)) {

            ActivityLog::create([

                'user_id' => auth()->id(),

                'log_name' => 'Role',

                'description' => 'Permission Revoked',

                'subject_type' => Role::class,

                'subject_id' => $role->id,

                'properties' => [

                    'role' => $role->name,

                    'permissions' => array_values(
                        $revoked
                    ),

                ],

                'ip_address' => request()->ip(),

                'user_agent' => request()->userAgent(),

            ]);

        }
    }
}
