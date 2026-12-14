@extends('layouts.admin')

@section('title', 'Manage Counters')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Manage Counters</h4>

            <a href="{{ route('counters-crud.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Counter
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>
                        <tr>
                            <th width="60">SL</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Counter Value</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th width="130">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($counters as $key => $counter)
                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <i class="{{ $counter->icon }} fa-2x"></i>
                                </td>

                                <td>{{ $counter->title }}</td>

                                <td>
                                    {{ $counter->prefix }}
                                    {{ number_format($counter->target_value) }}
                                    {{ $counter->suffix }}
                                </td>

                                <td>{{ $counter->sort_order }}</td>

                                <td>
                                    @if ($counter->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('counters-crud.edit', $counter->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('counters-crud.destroy', $counter->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this counter?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center">
                                    No counters found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

@endsection
