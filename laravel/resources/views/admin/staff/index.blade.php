@extends('admin.layout')

@section('title', 'Staff')

@section('content')
    <div class="page-head">
        <h2>Staff</h2>
        <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">Add staff member</a>
    </div>

    @if ($errors->any())
        <div class="flash" style="background:#fef2f2;color:#991b1b;">{{ $errors->first() }}</div>
    @endif

    @if ($staff->isEmpty())
        <div class="empty">No staff yet.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Branch</th>
                    <th>PIN</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($staff as $member)
                    <tr>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->email }}</td>
                        <td><span class="badge badge-active">{{ ucfirst($member->role) }}</span></td>
                        <td>{{ $member->branch?->name ?? '—' }}</td>
                        <td>{{ $member->pin_code }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.staff.edit', $member) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.staff.destroy', $member) }}" style="display:inline"
                                  onsubmit="return confirm('Remove {{ $member->name }}?')">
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
