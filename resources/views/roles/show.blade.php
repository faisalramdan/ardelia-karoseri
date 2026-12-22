@extends('layouts.larkon')

@section('title', 'Detail Role')

@section('content')

    @php
        $actor = auth()->user();
        $actorIsSuper = $actor->hasRole('Super Admin', 'web');
        $actorPermissions = $actor->getAllPermissions()->where('guard_name', 'web')->pluck('name')->all();
        $protectedRole = $role->name === 'Super Admin';
                            $canManageRole = $role->guard_name === 'web' && ($actorIsSuper || (!$protectedRole && empty(array_diff($role->permissions->where('guard_name', 'web')->pluck('name')->all(), $actorPermissions))));
        $canEditRole = $canManageRole && $actor->can('roles.edit');
        $menuNames = \App\Models\Menu::whereNotNull('url')->orderBy('sort')->get()->groupBy(fn($menu) => explode('.', $menu->url)[0]);
        $moduleLabels = ['job-orders' => 'Job Order', 'items' => 'Master Barang', 'criterias' => 'Master Kriteria', 'units' => 'Master Satuan', 'customers' => 'Master Customer', 'suppliers' => 'Master Supplier', 'pics' => 'Master PIC', 'projects' => 'Master Project', 'users' => 'Data User', 'roles' => 'Role Management', 'website-settings' => 'Website Setting'];
        $groupedPermissions = $role->permissions
            ->sortBy('name')
            ->groupBy(function ($permission) use ($menuNames, $moduleLabels) {
                $module = explode('.', $permission->name)[0];
                return $menuNames->get($module)?->first()?->name ?? $moduleLabels[$module] ?? ucwords(str_replace('-', ' ', $module));
            });

        $permissionCount = $role->permissions->count();
        $userCount = $role->users()->count();

        $actionLabels = [
            'view' => 'View',
            'create' => 'Create',
            'edit' => 'Edit',
            'update' => 'Update',
            'delete' => 'Delete',
            'detail' => 'Detail',
            'approval' => 'Approval',
            'manage' => 'Manage',
            'complete' => 'Complete',
            'cancel' => 'Cancel',
            'print' => 'Print',
            'view-price' => 'View Price',
            'edit-price' => 'Edit Price',
        ];
    @endphp

    <style>
        .role-info-card,
        .permission-card {
            border: 1px solid #e9edf2;
            border-radius: 12px;
            background: #fff;
        }

        .role-info-card {
            position: sticky;
            top: 20px;
        }

        .permission-group {
            border: 1px solid #e9edf2;
            border-radius: 12px;
            margin-bottom: 18px;
            overflow: hidden;
        }

        .permission-group-header {
            background: #eef2f7;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .permission-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 18px;
            min-height: 95px;
            border: 1px solid #e9edf2;
            border-radius: 10px;
            height: 100%;
            background: #fff;
        }

        .permission-item-title {
            font-weight: 600;
            color: #536579;
            margin-bottom: 5px;
        }

        .permission-item-description {
            font-size: 12px;
            color: #8391a2;
        }

        .permission-count {
            background: #dff7f3;
            color: #13b8a6;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .summary-box {
            border-radius: 12px;
            padding: 20px 10px;
            text-align: center;
        }

        .summary-box.permissions {
            background: #ffe2d5;
            color: #ff6436;
        }

        .summary-box.users {
            background: #eef2f7;
            color: #536579;
        }

        .summary-box h3 {
            margin-bottom: 5px;
        }

        .summary-box small {
            color: #718096;
        }

        .role-name-box {
            background: #f8f9fb;
            border: 1px solid #e9edf2;
            border-radius: 10px;
            padding: 16px;
        }

        .empty-permission {
            border: 1px dashed #d5dce5;
            border-radius: 12px;
            padding: 45px 20px;
            text-align: center;
        }
    </style>

    <div class="container-fluid">

        {{-- PAGE HEADER --}}
        <div class="row align-items-center mb-4">

            <div class="col-md-7">
                <h3 class="mb-1">Role Details</h3>
                <p class="text-muted mb-0">
                    View role information and assigned system permissions.
                </p>
            </div>

            <div class="col-md-5 text-md-end mt-3 mt-md-0">

                <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1"></i>
                    Back to Roles
                </a>

                @if ($canEditRole)
                <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-primary">
                    <i class="ti ti-edit me-1"></i>
                    Edit Role
                </a>
                @endif

            </div>

        </div>

        <div class="row g-4">

            {{-- LEFT: ROLE INFORMATION --}}
            <div class="col-xl-4 col-lg-4">

                <div class="card role-info-card">

                    <div class="card-header py-3">
                        <h5 class="card-title mb-0">
                            <i class="ti ti-shield-lock me-2"></i>
                            Role Information
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold">
                                Role Name
                            </label>

                            <div class="role-name-box">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="ti ti-shield-check text-primary fs-4"></i>

                                    <h5 class="mb-0">
                                        {{ $role->name }}
                                    </h5>
                                    @if ($protectedRole)
                                        <span class="badge bg-info-subtle text-info">Protected Role</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <hr>

                        {{-- AUDIT INFORMATION --}}
                        <h6 class="fw-semibold mb-3">
                            <i class="ti ti-history me-1"></i>
                            Audit Information
                        </h6>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold mb-1">
                                Created By
                            </label>

                            <div class="fw-medium">
                                {{ $role->creator?->name ?? '-' }}
                            </div>

                            <small class="text-muted">
                                {{ $role->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold mb-1">
                                Updated By
                            </label>

                            <div class="fw-medium">
                                {{ $role->updater?->name ?? '-' }}
                            </div>

                            <small class="text-muted">
                                {{ $role->updated_at?->format('d/m/Y H:i:s') ?? '-' }}
                            </small>
                        </div>

                        <hr>

                        <h6 class="fw-semibold mb-3">
                            <i class="ti ti-chart-bar me-1"></i>
                            Role Summary
                        </h6>

                        <div class="row g-3">

                            <div class="col-6">
                                <div class="summary-box permissions">
                                    <h3>{{ $permissionCount }}</h3>
                                    <small>Permissions</small>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="summary-box users">
                                    <h3>{{ $userCount }}</h3>
                                    <small>Users</small>
                                </div>
                            </div>

                        </div>

                        <hr class="my-4">

                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="fw-semibold mb-0">
                                Permission Overview
                            </h6>

                            <span class="permission-count">
                                {{ $groupedPermissions->count() }} Modules
                            </span>
                        </div>

                        @forelse($groupedPermissions as $groupName => $permissions)

                            <div class="d-flex align-items-center justify-content-between mb-3">

                                <div class="d-flex align-items-center gap-2">
                                    <i class="ti ti-folder text-warning fs-5"></i>

                                    <span class="text-muted">
                                        {{ $groupName }}
                                    </span>
                                </div>

                                <span class="badge bg-light text-dark">
                                    {{ $permissions->count() }}
                                </span>

                            </div>

                        @empty

                            <p class="text-muted small mb-0">
                                Belum ada permission yang diberikan.
                            </p>

                        @endforelse

                    </div>

                </div>

            </div>

            {{-- RIGHT: SYSTEM PERMISSIONS --}}
            <div class="col-xl-8 col-lg-8">

                <div class="card permission-card">

                    <div class="card-header py-3">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                            <div>
                                <h5 class="card-title mb-1">
                                    <i class="ti ti-key me-2"></i>
                                    System Permissions
                                </h5>

                                <small class="text-muted">
                                    Permissions assigned to role {{ $role->name }}.
                                </small>
                            </div>

                            <span class="permission-count">
                                {{ $permissionCount }} Permissions Assigned
                            </span>

                        </div>

                    </div>

                    <div class="card-body">

                        @forelse($groupedPermissions as $groupName => $permissions)

                            <div class="permission-group">

                                {{-- GROUP HEADER --}}
                                <div class="permission-group-header">

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                            style="width:38px;height:38px;background:#ffe2d5;color:#ff6436;">

                                            <i class="ti ti-folder fs-5"></i>

                                        </div>

                                        <div>
                                            <h6 class="mb-1 fw-semibold">
                                                {{ $groupName }}
                                            </h6>

                                            <small class="text-muted">
                                                {{ $permissions->count() }} permissions assigned
                                            </small>
                                        </div>

                                    </div>

                                    <span class="permission-count">
                                        {{ $permissions->count() }} assigned
                                    </span>

                                </div>

                                {{-- PERMISSION LIST --}}
                                <div class="p-3">

                                    <div class="row g-3">

                                        @foreach($permissions as $permission)

                                            @php
                                                $parts = explode('.', $permission->name);
                                                $action = $parts[1] ?? $permission->name;

                                                $actionLabel = $actionLabels[$action]
                                                    ?? ucwords(str_replace('-', ' ', $action));
                                            @endphp

                                            <div class="col-xl-4 col-md-6">

                                                <div class="permission-item">

                                                    <div class="text-success fs-5">
                                                        <i class="ti ti-checkbox"></i>
                                                    </div>

                                                    <div>
                                                        <div class="permission-item-title">
                                                            {{ $actionLabel }} {{ $groupName }}
                                                        </div>

                                                        <div class="permission-item-description">
                                                            Access control for
                                                            {{ strtolower($actionLabel) }}
                                                            {{ strtolower($groupName) }}
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                </div>

                            </div>

                        @empty

                            <div class="empty-permission">

                                <i class="ti ti-shield-x fs-1 text-muted"></i>

                                <h5 class="mt-3">
                                    No Permissions Assigned
                                </h5>

                                <p class="text-muted mb-3">
                                    Role ini belum memiliki hak akses.
                                </p>

                                @if ($canEditRole)
                <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-primary">
                                    <i class="ti ti-plus me-1"></i>
                                    Assign Permissions
                                </a>
                @endif

                            </div>

                        @endforelse

                    </div>

                    <div class="card-footer d-flex justify-content-end">

                        @if ($canEditRole)
                <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-primary">
                            <i class="ti ti-edit me-1"></i>
                            Edit Permissions
                        </a>
                @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection