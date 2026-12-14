@extends('layouts.admin')

@section('title', 'Edit About Settings')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4>Edit About Page Settings</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('about-page-settings.update', $aboutPageSetting->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('admin.about-page-settings._form')
                </form>
            </div>
        </div>
    </div>
@endsection
