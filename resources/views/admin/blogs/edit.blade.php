@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h4 class="mb-1">Edit Blog</h4>
            <p class="text-muted mb-0">Update blog information</p>
        </div>

        <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.blogs._form')
        </form>
    </div>
@endsection
