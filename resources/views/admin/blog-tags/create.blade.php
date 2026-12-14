@extends('layouts.admin')

@section('title', 'Add Blog Tag')

@section('content')
    <div class="container-fluid">

        <div class="mb-4">
            <h4 class="mb-1">Add Blog Tag</h4>
            <p class="text-muted mb-0">Create a new blog tag.</p>
        </div>

        <form action="{{ route('blog-tags.store') }}" method="POST">
            @include('admin.blog-tags._form')
        </form>

    </div>
@endsection
