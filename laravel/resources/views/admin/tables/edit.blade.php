@extends('admin.layout')

@section('title', 'Edit table')

@section('content')
    <div class="page-head">
        <h2>Edit {{ $diningTable->name }}</h2>
    </div>

    @include('admin.tables._form')
@endsection
