@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Inquiry Details</h4>
                <p class="text-muted mb-0">View customer inquiry information.</p>
            </div>

            <a href="{{ route('inquiries.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Inquiries
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">

            {{-- Customer Information --}}
            <div class="col-lg-7 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Customer Information</h5>
                    </div>

                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="35%">Customer Name</th>
                                <td>{{ $inquiry->name }}</td>
                            </tr>

                            <tr>
                                <th>Email Address</th>
                                <td>
                                    <a href="mailto:{{ $inquiry->email }}">
                                        {{ $inquiry->email }}
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <th>Phone Number</th>
                                <td>
                                    <a href="tel:{{ $inquiry->phone }}">
                                        {{ $inquiry->phone }}
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <th>Inquiry Type</th>
                                <td>{{ $inquiry->inquiry_type }}</td>
                            </tr>

                            <tr>
                                <th>Preferred Date</th>
                                <td>
                                    {{ $inquiry->preferred_date ? $inquiry->preferred_date->format('d M Y') : 'Not specified' }}
                                </td>
                            </tr>

                            <tr>
                                <th>Submitted At</th>
                                <td>{{ $inquiry->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>

                        <hr>

                        <h6 class="mb-3">Customer Message</h6>

                        <div class="bg-light rounded p-3">
                            {{ $inquiry->message ?: 'No message provided.' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Vehicle Information & Status --}}
            <div class="col-lg-5 mb-4">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Vehicle Information</h5>
                    </div>

                    <div class="card-body">
                        @if ($inquiry->inventory)
                            <h6>{{ $inquiry->inventory->name }}</h6>

                            <p class="mb-2">
                                <strong>Stock Number:</strong>
                                {{ $inquiry->inventory->stock_number }}
                            </p>

                            <p class="mb-2">
                                <strong>Year:</strong>
                                {{ $inquiry->inventory->year ?? 'N/A' }}
                            </p>

                            <p class="mb-2">
                                <strong>Make:</strong>
                                {{ $inquiry->inventory->make ?? 'N/A' }}
                            </p>

                            <p class="mb-3">
                                <strong>Model:</strong>
                                {{ $inquiry->inventory->model ?? 'N/A' }}
                            </p>

                            <a href="{{ route('frontend.inventories.show', $inquiry->inventory->slug) }}" target="_blank"
                                class="btn btn-sm btn-outline-primary">
                                View Vehicle
                            </a>
                        @else
                            <p class="text-muted mb-0">The associated vehicle has been deleted.</p>
                        @endif
                    </div>
                </div>

                {{-- Update Status --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Manage Inquiry Status</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('inquiries.update-status', $inquiry->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Current Status</label>

                                <select name="status" class="form-select" required>
                                    <option value="pending" {{ $inquiry->status == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="processing" {{ $inquiry->status == 'processing' ? 'selected' : '' }}>
                                        Processing
                                    </option>

                                    <option value="completed" {{ $inquiry->status == 'completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                    <option value="cancelled" {{ $inquiry->status == 'cancelled' ? 'selected' : '' }}>
                                        Cancelled
                                    </option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-1"></i> Update Status
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
