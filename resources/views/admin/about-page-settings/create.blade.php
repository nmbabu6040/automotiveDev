@extends('layouts.admin')

@section('title', 'Add About Settings')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4>Add About Page Settings</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('about-page-settings.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @include('admin.about-page-settings._form')
                </form>
            </div>
        </div>
    </div>
@endsection
