@extends('layouts.admin')

@section('title', 'Service Highlights')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Service Highlights</h4>

            <a href="{{ route('service-highlights.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add New Highlight
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">SL</th>
                            <th width="100">Icon</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th width="100">Order</th>
                            <th width="100">Status</th>
                            <th width="130">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($highlights as $highlight)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="text-center">
                                    <i class="{{ $highlight->icon }} fa-2x"></i>
                                </td>

                                <td>{{ $highlight->title }}</td>

                                <td>{{ Str::limit($highlight->description, 70) }}</td>

                                <td>{{ $highlight->sort_order }}</td>

                                <td>
                                    @if ($highlight->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('service-highlights.edit', $highlight->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('service-highlights.destroy', $highlight->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this highlight?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    No service highlights found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

    </div>
@endsection
