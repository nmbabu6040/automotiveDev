@extends('layouts.frontend')

@section('content')
    <div class="container py-5">

        <div class="row mb-4">
            <div class="col-12">
                <h2>Compare Vehicles</h2>
                <p>Compare your selected vehicles side by side.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">

                <thead>
                    <tr>
                        <th class="text-start">Vehicle Information</th>

                        @foreach ($inventories as $inventory)
                            <th>
                                {{ $inventory->name }}

                                <div class="mt-3">
                                    @php
                                        $primaryImage =
                                            $inventory->images->firstWhere('is_primary', 1) ??
                                            $inventory->images->first();
                                    @endphp

                                    @if ($primaryImage)
                                        <img src="{{ asset('storage/' . $primaryImage->image) }}" alt="{{ $inventory->name }}"
                                            class="img-fluid" style="max-width: 220px;">
                                    @else
                                        <img src="{{ asset('frontend/images/no-image.png') }}" alt="{{ $inventory->name }}"
                                            class="img-fluid" style="max-width: 220px;">
                                    @endif
                                </div>

                                <a href="{{ route('frontend.inventories.show', $inventory->slug) }}"
                                    class="btn btn-primary btn-sm mt-3">
                                    View Details
                                </a>
                            </th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>

                    @php
                        $comparisonFields = [
                            'Year' => 'year',
                            'Make' => 'make',
                            'Model' => 'model',
                            'Stock Number' => 'stock_number',
                            'Body Style' => 'body_style',
                            'Engine' => 'engine',
                            'Transmission' => 'transmission',
                            'DriveTrain' => 'drivetrain',
                            'Exterior Color' => 'exterior_color',
                            'Interior Color' => 'interior_color',
                            'Mileage' => 'mileage',
                            'Doors' => 'doors',
                            'Passengers' => 'passengers',
                            'Fuel Type' => 'fuel_type',
                            'Fuel Mileage' => 'fuel_mileage',
                            'Condition' => 'condition',
                            'Owners' => 'owners',
                            'Warranty' => 'warranty',
                            'City MPG' => 'city_mpg',
                            'Highway MPG' => 'highway_mpg',
                            'Location' => 'location',
                        ];
                    @endphp

                    @foreach ($comparisonFields as $label => $field)
                        <tr>
                            <th class="text-start">{{ $label }}</th>

                            @foreach ($inventories as $inventory)
                                <td>
                                    @if ($field === 'mileage')
                                        {{ number_format($inventory->$field) }} Miles
                                    @else
                                        {{ $inventory->$field ?: 'N/A' }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach

                    <tr>
                        <th class="text-start">Price</th>

                        @foreach ($inventories as $inventory)
                            <td>
                                @if ($inventory->sale_price)
                                    <del>${{ number_format($inventory->price, 2) }}</del>
                                    <strong>${{ number_format($inventory->sale_price, 2) }}</strong>
                                @else
                                    <strong>${{ number_format($inventory->price, 2) }}</strong>
                                @endif
                            </td>
                        @endforeach
                    </tr>

                    <tr>
                        <th class="text-start">Vehicle Features</th>

                        @foreach ($inventories as $inventory)
                            <td>
                                @forelse ($inventory->features as $feature)
                                    <span class="badge bg-secondary mb-1">
                                        {{ $feature->name }}
                                    </span>
                                @empty
                                    N/A
                                @endforelse
                            </td>
                        @endforeach
                    </tr>

                    <tr>
                        <th class="text-start">Technical Specifications</th>

                        @foreach ($inventories as $inventory)
                            <td class="text-start">
                                @forelse ($inventory->specifications->groupBy('group_name') as $groupName => $specifications)
                                    <strong>{{ $groupName }}</strong>

                                    <ul>
                                        @foreach ($specifications as $specification)
                                            <li>
                                                {{ $specification->specification_name }}:
                                                {{ $specification->specification_value }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @empty
                                    N/A
                                @endforelse
                            </td>
                        @endforeach
                    </tr>

                </tbody>

            </table>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('inventory') }}" class="btn btn-outline-primary">
                Back to Inventory
            </a>
        </div>

    </div>
@endsection
