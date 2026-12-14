@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h4>Add Featured Item</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('featured-items.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @include('admin.featured-items.form')

                    <button type="submit" class="btn btn-primary">Save Featured Item</button>
                    <a href="{{ route('featured-items.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>

    </div>
@endsection
