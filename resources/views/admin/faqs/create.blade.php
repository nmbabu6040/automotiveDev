@extends('layouts.admin')

@section('title', 'Add FAQ')

@section('content')
    <div class="container-fluid">

        <h4 class="mb-3">Add FAQ</h4>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('faqs.store') }}" method="POST">
                    @csrf

                    @include('admin.faqs._form')

                </form>

            </div>
        </div>

    </div>
@endsection
