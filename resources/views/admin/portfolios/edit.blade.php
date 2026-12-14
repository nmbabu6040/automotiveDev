@extends('layouts.admin')

@section('title', 'Edit Portfolio')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Edit Portfolio</h4>
            <a href="{{ route('portfolios.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('portfolios.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('admin.portfolios._form')
                </form>
            </div>
        </div>

    </div>
@endsection
