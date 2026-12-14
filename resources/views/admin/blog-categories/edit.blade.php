@extends('layouts.admin')

@section('title', 'Edit Blog Category')

@section('content')
    <div class="container-fluid">

        <div class="mb-4">
            <h4 class="mb-1">Edit Blog Category</h4>
            <p class="text-muted mb-0">Update blog category information.</p>
        </div>

        <form action="{{ route('blog-categories.update', $category->id) }}" method="POST">
            @method('PUT')
            @include('admin.blog-categories._form')
        </form>

    </div>
@endsection
