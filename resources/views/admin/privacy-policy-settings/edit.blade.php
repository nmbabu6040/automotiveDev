@extends('layouts.admin')

@section('title', 'Privacy Policy Settings')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Privacy Policy Settings</h4>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Manage Privacy Policy Page</h5>
            </div>

            <form action="{{ route('privacy-policy-settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Banner Title</label>
                            <input type="text" name="banner_title"
                                class="form-control @error('banner_title') is-invalid @enderror"
                                value="{{ old('banner_title', $privacyPolicy->banner_title) }}">

                            @error('banner_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Page Title</label>
                            <input type="text" name="page_title"
                                class="form-control @error('page_title') is-invalid @enderror"
                                value="{{ old('page_title', $privacyPolicy->page_title) }}">

                            @error('page_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Banner Description</label>
                            <textarea name="banner_description" rows="3"
                                class="form-control @error('banner_description') is-invalid @enderror">{{ old('banner_description', $privacyPolicy->banner_description) }}</textarea>

                            @error('banner_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Page Description</label>
                            <textarea name="page_description" rows="3" class="form-control @error('page_description') is-invalid @enderror">{{ old('page_description', $privacyPolicy->page_description) }}</textarea>

                            @error('page_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Privacy Policy Content</label>
                            <textarea name="content" class="form-control summernote @error('content') is-invalid @enderror">{{ old('content', $privacyPolicy->content) }}</textarea>

                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                                    {{ old('status', $privacyPolicy->status) ? 'checked' : '' }}>

                                <label class="form-check-label" for="status">
                                    Active
                                </label>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>

            </form>
        </div>

    </div>
@endsection
