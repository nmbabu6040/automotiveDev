@extends('layouts.admin')

@section('title', 'Edit Role')

@section('content')
    @php
        $isSuperadmin = auth()->user()->hasRole('superadmin');
        $isProtectedRole = $role->name === 'superadmin' && !$isSuperadmin;
    @endphp
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Edit Role</h4>
                <p class="text-muted mb-0">Update role information and permissions.</p>
            </div>

            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Roles
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label">Role Name *</label>

                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $role->name) }}" {{ $role->name === 'superadmin' ? 'readonly' : '' }}
                            required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Assign Permissions</h5>

                        <div>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="selectAllPermissions">
                                Select All
                            </button>

                            <button type="button" class="btn btn-sm btn-outline-secondary" id="clearAllPermissions">
                                Clear All
                            </button>
                        </div>
                    </div>

                    @if ($isProtectedRole)
                        <div class="alert alert-warning">
                            Superadmin permissions cannot be modified by other users.
                        </div>
                    @endif

                    <div class="row">

                        @foreach ($permissions as $group => $groupPermissions)
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="card h-100 border">

                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <strong>{{ ucfirst(str_replace('-', ' ', $group)) }}</strong>

                                        <input type="checkbox" class="form-check-input group-checkbox"
                                            data-group="{{ $group }}" {{ $isProtectedRole ? 'disabled' : '' }}>
                                    </div>

                                    <div class="card-body">

                                        @foreach ($groupPermissions as $permission)
                                            <div class="form-check mb-2">

                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                    name="permissions[]" value="{{ $permission->name }}"
                                                    id="permission_{{ $permission->id }}" data-group="{{ $group }}"
                                                    {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                                    {{ $isProtectedRole ? 'disabled' : '' }}>

                                                <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                    {{ ucfirst(str_replace(['.', '-', '_'], ' ', $permission->name)) }}
                                                </label>

                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    @error('permissions')
                        <div class="text-danger mb-3">{{ $message }}</div>
                    @enderror

                    @if (!$isProtectedRole)
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Role
                        </button>
                    @endif

                </form>

            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('selectAllPermissions')?.addEventListener('click', function() {
            document.querySelectorAll('.permission-checkbox:not(:disabled), .group-checkbox:not(:disabled)')
                .forEach(function(checkbox) {
                    checkbox.checked = true;
                });
        });

        document.getElementById('clearAllPermissions')?.addEventListener('click', function() {
            document.querySelectorAll('.permission-checkbox:not(:disabled), .group-checkbox:not(:disabled)')
                .forEach(function(checkbox) {
                    checkbox.checked = false;
                });
        });

        document.querySelectorAll('.group-checkbox').forEach(function(groupCheckbox) {
            groupCheckbox.addEventListener('change', function() {
                let group = this.dataset.group;

                document.querySelectorAll('.permission-checkbox[data-group="' + group + '"]:not(:disabled)')
                    .forEach(function(checkbox) {
                        checkbox.checked = groupCheckbox.checked;
                    });
            });
        });

        document.querySelectorAll('.permission-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                let group = this.dataset.group;
                let groupCheckbox = document.querySelector('.group-checkbox[data-group="' + group + '"]');

                let groupItems = document.querySelectorAll('.permission-checkbox[data-group="' + group +
                    '"]');
                let checkedItems = document.querySelectorAll('.permission-checkbox[data-group="' + group +
                    '"]:checked');

                groupCheckbox.checked = groupItems.length === checkedItems.length;
                groupCheckbox.indeterminate = checkedItems.length > 0 && checkedItems.length < groupItems
                    .length;
            });
        });

        document.querySelectorAll('.group-checkbox').forEach(function(groupCheckbox) {
            let group = groupCheckbox.dataset.group;
            let groupItems = document.querySelectorAll('.permission-checkbox[data-group="' + group + '"]');
            let checkedItems = document.querySelectorAll('.permission-checkbox[data-group="' + group +
                '"]:checked');

            groupCheckbox.checked = groupItems.length === checkedItems.length;
            groupCheckbox.indeterminate = checkedItems.length > 0 && checkedItems.length < groupItems.length;
        });
    </script>
@endpush
