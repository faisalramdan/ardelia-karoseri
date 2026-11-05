<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;


class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with([
            'roles',
            'lastLogin',
            'creator',
            'updater',
        ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->whereHas('roles', function ($q) use ($request) {
                    $q->where('roles.id', $request->role);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $roles = Role::orderBy('name')->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = $this->getAssignableRoles();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        // Ambil Role yang boleh diberikan oleh user login
        $allowedRoles = $this->getAssignableRoles()
            ->pluck('name')
            ->toArray();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                'exists:roles,name',
                Rule::in($allowedRoles),
            ],
        ], [
            'role.in' => 'Anda tidak memiliki hak untuk memberikan Role tersebut.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        // Load relasi yang dibutuhkan
        $user->load([
            'roles',
            'creator',
            'updater',
        ]);
        // Administrator tidak boleh melihat detail akun Super Admin
        if (
            $user->hasRole('Super Admin') &&
            !auth()->user()->hasRole('Super Admin')
        ) {
            abort(403, 'Anda tidak memiliki akses untuk melihat User Super Admin.');
        }

        $user->load('roles');

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        // Administrator tidak boleh mengedit akun Super Admin
        if (
            $user->hasRole('Super Admin') &&
            !auth()->user()->hasRole('Super Admin')
        ) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit User Super Admin.');
        }

        $roles = $this->getAssignableRoles();

        $selectedRole = $user->roles->first()?->name;

        return view('users.edit', compact(
            'user',
            'roles',
            'selectedRole'
        ));
    }

    public function update(Request $request, User $user)
    {
        // Administrator tidak boleh mengubah akun Super Admin
        if (
            $user->hasRole('Super Admin') &&
            !auth()->user()->hasRole('Super Admin')
        ) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah User Super Admin.');
        }

        // Ambil Role yang boleh diberikan
        $allowedRoles = $this->getAssignableRoles()
            ->pluck('name')
            ->toArray();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                'exists:roles,name',
                Rule::in($allowedRoles),
            ],
        ], [
            'role.in' => 'Anda tidak memiliki hak untuk memberikan Role tersebut.',
        ]);

        // User tidak boleh mengganti Role akunnya sendiri
        if (
            auth()->id() === $user->id &&
            $user->roles->first()?->name !== $validated['role']
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mengubah Role akun sendiri.');
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        $user->syncRoles([$validated['role']]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        // User Super Admin tidak boleh dihapus
        if ($user->hasRole('Super Admin')) {
            return redirect()
                ->route('users.index')
                ->with('error', 'User Super Admin tidak boleh dihapus.');
        }

        // User tidak boleh menghapus akunnya sendiri
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    private function getAssignableRoles()
    {
        $user = auth()->user();

        // Super Admin boleh memberikan semua Role
        if ($user->hasRole('Super Admin')) {
            return Role::with('permissions')
                ->orderBy('name')
                ->get();
        }

        // Ambil seluruh permission milik user yang login
        $userPermissions = $user->getAllPermissions()
            ->pluck('name')
            ->unique();

        // Role Super Admin tidak boleh diberikan
        $roles = Role::with('permissions')
            ->where('name', '!=', 'Super Admin')
            ->orderBy('name')
            ->get();

        // Hanya tampilkan Role yang permission-nya
        // seluruhnya dimiliki oleh user yang login
        return $roles->filter(function ($role) use ($userPermissions) {
            $rolePermissions = $role->permissions->pluck('name');

            return $rolePermissions->diff($userPermissions)->isEmpty();
        })->values();
    }
}