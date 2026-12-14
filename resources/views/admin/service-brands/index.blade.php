@extends('layouts.admin')

@section('title', 'Service Brands')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Featured Brands</h4>

            <a href="{{ route('service-brands.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add New Brand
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
                            <th width="120">Logo</th>
                            <th>Brand Name</th>
                            <th>Website</th>
                            <th width="100">Order</th>
                            <th width="100">Status</th>
                            <th width="130">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($brands as $brand)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="text-center">
                                    <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}"
                                        style="width: 80px; height: 60px; object-fit: contain;">
                                </td>

                                <td>{{ $brand->name }}</td>

                                <td>
                                    @if ($brand->website_url)
                                        <a href="{{ $brand->website_url }}" target="_blank">
                                            Visit Website
                                        </a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>

                                <td>{{ $brand->sort_order }}</td>

                                <td>
                                    @if ($brand->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('service-brands.edit', $brand->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('service-brands.destroy', $brand->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this brand?')">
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
                                    No brands found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

    </div>
@endsection
