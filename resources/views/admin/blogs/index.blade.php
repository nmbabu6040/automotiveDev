@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Blog Management</h4>
                <p class="text-muted mb-0">Manage all blog posts</p>
            </div>
            <a href="{{ route('blogs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add New Blog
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
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="60">SL</th>
                                <th width="100">Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Tags</th>
                                <th>Author</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th width="150">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($blogs as $key => $blog)
                                <tr>
                                    <td>{{ $blogs->firstItem() + $key }}</td>

                                    <td>
                                        @if ($blog->image)
                                            <img src="{{ asset('storage/' . $blog->image) }}" width="75" height="55"
                                                class="rounded" style="object-fit:cover">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>

                                    <td>
                                        <strong>{{ $blog->title }}</strong>
                                        <small class="d-block text-muted">{{ $blog->slug }}</small>
                                    </td>

                                    <td>
                                        {{ $blog->blogCategory?->name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        @forelse($blog->blogTags as $tag)
                                            <span class="badge bg-light text-dark border mb-1">
                                                {{ $tag->name }}
                                            </span>
                                        @empty
                                            <span class="text-muted">N/A</span>
                                        @endforelse
                                    </td>

                                    <td>{{ $blog->author ?? 'N/A' }}</td>

                                    <td>
                                        {{ $blog->published_at?->format('d M Y') ?? 'Not Published' }}
                                    </td>

                                    <td>
                                        @if ($blog->status)
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-secondary">Draft</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this blog?')">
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
                                    <td colspan="9" class="text-center py-4">
                                        No blogs found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $blogs->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
