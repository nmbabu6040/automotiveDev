@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Blog Comments</h4>
                <p class="text-muted mb-0">Manage visitor comments</p>
            </div>

            <span class="badge bg-warning text-dark">
                Pending: {{ \App\Models\BlogComment::where('status', false)->count() }}
            </span>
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
                                <th>Visitor</th>
                                <th>Comment</th>
                                <th>Blog Post</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th width="180">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($comments as $key => $comment)
                                <tr>
                                    <td>{{ $comments->firstItem() + $key }}</td>

                                    <td>
                                        <strong>{{ $comment->name }}</strong>
                                        <small class="d-block text-muted">
                                            {{ $comment->email }}
                                        </small>

                                        @if ($comment->website)
                                            <a href="{{ $comment->website }}" target="_blank" rel="noopener" class="small">
                                                Website
                                            </a>
                                        @endif
                                    </td>

                                    <td style="min-width:220px">
                                        {{ $comment->comment }}
                                    </td>

                                    <td>
                                        @if ($comment->blog)
                                            <a href="{{ route('blog.details', $comment->blog->slug) }}" target="_blank">
                                                {{ Str::limit($comment->blog->title, 35) }}
                                            </a>
                                        @else
                                            <span class="text-muted">Blog deleted</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $comment->created_at->format('d M Y') }}
                                        <small class="d-block text-muted">
                                            {{ $comment->created_at->format('h:i A') }}
                                        </small>
                                    </td>

                                    <td>
                                        @if ($comment->status)
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>

                                    <td>
                                        <form action="{{ route('blog-comments.status', $comment->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm {{ $comment->status ? 'btn-secondary' : 'btn-success' }}"
                                                title="{{ $comment->status ? 'Make Pending' : 'Approve Comment' }}">
                                                <i class="fas {{ $comment->status ? 'fa-times' : 'fa-check' }}"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('blog-comments.destroy', $comment->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this comment?')">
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
                                        No comments found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    {{ $comments->links() }}
                </div>

            </div>
        </div>
    </div>
@endsection
