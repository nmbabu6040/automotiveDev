@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Edit Team Member</h4>
            <a href="{{ route('team-members.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>

        <form action="{{ route('team-members.update', $teamMember->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card border-0 shadow-sm">
                @include('admin.team-members._form')

                <div class="card-footer bg-white text-end">
                    <button type="submit" class="btn btn-primary">Update Member</button>
                </div>
            </div>
        </form>

    </div>
@endsection
