@extends('layouts.admin')

@section('title', 'Edit Vehicle')

@section('content')
    @php
        $specificationRows = old(
            'specifications',
            $inventory->specifications
                ->map(function ($specification) {
                    return [
                        'group_name' => $specification->group_name,
                        'specification_name' => $specification->specification_name,
                        'specification_value' => $specification->specification_value,
                        'sort_order' => $specification->sort_order,
                    ];
                })
                ->toArray(),
        );

        if (empty($specificationRows)) {
            $specificationRows = [
                [
                    'group_name' => '',
                    'specification_name' => '',
                    'specification_value' => '',
                    'sort_order' => 0,
                ],
            ];
        }

        $selectedFeatures = old('features', $inventory->features->pluck('id')->toArray());
    @endphp

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Edit Vehicle</h4>
                <p class="text-muted mb-0">{{ $inventory->name }}</p>
            </div>

            <a href="{{ route('inventories.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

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

        <form action="{{ route('inventories.update', $inventory->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Basic Information --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Basic Information</h5>
                </div>


                <div class="card-body">
                    <div class="row g-3">

                        {{-- Vehicle Name --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Vehicle Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $inventory->name) }}" required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Short Description --}}
                        <div class="col-md-6">
                            <label class="form-label">Short Description</label>
                            <textarea name="short_description" class="form-control" rows="2">{{ old('short_description', $inventory->short_description) }}</textarea>
                            @error('short_description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Year --}}
                        <div class="col-md-4">
                            <label for="year" class="form-label">Year</label>
                            <input type="number" name="year" id="year" class="form-control"
                                value="{{ old('year', $inventory->year) }}" min="1900" max="{{ date('Y') + 1 }}">
                            @error('year')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Make --}}
                        <div class="col-md-4">
                            <label for="make" class="form-label">Make</label>
                            <input type="text" name="make" id="make" class="form-control"
                                value="{{ old('make', $inventory->make) }}">
                            @error('make')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Model --}}
                        <div class="col-md-4">
                            <label for="model" class="form-label">Model</label>
                            <input type="text" name="model" id="model" class="form-control"
                                value="{{ old('model', $inventory->model) }}">
                            @error('model')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Stock Number --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Stock Number <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="stock_number" class="form-control"
                                value="{{ old('stock_number', $inventory->stock_number) }}" required>
                            @error('stock_number')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- VIN Number --}}
                        <div class="col-md-6">
                            <label class="form-label">VIN Number</label>
                            <input type="text" name="vin_number" class="form-control"
                                value="{{ old('vin_number', $inventory->vin_number) }}">
                            @error('vin_number')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Full Description --}}
                        <div class="col-12">
                            <label class="form-label">Full Description</label>

                            <textarea name="description" class="form-control summernote">{{ old('description', $inventory->description) }}</textarea>

                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

            </div>

            {{-- Pricing --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Pricing Information</h5>
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Regular Price <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control" min="0" step="0.01"
                                value="{{ old('price', $inventory->price) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Sale Price</label>
                            <input type="number" name="sale_price" class="form-control" min="0" step="0.01"
                                value="{{ old('sale_price', $inventory->sale_price) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Condition <span class="text-danger">*</span></label>
                            <select name="condition" class="form-select" required>
                                @foreach (['new' => 'New', 'used' => 'Used', 'certified' => 'Certified'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('condition', $inventory->condition) == $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Vehicle Specifications --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Vehicle Specifications</h5>
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        @php
                            $textFields = [
                                'body_style' => 'Body Style',
                                'engine' => 'Engine',
                                'transmission' => 'Transmission',
                                'drivetrain' => 'Drivetrain',
                                'exterior_color' => 'Exterior Color',
                                'interior_color' => 'Interior Color',
                                'fuel_type' => 'Fuel Type',
                                'fuel_mileage' => 'Fuel Mileage',
                                'owners' => 'Previous Owners',
                                'warranty' => 'Warranty',
                            ];

                            $numberFields = [
                                'mileage' => 'Mileage',
                                'doors' => 'Doors',
                                'passengers' => 'Passengers',
                                'city_mpg' => 'City MPG',
                                'highway_mpg' => 'Highway MPG',
                            ];
                        @endphp

                        @foreach ($textFields as $field => $label)
                            <div class="col-md-4">
                                <label class="form-label">{{ $label }}</label>
                                <input type="text" name="{{ $field }}" class="form-control"
                                    value="{{ old($field, $inventory->$field) }}">
                            </div>
                        @endforeach

                        @foreach ($numberFields as $field => $label)
                            <div class="col-md-4">
                                <label class="form-label">{{ $label }}</label>
                                <input type="number" name="{{ $field }}" class="form-control" min="0"
                                    step="{{ str_contains($field, 'mpg') ? '0.01' : '1' }}"
                                    value="{{ old($field, $inventory->$field) }}">
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            {{-- Technical Specifications --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Technical Specifications</h5>
                        <small class="text-muted">Manage grouped technical details for this vehicle.</small>
                    </div>

                    <button type="button" class="btn btn-sm btn-primary" id="addSpecification">
                        <i class="fas fa-plus"></i> Add Specification
                    </button>
                </div>

                <div class="card-body">
                    <div id="specificationContainer">

                        @foreach ($specificationRows as $index => $specification)
                            <div class="row specification-row g-3 mb-3 align-items-end">

                                <div class="col-md-3">
                                    <label class="form-label">Group Name</label>
                                    <input type="text" name="specifications[{{ $index }}][group_name]"
                                        class="form-control" value="{{ $specification['group_name'] ?? '' }}"
                                        placeholder="e.g. Engine Performance">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Specification Name</label>
                                    <input type="text" name="specifications[{{ $index }}][specification_name]"
                                        class="form-control" value="{{ $specification['specification_name'] ?? '' }}"
                                        placeholder="e.g. Horsepower">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Specification Value</label>
                                    <input type="text" name="specifications[{{ $index }}][specification_value]"
                                        class="form-control" value="{{ $specification['specification_value'] ?? '' }}"
                                        placeholder="e.g. 300 HP">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" name="specifications[{{ $index }}][sort_order]"
                                        class="form-control" value="{{ $specification['sort_order'] ?? 0 }}"
                                        min="0">
                                </div>

                                <div class="col-md-1">
                                    <button type="button" class="btn btn-outline-danger removeSpecification w-100"
                                        title="Remove Specification">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                            </div>
                        @endforeach

                    </div>

                    <small class="text-muted">
                        Leave the row empty if you don't want to add technical specifications.
                    </small>
                </div>
            </div>

            {{-- Location --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Vehicle Location</h5>
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control"
                                value="{{ old('location', $inventory->location) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Google Maps Embed URL</label>
                            <input type="url" name="map_embed_url" class="form-control"
                                value="{{ old('map_embed_url', $inventory->map_embed_url) }}">
                        </div>

                        <div class="col-md-6">
                            <label for="video_url" class="form-label">Video URL</label>
                            <input type="url" name="video_url" id="video_url" class="form-control"
                                value="{{ old('video_url', $inventory->video_url ?? '') }}"
                                placeholder="https://www.youtube.com/watch?v=...">

                            @error('video_url')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Other Comments</label>
                            <textarea name="other_comments" class="form-control summernote" rows="3">{{ old('other_comments', $inventory->other_comments) }}</textarea>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Brochure and Status --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Additional Information</h5>
                </div>

                <div class="card-body">
                    <div class="row align-items-center g-3">

                        <div class="col-md-12">
                            <label class="form-label">Replace PDF Brochure</label>
                            <input type="file" name="brochure" class="form-control" accept=".pdf">

                            <small class="text-muted">PDF only, maximum 10 MB.</small>

                            @if ($inventory->brochure)
                                <div class="mt-2">
                                    Current brochure:
                                    <a href="{{ asset('storage/' . $inventory->brochure) }}" target="_blank"
                                        rel="noopener">
                                        View PDF
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_featured" value="1" class="form-check-input"
                                    id="is_featured" @checked(old('is_featured', $inventory->is_featured))>

                                <label class="form-check-label" for="is_featured">
                                    Featured Vehicle
                                </label>
                            </div>
                        </div>

                        <!-- Certification Status -->
                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="hidden" name="is_certified" value="0">

                                <input type="checkbox" class="form-check-input" name="is_certified" id="is_certified"
                                    value="1"
                                    {{ old('is_certified', $inventory->is_certified ?? false) ? 'checked' : '' }}>

                                <label class="form-check-label" for="is_certified">
                                    Certified
                                </label>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="hidden" name="is_carfax_verified" value="0">

                                <input type="checkbox" class="form-check-input" name="is_carfax_verified"
                                    id="is_carfax_verified" value="1"
                                    {{ old('is_carfax_verified', $inventory->is_carfax_verified ?? false) ? 'checked' : '' }}>

                                <label class="form-check-label" for="is_carfax_verified">
                                    CARFAX® Verified
                                </label>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="checkbox" name="status" value="1" class="form-check-input"
                                    id="status" @checked(old('status', $inventory->status))>

                                <label class="form-check-label" for="status">
                                    Active Status
                                </label>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Vehicle Features --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Vehicle Features</h5>
                </div>

                <div class="card-body">
                    @if ($features->isEmpty())
                        <p class="text-muted mb-0">
                            No active vehicle features found.
                        </p>
                    @else
                        @foreach ($features->groupBy('category') as $category => $categoryFeatures)
                            <h6 class="fw-bold mt-3 mb-3">
                                {{ $category ?: 'Other' }}
                            </h6>

                            <div class="row">
                                @foreach ($categoryFeatures as $feature)
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="form-check">
                                            <input type="checkbox" name="features[]" value="{{ $feature->id }}"
                                                class="form-check-input" id="feature_{{ $feature->id }}"
                                                @checked(in_array($feature->id, $selectedFeatures))>

                                            <label class="form-check-label" for="feature_{{ $feature->id }}">
                                                {{ $feature->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @endif

                    @error('features')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Submit --}}
            <div class="d-flex justify-content-end gap-2 mb-4">
                <a href="{{ route('inventories.index') }}" class="btn btn-light border">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save"></i> Update Vehicle
                </button>
            </div>

        </form>

        {{-- Vehicle Gallery: Kept outside the main update form --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Vehicle Gallery</h5>
            </div>

            <div class="card-body">

                {{-- Upload Images --}}
                <form action="{{ route('inventories.images.upload', $inventory->id) }}" method="POST"
                    enctype="multipart/form-data" class="mb-4">

                    @csrf

                    <label class="form-label">Upload Vehicle Images</label>

                    <div class="input-group">
                        <input type="file" name="images[]" class="form-control"
                            accept="image/jpeg,image/png,image/webp" multiple required>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload Images
                        </button>
                    </div>

                    <small class="text-muted">
                        JPG, JPEG, PNG, WEBP. Maximum 5 MB per image, up to 20 images per upload.
                    </small>
                </form>

                @error('images')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                @foreach ($errors->get('images.*') as $messages)
                    @foreach ($messages as $message)
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @endforeach
                @endforeach

                {{-- Gallery Images --}}
                <div class="row g-3">

                    @forelse ($inventory->images as $image)
                        <div class="col-6 col-md-3 col-lg-2">
                            <div class="border rounded p-2 h-100">

                                <img src="{{ asset('storage/' . $image->image) }}" alt="Vehicle Image"
                                    class="img-fluid rounded w-100" style="height:120px; object-fit:cover;">

                                @if ($image->is_primary)
                                    <span class="badge bg-success mt-2">Primary Image</span>
                                @else
                                    <form action="{{ route('inventories.images.primary', [$inventory->id, $image->id]) }}"
                                        method="POST" class="mt-2">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                                            Set Primary
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('inventories.images.delete', [$inventory->id, $image->id]) }}"
                                    method="POST" class="mt-2" onsubmit="return confirm('Delete this image?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>

                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted mb-0">No vehicle images uploaded yet.</p>
                        </div>
                    @endforelse

                </div>

            </div>
        </div>

    </div>

    {{-- Technical Specifications Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('specificationContainer');
            const addButton = document.getElementById('addSpecification');

            if (!container || !addButton) return;

            let index = container.querySelectorAll('.specification-row').length;

            addButton.addEventListener('click', function() {
                const row = document.createElement('div');

                row.className = 'row specification-row g-3 mb-3 align-items-end';

                row.innerHTML = `
                    <div class="col-md-3">
                        <label class="form-label">Group Name</label>
                        <input type="text"
                            name="specifications[${index}][group_name]"
                            class="form-control"
                            placeholder="e.g. Engine Performance">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Specification Name</label>
                        <input type="text"
                            name="specifications[${index}][specification_name]"
                            class="form-control"
                            placeholder="e.g. Horsepower">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Specification Value</label>
                        <input type="text"
                            name="specifications[${index}][specification_value]"
                            class="form-control"
                            placeholder="e.g. 300 HP">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Sort Order</label>
                        <input type="number"
                            name="specifications[${index}][sort_order]"
                            class="form-control"
                            value="0" min="0">
                    </div>

                    <div class="col-md-1">
                        <button type="button"
                            class="btn btn-outline-danger removeSpecification w-100">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;

                container.appendChild(row);
                index++;
            });

            container.addEventListener('click', function(event) {
                const removeButton = event.target.closest('.removeSpecification');

                if (!removeButton) return;

                const row = removeButton.closest('.specification-row');
                const rows = container.querySelectorAll('.specification-row');

                if (rows.length > 1) {
                    row.remove();
                } else {
                    row.querySelectorAll('input').forEach(input => {
                        input.value = input.name.endsWith('[sort_order]') ? 0 : '';
                    });
                }
            });
        });
    </script>
@endsection
