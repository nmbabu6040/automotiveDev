@extends('layouts.admin')

@section('title', 'Business Hours')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Business Hours</h4>

            <a href="{{ route('business-hours.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Business Hour
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($businessHours->count())
            @php
                $groupedHours = $businessHours->getCollection()->groupBy('department');
            @endphp

            @foreach ($groupedHours as $department => $hours)
                <div class="card mb-4">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-building mr-2"></i>
                            {{ $department ?: 'Other Department' }}
                        </h5>

                        <span class="badge badge-info">
                            {{ $hours->count() }} Days
                        </span>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="60">SL</th>
                                    <th>Day</th>
                                    <th>Opening Time</th>
                                    <th>Closing Time</th>
                                    <th>Status</th>
                                    <th width="160">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($hours as $hour)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $hour->day }}</td>

                                        <td>
                                            {{ $hour->is_closed ? 'Closed' : $hour->opening_time ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $hour->is_closed ? 'Closed' : $hour->closing_time ?? '-' }}
                                        </td>

                                        <td>
                                            @if ($hour->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td>
                                            <a href="{{ route('business-hours.edit', $hour->id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('business-hours.destroy', $hour->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this item?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            @endforeach

            <div class="mt-3">
                {{ $businessHours->links() }}
            </div>
        @else
            <div class="card">
                <div class="card-body text-center">
                    <p class="mb-0">No business hours found.</p>
                </div>
            </div>
        @endif

    </div>
@endsection
