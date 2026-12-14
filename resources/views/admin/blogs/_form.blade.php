@csrf

@php
    $selectedTags = old('tags', $selectedTags ?? ($blog->exists ? $blog->tags->pluck('id')->toArray() : []));

    $selectedTags = array_map('intval', (array) $selectedTags);
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Blog Information</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Blog Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $blog->title) }}" placeholder="Enter blog title" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                        value="{{ old('slug', $blog->slug) }}" placeholder="Leave empty to generate automatically">
                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control"
                        value="{{ old('subtitle', $blog->subtitle) }}" placeholder="Enter blog subtitle">
                </div>

                <div class="mb-3">
                    <label class="form-label">Content <span class="text-danger">*</span></label>
                    <textarea name="content" class="form-control summernote @error('content') is-invalid @enderror" required>{{ old('content', $blog->content) }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Blog Tags</label>

                    <select name="tags[]" class="form-select @error('tags') is-invalid @enderror" multiple
                        size="6">
                        @foreach ($tags as $tag)
                            <option value="{{ $tag->id }}"
                                {{ in_array($tag->id, $selectedTags) ? 'selected' : '' }}>
                                {{ $tag->name }}
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Hold Ctrl (Windows) or Command (Mac) to select multiple tags.
                    </small>

                    @error('tags')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    @error('tags.*')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Publish Settings</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">
                        Blog Category <span class="text-danger">*</span>
                    </label>

                    <select name="blog_category_id" class="form-select @error('blog_category_id') is-invalid @enderror"
                        required>
                        <option value="">Select Category</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('blog_category_id', $blog->blog_category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('blog_category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control"
                        value="{{ old('author', $blog->author) }}" placeholder="Author name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Published Date</label>
                    <input type="datetime-local" name="published_at" class="form-control"
                        value="{{ old('published_at', $blog->published_at?->format('Y-m-d\TH:i')) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control"
                        value="{{ old('sort_order', $blog->sort_order ?? 0) }}" min="0">
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="blogStatus"
                        {{ old('status', $blog->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="blogStatus">Publish Blog</label>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Featured Image</h5>
            </div>

            <div class="card-body">
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                    accept="image/jpeg,image/png,image/webp" onchange="previewBlogImage(event)">

                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <img id="blogImagePreview" src="{{ $blog->image ? asset('storage/' . $blog->image) : '' }}"
                    class="img-fluid rounded mt-3"
                    style="{{ $blog->image ? '' : 'display:none;' }};max-height:220px;object-fit:cover">
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-save me-1"></i>
            {{ $blog->exists ? 'Update Blog' : 'Save Blog' }}
        </button>

        <a href="{{ route('blogs.index') }}" class="btn btn-light border w-100 mt-2">
            Cancel
        </a>
    </div>
</div>

@push('scripts')
    <script>
        function previewBlogImage(event) {
            const preview = document.getElementById('blogImagePreview');
            const file = event.target.files[0];

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        }
    </script>
@endpush
