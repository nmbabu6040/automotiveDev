@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Customer Inquiries</h4>
                <p class="text-muted mb-0">Manage all vehicle inquiries.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Filters --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('inquiries.index') }}" method="GET">
                    <div class="row g-3">

                        <div class="col-lg-5">
                            <input type="text" name="search" class="form-control"
                                placeholder="Search name, email, phone or vehicle..." value="{{ request('search') }}">
                        </div>

                        <div class="col-lg-3">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                @foreach (['pending', 'processing', 'completed', 'cancelled'] as $status)
                                    <option value="{{ $status }}"
                                        {{ request('status') == $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-3">
                            <select name="inquiry_type" class="form-select">
                                <option value="">All Inquiry Types</option>
                                @foreach (['Request More Information', 'Schedule Test Drive', 'Make an Offer', 'Trade-in Appraisal'] as $type)
                                    <option value="{{ $type }}"
                                        {{ request('inquiry_type') == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-1">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Inquiry Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Vehicle</th>
                                <th>Inquiry Type</th>
                                <th>Preferred Date</th>
                                <th>Status</th>
                                <th>Date Submitted</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($inquiries as $key => $inquiry)
                                <tr>
                                    <td>{{ $inquiries->firstItem() + $key }}</td>

                                    <td>
                                        <strong>{{ $inquiry->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $inquiry->email }}</small>
                                        <br>
                                        <small class="text-muted">{{ $inquiry->phone }}</small>
                                    </td>

                                    <td>
                                        @if ($inquiry->inventory)
                                            <a href="{{ route('frontend.inventories.show', $inquiry->inventory->slug) }}"
                                                target="_blank">
                                                {{ $inquiry->inventory->name }}
                                            </a>
                                        @else
                                            <span class="text-muted">Vehicle deleted</span>
                                        @endif
                                    </td>

                                    <td>{{ $inquiry->inquiry_type }}</td>

                                    <td>
                                        {{ $inquiry->preferred_date ? $inquiry->preferred_date->format('d M Y') : 'N/A' }}
                                    </td>

                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'processing' => 'info',
                                                'completed' => 'success',
                                                'cancelled' => 'danger',
                                            ];
                                        @endphp

                                        <span class="badge bg-{{ $statusColors[$inquiry->status] ?? 'secondary' }}">
                                            {{ ucfirst($inquiry->status) }}
                                        </span>
                                    </td>

                                    <td>{{ $inquiry->created_at->format('d M Y') }}</td>

                                    <td class="text-end">
                                        <a href="{{ route('inquiries.show', $inquiry->id) }}"
                                            class="btn btn-sm btn-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <form action="{{ route('inquiries.destroy', $inquiry->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this inquiry?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        No inquiries found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $inquiries->links() }}
                </div>

            </div>
        </div>

    </div>
@endsection
