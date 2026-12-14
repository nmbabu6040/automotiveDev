@extends('layouts.admin')

@section('title', 'Manage Portfolios')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Manage Portfolios</h4>
            <a href="{{ route('portfolios.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Portfolio
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="60">SL</th>
                            <th width="120">Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($portfolios as $key => $portfolio)
                            <tr>
                                <td>{{ $portfolios->firstItem() + $key }}</td>

                                <td>
                                    <img src="{{ asset('storage/' . $portfolio->image) }}" width="90" height="65"
                                        style="object-fit: cover;" alt="{{ $portfolio->title }}">
                                </td>

                                <td>{{ $portfolio->title }}</td>

                                <td>{{ ucwords(str_replace('-', ' ', $portfolio->category)) }}</td>

                                <td>{{ $portfolio->sort_order }}</td>

                                <td>
                                    <span class="badge {{ $portfolio->status ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $portfolio->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('portfolios.edit', $portfolio->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('portfolios.destroy', $portfolio->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this portfolio?')">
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
                                <td colspan="7" class="text-center">No portfolio found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $portfolios->links() }}
            </div>
        </div>
    </div>
@endsection
