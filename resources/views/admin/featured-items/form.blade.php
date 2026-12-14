@php
    $item = $featuredItem ?? null;
@endphp

<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">Featured Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @error('image')
            <small class="text-danger">{{ $message }}</small>
        @enderror

        @if ($item?->image)
            <img src="{{ $item->image_url }}" width="150" class="mt-3 rounded">
        @endif
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Back Title</label>
        <input type="text" name="back_title" class="form-control"
            value="{{ old('back_title', $item?->back_title) }}">
        @error('back_title')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">Heading</label>
        <input type="text" name="heading" class="form-control" value="{{ old('heading', $item?->heading) }}"
            required>
        @error('heading')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control summernote" rows="4">{{ old('description', $item?->description) }}</textarea>
        @error('description')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Filter Type</label>
        <select name="filter_type" class="form-select">
            <option value="">No Filter</option>
            @foreach ($filterTypes as $type)
                <option value="{{ $type }}" @selected(old('filter_type', $item?->filter_type) == $type)>
                    {{ ucwords(str_replace('_', ' ', $type)) }}
                </option>
            @endforeach
        </select>
        @error('filter_type')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Filter Value</label>
        <input type="text" name="filter_value" class="form-control"
            value="{{ old('filter_value', $item?->filter_value) }}" placeholder="Example: SUV, New, Petrol">
        @error('filter_value')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Custom Listing URL (Optional)</label>
        <input type="text" name="link_url" class="form-control" value="{{ old('link_url', $item?->link_url) }}"
            placeholder="/inventory">
        <small class="text-muted">
            Use only when no Filter Type is selected.
        </small>
        @error('link_url')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Single Inventory URL (Optional)</label>
        <input type="text" name="detail_url" class="form-control"
            value="{{ old('detail_url', $item?->detail_url) }}" placeholder="/inventory/toyota-corolla-2024">
        <small class="text-muted">
            Second icon will open this specific vehicle page.
        </small>
        @error('detail_url')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" min="0"
            value="{{ old('sort_order', $item?->sort_order ?? 0) }}">
        @error('sort_order')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3 d-flex align-items-center">
        <div class="form-check">
            <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                @checked(old('status', $item?->status ?? true))>
            <label class="form-check-label" for="status">Active</label>
        </div>
    </div>

</div>
