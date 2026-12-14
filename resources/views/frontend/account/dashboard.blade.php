@extends('layouts.frontend')

@section('title', 'My Account')

@section('content')

    <style>
        .account-section {
            padding: 60px 0;
            background: #f5f7fa;
        }

        .account-sidebar,
        .account-content {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 3px 20px rgba(0, 0, 0, .05);
        }

        .account-profile {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .account-avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #172033;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 600;
            margin: 0 auto 12px;
            text-transform: uppercase;
        }

        .account-menu {
            padding: 15px;
        }

        .account-menu a {
            display: block;
            padding: 12px 15px;
            color: #555;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 5px;
        }

        .account-menu a:hover,
        .account-menu a.active {
            background: #172033;
            color: #fff;
        }

        .account-content {
            padding: 25px;
        }

        .account-stat {
            background: #fff;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 3px 20px rgba(0, 0, 0, .05);
            height: 100%;
        }

        .account-stat h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .account-table th {
            background: #f5f7fa;
            white-space: nowrap;
        }

        .account-table td {
            vertical-align: middle;
        }
    </style>

    <section class="account-section">
        <div class="container">

            <div class="mb-4">
                <h2 class="fw-bold">My Account</h2>
                <p class="text-muted mb-0">
                    Welcome back, {{ $user->name }}!
                </p>
            </div>

            <div class="row g-4">

                {{-- Sidebar --}}
                <div class="col-lg-3">
                    <div class="account-sidebar">

                        <div class="account-profile">
                            <div class="account-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <h5 class="mb-1">{{ $user->name }}</h5>
                            <small class="text-muted">{{ $user->email }}</small>
                        </div>

                        <div class="account-menu">

                            <a href="{{ route('account.dashboard') }}" class="active">
                                <i class="fas fa-th-large me-2"></i>
                                Dashboard
                            </a>

                            <a href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-edit me-2"></i>
                                Profile Information
                            </a>

                            <a href="{{ route('profile.edit') }}#change-password">
                                <i class="fas fa-lock me-2"></i>
                                Change Password
                            </a>

                            <a href="#my-inquiries">
                                <i class="fas fa-envelope me-2"></i>
                                My Inquiries
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn w-100 text-start text-danger px-3 py-2">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Logout
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

                {{-- Main Content --}}
                <div class="col-lg-9">

                    {{-- Statistics --}}
                    <div class="row g-3 mb-4">

                        <div class="col-md-4">
                            <div class="account-stat">
                                <p class="text-muted mb-2">Total Inquiries</p>
                                <h3>{{ $totalInquiries }}</h3>
                                <small class="text-muted">All submitted inquiries</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="account-stat">
                                <p class="text-muted mb-2">Pending Inquiries</p>
                                <h3>{{ $pendingInquiries }}</h3>
                                <small class="text-muted">Awaiting response</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="account-stat">
                                <p class="text-muted mb-2">Completed Inquiries</p>
                                <h3>{{ $completedInquiries }}</h3>
                                <small class="text-muted">Successfully completed</small>
                            </div>
                        </div>

                    </div>

                    {{-- Profile Information --}}
                    <div class="account-content mb-4">

                        <h5 class="fw-bold mb-3">Profile Information</h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Full Name</small>
                                <p class="fw-semibold mb-0">{{ $user->name }}</p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Email Address</small>
                                <p class="fw-semibold mb-0">{{ $user->email }}</p>
                            </div>

                        </div>

                        <a href="{{ route('profile.edit') }}" class="btn btn-dark btn-sm">
                            <i class="fas fa-user-edit me-1"></i>
                            Update Profile
                        </a>

                    </div>

                    {{-- My Inquiries --}}
                    <div class="account-content" id="my-inquiries">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0">My Inquiries</h5>

                            <span class="badge bg-dark">
                                {{ $totalInquiries }} Total
                            </span>
                        </div>

                        <div class="table-responsive">

                            <table class="table account-table table-hover">

                                <thead>
                                    <tr>
                                        <th>Vehicle</th>
                                        <th>Inquiry Type</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse ($inquiries as $inquiry)
                                        <tr>
                                            <td>
                                                {{ $inquiry->inventory?->title ?? 'Vehicle unavailable' }}
                                            </td>

                                            <td>
                                                {{ $inquiry->inquiry_type }}
                                            </td>

                                            <td>
                                                {{ $inquiry->created_at->format('d M, Y') }}
                                            </td>

                                            <td>
                                                @php
                                                    $statusClass = match (strtolower($inquiry->status ?? 'pending')) {
                                                        'completed', 'approved' => 'success',
                                                        'rejected' => 'danger',
                                                        'contacted' => 'info',
                                                        default => 'warning',
                                                    };
                                                @endphp

                                                <span class="badge bg-{{ $statusClass }}">
                                                    {{ ucfirst($inquiry->status ?? 'Pending') }}
                                                </span>
                                            </td>

                                            <td>
                                                <a href="{{ route('account.inquiries.show', $inquiry->id) }}"
                                                    class="btn btn-sm btn-outline-dark">
                                                    <i class="fas fa-eye me-1"></i>
                                                    View Details
                                                </a>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="5" class="text-center py-4">

                                                <i class="fas fa-inbox fa-2x text-muted mb-2"></i>

                                                <p class="mb-0 text-muted">
                                                    You haven't submitted any inquiries yet.
                                                </p>

                                                <a href="{{ route('inventory') }}" class="btn btn-dark btn-sm mt-3">
                                                    Browse Inventory
                                                </a>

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
        </div>
    </section>

@endsection
