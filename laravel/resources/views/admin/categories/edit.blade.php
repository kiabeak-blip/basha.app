@extends('admin.layout')

@section('title', 'Edit category')

@section('content')
    <div class="page-head">
        <h2>Edit {{ $category->name }}</h2>
    </div>

    @include('admin.categories._form')
@endsection
