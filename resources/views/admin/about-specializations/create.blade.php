@extends('layouts.admin')

@section('title', 'Add Specialization')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4>Add Specialization</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('about-specializations.store') }}" method="POST">
                    @csrf

                    @include('admin.about-specializations._form')
                </form>
            </div>
        </div>
    </div>
@endsection
