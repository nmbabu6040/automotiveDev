{{-- Display Validation Errors --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    // Edit করার সময় database-এর data নেবে
    // Create করার সময় default value নেবে
    $slide = $heroSlide;
@endphp

<div class="row">

    {{-- Hero Background Image --}}
    <div class="col-md-12 mb-4">

        <label class="form-label fw-semibold">
            Background Image <span class="text-danger">*</span>
        </label>

        <div class="mb-3">
            @if ($slide && $slide->image)
                <img src="{{ asset('storage/' . $slide->image) }}" id="imagePreview"
                    style="width:250px;height:130px;object-fit:cover;border-radius:8px;">
            @else
                <img src="" id="imagePreview"
                    style="width:250px;height:130px;object-fit:cover;border-radius:8px;display:none;">
            @endif
        </div>

        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp"
            onchange="previewHeroImage(this)">

        <small class="text-muted">
            Recommended: JPG, PNG or WebP. Maximum 2MB.
        </small>

        @error('image')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>


    {{-- Heading --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Heading (H2)</label>

        <input type="text" name="heading" class="form-control" value="{{ old('heading', $slide?->heading) }}"
            placeholder="Enter main heading">
    </div>


    {{-- Subheading --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Subheading (H3)</label>

        <input type="text" name="subheading" class="form-control"
            value="{{ old('subheading', $slide?->subheading) }}" placeholder="Enter subheading">
    </div>


    {{-- Description --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Description</label>

        <textarea name="description" rows="3" class="form-control" placeholder="Enter description">{{ old('description', $slide?->description) }}</textarea>
    </div>


    {{-- Bottom Text --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Bottom Text (H4)</label>

        <textarea name="bottom_text" rows="3" class="form-control" placeholder="Enter additional text">{{ old('bottom_text', $slide?->bottom_text) }}</textarea>
    </div>


    {{-- Button Text --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Button Text</label>

        <input type="text" name="button_text" class="form-control"
            value="{{ old('button_text', $slide?->button_text) }}" placeholder="Explore More">
    </div>


    {{-- Button URL --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Button URL</label>

        <input type="text" name="button_url" class="form-control"
            value="{{ old('button_url', $slide?->button_url) }}" placeholder="/contact or https://example.com">
    </div>


    {{-- Content Position --}}
    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">Content Position</label>

        <select name="position" class="form-select">

            <option value="left" {{ old('position', $slide?->position ?? 'left') == 'left' ? 'selected' : '' }}>
                Left
            </option>

            <option value="right" {{ old('position', $slide?->position ?? 'left') == 'right' ? 'selected' : '' }}>
                Right
            </option>

        </select>
    </div>


    {{-- Sorting Order --}}
    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">Sorting Order</label>

        <input type="number" name="sort_order" class="form-control" min="0"
            value="{{ old('sort_order', $slide?->sort_order ?? 0) }}">
    </div>


    {{-- Status --}}
    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold d-block">Status</label>

        <div class="form-check form-switch mt-2">
            <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                {{ old('status', $slide?->status ?? 1) ? 'checked' : '' }}>

            <label class="form-check-label" for="status">
                Active
            </label>
        </div>
    </div>


    {{-- Submit Button --}}
    <div class="col-12 mt-3">
        <hr>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i>
            {{ $buttonText }}
        </button>

        <a href="{{ route('hero-slides.index') }}" class="btn btn-light border px-4">
            Cancel
        </a>
    </div>

</div>


{{-- Image Preview Script --}}
<script>
    function previewHeroImage(input) {

        const preview = document.getElementById('imagePreview');

        if (input.files && input.files[0]) {

            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
