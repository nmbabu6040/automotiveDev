<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Why Choose Us Information</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $blogWhyChoose->title ?? '') }}"
                        class="form-control @error('title') is-invalid @enderror" placeholder="Enter title" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                        placeholder="Enter description">{{ old('description', $blogWhyChoose->description ?? '') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Publish Settings</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order"
                        value="{{ old('sort_order', $blogWhyChoose->sort_order ?? 0) }}" class="form-control"
                        min="0">
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                        {{ old('status', $blogWhyChoose->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-save"></i> Save
                </button>

                <a href="{{ route('blog-why-chooses.index') }}" class="btn btn-secondary w-100 mt-2">Cancel</a>
            </div>
        </div>
    </div>
</div>
