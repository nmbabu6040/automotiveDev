@csrf

<div class="row">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Category Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}"
                        placeholder="Enter category name" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}"
                        placeholder="Leave blank to generate automatically">
                    @error('slug')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="5" placeholder="Write category description">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0">Category Settings</h6>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" min="0"
                        value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="categoryStatus"
                        {{ old('status', $category->exists ? $category->status : true) ? 'checked' : '' }}>

                    <label class="form-check-label" for="categoryStatus">
                        Active Status
                    </label>
                </div>

            </div>
        </div>

    </div>

</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save me-1"></i> {{ $category->exists ? 'Update Category' : 'Save Category' }}
    </button>

    <a href="{{ route('blog-categories.index') }}" class="btn btn-secondary">
        Cancel
    </a>
</div>
