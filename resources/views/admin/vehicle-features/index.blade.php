@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Vehicle Features</h4>

            <a href="{{ route('vehicle-features.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Feature
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Feature Name</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($features as $feature)
                            <tr>
                                <td>{{ $features->firstItem() + $loop->index }}</td>
                                <td>{{ $feature->name }}</td>
                                <td>{{ $feature->category ?? 'N/A' }}</td>
                                <td>
                                    @if ($feature->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('vehicle-features.edit', $feature->id) }}"
                                        class="btn btn-sm btn-info">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('vehicle-features.destroy', $feature->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Delete this feature?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No features found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $features->links() }}
            </div>
        </div>
    </div>
@endsection
