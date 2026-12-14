@php
    $isEdit = isset($faq);
@endphp

<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">FAQ Category <span class="text-danger">*</span></label>

        <select name="faq_category_id" class="form-select" required>
            <option value="">Select Category</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('faq_category_id', $faq->faq_category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @error('faq_category_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Sort Order</label>

        <input type="number" name="sort_order" class="form-control"
            value="{{ old('sort_order', $faq->sort_order ?? 0) }}" min="0">
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">Question <span class="text-danger">*</span></label>

        <input type="text" name="question" class="form-control" value="{{ old('question', $faq->question ?? '') }}"
            placeholder="Enter FAQ question" required>

        @error('question')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">Answer <span class="text-danger">*</span></label>

        <textarea name="answer" class="form-control summernote" rows="6" required>{{ old('answer', $faq->answer ?? '') }}</textarea>

        @error('answer')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>

        <div class="form-check mt-2">
            <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                {{ old('status', $faq->status ?? true) ? 'checked' : '' }}>

            <label class="form-check-label" for="status">Active</label>
        </div>
    </div>

</div>

<div class="mt-3">
    <button type="submit" class="btn btn-primary">
        {{ $isEdit ? 'Update FAQ' : 'Save FAQ' }}
    </button>

    <a href="{{ route('faqs.index') }}" class="btn btn-secondary">
        Cancel
    </a>
</div>
