@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h4 class="mb-1">Create Blog</h4>
            <p class="text-muted mb-0">Add a new blog post</p>
        </div>

        <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.blogs._form')
        </form>
    </div>
@endsection
