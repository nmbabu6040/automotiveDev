@extends('layouts.admin')

@section('title', 'Edit Consideration')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Edit Consideration</h4>

            <a href="{{ route('service-considerations.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('service-considerations.update', $serviceConsideration->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Title</label>

                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $serviceConsideration->title) }}"
                            placeholder="Enter consideration title">

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>

                        <input type="number" name="sort_order"
                            class="form-control @error('sort_order') is-invalid @enderror"
                            value="{{ old('sort_order', $serviceConsideration->sort_order) }}" min="0">

                        @error('sort_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <input type="hidden" name="status" value="0">

                    <div class="form-check mb-4">
                        <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                            {{ old('status', $serviceConsideration->status ? '1' : '0') == '1' ? 'checked' : '' }}>

                        <label class="form-check-label" for="status">
                            Active
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Consideration
                    </button>

                </form>

            </div>
        </div>

    </div>
@endsection
