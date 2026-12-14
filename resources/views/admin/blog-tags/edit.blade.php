@extends('layouts.admin')

@section('title', 'Edit Blog Tag')

@section('content')
    <div class="container-fluid">

        <div class="mb-4">
            <h4 class="mb-1">Edit Blog Tag</h4>
            <p class="text-muted mb-0">Update blog tag information.</p>
        </div>

        <form action="{{ route('blog-tags.update', $tag->id) }}" method="POST">
            @method('PUT')
            @include('admin.blog-tags._form')
        </form>

    </div>
@endsection
