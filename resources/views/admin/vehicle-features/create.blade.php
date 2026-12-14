@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between mb-4">
            <h4>Add Vehicle Feature</h4>
            <a href="{{ route('vehicle-features.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('vehicle-features.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Feature Name *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">Select Category</option>
                            @foreach (['Comfort', 'Safety', 'Entertainment', 'Exterior', 'Interior', 'Other'] as $category)
                                <option value="{{ $category }}" @selected(old('category') == $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                            checked>
                        <label class="form-check-label" for="status">Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Save Feature
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
