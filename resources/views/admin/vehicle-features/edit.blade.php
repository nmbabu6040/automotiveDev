@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between mb-4">
            <h4>Edit Vehicle Feature</h4>
            <a href="{{ route('vehicle-features.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('vehicle-features.update', $vehicleFeature->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Feature Name *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $vehicleFeature->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">Select Category</option>
                            @foreach (['Comfort', 'Safety', 'Entertainment', 'Exterior', 'Interior', 'Other'] as $category)
                                <option value="{{ $category }}" @selected(old('category', $vehicleFeature->category) == $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                            @checked(old('status', $vehicleFeature->status))>
                        <label class="form-check-label" for="status">Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update Feature
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
