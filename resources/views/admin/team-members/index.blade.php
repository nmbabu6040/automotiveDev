@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4>Team Members</h4>
                <p class="text-muted mb-0">Manage management and sales team.</p>
            </div>

            <a href="{{ route('team-members.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Team Member
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Team Type</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($members as $key => $member)
                            <tr>
                                <td>{{ $members->firstItem() + $key }}</td>

                                <td>
                                    @if ($member->image)
                                        <img src="{{ asset('storage/' . $member->image) }}" width="55" height="55"
                                            style="object-fit: cover; border-radius: 5px;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>

                                <td>{{ $member->name }}</td>
                                <td>{{ $member->designation }}</td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ ucfirst($member->team_type) }}
                                    </span>
                                </td>

                                <td>{{ $member->sort_order }}</td>

                                <td>
                                    <span class="badge bg-{{ $member->status ? 'success' : 'secondary' }}">
                                        {{ $member->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('team-members.edit', $member->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('team-members.destroy', $member->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Delete this team member?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    No team members found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $members->links() }}
            </div>
        </div>

    </div>
@endsection
