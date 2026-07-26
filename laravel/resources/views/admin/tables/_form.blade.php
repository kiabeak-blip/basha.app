@php $diningTable ??= null; @endphp

<div class="form-card">
    <form method="POST" action="{{ $diningTable ? route('admin.tables.update', $diningTable) : route('admin.tables.store') }}">
        @csrf
        @if ($diningTable)
            @method('PUT')
        @endif

        <label for="name">Name</label>
        <input type="text" id="name" name="name" placeholder="e.g. Table 4, Patio 2" value="{{ old('name', $diningTable?->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label for="branch_id">Branch</label>
        <select id="branch_id" name="branch_id" required>
            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}" @selected(old('branch_id', $diningTable?->branch_id) == $branch->id)>{{ $branch->name }}</option>
            @endforeach
        </select>
        @error('branch_id') <div class="error">{{ $message }}</div> @enderror

        <div class="checkbox-row">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $diningTable?->is_active ?? true))>
            <label for="is_active" style="margin:0;">Active (visible to servers)</label>
        </div>

        <button type="submit" class="btn btn-primary">{{ $diningTable ? 'Save changes' : 'Add table' }}</button>
        <a href="{{ route('admin.tables.index') }}" class="btn">Cancel</a>
    </form>
</div>
