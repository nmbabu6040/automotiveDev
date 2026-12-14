@extends('layouts.admin')

@section('title', 'Hero Slides')

@section('content')

    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold mb-1">Hero Slides</h4>
                <p class="text-muted mb-0">Manage your homepage slider.</p>
            </div>

            <a href="{{ route('hero-slides.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Add New Slide
            </a>

        </div>


        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- Slide Table --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">All Hero Slides</h5>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th width="70">#</th>
                                <th width="150">Image</th>
                                <th>Heading</th>
                                <th>Position</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th width="150">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($slides as $key => $slide)
                                <tr>

                                    {{-- Serial --}}
                                    <td>
                                        {{ $slides->firstItem() + $key }}
                                    </td>


                                    {{-- Image --}}
                                    <td>
                                        <img src="{{ asset('storage/' . $slide->image) }}" alt="Hero Slide"
                                            style="width:120px;height:65px;object-fit:cover;border-radius:6px;">
                                    </td>


                                    {{-- Heading --}}
                                    <td>
                                        <strong>{{ $slide->heading ?? 'No Heading' }}</strong>

                                        @if ($slide->subheading)
                                            <div class="small text-muted">
                                                {{ $slide->subheading }}
                                            </div>
                                        @endif
                                    </td>


                                    {{-- Position --}}
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ ucfirst($slide->position) }}
                                        </span>
                                    </td>


                                    {{-- Sorting --}}
                                    <td>{{ $slide->sort_order }}</td>


                                    {{-- Status --}}
                                    <td>
                                        @if ($slide->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>


                                    {{-- Actions --}}
                                    <td>

                                        <a href="{{ route('hero-slides.edit', $slide->id) }}" class="btn btn-sm btn-warning"
                                            title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('hero-slides.destroy', $slide->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this slide?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <h6 class="text-muted">No Hero Slides Found!</h6>

                                        <a href="{{ route('hero-slides.create') }}" class="btn btn-primary btn-sm mt-2">
                                            Add Your First Slide
                                        </a>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Pagination --}}
            @if ($slides->hasPages())
                <div class="card-footer bg-white">
                    {{ $slides->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection
