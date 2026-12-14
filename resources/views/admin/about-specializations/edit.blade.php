@extends('layouts.admin')

@section('title', 'Edit Specialization')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4>Edit Specialization</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('about-specializations.update', $aboutSpecialization->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('admin.about-specializations._form')
                </form>
            </div>
        </div>
    </div>
@endsection
