@extends('layouts.admin')

@section('title', 'Edit FAQ')

@section('content')
    <div class="container-fluid">

        <h4 class="mb-3">Edit FAQ</h4>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('faqs.update', $faq->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('admin.faqs._form')

                </form>

            </div>
        </div>

    </div>
@endsection
