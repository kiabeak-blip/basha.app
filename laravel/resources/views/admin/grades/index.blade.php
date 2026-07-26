@extends('admin.layout')

@section('title', 'Grades')

@section('content')
    <div class="page-head">
        <h2>Quality grades</h2>
        <a href="{{ route('admin.grades.create') }}" class="btn btn-primary">Add grade</a>
    </div>

    @if ($errors->any())
        <div class="flash" style="background:#fef2f2;color:#991b1b;">{{ $errors->first() }}</div>
    @endif

    @if ($grades->isEmpty())
        <div class="empty">No quality grades yet.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Sort order</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grades as $grade)
                    <tr>
                        <td>{{ $grade->name }}</td>
                        <td>{{ $grade->sort_order }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.grades.edit', $grade) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.grades.destroy', $grade) }}" style="display:inline"
                                  onsubmit="return confirm('Remove {{ $grade->name }}?')">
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
