@extends('layouts.admin')

@section('title', 'Add FAQ Category')

@section('content')
    <div class="container-fluid">

        <h4 class="mb-3">Add FAQ Category</h4>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('faq-categories.store') }}" method="POST">
                    @csrf

                    @include('admin.faq-categories._form')

                </form>

            </div>
        </div>

    </div>
@endsection
