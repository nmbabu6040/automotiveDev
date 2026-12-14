@extends('layouts.admin')

@section('title', 'Vehicle Inventory')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Vehicle Inventory</h4>
                <p class="text-muted mb-0">Manage all vehicles in your inventory.</p>
            </div>

            <a href="{{ route('inventories.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Vehicle
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="{{ route('inventories.index') }}" method="GET" class="mb-3">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control"
                                placeholder="Search vehicle, stock number or VIN..." value="{{ request('search') }}">
                        </div>

                        <div class="col-md-2">
                            <button type="submit" class="btn btn-dark w-100">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>

                        <div class="col-md-2">
                            <a href="{{ route('inventories.index') }}" class="btn btn-outline-secondary w-100">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Vehicle</th>
                                <th>Stock / VIN</th>
                                <th>Price</th>
                                <th>Condition</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($inventories as $key => $inventory)
                                <tr>
                                    <td>{{ $inventories->firstItem() + $key }}</td>

                                    <td>
                                        <strong>{{ $inventory->name }}</strong>
                                        <div class="small text-muted">
                                            {{ $inventory->body_style ?? 'N/A' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div>{{ $inventory->stock_number }}</div>
                                        <small class="text-muted">
                                            {{ $inventory->vin_number ?? 'N/A' }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ number_format($inventory->display_price, 2) }}
                                    </td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ ucfirst($inventory->condition) }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($inventory->is_featured)
                                            <span class="badge bg-warning text-dark">Featured</span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($inventory->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>

                                    <td class="text-end">
                                        <a href="{{ route('inventories.edit', $inventory->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('inventories.destroy', $inventory->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this vehicle?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        No vehicles found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $inventories->links() }}
                </div>

            </div>
        </div>

    </div>
@endsection
