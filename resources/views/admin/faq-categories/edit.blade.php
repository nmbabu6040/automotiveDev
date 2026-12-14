@extends('layouts.admin')

@section('title', 'Edit FAQ Category')

@section('content')
    <div class="container-fluid">

        <h4 class="mb-3">Edit FAQ Category</h4>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('faq-categories.update', $faqCategory->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    @include('admin.faq-categories._form')

                </form>

            </div>
        </div>

    </div>
@endsection
