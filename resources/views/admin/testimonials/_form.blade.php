<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Testimonial Information</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $testimonial->name ?? '') }}"
                        class="form-control @error('name') is-invalid @enderror" placeholder="Enter customer name"
                        required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation"
                        value="{{ old('designation', $testimonial->designation ?? '') }}" class="form-control"
                        placeholder="e.g. Business Owner">
                </div>

                <div class="mb-3">
                    <label class="form-label">Testimonial Message <span class="text-danger">*</span></label>
                    <textarea name="message" rows="6" class="form-control @error('message') is-invalid @enderror"
                        placeholder="Enter testimonial message" required>{{ old('message', $testimonial->message ?? '') }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Image & Publish Settings</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Customer Image</label>

                    <input type="file" name="image" id="image"
                        class="form-control @error('image') is-invalid @enderror"
                        accept="image/jpeg,image/png,image/webp">

                    <small class="text-muted">JPG, PNG, WEBP. Maximum 2MB.</small>

                    @error('image')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    <div class="mt-3">
                        <img id="imagePreview"
                            src="{{ !empty($testimonial?->image) ? asset('storage/' . $testimonial->image) : '' }}"
                            alt="Preview"
                            style="{{ !empty($testimonial?->image) ? '' : 'display:none;' }} width:100px;height:100px;object-fit:cover;border-radius:5px;">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order"
                        value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" class="form-control"
                        min="0">
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                        {{ old('status', $testimonial->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-save"></i> Save Testimonial
                </button>

                <a href="{{ route('testimonials.index') }}" class="btn btn-secondary w-100 mt-2">Cancel</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.getElementById('image')?.addEventListener('change', function(event) {
            const preview = document.getElementById('imagePreview');
            const file = event.target.files[0];

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        });
    </script>
@endpush
