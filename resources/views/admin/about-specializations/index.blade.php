@extends('layouts.admin')

@section('title', 'About Specializations')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>About Specializations</h4>

            <a href="{{ route('about-specializations.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Specialization
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Title</th>
                            <th>Percentage</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($specializations as $specialization)
                            <tr>
                                <td>{{ $specializations->firstItem() + $loop->index }}</td>
                                <td>{{ $specialization->title }}</td>
                                <td>
                                    <div class="progress" style="height:20px;">
                                        <div class="progress-bar" role="progressbar"
                                            style="width:{{ $specialization->percentage }}%">
                                            {{ $specialization->percentage }}%
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $specialization->sort_order }}</td>
                                <td>
                                    @if ($specialization->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('about-specializations.edit', $specialization->id) }}"
                                        class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('about-specializations.destroy', $specialization->id) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Delete this specialization?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No specialization found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $specializations->links() }}
            </div>
        </div>
    </div>
@endsection
