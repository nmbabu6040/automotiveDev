@extends('layouts.admin')

@section('title', 'Edit Business Hour')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4>Edit Business Hour</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('business-hours.update', $businessHour->id) }}" method="POST">
                    @method('PUT')
                    @include('admin.business-hours._form')
                </form>
            </div>
        </div>
    </div>
@endsection
