@csrf

<div class="row">

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">
                        Tag Name <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="name" class="form-control" value="{{ old('name', $tag->name) }}"
                        placeholder="Enter tag name" required>

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>

                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $tag->slug) }}"
                        placeholder="Leave blank to generate automatically">

                    @error('slug')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0">Tag Settings</h6>
            </div>

            <div class="card-body">
                <div class="form-check form-switch">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="tagStatus"
                        {{ old('status', $tag->exists ? $tag->status : true) ? 'checked' : '' }}>

                    <label class="form-check-label" for="tagStatus">
                        Active Status
                    </label>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save me-1"></i>
        {{ $tag->exists ? 'Update Tag' : 'Save Tag' }}
    </button>

    <a href="{{ route('blog-tags.index') }}" class="btn btn-secondary">
        Cancel
    </a>
</div>
