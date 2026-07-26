@extends('admin.layout')

@section('title', 'Add dish')

@section('content')
    <div class="page-head">
        <h2>Add dish / menu item</h2>
    </div>

    @include('admin.products._form')
@endsection
