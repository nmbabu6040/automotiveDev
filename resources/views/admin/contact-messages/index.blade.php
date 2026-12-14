@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Contact Messages</h4>
            <span class="badge badge-info">
                {{ $messages->total() }} Messages
            </span>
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
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($messages as $message)
                            <tr class="{{ !$message->is_read ? 'font-weight-bold' : '' }}">
                                <td>{{ $messages->firstItem() + $loop->index }}</td>
                                <td>{{ $message->name }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ $message->phone ?? '-' }}</td>
                                <td>{{ $message->subject ?? '-' }}</td>
                                <td>{{ $message->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                    @if ($message->is_read)
                                        <span class="badge bg-success">Read</span>
                                    @else
                                        <span class="badge bg-warning">Unread</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('contact-messages.show', $message->id) }}"
                                        class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <form action="{{ route('contact-messages.destroy', $message->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Delete this message?')">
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
                                <td colspan="8" class="text-center">No messages found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $messages->links() }}
            </div>
        </div>
    </div>
@endsection
