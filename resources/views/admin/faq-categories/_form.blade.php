@php
    $isEdit = isset($faqCategory);
@endphp

<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">Category Name <span class="text-danger">*</span></label>

        <input type="text" name="name" class="form-control" value="{{ old('name', $faqCategory->name ?? '') }}"
            placeholder="Enter category name" required>

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Sort Order</label>

        <input type="number" name="sort_order" class="form-control"
            value="{{ old('sort_order', $faqCategory->sort_order ?? 0) }}" min="0">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>

        <div class="form-check mt-2">
            <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                {{ old('status', $faqCategory->status ?? true) ? 'checked' : '' }}>

            <label class="form-check-label" for="status">Active</label>
        </div>
    </div>

</div>

<div class="mt-3">
    <button type="submit" class="btn btn-primary">
        {{ $isEdit ? 'Update Category' : 'Save Category' }}
    </button>

    <a href="{{ route('faq-categories.index') }}" class="btn btn-secondary">
        Cancel
    </a>
</div>
