@extends('layouts.admin')

@section('title', 'Add Blog Category')

@section('content')
    <div class="container-fluid">

        <div class="mb-4">
            <h4 class="mb-1">Add Blog Category</h4>
            <p class="text-muted mb-0">Create a new blog category.</p>
        </div>

        <form action="{{ route('blog-categories.store') }}" method="POST">
            @include('admin.blog-categories._form')
        </form>

    </div>
@endsection
