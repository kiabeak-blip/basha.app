@php $staffMember ??= null; @endphp

<div class="form-card">
    <form method="POST" action="{{ $staffMember ? route('admin.staff.update', $staffMember) : route('admin.staff.store') }}">
        @csrf
        @if ($staffMember)
            @method('PUT')
        @endif

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $staffMember?->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $staffMember?->email) }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <div class="row">
            <div>
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    @foreach (['admin', 'server', 'kitchen', 'cashier'] as $role)
                        <option value="{{ $role }}" @selected(old('role', $staffMember?->role) === $role)>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
                @error('role') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="branch_id">Branch</label>
                <select id="branch_id" name="branch_id" required>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->id }}" @selected(old('branch_id', $staffMember?->branch_id) == $branch->id)>{{ $branch->name }}</option>
                    @endforeach
                </select>
                @error('branch_id') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <label for="pin_code">PIN (used to log into the tablet/phone apps)</label>
        <input type="text" id="pin_code" name="pin_code" inputmode="numeric" maxlength="6" value="{{ old('pin_code', $staffMember?->pin_code) }}" required>
        @error('pin_code') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn btn-primary">{{ $staffMember ? 'Save changes' : 'Add staff member' }}</button>
        <a href="{{ route('admin.staff.index') }}" class="btn">Cancel</a>
    </form>
</div>
