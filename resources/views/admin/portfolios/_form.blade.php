@php
    $categories = [
        'convertible' => 'Convertible',
        'coupe' => 'Coupe',
        'hardtop' => 'Hardtop',
        'sedan' => 'Sedan',
        'sports-car' => 'Sports Car',
        'suv' => 'SUV',
    ];
@endphp

<div class="row">

    <div class="col-md-8 mb-3">
        <label class="form-label">Portfolio Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $portfolio->title) }}" placeholder="Enter portfolio title" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Category <span class="text-danger">*</span></label>
        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
            <option value="">Select Category</option>
            @foreach ($categories as $value => $label)
                <option value="{{ $value }}"
                    {{ old('category', $portfolio->category) == $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">
            Portfolio Image
            @if (!$portfolio->exists)
                <span class="text-danger">*</span>
            @endif
        </label>

        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*"
            {{ !$portfolio->exists ? 'required' : '' }} onchange="previewPortfolioImage(event)">

        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <img id="portfolioImagePreview" src="{{ $portfolio->image ? asset('storage/' . $portfolio->image) : '' }}"
                style="{{ $portfolio->image ? '' : 'display:none;' }} width:150px;height:110px;object-fit:cover;"
                alt="Portfolio preview">
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" min="0" class="form-control"
            value="{{ old('sort_order', $portfolio->sort_order ?? 0) }}">
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label d-block">Status</label>
        <div class="form-check form-switch mt-2">
            <input type="checkbox" name="status" value="1" class="form-check-input" id="portfolioStatus"
                {{ old('status', $portfolio->exists ? $portfolio->status : true) ? 'checked' : '' }}>
            <label class="form-check-label" for="portfolioStatus">Active</label>
        </div>
    </div>

</div>

<button type="submit" class="btn btn-primary">
    {{ $portfolio->exists ? 'Update Portfolio' : 'Save Portfolio' }}
</button>

<a href="{{ route('portfolios.index') }}" class="btn btn-secondary">Cancel</a>

@push('scripts')
    <script>
        function previewPortfolioImage(event) {
            const image = document.getElementById('portfolioImagePreview');
            const file = event.target.files[0];

            if (file) {
                image.src = URL.createObjectURL(file);
                image.style.display = 'block';
            }
        }
    </script>
@endpush
