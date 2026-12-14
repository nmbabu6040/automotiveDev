@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Testimonials</h4>
            <a href="{{ route('testimonials.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Testimonial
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
                            <th width="60">#</th>
                            <th width="90">Image</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Message</th>
                            <th width="80">Order</th>
                            <th width="100">Status</th>
                            <th width="130">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($testimonials as $testimonial)
                            <tr>
                                <td>{{ $testimonials->firstItem() + $loop->index }}</td>

                                <td>
                                    @if ($testimonial->image)
                                        <img src="{{ asset('storage/' . $testimonial->image) }}" width="65"
                                            height="65" style="object-fit: cover; border-radius: 5px;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>

                                <td>{{ $testimonial->name }}</td>
                                <td>{{ $testimonial->designation ?: 'N/A' }}</td>
                                <td>{{ Str::limit($testimonial->message, 70) }}</td>
                                <td>{{ $testimonial->sort_order }}</td>

                                <td>
                                    <span class="badge bg-{{ $testimonial->status ? 'success' : 'secondary' }}">
                                        {{ $testimonial->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('testimonials.edit', $testimonial->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('testimonials.destroy', $testimonial->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this testimonial?')">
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
                                <td colspan="8" class="text-center">No testimonials found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $testimonials->links() }}
            </div>
        </div>
    </div>
@endsection
