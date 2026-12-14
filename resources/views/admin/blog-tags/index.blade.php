@extends('layouts.admin')

@section('title', 'Blog Tags')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Blog Tags</h4>
                <p class="text-muted mb-0">Manage your blog tags.</p>
            </div>

            <a href="{{ route('blog-tags.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Tag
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
                                <th width="60">#</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th width="110">Blogs</th>
                                <th width="100">Status</th>
                                <th width="130">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($tags as $tag)
                                <tr>
                                    <td>{{ $tags->firstItem() + $loop->index }}</td>

                                    <td>
                                        <strong>{{ $tag->name }}</strong>
                                    </td>

                                    <td>{{ $tag->slug }}</td>

                                    <td>
                                        <span class="badge bg-info">
                                            {{ $tag->blogs_count }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($tag->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('blog-tags.edit', $tag->id) }}"
                                                class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('blog-tags.destroy', $tag->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this tag?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        No tags found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $tags->links() }}
                </div>

            </div>
        </div>

    </div>
@endsection
