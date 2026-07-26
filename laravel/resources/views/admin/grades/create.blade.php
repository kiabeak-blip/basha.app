@extends('admin.layout')

@section('title', 'Add grade')

@section('content')
    <div class="page-head">
        <h2>Add quality grade</h2>
    </div>

    @include('admin.grades._form')
@endsection
