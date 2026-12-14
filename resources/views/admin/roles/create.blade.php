@extends('layouts.admin')

@section('title', 'Create Role')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Create New Role</h4>
                <p class="text-muted mb-0">Create a role and assign permissions.</p>
            </div>

            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Roles
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="{{ route('roles.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label">Role Name *</label>

                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="Example: content-manager" required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Use lowercase letters, numbers and hyphens.
                        </small>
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

                    <div class="row">

                        @foreach ($permissions as $group => $groupPermissions)
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="card h-100 border">

                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <strong>{{ ucfirst(str_replace('-', ' ', $group)) }}</strong>

                                        <input type="checkbox" class="form-check-input group-checkbox"
                                            data-group="{{ $group }}">
                                    </div>

                                    <div class="card-body">

                                        @foreach ($groupPermissions as $permission)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                    name="permissions[]" value="{{ $permission->name }}"
                                                    id="permission_{{ $permission->id }}" data-group="{{ $group }}"
                                                    {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>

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

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Role
                    </button>

                </form>

            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('selectAllPermissions').addEventListener('click', function() {
            document.querySelectorAll('.permission-checkbox, .group-checkbox').forEach(function(checkbox) {
                checkbox.checked = true;
            });
        });

        document.getElementById('clearAllPermissions').addEventListener('click', function() {
            document.querySelectorAll('.permission-checkbox, .group-checkbox').forEach(function(checkbox) {
                checkbox.checked = false;
            });
        });

        document.querySelectorAll('.group-checkbox').forEach(function(groupCheckbox) {
            groupCheckbox.addEventListener('change', function() {
                let group = this.dataset.group;

                document.querySelectorAll('.permission-checkbox[data-group="' + group + '"]').forEach(
                    function(checkbox) {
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
    </script>
@endpush
