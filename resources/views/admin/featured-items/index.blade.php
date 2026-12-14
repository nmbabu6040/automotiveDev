@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Featured Items</h4>
            <a href="{{ route('featured-items.create') }}" class="btn btn-primary">
                Add Featured Item
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Heading</th>
                            <th>Filter</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th width="160">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($featuredItems as $item)
                            <tr>
                                <td>{{ $loop->iteration + $featuredItems->firstItem() - 1 }}</td>
                                <td>
                                    @if ($item->image)
                                        <img src="{{ $item->image_url }}" width="90" height="60"
                                            style="object-fit: cover;">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                <td>{{ $item->heading }}</td>
                                <td>
                                    {{ $item->filter_type ? ucfirst(str_replace('_', ' ', $item->filter_type)) : 'None' }}
                                    <br>
                                    {{ $item->filter_value }}
                                </td>
                                <td>{{ $item->sort_order }}</td>
                                <td>
                                    <span class="badge {{ $item->status ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $item->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('featured-items.edit', $item) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('featured-items.destroy', $item) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Delete this featured item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No featured items found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $featuredItems->links() }}
            </div>
        </div>
    </div>
@endsection
