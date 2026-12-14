@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4>Test Drive CTA Settings</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('test-drive-cta.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Heading</label>
                        <input type="text" name="heading" class="form-control" value="{{ old('heading', $cta->heading) }}"
                            required>
                        @error('heading')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Highlight Text</label>
                        <input type="text" name="highlight_text" class="form-control"
                            value="{{ old('highlight_text', $cta->highlight_text) }}">
                        @error('highlight_text')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Button Text</label>
                        <input type="text" name="button_text" class="form-control"
                            value="{{ old('button_text', $cta->button_text) }}" required>
                        @error('button_text')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Button URL</label>
                        <input type="text" name="button_url" class="form-control"
                            value="{{ old('button_url', $cta->button_url) }}">
                        @error('button_url')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                            @checked(old('status', $cta->status))>
                        <label class="form-check-label" for="status">Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Update CTA</button>
                </form>
            </div>
        </div>
    </div>
@endsection
