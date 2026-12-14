@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Add Why Choose Us Item</h4>
            <a href="{{ route('blog-why-chooses.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>

        <form action="{{ route('blog-why-chooses.store') }}" method="POST">
            @csrf
            @include('admin.blog-why-chooses._form')
        </form>
    </div>
@endsection
