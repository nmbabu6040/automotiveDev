@extends('layouts.admin')

@section('title', 'Add Business Hour')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4>Add Business Hour</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('business-hours.store') }}" method="POST">
                    @include('admin.business-hours._form')
                </form>
            </div>
        </div>
    </div>
@endsection
