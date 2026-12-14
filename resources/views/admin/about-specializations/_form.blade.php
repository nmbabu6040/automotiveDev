@php
    $isEdit = isset($aboutSpecialization);
@endphp

<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">Specialization Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control"
            value="{{ old('title', $aboutSpecialization->title ?? '') }}" required>
        @error('title')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Percentage (%) <span class="text-danger">*</span></label>
        <input type="number" name="percentage" class="form-control" min="0" max="100"
            value="{{ old('percentage', $aboutSpecialization->percentage ?? 0) }}" required>
        @error('percentage')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" min="0"
            value="{{ old('sort_order', $aboutSpecialization->sort_order ?? 0) }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>
        <div class="form-check mt-2">
            <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                {{ old('status', $aboutSpecialization->status ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="status">Active</label>
        </div>
    </div>

</div>

<div class="mt-3">
    <button type="submit" class="btn btn-primary">
        {{ $isEdit ? 'Update Specialization' : 'Save Specialization' }}
    </button>

    <a href="{{ route('about-specializations.index') }}" class="btn btn-secondary">
        Cancel
    </a>
</div>
