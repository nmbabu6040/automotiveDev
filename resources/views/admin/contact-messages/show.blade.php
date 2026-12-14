@extends('layouts.admin')

@section('title', 'Message Details')

@section('content')
    <div class="container-fluid">

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Message Details</h4>
                <a href="{{ route('contact-messages.index') }}" class="btn btn-secondary btn-sm">
                    Back
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Name:</strong>
                        <p>{{ $contactMessage->name }}</p>
                    </div>

                    <div class="col-md-6">
                        <strong>Email:</strong>
                        <p>
                            <a href="mailto:{{ $contactMessage->email }}">
                                {{ $contactMessage->email }}
                            </a>
                        </p>
                    </div>

                    <div class="col-md-6">
                        <strong>Phone:</strong>
                        <p>{{ $contactMessage->phone ?? 'N/A' }}</p>
                    </div>

                    <div class="col-md-6">
                        <strong>Subject:</strong>
                        <p>{{ $contactMessage->subject ?? 'N/A' }}</p>
                    </div>

                    <div class="col-md-12">
                        <strong>Received:</strong>
                        <p>{{ $contactMessage->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>

                <hr>

                <strong>Message:</strong>
                <div class="border rounded p-3 mt-2">
                    {!! nl2br(e($contactMessage->message)) !!}
                </div>

                <div class="mt-3">
                    <hr>

                    <h5 class="mb-3">Send Reply</h5>

                    <form action="{{ route('contact-messages.reply', $contactMessage->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">To</label>
                            <input type="email" class="form-control" value="{{ $contactMessage->email }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control"
                                value="Re: {{ $contactMessage->subject ?? 'Your Message' }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Your Reply</label>
                            <textarea name="reply_message" rows="6" class="form-control @error('reply_message') is-invalid @enderror"
                                placeholder="Write your reply here..." required>{{ old('reply_message') }}</textarea>

                            @error('reply_message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Reply
                        </button>
                    </form>
                </div>

            </div>
        </div>

    </div>
@endsection
