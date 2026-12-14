@extends('layouts.admin')

@section('title', 'Maintenance Settings')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Maintenance Settings</h4>
                <p class="text-muted mb-0">Manage your website maintenance mode.</p>
            </div>

            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-8">

                <div class="content-card p-4">

                    <form action="{{ route('maintenance.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <h5 class="fw-bold mb-3">Website Status</h5>

                            <div class="d-flex justify-content-between align-items-center border rounded p-3">

                                <div>
                                    <h6 class="fw-bold mb-1">Maintenance Mode</h6>
                                    <small class="text-muted">
                                        Temporarily disable public website access.
                                    </small>
                                </div>

                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" name="maintenance_mode"
                                        value="1" id="maintenanceMode" style="width: 50px; height: 25px;"
                                        {{ old('maintenance_mode', $settings->maintenance_mode) ? 'checked' : '' }}>
                                </div>

                            </div>

                            @error('maintenance_mode')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="maintenanceMessage" class="form-label fw-semibold">
                                Maintenance Message
                            </label>

                            <textarea name="maintenance_message" id="maintenanceMessage" rows="5"
                                class="form-control @error('maintenance_message') is-invalid @enderror"
                                placeholder="Write a message for your website visitors...">{{ old('maintenance_message', $settings->maintenance_message) }}</textarea>

                            @error('maintenance_message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                This message will appear on the 503 maintenance page.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Save Settings
                        </button>

                    </form>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="content-card p-4">

                    <h5 class="fw-bold mb-3">Current Status</h5>

                    @if ($settings->maintenance_mode)
                        <div class="alert alert-warning mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Maintenance Mode is ON.
                        </div>
                    @else
                        <div class="alert alert-success mb-3">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Website is Live.
                        </div>
                    @endif

                    <p class="text-muted small mb-0">
                        When maintenance mode is enabled, visitors will see the maintenance page.
                        Authorized dashboard users can continue working.
                    </p>

                </div>

            </div>
        </div>

    </div>

@endsection
