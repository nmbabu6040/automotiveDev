@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Homepage Inventory Section</h4>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Update Inventory Section</h5>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('homepage-inventory-section.update') }}" method="POST">

                    @csrf
                    @method('PUT')

                    <!-- Heading -->
                    <div class="mb-3">
                        <label class="form-label">Heading</label>

                        <input type="text" name="heading" class="form-control @error('heading') is-invalid @enderror"
                            value="{{ old('heading', $section->heading) }}" required>

                        @error('heading')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Sub Heading -->
                    <div class="mb-3">
                        <label class="form-label">Sub Heading</label>

                        <input type="text" name="sub_heading" class="form-control"
                            value="{{ old('sub_heading', $section->sub_heading) }}" placeholder="TO YOUR NEW WEBSITE">
                    </div>

                    <!-- Description One -->
                    <div class="mb-3">
                        <label class="form-label">Description One</label>

                        <textarea name="description_one" rows="5" class="form-control summernote">{{ old('description_one', $section->description_one) }}</textarea>
                    </div>

                    <!-- Description Two -->
                    <div class="mb-3">
                        <label class="form-label">Description Two</label>

                        <textarea name="description_two" rows="5" class="form-control summernote">{{ old('description_two', $section->description_two) }}</textarea>
                    </div>

                    <!-- Highlight One -->
                    <div class="mb-3">
                        <label class="form-label">First Highlight Text</label>

                        <input type="text" name="highlight_one" class="form-control"
                            value="{{ old('highlight_one', $section->highlight_one) }}" placeholder="vivendo scriptorem">
                    </div>

                    <!-- Highlight Two -->
                    <div class="mb-3">
                        <label class="form-label">Second Highlight Text</label>

                        <input type="text" name="highlight_two" class="form-control"
                            value="{{ old('highlight_two', $section->highlight_two) }}" placeholder="idque graecis">
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                                {{ old('status', $section->status) ? 'checked' : '' }}>

                            <label class="form-check-label" for="status">
                                Active
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update Section
                    </button>

                </form>

            </div>
        </div>

    </div>
@endsection
