@extends('layouts.frontend')

@section('title', 'Inquiry Details')

@section('content')

    <section class="account-section" style="padding:60px 0;background:#f5f7fa;">
        <div class="container">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">Inquiry Details</h2>
                    <p class="text-muted mb-0">
                        View your submitted inquiry information.
                    </p>
                </div>

                <a href="{{ route('account.dashboard') }}#my-inquiries" class="btn btn-dark">
                    <i class="fas fa-arrow-left me-2"></i> Back to My Account
                </a>
            </div>

            <div class="row g-4">

                {{-- Inquiry Information --}}
                <div class="col-lg-8">
                    <div class="bg-white rounded shadow-sm p-4">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold mb-0">Inquiry Information</h4>

                            @php
                                $status = strtolower($inquiry->status ?? 'pending');

                                $statusClass = match ($status) {
                                    'completed', 'approved' => 'success',
                                    'rejected' => 'danger',
                                    'contacted' => 'info',
                                    default => 'warning',
                                };
                            @endphp

                            <span class="badge bg-{{ $statusClass }} px-3 py-2">
                                {{ ucfirst($inquiry->status ?? 'Pending') }}
                            </span>
                        </div>

                        <div class="row g-4">

                            <div class="col-md-6">
                                <small class="text-muted">Inquiry ID</small>
                                <h6 class="fw-semibold">#{{ $inquiry->id }}</h6>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Inquiry Type</small>
                                <h6 class="fw-semibold">{{ $inquiry->inquiry_type }}</h6>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Submitted Date</small>
                                <h6 class="fw-semibold">
                                    {{ $inquiry->created_at->format('d M, Y h:i A') }}
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Preferred Date</small>
                                <h6 class="fw-semibold">
                                    {{ $inquiry->preferred_date?->format('d M, Y') ?? 'Not specified' }}
                                </h6>
                            </div>

                        </div>

                        <hr class="my-4">

                        <h5 class="fw-bold mb-3">Your Message</h5>

                        <div class="p-3 rounded" style="background:#f5f7fa;">
                            {{ $inquiry->message ?: 'No additional message provided.' }}
                        </div>

                    </div>

                    {{-- Contact Information --}}
                    <div class="bg-white rounded shadow-sm p-4 mt-4">

                        <h4 class="fw-bold mb-4">Contact Information</h4>

                        <div class="row g-4">

                            <div class="col-md-6">
                                <small class="text-muted">Full Name</small>
                                <h6 class="fw-semibold">{{ $inquiry->name }}</h6>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Email Address</small>
                                <h6 class="fw-semibold">{{ $inquiry->email }}</h6>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Phone Number</small>
                                <h6 class="fw-semibold">{{ $inquiry->phone }}</h6>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- Vehicle Information --}}
                <div class="col-lg-4">
                    <div class="bg-white rounded shadow-sm p-4">

                        <h4 class="fw-bold mb-4">Vehicle Information</h4>

                        @if ($inquiry->inventory)

                            @php
                                $vehicle = $inquiry->inventory;

                                $primaryImage =
                                    $vehicle->images->firstWhere('is_primary', 1) ?? $vehicle->images->first();
                            @endphp

                            @if ($primaryImage)
                                <img src="{{ asset('storage/' . $primaryImage->image) }}"
                                    alt="{{ $vehicle->title ?? 'Vehicle' }}" class="img-fluid rounded mb-3 w-100"
                                    style="height:200px;object-fit:cover;">
                            @endif

                            <h5 class="fw-bold">
                                {{ $vehicle->title ?? 'Vehicle Information' }}
                            </h5>

                            @if (!empty($vehicle->year))
                                <p class="text-muted mb-2">
                                    <i class="fas fa-calendar me-2"></i>
                                    {{ $vehicle->year }}
                                </p>
                            @endif

                            @if (!empty($vehicle->price))
                                <h5 class="fw-bold text-dark">
                                    {{ number_format($vehicle->price) }}
                                </h5>
                            @endif

                            @if (!empty($vehicle->slug))
                                <a href="{{ route('frontend.inventories.show', $vehicle->slug) }}"
                                    class="btn btn-outline-dark w-100 mt-3">
                                    View Vehicle
                                </a>
                            @endif
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-car fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">
                                    Vehicle information is no longer available.
                                </p>
                            </div>

                        @endif

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
