@extends('layouts.admin')

@section('title', 'Add New Vehicle')

@section('content')
    @php
        $specificationRows = old('specifications', [
            [
                'group_name' => '',
                'specification_name' => '',
                'specification_value' => '',
                'sort_order' => 0,
            ],
        ]);
    @endphp

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Add New Vehicle</h4>
                <p class="text-muted mb-0">Enter vehicle information below.</p>
            </div>

            <a href="{{ route('inventories.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Inventory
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

        <form action="{{ route('inventories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Basic Information --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Basic Information</h5>
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        {{-- Vehicle Name --}}
                        <div class="col-md-6">
                            <label class="form-label">Vehicle Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required
                                placeholder="e.g. Toyota Corolla 2024">
                        </div>

                        {{-- short description  --}}
                        <div class="col-md-6">
                            <label class="form-label">Short Description</label>
                            <textarea name="short_description" class="form-control" rows="2">{{ old('short_description') }}</textarea>
                        </div>

                        {{-- Year --}}
                        <div class="col-md-4">
                            <label for="year" class="form-label">Year</label>
                            <input type="number" name="year" id="year" class="form-control"
                                value="{{ old('year') }}" placeholder="e.g. 2024" min="1900"
                                max="{{ date('Y') + 1 }}">

                            @error('year')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Make --}}
                        <div class="col-md-4">
                            <label for="make" class="form-label">Make</label>
                            <input type="text" name="make" id="make" class="form-control"
                                value="{{ old('make') }}" placeholder="e.g. Toyota">

                            @error('make')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Model --}}
                        <div class="col-md-4">
                            <label for="model" class="form-label">Model</label>
                            <input type="text" name="model" id="model" class="form-control"
                                value="{{ old('model') }}" placeholder="e.g. Corolla">

                            @error('model')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- stock number  --}}
                        <div class="col-md-6">
                            <label class="form-label">Stock Number <span class="text-danger">*</span></label>
                            <input type="text" name="stock_number" class="form-control"
                                value="{{ old('stock_number') }}" required>
                        </div>

                        {{-- VIN number  --}}
                        <div class="col-md-6">
                            <label class="form-label">VIN Number</label>
                            <input type="text" name="vin_number" class="form-control" value="{{ old('vin_number') }}">
                        </div>


                        {{-- full description  --}}
                        <div class="col-12">
                            <label class="form-label">Full Description</label>
                            <textarea name="description" class="form-control summernote" rows="5">{{ old('description') }}</textarea>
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
                            <input type="number" name="price" class="form-control" value="{{ old('price', 0) }}"
                                min="0" step="0.01" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Sale Price</label>
                            <input type="number" name="sale_price" class="form-control" value="{{ old('sale_price') }}"
                                min="0" step="0.01">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Condition <span class="text-danger">*</span></label>
                            <select name="condition" class="form-select" required>
                                <option value="used" @selected(old('condition', 'used') == 'used')>Used</option>
                                <option value="new" @selected(old('condition') == 'new')>New</option>
                                <option value="certified" @selected(old('condition') == 'certified')>Certified</option>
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

                        <div class="col-md-4">
                            <label class="form-label">Body Style</label>
                            <input type="text" name="body_style" class="form-control"
                                value="{{ old('body_style') }}" placeholder="SUV, Sedan, Hatchback">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Engine</label>
                            <input type="text" name="engine" class="form-control" value="{{ old('engine') }}"
                                placeholder="2.0L 4-Cylinder">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Transmission</label>
                            <input type="text" name="transmission" class="form-control"
                                value="{{ old('transmission') }}" placeholder="Automatic">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Drivetrain</label>
                            <input type="text" name="drivetrain" class="form-control"
                                value="{{ old('drivetrain') }}" placeholder="FWD, RWD, AWD, 4WD">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Exterior Color</label>
                            <input type="text" name="exterior_color" class="form-control"
                                value="{{ old('exterior_color') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Interior Color</label>
                            <input type="text" name="interior_color" class="form-control"
                                value="{{ old('interior_color') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Mileage</label>
                            <input type="number" name="mileage" class="form-control" value="{{ old('mileage', 0) }}"
                                min="0">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Doors</label>
                            <input type="number" name="doors" class="form-control" value="{{ old('doors') }}"
                                min="1">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Passengers</label>
                            <input type="number" name="passengers" class="form-control"
                                value="{{ old('passengers') }}" min="1">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fuel Type</label>
                            <input type="text" name="fuel_type" class="form-control" value="{{ old('fuel_type') }}"
                                placeholder="Petrol, Diesel, Hybrid">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fuel Mileage</label>
                            <input type="text" name="fuel_mileage" class="form-control"
                                value="{{ old('fuel_mileage') }}" placeholder="15 km/L">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Previous Owners</label>
                            <input type="text" name="owners" class="form-control" value="{{ old('owners') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Warranty</label>
                            <input type="text" name="warranty" class="form-control" value="{{ old('warranty') }}"
                                placeholder="e.g. 2 Years">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">City MPG</label>
                            <input type="number" name="city_mpg" class="form-control" value="{{ old('city_mpg') }}"
                                min="0" step="0.01">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Highway MPG</label>
                            <input type="number" name="highway_mpg" class="form-control"
                                value="{{ old('highway_mpg') }}" min="0" step="0.01">
                        </div>

                    </div>
                </div>
            </div>

            {{-- Technical Specifications --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Technical Specifications</h5>
                        <small class="text-muted">Add grouped technical details for this vehicle.</small>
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
                            <input type="text" name="location" class="form-control" value="{{ old('location') }}"
                                placeholder="City, Country">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Google Maps Embed URL</label>
                            <input type="url" name="map_embed_url" class="form-control"
                                value="{{ old('map_embed_url') }}" placeholder="https://www.google.com/maps/embed?...">
                        </div>

                        <div class="col-md-6">
                            <label for="video_url" class="form-label">Video URL</label>
                            <input type="url" name="video_url" id="video_url" class="form-control"
                                value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=...">

                            @error('video_url')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Other Comments</label>
                            <textarea name="other_comments" class="form-control summernote" rows="3">{{ old('other_comments') }}</textarea>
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
                            <label class="form-label">PDF Brochure</label>
                            <input type="file" name="brochure" class="form-control" accept=".pdf">
                            <small class="text-muted">PDF only, maximum 10 MB.</small>
                        </div>

                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_featured" value="1" class="form-check-input"
                                    id="is_featured" @checked(old('is_featured'))>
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
                                    id="status" @checked(old('status', 1))>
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
                            <a href="{{ route('vehicle-features.create') }}">Add Features</a>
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
                                                @checked(in_array($feature->id, old('features', [])))>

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
                    <i class="fas fa-save"></i> Save Vehicle
                </button>
            </div>

        </form>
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
