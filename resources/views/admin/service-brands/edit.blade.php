@extends('layouts.admin')

@section('title', 'Edit Brand')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Edit Featured Brand</h4>

            <a href="{{ route('service-brands.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('service-brands.update', $serviceBrand->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Brand Name</label>

                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $serviceBrand->name) }}">

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Logo</label>
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $serviceBrand->logo) }}" alt="{{ $serviceBrand->name }}"
                                style="width: 120px; height: 80px; object-fit: contain;">
                        </div>

                        <label class="form-label">Change Logo (Optional)</label>

                        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror"
                            accept="image/*">

                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Website URL</label>

                        <input type="url" name="website_url"
                            class="form-control @error('website_url') is-invalid @enderror"
                            value="{{ old('website_url', $serviceBrand->website_url) }}" placeholder="https://example.com">

                        @error('website_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>

                        <input type="number" name="sort_order"
                            class="form-control @error('sort_order') is-invalid @enderror"
                            value="{{ old('sort_order', $serviceBrand->sort_order) }}" min="0">

                        @error('sort_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <input type="hidden" name="status" value="0">

                    <div class="form-check mb-4">
                        <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                            {{ old('status', $serviceBrand->status ? '1' : '0') == '1' ? 'checked' : '' }}>

                        <label class="form-check-label" for="status">
                            Active
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Brand
                    </button>

                </form>

            </div>
        </div>

    </div>
@endsection
