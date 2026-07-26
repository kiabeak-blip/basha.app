@extends('admin.layout')

@section('title', 'Categories')

@section('content')
    <div class="page-head">
        <h2>Categories</h2>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Add category</a>
    </div>

    @if ($errors->any())
        <div class="flash" style="background:#fef2f2;color:#991b1b;">{{ $errors->first() }}</div>
    @endif

    @if ($categories->isEmpty())
        <div class="empty">No categories yet.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display:inline"
                                  onsubmit="return confirm('Remove {{ $category->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
