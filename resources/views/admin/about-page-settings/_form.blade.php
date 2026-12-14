@php
    $isEdit = isset($aboutPageSetting);
@endphp

<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">Banner Title</label>
        <input type="text" name="banner_title" class="form-control"
            value="{{ old('banner_title', $aboutPageSetting->banner_title ?? '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Mission Title</label>
        <input type="text" name="mission_title" class="form-control"
            value="{{ old('mission_title', $aboutPageSetting->mission_title ?? '') }}">
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">Banner Description</label>
        <textarea name="banner_description" class="form-control" rows="3">{{ old('banner_description', $aboutPageSetting->banner_description ?? '') }}</textarea>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">Mission Content</label>
        <textarea name="mission_content" class="form-control summernote" rows="8">{{ old('mission_content', $aboutPageSetting->mission_content ?? '') }}</textarea>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Mission Image</label>

        <input type="file" name="mission_image" class="form-control" accept="image/*">

        @if ($isEdit && $aboutPageSetting->mission_image)
            <div class="mt-3">
                <img src="{{ asset('storage/' . $aboutPageSetting->mission_image) }}" width="150" height="100"
                    class="rounded border" style="object-fit: cover;">

                <div class="form-check mt-2">
                    <input type="checkbox" name="remove_mission_image" value="1" class="form-check-input"
                        id="removeMissionImage">

                    <label class="form-check-label text-danger" for="removeMissionImage">
                        Remove Current Image
                    </label>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>
        <div class="form-check mt-2">
            <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                {{ old('status', $aboutPageSetting->status ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="status">Active</label>
        </div>
    </div>

</div>

<div class="mt-3">
    <button type="submit" class="btn btn-primary">
        {{ $isEdit ? 'Update Settings' : 'Save Settings' }}
    </button>

    <a href="{{ route('about-page-settings.index') }}" class="btn btn-secondary">
        Cancel
    </a>
</div>
