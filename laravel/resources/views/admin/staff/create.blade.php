@extends('admin.layout')

@section('title', 'Add staff')

@section('content')
    <div class="page-head">
        <h2>Add staff member</h2>
    </div>

    @include('admin.staff._form')
@endsection
