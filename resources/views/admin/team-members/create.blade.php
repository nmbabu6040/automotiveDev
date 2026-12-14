@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Add Team Member</h4>
            <a href="{{ route('team-members.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>

        <form action="{{ route('team-members.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card border-0 shadow-sm">
                @include('admin.team-members._form')

                <div class="card-footer bg-white text-end">
                    <button type="submit" class="btn btn-primary">Save Member</button>
                </div>
            </div>
        </form>

    </div>
@endsection
