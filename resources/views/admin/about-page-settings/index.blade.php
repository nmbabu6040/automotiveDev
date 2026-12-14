@extends('layouts.admin')

@section('title', 'About Page Settings')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>About Page Settings</h4>

            @if ($aboutSettings->total() == 0)
                <a href="{{ route('about-page-settings.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add About Settings
                </a>
            @endif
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
                            <th>Banner Title</th>
                            <th>Mission Title</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($aboutSettings as $setting)
                            <tr>
                                <td>{{ $aboutSettings->firstItem() + $loop->index }}</td>
                                <td>{{ $setting->banner_title }}</td>
                                <td>{{ $setting->mission_title }}</td>
                                <td>
                                    @if ($setting->mission_image)
                                        <img src="{{ asset('storage/' . $setting->mission_image) }}" width="70"
                                            height="50" style="object-fit:cover;">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if ($setting->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('about-page-settings.edit', $setting->id) }}"
                                        class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('about-page-settings.destroy', $setting->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Delete this settings?')">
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
                                <td colspan="6" class="text-center">No settings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $aboutSettings->links() }}
            </div>
        </div>
    </div>
@endsection
