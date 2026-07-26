@extends('admin.layout')

@section('title', 'Edit grade')

@section('content')
    <div class="page-head">
        <h2>Edit {{ $grade->name }}</h2>
    </div>

    @include('admin.grades._form')
@endsection
