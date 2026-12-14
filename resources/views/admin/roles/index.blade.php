@extends('layouts.admin')

@section('title', 'Role Management')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Role Management</h4>
                <p class="text-muted mb-0">Manage user roles and permissions.</p>
            </div>

            @can('roles.create')
                <a href="{{ route('roles.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Role
                </a>
            @endcan
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th width="60">SL</th>
                                <th>Role Name</th>
                                <th>Permissions</th>
                                <th>Users</th>
                                <th>Guard</th>
                                <th width="150">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($roles as $role)
                                <tr>
                                    <td>
                                        {{ $roles->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <strong>{{ ucfirst($role->name) }}</strong>

                                        @if ($role->name === 'superadmin')
                                            <span class="badge bg-danger ms-1">Superadmin</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $role->permissions_count }} Permissions
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-success">
                                            {{ $role->users_count }} Users
                                        </span>
                                    </td>

                                    <td>{{ $role->guard_name }}</td>

                                    <td>
                                        @can('roles.edit')
                                            <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-primary"
                                                title="Edit Role">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan

                                        @can('roles.delete')
                                            @if ($role->name !== 'superadmin')
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Are you sure you want to delete this role?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete Role">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        No roles found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    {{ $roles->links() }}
                </div>

            </div>
        </div>

    </div>
@endsection
