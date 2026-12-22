
@extends('layouts.larkon')

@section('title', 'Edit Role')

@section('content')

@php
    $isProtectedRole = $isProtectedRole ?? ($role->name === 'Super Admin');
    $visiblePermissions = collect($groupedPermissions)->flatten(1)->pluck('name')->all();
    $checkedPermissions = $isProtectedRole
        ? $visiblePermissions
        : (array) old('permissions', session()->hasOldInput() ? [] : $selectedPermissions);
    $hiddenCount = count(array_diff($selectedPermissions, $visiblePermissions));
    $availableCount = collect($groupedPermissions)->flatten(1)->count();
    $selectedCount = collect($groupedPermissions)
        ->flatten(1)
        ->filter(fn($permission) => in_array($permission->name, $checkedPermissions))
        ->count();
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
        cursor: pointer;
    }

    .permission-group-header:hover {
        background: #e8edf4;
    }

    .permission-group-body {
        padding: 20px;
        display: none;
    }

    .permission-group.is-open .permission-group-body {
        display: block;
    }

    .permission-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 18px;
        min-height: 95px;
        border: 1px solid #e9edf2;
        border-radius: 10px;
        cursor: pointer;
        transition: all .2s ease;
        height: 100%;
    }

    .permission-item:hover {
        border-color: #ff8757;
        background: #fffaf7;
    }

    .permission-item:has(.permission-checkbox:checked) {
        border-color: #ff8757;
        background: #fff8f4;
    }

    .permission-checkbox {
        width: 17px;
        height: 17px;
        margin-top: 3px;
        flex-shrink: 0;
        cursor: pointer;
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

    .permission-summary-box {
        border-radius: 12px;
        padding: 20px 10px;
        text-align: center;
    }

    .permission-summary-box.selected {
        background: #ffe2d5;
        color: #ff6436;
    }

    .permission-summary-box.available {
        background: #eef2f7;
        color: #536579;
    }

    .permission-summary-box h3 {
        margin-bottom: 5px;
    }

    .permission-summary-box small {
        color: #718096;
    }

    .permission-guideline {
        background: #ddf4f2;
        color: #245c59;
        border-radius: 12px;
        padding: 18px;
    }

    .group-toggle-icon {
        transition: transform .2s ease;
    }

    .permission-group.is-open .group-toggle-icon {
        transform: rotate(180deg);
    }
</style>

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h3 class="mb-1">Edit Role</h3>
            <p class="text-muted mb-0">
                Update role permissions and access levels for system users.
            </p>
        </div>

        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i>
                Back to Roles
            </a>
        </div>
    </div>

    <form action="{{ route('roles.update', $role->id) }}" method="POST" id="roleForm">
        @csrf
        @method('PUT')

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
                            <label class="form-label fw-semibold">
                                Role Name <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="e.g. Admin Gudang"
                                value="{{ $isProtectedRole ? $role->name : old('name', $role->name) }}"
                                @readonly($isProtectedRole)
                                maxlength="255"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Enter a descriptive name for this role.
                            </small>
                        </div>

                        @if ($isProtectedRole)
                            <div class="alert alert-info small">
                                <i class="ti ti-lock me-1"></i> Protected System Role. Name and permissions cannot be reduced. Saving synchronizes all web permissions.
                            </div>
                        @elseif ($hiddenCount > 0)
                            <div class="alert alert-info small">{{ $hiddenCount }} hidden permission(s) will be retained.</div>
                        @endif
                        <hr>

                        <div class="mb-3">
                            <h6 class="fw-semibold mb-3">
                                <i class="ti ti-shield-check me-1"></i>
                                Permission Summary
                            </h6>

                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="permission-summary-box selected">
                                        <h3 id="selectedCount">{{ $selectedCount }}</h3>
                                        <small>Selected</small>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="permission-summary-box available">
                                        <h3 id="availableCount">{{ $availableCount }}</h3>
                                        <small>Available</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($errors->has('permissions.*'))
                            <div class="alert alert-danger mt-3">{{ $errors->first('permissions.*') }}</div>
                        @endif

                        @error('permissions')
                            <div class="alert alert-danger mt-3">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="permission-guideline mt-5">
                            <div class="d-flex gap-2">
                                <i class="ti ti-info-circle fs-4"></i>

                                <div>
                                    <strong>Permission Guidelines</strong>
                                    <ul class="mb-0 mt-2 ps-3 small">
                                        <li>Grant only necessary permissions.</li>
                                        <li>Review permissions regularly.</li>
                                        <li>Use descriptive role names.</li>
                                        <li>Permissions can be modified later.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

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
                                    Select the permissions this role should have access to.
                                </small>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="button"
                                    class="btn btn-outline-danger btn-sm"
                                    id="expandAll">
                                    Expand All
                                </button>

                                <button type="button"
                                    class="btn btn-outline-secondary btn-sm"
                                    id="collapseAll">
                                    Collapse All
                                </button>
                            </div>

                        </div>
                    </div>

                    <div class="card-body">

                        @foreach($groupedPermissions as $groupName => $permissions)

                            @php
                                $groupId = 'permission_group_' . $loop->index;

                                $groupSelected = collect($permissions)
                                    ->filter(fn($permission) => in_array($permission->name, $checkedPermissions))
                                    ->count();
                            @endphp

                            <div class="permission-group {{ $loop->first ? 'is-open' : '' }}"
                                data-permission-group>

                                {{-- GROUP HEADER --}}
                                <div class="permission-group-header"
                                    data-group-toggle>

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
                                                {{ count($permissions) }} permissions available
                                            </small>
                                        </div>

                                    </div>

                                    <div class="d-flex align-items-center gap-2">

                                        <span class="permission-count" data-group-count>
                                            {{ $groupSelected }} / {{ count($permissions) }} selected
                                        </span>

                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-select-all @disabled($isProtectedRole)>
                                            {{ $groupSelected === count($permissions) && count($permissions) > 0 ? 'Unselect All' : 'Select All' }}
                                        </button>

                                        <i class="ti ti-chevron-down group-toggle-icon"></i>

                                    </div>

                                </div>

                                {{-- GROUP PERMISSIONS --}}
                                <div class="permission-group-body">

                                    <div class="row g-3">

                                        @foreach($permissions as $permission)

                                            @php
                                                $parts = explode('.', $permission->name);
                                                $action = $parts[1] ?? $permission->name;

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

                                                $actionLabel = $actionLabels[$action] ?? ucwords(str_replace('-', ' ', $action));
                                            @endphp

                                            <div class="col-xl-4 col-md-6">

                                                <label class="permission-item"
                                                    for="permission_{{ $permission->id }}">

                                                    <input
                                                        type="checkbox"
                                                        class="form-check-input permission-checkbox"
                                                        name="permissions[]"
                                                        @disabled($isProtectedRole)
                                                        value="{{ $permission->name }}"
                                                        id="permission_{{ $permission->id }}"
                                                        {{ in_array($permission->name, $checkedPermissions) ? 'checked' : '' }}
                                                    >

                                                    <div>
                                                        <div class="permission-item-title">
                                                            <i class="ti ti-shield-check text-danger me-1"></i>
                                                            {{ $actionLabel }} {{ $groupName }}
                                                        </div>

                                                        <div class="permission-item-description">
                                                            @if ($permission->name === 'job-orders.view-price')
                                                                View project prices and restricted documents.
                                                            @elseif ($permission->name === 'job-orders.edit-price')
                                                                Change project prices with View Price access.
                                                            @else
                                                                Access control for {{ strtolower($actionLabel) }} {{ strtolower($groupName) }}
                                                            @endif
                                                        </div>
                                                    </div>

                                                </label>

                                            </div>

                                        @endforeach

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    {{-- FOOTER --}}
                    <div class="card-footer d-flex justify-content-end gap-2 py-3">

                        <a href="{{ route('roles.index') }}" class="btn btn-light">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-1"></i>
                            Save Changes
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const groups = document.querySelectorAll('[data-permission-group]');
    const selectedCount = document.getElementById('selectedCount');

    function updateSummary() {
        let totalSelected = 0;

        document.querySelectorAll('.permission-checkbox').forEach(function (checkbox) {
            if (checkbox.checked) {
                totalSelected++;
            }
        });

        selectedCount.textContent = totalSelected;

        groups.forEach(function (group) {
            const checkboxes = group.querySelectorAll('.permission-checkbox');
            const checked = group.querySelectorAll('.permission-checkbox:checked').length;
            const total = checkboxes.length;

            group.querySelector('[data-group-count]').textContent =
                checked + ' / ' + total + ' selected';

            const selectButton = group.querySelector('[data-select-all]');

            selectButton.textContent =
                selectButton.disabled ? 'Locked' : (checked === total && total > 0 ? 'Unselect All' : 'Select All');
        });
    }

    // Expand / Collapse per module
    groups.forEach(function (group) {

        group.querySelector('[data-group-toggle]').addEventListener('click', function (event) {

            if (event.target.closest('[data-select-all]')) {
                return;
            }

            group.classList.toggle('is-open');
        });

        // Select All / Unselect All per module
        group.querySelector('[data-select-all]').addEventListener('click', function (event) {

            event.stopPropagation();

            const checkboxes = group.querySelectorAll('.permission-checkbox:not(:disabled)');

            const allChecked = Array.from(checkboxes).every(function (checkbox) {
                return checkbox.checked;
            });

            checkboxes.forEach(function (checkbox) {
                checkbox.checked = !allChecked;
            });

            updateSummary();
        });

        // Individual checkbox
        group.querySelectorAll('.permission-checkbox').forEach(function (checkbox) {
            checkbox.addEventListener('change', updateSummary);
        });

    });

    // Expand All
    document.getElementById('expandAll').addEventListener('click', function () {
        groups.forEach(function (group) {
            group.classList.add('is-open');
        });
    });

    // Collapse All
    document.getElementById('collapseAll').addEventListener('click', function () {
        groups.forEach(function (group) {
            group.classList.remove('is-open');
        });
    });

    updateSummary();

});
</script>

@endsection
