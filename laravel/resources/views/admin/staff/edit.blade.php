@extends('admin.layout')

@section('title', 'Edit staff')

@section('content')
    <div class="page-head">
        <h2>Edit {{ $staffMember->name }}</h2>
    </div>

    @include('admin.staff._form')
@endsection
