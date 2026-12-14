@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h4 class="mb-1">Backup Management</h4>
                <p class="text-muted mb-0">
                    Manage database and uploaded files backups.
                </p>
            </div>

            <form action="{{ route('backups.store') }}" method="POST"
                onsubmit="return confirm('Are you sure you want to create a new backup?')">
                @csrf

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-cloud-arrow-down me-1"></i>
                    Create New Backup
                </button>
            </form>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please check the following:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Statistics --}}
        @php
            $totalSize = $backups->sum('size');
            $latestBackup = $backups->first();

            $formatSize = function ($bytes) {
                if ($bytes >= 1073741824) {
                    return number_format($bytes / 1073741824, 2) . ' GB';
                }

                if ($bytes >= 1048576) {
                    return number_format($bytes / 1048576, 2) . ' MB';
                }

                if ($bytes >= 1024) {
                    return number_format($bytes / 1024, 2) . ' KB';
                }

                return $bytes . ' Bytes';
            };
        @endphp

        {{-- Statistics Cards --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-2">Total Backups</div>
                        <h3 class="mb-0">{{ $backups->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-2">Total Backup Size</div>
                        <h3 class="mb-0">{{ $formatSize($totalSize) }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-2">Latest Backup</div>

                        <h6 class="mb-0">
                            {{ $latestBackup
                                ? \Carbon\Carbon::createFromTimestamp($latestBackup['created_at'], config('app.timezone'))->format('d M Y, h:i A')
                                : 'No backup yet' }}
                        </h6>
                    </div>
                </div>
            </div>

        </div>

        {{-- Backup History --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-database-check me-2"></i>
                    Backup History
                </h5>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Backup File</th>
                                <th>Created At</th>
                                <th>File Size</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($backups as $backup)
                                <tr>

                                    <td class="ps-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <i class="bi bi-file-earmark-zip text-primary me-1"></i>
                                        {{ $backup['filename'] }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::createFromTimestamp($backup['created_at'], config('app.timezone'))->format('d M Y, h:i A') }}
                                    </td>

                                    <td>
                                        {{ $formatSize($backup['size']) }}
                                    </td>

                                    <td class="text-end pe-3">

                                        <div class="d-inline-flex flex-wrap justify-content-end gap-2">

                                            {{-- Download --}}
                                            <a href="{{ route('backups.download', $backup['filename']) }}"
                                                class="btn btn-sm btn-outline-primary" title="Download">

                                                <i class="bi bi-download"></i>
                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ route('backups.destroy', $backup['filename']) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this backup?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">

                                                    <i class="bi bi-trash"></i>
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center py-5">

                                        <i class="bi bi-cloud-slash fs-1 text-muted"></i>

                                        <p class="text-muted mt-2 mb-0">
                                            No backup found.
                                        </p>

                                        <small class="text-muted">
                                            Create your first backup to get started.
                                        </small>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection
