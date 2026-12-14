@extends('layouts.frontend')

@section('title', 'My Account')

@section('content')

    <section class="account-section" style="padding:60px 0;background:#f5f7fa;">
        <div class="container">

            <div class="mb-4">
                <h2 class="fw-bold">My Account</h2>
                <p class="text-muted">Manage your personal information and account security.</p>
            </div>

            <div class="row g-4">

                {{-- Sidebar --}}
                <div class="col-lg-3">
                    <div class="account-sidebar bg-white rounded shadow-sm">

                        <div class="account-profile text-center p-4 border-bottom">
                            <div class="account-avatar mx-auto mb-3"
                                style="width:75px;height:75px;border-radius:50%;background:#172033;color:#fff;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:600;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <h5 class="mb-1">{{ $user->name }}</h5>
                            <small class="text-muted">{{ $user->email }}</small>
                        </div>

                        <div class="account-menu p-3">

                            <a href="{{ route('account.dashboard') }}" class="d-block p-2 text-decoration-none text-dark">
                                <i class="fas fa-th-large me-2"></i> Dashboard
                            </a>

                            <a href="{{ route('profile.edit') }}"
                                class="d-block p-2 text-decoration-none rounded bg-dark text-white">
                                <i class="fas fa-user-edit me-2"></i> Profile Information
                            </a>

                            <a href="#change-password" class="d-block p-2 text-decoration-none text-dark">
                                <i class="fas fa-lock me-2"></i> Change Password
                            </a>

                            <a href="{{ route('account.dashboard') }}#my-inquiries"
                                class="d-block p-2 text-decoration-none text-dark">
                                <i class="fas fa-envelope me-2"></i> My Inquiries
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn text-danger w-100 text-start p-2">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

                {{-- Main Content --}}
                <div class="col-lg-9">

                    {{-- Profile Information --}}
                    <div class="bg-white rounded shadow-sm p-4">

                        <h4 class="fw-bold mb-1">Profile Information</h4>
                        <p class="text-muted mb-4">Update your name and email address.</p>

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any() && !$errors->updatePassword->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $user->name) }}" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $user->email) }}" required>
                            </div>

                            <button type="submit" class="btn btn-dark px-4">
                                <i class="fas fa-save me-1"></i> Update Profile
                            </button>
                        </form>

                    </div>

                    {{-- Change Password --}}
                    <div class="bg-white rounded shadow-sm p-4 mt-4" id="change-password">

                        <h4 class="fw-bold mb-1">Change Password</h4>
                        <p class="text-muted mb-4">Keep your account secure with a strong password.</p>

                        @if ($errors->updatePassword->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->updatePassword->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('status') === 'password-updated')
                            <div class="alert alert-success">
                                Password updated successfully.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Current Password</label>
                                <input type="password" name="current_password" class="form-control"
                                    autocomplete="current-password" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">New Password</label>
                                <input type="password" name="password" class="form-control" autocomplete="new-password"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                    autocomplete="new-password" required>
                            </div>

                            <button type="submit" class="btn btn-dark px-4">
                                <i class="fas fa-lock me-1"></i> Update Password
                            </button>
                        </form>

                    </div>

                </div>

            </div>
        </div>
    </section>

@endsection
