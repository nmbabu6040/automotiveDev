@extends('layouts.admin')

@section('title', 'Manage Home Services')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Home Services</h4>

            <a href="{{ route('services-crud.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Service
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>
                        <tr>
                            <th width="60">SL</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($services as $key => $service)
                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <i class="{{ $service->icon }} fa-2x"></i>
                                </td>

                                <td>{{ $service->title }}</td>

                                <td>
                                    {{ Str::limit($service->description, 60) }}
                                </td>

                                <td>{{ $service->sort_order }}</td>

                                <td>
                                    @if ($service->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('services-crud.edit', $service->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('services-crud.destroy', $service->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Are you sure?')">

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
                                <td colspan="7" class="text-center">
                                    No services found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

@endsection
