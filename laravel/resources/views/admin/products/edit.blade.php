@extends('admin.layout')

@section('title', 'Edit dish')

@section('content')
    <div class="page-head">
        <h2>Edit {{ $product->name }}</h2>
    </div>

    @include('admin.products._form')
@endsection
