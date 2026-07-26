@extends('admin.layout')

@section('title', 'Tables')

@section('content')
    <div class="page-head">
        <h2>Tables</h2>
        <a href="{{ route('admin.tables.create') }}" class="btn btn-primary">Add table</a>
    </div>

    @if ($tables->isEmpty())
        <div class="empty">No tables yet — servers will only be able to enter a custom name until you add some.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Branch</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tables as $t)
                    <tr>
                        <td>{{ $t->name }}</td>
                        <td>{{ $t->branch->name }}</td>
                        <td><span class="badge badge-{{ $t->is_active ? 'active' : 'inactive' }}">{{ $t->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="actions">
                            <a href="{{ route('admin.tables.edit', $t) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.tables.destroy', $t) }}" style="display:inline"
                                  onsubmit="return confirm('Remove {{ $t->name }}?')">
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
