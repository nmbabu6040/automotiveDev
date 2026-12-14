@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h4>Edit Featured Item</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('featured-items.update', $featuredItem) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('admin.featured-items.form')

                    <button type="submit" class="btn btn-primary">Update Featured Item</button>
                    <a href="{{ route('featured-items.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>

    </div>
@endsection
