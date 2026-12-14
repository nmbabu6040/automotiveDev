@extends('layouts.admin')

@section('title', 'Newsletter Subscribers')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Newsletter Subscribers</h4>
                <p class="text-muted mb-0">Manage all newsletter subscribers.</p>
            </div>

            <div class="d-flex align-items-center gap-2">

                <span class="badge bg-primary fs-6">
                    Total: {{ $subscribers->total() }}
                </span>

                <a href="{{ route('newsletter-subscribers.export') }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>
                    Export CSV
                </a>

            </div>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Subscriber Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0">Subscriber List</h6>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="70">SL</th>
                                <th>Email Address</th>
                                <th>Subscribed Date</th>
                                <th>Status</th>
                                <th width="180" class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($subscribers as $subscriber)
                                <tr>
                                    <td>
                                        {{ $subscribers->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <i class="bi bi-envelope me-2 text-primary"></i>
                                        {{ $subscriber->email }}
                                    </td>

                                    <td>
                                        {{ $subscriber->created_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        @if ($subscriber->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        {{-- Status Toggle --}}
                                        <form action="{{ route('newsletter-subscribers.status', $subscriber->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="{{ $subscriber->status ? 0 : 1 }}">

                                            <button type="submit"
                                                class="btn btn-sm {{ $subscriber->status ? 'btn-warning' : 'btn-success' }}"
                                                title="Change Status">
                                                <i class="bi bi-toggle-{{ $subscriber->status ? 'on' : 'off' }}"></i>
                                            </button>
                                        </form>

                                        {{-- Delete --}}
                                        <form action="{{ route('newsletter-subscribers.destroy', $subscriber->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this subscriber?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete Subscriber">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="bi bi-envelope-open fs-1 text-muted"></i>
                                        <p class="text-muted mt-2 mb-0">
                                            No newsletter subscribers found.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($subscribers->hasPages())
                <div class="card-footer bg-white">
                    {{ $subscribers->links() }}
                </div>
            @endif
        </div>

    </div>
@endsection
