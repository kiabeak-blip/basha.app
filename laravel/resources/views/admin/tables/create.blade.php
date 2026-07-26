@extends('admin.layout')

@section('title', 'Add table')

@section('content')
    <div class="page-head">
        <h2>Add table</h2>
    </div>

    @include('admin.tables._form')
@endsection
