@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Edit Testimonial</h4>
            <a href="{{ route('testimonials.index') }}" class="btn btn-secondary">Back</a>
        </div>

        <form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.testimonials._form')
        </form>
    </div>
@endsection
