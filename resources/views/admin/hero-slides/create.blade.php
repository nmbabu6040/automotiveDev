@extends('layouts.admin')

@section('title', 'Add Hero Slide')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Add Hero Slide</h4>
                <p class="text-muted mb-0">Create a new homepage slider.</p>
            </div>

            <a href="{{ route('hero-slides.index') }}" class="btn btn-secondary">
                Back to Slides
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form action="{{ route('hero-slides.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    @include('admin.hero-slides._form', [
                        'heroSlide' => null,
                        'buttonText' => 'Save Slide',
                    ])

                </form>

            </div>
        </div>

    </div>

@endsection
