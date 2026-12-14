@extends('layouts.admin')

@section('title', 'FAQs')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>FAQs</h4>

            <a href="{{ route('faqs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add FAQ
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="60">SL</th>
                            <th>Question</th>
                            <th>Category</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($faqs as $faq)
                            <tr>
                                <td>{{ $faqs->firstItem() + $loop->index }}</td>

                                <td>{{ $faq->question }}</td>

                                <td>{{ $faq->category->name ?? 'N/A' }}</td>

                                <td>{{ $faq->sort_order }}</td>

                                <td>
                                    @if ($faq->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('faqs.edit', $faq->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('faqs.destroy', $faq->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this FAQ?')">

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
                                <td colspan="6" class="text-center">
                                    No FAQs found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $faqs->links() }}

            </div>
        </div>

    </div>
@endsection
