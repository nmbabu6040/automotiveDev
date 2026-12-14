@extends('layouts.admin')

@section('title', 'Add Counter')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Add Counter</h4>

            <a href="{{ route('counters-crud.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('counters-crud.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Counter Title *</label>

                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}" placeholder="Car Sold" required>

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Font Awesome Icon *</label>

                            <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror"
                                value="{{ old('icon', 'fas fa-car-alt') }}" placeholder="fas fa-car-alt" required>

                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Prefix</label>

                            <input type="text" name="prefix" class="form-control" value="{{ old('prefix') }}"
                                placeholder="$">
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Target Value *</label>

                            <input type="number" name="target_value"
                                class="form-control @error('target_value') is-invalid @enderror"
                                value="{{ old('target_value', 0) }}" min="0" required>

                            @error('target_value')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Suffix</label>

                            <input type="text" name="suffix" class="form-control" value="{{ old('suffix') }}"
                                placeholder="%">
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

                                <input type="checkbox" name="status" class="form-check-input" value="1" id="status"
                                    {{ old('status', '1') == '1' ? 'checked' : '' }}>

                                <label class="form-check-label" for="status">
                                    Active
                                </label>
                            </div>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Save Counter
                    </button>

                </form>

            </div>
        </div>

    </div>

@endsection
