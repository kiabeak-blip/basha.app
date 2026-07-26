@extends('admin.layout')

@section('title', 'Add category')

@section('content')
    <div class="page-head">
        <h2>Add category</h2>
    </div>

    @include('admin.categories._form')
@endsection
