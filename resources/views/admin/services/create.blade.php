@extends('layouts.admin')

@section('title', 'Add Home Service')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Add Home Service</h4>

            <a href="{{ route('services-crud.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('services-crud.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Service Title *</label>

                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}" placeholder="e.g. Result Driven" required>

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Font Awesome Icon *</label>

                            <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror"
                                value="{{ old('icon', 'fas fa-chart-bar') }}" placeholder="fas fa-chart-bar" required>

                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Example: fas fa-chart-bar, fas fa-road
                            </small>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Description *</label>

                            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                                placeholder="Write service description..." required>{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Sort Order</label>

                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}"
                                min="0">
                        </div>

                        <div class="col-lg-6 mb-3">
                            <label class="form-label d-block">Status</label>

                            <div class="form-check form-switch">
                                <input type="hidden" name="status" value="0">

                                <input class="form-check-input" type="checkbox" name="status" value="1" id="status"
                                    {{ old('status', '1') == '1' ? 'checked' : '' }}>

                                <label class="form-check-label" for="status">
                                    Active
                                </label>
                            </div>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Save Service
                    </button>

                </form>

            </div>
        </div>

    </div>

@endsection
