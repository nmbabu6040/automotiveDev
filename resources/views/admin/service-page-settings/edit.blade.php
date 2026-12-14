@extends('layouts.admin')

@section('title', 'Service Page Settings')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Service Page Settings</h4>
            <a href="{{ route('services') }}" target="_blank" class="btn btn-outline-primary">
                View Service Page
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Update Service Page Content</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('service-page-settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h5 class="mb-3">Banner Section</h5>

                    <div class="mb-3">
                        <label class="form-label">Banner Title</label>
                        <input type="text" name="banner_title"
                            class="form-control @error('banner_title') is-invalid @enderror"
                            value="{{ old('banner_title', $setting->banner_title) }}">

                        @error('banner_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Banner Subtitle</label>
                        <input type="text" name="banner_subtitle"
                            class="form-control @error('banner_subtitle') is-invalid @enderror"
                            value="{{ old('banner_subtitle', $setting->banner_subtitle) }}">

                        @error('banner_subtitle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <h5 class="mb-3">Main Content Section</h5>

                    <div class="mb-3">
                        <label class="form-label">Main Heading</label>
                        <input type="text" name="main_heading"
                            class="form-control @error('main_heading') is-invalid @enderror"
                            value="{{ old('main_heading', $setting->main_heading) }}">

                        @error('main_heading')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Main Description</label>
                        <textarea name="main_description" rows="6"
                            class="form-control summernote @error('main_description') is-invalid @enderror">{{ old('main_description', $setting->main_description) }}</textarea>

                        @error('main_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Second Description</label>
                        <textarea name="second_description" rows="5" class="form-control summernote">{{ old('second_description', $setting->second_description) }}</textarea>

                        @error('second_description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>

    </div>
@endsection
